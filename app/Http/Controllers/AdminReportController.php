<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Yajra\DataTables\DataTables;

class AdminReportController extends Controller
{

    public function index(Request $request)
    {
        $year = $request->year ?? now()->year;

        $cashIn = Payment::whereYear('payment_date', $year)
            ->sum('amount');

        $cashOut = MaintenanceRequest::whereYear('completed_at', $year)
            ->sum('actual_cost');


        $income = Payment::selectRaw(
            'MONTH(payment_date) as month, SUM(amount) as total'
        )
            ->whereYear('payment_date', $year)
            ->groupBy('month')
            ->pluck('total', 'month');

        $maintenance =  MaintenanceRequest::selectRaw(
            'MONTH(completed_at) as month, SUM(actual_cost) as total'
        )
            ->whereYear('completed_at', $year)
            ->groupBy('month')
            ->pluck('total', 'month');

        $totalUnits = Unit::count();

        $occupiedUnits = Unit::whereHas('tenancies', function ($q) {
            $q->where('status', 'active');
        })->count();

        $occupancyRate = $totalUnits > 0
            ? ($occupiedUnits / $totalUnits) * 100
            : 0;


        $properties = Property::where('status', 0)->get();
        $data = [];

        foreach ($properties as $property) {
            $owner = User::where('role', 'admin')->first();
            $income = Payment::whereHas(
                'invoice.lease.tenancy.unit.property',
                fn($q) => $q->where('id', 1)
            )->sum('amount');

            $maintenance = MaintenanceRequest::whereHas(
                'property',
                fn($q) => $q->where('id', 1)
            )->sum('actual_cost');

            $data[] = [
                'owner' => $owner->name,
                'income' => $income,
                'maintenance' => $maintenance,
                'profit' => $income - $maintenance
            ];
        }

        $totalIncome = Payment::whereYear('payment_date', $year)
            ->sum('amount');

        $totalMaintenance = MaintenanceRequest::whereYear('completed_at', $year)
            ->sum('actual_cost');

        $netIncome = $totalIncome - $totalMaintenance;

        $cash = Payment::sum('amount');

        $receivables = Invoice::sum(
            DB::raw('amount - paid_amount')
        );

        $maintenanceExpense = MaintenanceRequest::sum('actual_cost');


        return view('admin.report.index', get_defined_vars());
    }

    /* =====================================
        1️⃣ RENT COLLECTION REPORT
    ===================================== */

    public function rentCollection(Request $request)
    {
        $month = $request->month ?? now()->format('M');
        $year  = $request->year ?? now()->year;
        $payments = Payment::with([
            'invoice.lease.tenancy.unit.property',
            'invoice.lease.tenancy.tenant'
        ])
            ->whereMonth('payment_date', $request->month ?? now()->month)
            ->whereYear('payment_date', $year)
            ->select('payments.*');
        if ($request->ajax()) {

            return DataTables::of($payments)

                ->addColumn('property', function ($payment) {
                    return $payment->invoice->lease->tenancy->unit->property->name ?? '-';
                })

                ->addColumn('tenant', function ($payment) {
                    return $payment->invoice->lease->tenancy->tenant->name ?? '-';
                })

                ->editColumn('amount', function ($payment) {
                    return '$' . number_format($payment->amount, 2);
                })

                ->editColumn('payment_date', function ($payment) {
                    return \Carbon\Carbon::parse($payment->payment_date)->format('d M Y');
                })

                ->rawColumns(['property', 'tenant'])
                ->make(true);
        }
        $totalCollected = $payments->sum('amount');


        return view('admin.report.rent-collection', get_defined_vars());
    }


    /* =====================================
        2️⃣ OVERDUE REPORT
    ===================================== */

    public function overdue(Request $request)
    {
        $month = $request->month ?? now()->format('M');
        $year  = $request->year ?? now()->year;
        $overdues = Invoice::where('status', 'overdue')
            ->with('lease.tenancy.tenant', 'lease.tenancy.unit.property')
            ->get();

        $totalOverdue = $overdues->sum(function ($inv) {
            return $inv->amount - $inv->paid_amount;
        });

        return view(
            'admin.report.overdue',
            compact('overdues', 'totalOverdue', 'month', 'year')
        );
    }


    /* =====================================
        3️⃣ MAINTENANCE COST SUMMARY
    ===================================== */

    public function maintenanceSummary()
    {
        $maintenance = MaintenanceRequest::with('property')
            ->whereNotNull('actual_cost')
            ->get();

        $totalMaintenanceCost = $maintenance->sum('actual_cost');

        $propertyWise = $maintenance
            ->groupBy('property_id')
            ->map(function ($items) {
                return $items->sum('actual_cost');
            });

        return view(
            'admin.report.maintenance-summary',
            compact(
                'maintenance',
                'totalMaintenanceCost',
                'propertyWise'
            )
        );
    }


    /* =====================================
        4️⃣ PROPERTY PERFORMANCE OVERVIEW
    ===================================== */

    public function propertyPerformance()
    {
        $properties = Property::with([
            'units',
            'maintenanceRequests',
            'units.tenancies.lease.invoices'
        ])->get();

        return view(
            'admin.reports.property-performance',
            compact('properties')
        );
    }


    /* =====================================
        5️⃣ MONTHLY / YEARLY FINANCIAL REPORT
    ===================================== */

    public function financial(Request $request)
    {
        $year = $request->year ?? now()->year;

        $monthlyIncome = Payment::select(
            DB::raw('MONTH(payment_date) as month'),
            DB::raw('SUM(amount) as total')
        )
            ->whereYear('payment_date', $year)
            ->groupBy('month')
            ->pluck('total', 'month');

        $monthlyMaintenance = MaintenanceRequest::select(
            DB::raw('MONTH(completed_at) as month'),
            DB::raw('SUM(actual_cost) as total')
        )
            ->whereYear('completed_at', $year)
            ->groupBy('month')
            ->pluck('total', 'month');

        return view(
            'admin.report.financial',
            compact(
                'monthlyIncome',
                'monthlyMaintenance',
                'year'
            )
        );
    }


    public function exportReports()
    {
        if (ob_get_length()) {
            ob_end_clean();
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'Payment ID');
        $sheet->setCellValue('B1', 'Amount');
        $sheet->setCellValue('C1', 'Date');

        $payments = \App\Models\Payment::all();
        $row = 2;

        foreach ($payments as $payment) {
            $sheet->setCellValue('A' . $row, $payment->id);
            $sheet->setCellValue('B' . $row, $payment->amount);
            $sheet->setCellValue('C' . $row, $payment->payment_date);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);

        // Proper headers
        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, 'payments.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
