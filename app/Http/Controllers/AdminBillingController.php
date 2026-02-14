<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Lease;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Container\Attributes\DB;
use Illuminate\Http\Request;

class AdminBillingController extends Controller
{

    /* ============================================
        1️⃣  FINANCIAL SUMMARY DASHBOARD
    ============================================ */

    public function dashboard()
    {
        $totalIssued = Invoice::sum('amount');
        $totalCollected = Invoice::sum('paid_amount');
        $totalOutstanding = Invoice::sum(DB::raw('amount - paid_amount'));
        $totalOverdue = Invoice::where('status', 'overdue')->sum('amount');

        return view('admin.billing.dashboard', compact(
            'totalIssued',
            'totalCollected',
            'totalOutstanding',
            'totalOverdue'
        ));
    }


    /* ============================================
        2️⃣  GENERATE MONTHLY INVOICES (MANUAL)
    ============================================ */

    public function generateMonthlyInvoices()
    {
        $leases = Lease::where('status', 'active')->get();

        foreach ($leases as $lease) {

            $exists = Invoice::where('lease_id', $lease->id)
                ->whereMonth('issue_date', now()->month)
                ->whereYear('issue_date', now()->year)
                ->exists();

            if (!$exists) {

                Invoice::create([
                    'lease_id'       => $lease->id,
                    'invoice_number' => 'INV-' . uniqid(),
                    'amount'         => $lease->monthly_rent,
                    'issue_date'     => now(),
                    'due_date'       => now()->addDays(5),
                ]);
            }
        }

        return back()->with('success', 'Monthly invoices generated');
    }


    /* ============================================
        3️⃣  INVOICE LIST (TRACKING)
    ============================================ */

    public function index()
    {
        // Auto mark overdue (no scheduler)
        Invoice::where('status', 'issued')
            ->whereDate('due_date', '<', now())
            ->update(['status' => 'overdue']);

        $invoices = Invoice::with([
            'lease.tenancy.tenant',
            'lease.tenancy.unit.property'
        ])
            ->latest()
            ->paginate(20);

        // dd($invoices);
        return view('admin.billing.index', compact('invoices'));
    }


    /* ============================================
        4️⃣  SHOW SINGLE INVOICE
    ============================================ */

    public function show($invoice_id)
    {
        $invoice = Invoice::with('payments', 'tenancy.tenant', 'tenancy.unit.property')->where('id', $invoice_id)->first();
        $invoice->load([
            'payments',
            'tenancy.tenant',
            'tenancy.property'
        ]);
        // dd($invoice);

        return view('admin.billing.show', compact('invoice'));
    }


    /* ============================================
        5️⃣  RECORD PAYMENT (PARTIAL SUPPORTED)
    ============================================ */

    public function recordPayment(Request $request, Invoice $invoice)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1'
        ]);

        $invoice->payments()->create([
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'reference_no' => $request->reference_no,
            'payment_date' => now(),
        ]);

        // dd($invoice->payments()->sum('amount'));
        Invoice::where('id', $invoice->id)->update([
            'paid_amount' => $request->amount
        ]);
        // dd($invoice->amount, $invoice->paid_amount, $request->amount);
        if ($invoice->payments()->sum('amount') >= $invoice->amount) {
            $invoice->update(['status' => 'paid']);
        } else {
            $invoice->update(['status' => 'partial']);
        }

        return back()->with('success', 'Payment recorded successfully');
    }


    public function pdf($id)
    {
        $invoice = Invoice::with([
            'tenancy.tenant',
            'tenancy.property',
            'lease',
            'payments'
        ])->findOrFail($id);

        $pdf = Pdf::loadView('admin.pdfs.invoice.pdf', compact('invoice'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Invoice-' . $invoice->invoice_number . '.pdf');
    }


    /* ============================================
        6️⃣  PAYMENT HISTORY PER TENANT
    ============================================ */

    public function tenantPayments($tenantId)
    {
        $payments = Payment::whereHas(
            'invoice.lease.tenancy',
            fn($q) => $q->where('tenant_id', $tenantId)
        )->latest()->get();

        return view('admin.billing.tenant-payments', compact('payments'));
    }


    /* ============================================
        7️⃣  PAYMENT HISTORY PER PROPERTY
    ============================================ */

    public function propertyPayments($propertyId)
    {
        $payments = Payment::whereHas(
            'invoice.lease.tenancy.unit.property',
            fn($q) => $q->where('id', $propertyId)
        )->latest()->get();

        return view('admin.billing.property-payments', compact('payments'));
    }
}
