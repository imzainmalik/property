<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\MaintenanceRequest;
use App\Models\Property;
use App\Models\Tenancy;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
     public function index()
    {
        return view('admin.dashboard', [
            'properties' => Property::count(),
            'activeTenancies' => Tenancy::where('status', 'active')->count(),
            'overdueInvoices' => Invoice::where('status', 'overdue')->count(),
            'openMaintenance' => MaintenanceRequest::where('status', 'open')->count(),
        ]);
    }
}
    