<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lease;
use App\Models\Tenancy;
use App\Models\User;
use App\Models\Property;
use App\Models\PropertyUnit;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TenancyController extends Controller
{
    public function index()
    {
        $tenancies = Tenancy::with('tenant', 'property', 'unit')
            ->latest()
            ->paginate(10);

        return view('admin.tenancies.index', compact('tenancies'));
    }

    public function create()
    {
        return view('admin.tenancies.create', [
            'tenants' => User::where('role', 'tenant')->get(),
            'properties' => Property::with('units')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tenant_id'   => 'required|exists:users,id',
            'property_id' => 'required|exists:properties,id',
            'unit_id'     => 'nullable|exists:property_units,id',
            'rent'        => 'required|numeric',
            'move_in_date' => 'required|date',
        ]);

    

        return redirect()
            ->route('admin.tenancies.index')
            ->with('success', 'Tenant assigned successfully');
    }

    protected function generateInvoice(Tenancy $tenancy, $rent)
    {
        $tenancy->invoices()->create([
            'amount'   => $rent,
            'due_date' => Carbon::now()->addDays(5),
            'status'   => 'issued',
        ]);
    }
}
