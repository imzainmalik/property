<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;
use App\Models\Property;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Symfony\Component\Mailer\Messenger\SendEmailMessage;

class MaintenanceController extends Controller
{
    public function index(Request $filer)
    {
        if ($filer->has('property')) {
            $requests = MaintenanceRequest::with([
                'property',
                'unit',
                'tenant',
                'assignment.vendor'
            ])->where('property_id', $filer->property)->paginate(20);
        } else {
            $requests = MaintenanceRequest::with([
                'property',
                'unit',
                'tenant',
                'assignment.vendor'
            ])->latest()->paginate(20);
        }


        $totalOpen = MaintenanceRequest::where('status', 'open')->count();
        $totalInProgress = MaintenanceRequest::where('status', 'in_progress')->count();
        $totalCompleted = MaintenanceRequest::where('status', 'completed')->count();
        $totalCost = MaintenanceRequest::sum('actual_cost');
        $vendors = Vendor::all();
        $allProperties = Property::where('status', 0)->get();
        return view('admin.maintenance.index', get_defined_vars());
    }


    public function create()
    {
        $properties = Property::where('status', 0)
            ->get();
        $tenants = User::where('role', 'tenant')->where('is_active', 1)->get();
        return view('admin.maintenance.create', compact('properties', 'tenants'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $data = $request->validate([
            'property_id'   => 'required',
            'unit_id'       => 'nullable',
            'tenant_id'     => 'nullable',
            'title'         => 'required',
            'description'   => 'nullable',
            'category'      => 'required',
            'priority'      => 'required',
            'estimated_cost' => 'nullable|numeric',
            'status'        => 'nullable',
        ]);

        MaintenanceRequest::create($data);

        return redirect()->route('admin.maintenance.index')->with('success', 'Maintenance request created');
    }

    public function assignVendor($maintenance_id, Request $request)
    {
        // dd($request->all(), $maintenance);
        $request->validate([
            'vendor_id' => 'required|exists:vendors,id'
        ]);
        $maintenance = MaintenanceRequest::findorfail($maintenance_id);
        $old = $maintenance->getOriginal();
        // If already assigned → update
        if ($maintenance->assignment) {

            $maintenance->assignment()->update([
                'vendor_id' => $request->vendor_id,
                'assigned_at' => now(),
                'maintenance_request_id' => $maintenance->id
            ]);

            $action = "Vendor reassigned";
            logActivity($action, $maintenance, $old);
        } else {
            // dd($maintenance);
            $maintenance->assignment()->create([
                'vendor_id' => $request->vendor_id,
                'assigned_at' => now(),
                'maintenance_request_id' => $maintenance->id
            ]);

            $action = "Vendor assigned";

            logActivity($action, $maintenance, $old);
        }

        // Update status
        $maintenance->update(['status' => 'in_progress']);

        logActivity($action, $maintenance, $old);
        return back()->with('success', 'Vendor assigned successfully');
    }


    public function updateStatus(Request $request, $maintenance_id)
    {
        // dd($request->all());
        $maintenance = MaintenanceRequest::findorfail($maintenance_id);
        $old = $maintenance->getOriginal();
        $maintenance->update([
            'status' => $request->status,
            'actual_cost' => $request->actual_cost,
            'completed_at' => $request->status == 'completed' ? now() : null,
        ]);
        $action = "Maintenance rwquest updated";
        // dd($maintenance);
        logActivity($action, $maintenance, $old);

        return back()->with('success', 'Status updated');
    }
}
