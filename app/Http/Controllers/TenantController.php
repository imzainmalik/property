<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenancy;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = User::where('role', 'tenant')
            ->latest()
            ->paginate(10);

        return view('admin.tenants.index', compact('tenants'));
    }

    public function create()
    {
        $properties = Property::where('status', 0)
            ->get();
        return view('admin.tenants.create', compact('properties'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'nullable|string|max:20',
            'password' => 'required|min:6|confirmed',
        ]);

        $tenant = User::create([
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'phone'     => $validated['phone'] ?? null,
            'password'  => Hash::make($validated['password']),
            'role'      => 'tenant',
            'is_active' => true,
        ]);

         $tenancy = Tenancy::create([
            'tenant_id'   => $tenant->id,
            'property_id' => $request->property_id,
            'unit_id'     => $request->units,
            'move_in_date' => $request->movein,
            'status'      => 'active',
        ]);

        if ($request->property_id != null) {
            // if ($tenancy != null) {
                Tenancy::where('tenant_id', $tenant->id)->update([
                    // 'tenant_id'   => $tenant->id,
                    'property_id' => $request->property_id,
                    'unit_id'     => $request->units,
                    'move_in_date' => $request->movein,
                    'status'      => 'active',
                ]);
            // }
        }


        if ($request->lease_start != null) {
            // 2️⃣ Create Lease (legal terms)
            $lease = Lease::create([
                'tenancy_id' => $tenancy->id,
                'start_date' => $request->lease_start,
                'end_date'   => $request->lease_end,
                'rent_amount' => $request->rent,
                'status'     => 'active',
            ]);
        }

        if ($request->create_invoice != null) {
            // STEP 3 → Auto-generate first invoice
            $this->generateInvoice($tenancy, $request->rent, $lease);
        }
        logActivity('created', $tenant);

        return redirect()
            ->route('admin.tenants.index')
            ->with('success', 'Tenant created successfully');
    }

    protected function generateInvoice(Tenancy $tenancy, $rent, $lease)
    {
        $tenancy->invoices()->create([
            'amount'   => $rent,
            'due_date' => Carbon::now()->addDays(30),
            'status'   => 'issued',
            'lease_id' => $lease->id,
            'invoice_number' => random_int(0,100),
            'balance' => $rent
        ]);

        // $invoice->balance = $invoice->amount - $invoice->paid_amount;
    }

    public function edit(User $tenant)
    {
        abort_if($tenant->role !== 'tenant', 404);
        $properties = Property::where('status', 0)
            ->get();

        $tenancy = Tenancy::where('tenant_id', $tenant->id)->first();
        if ($tenancy != null) {
            $lease = Lease::where('tenancy_id', $tenancy->id)->first();
        } else {
            $lease = null;
        }
        return view('admin.tenants.edit', compact('tenant', 'properties', 'tenancy', 'lease'));
    }

    public function update(Request $request, User $tenant)
    {
        // dd($request->all());
        abort_if($tenant->role !== 'tenant', 404);

        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $tenant->id,
            'phone' => 'nullable|string|max:20',
        ]);


        $old = $tenant->getOriginal();
        $tenant->update($validated);

        $tenancy = Tenancy::where('tenant_id', $tenant->id)->first();

        if ($request->property_id != null) {
            // if ($tenancy != null) {
                Tenancy::where('tenant_id', $tenant->id)->update([
                    // 'tenant_id'   => $tenant->id,
                    'property_id' => $request->property_id,
                    'unit_id'     => $request->units,
                    'move_in_date' => $request->movein,
                    'status'      => 'active',
                ]);
            // }
        }

        if ($request->lease_start != null) {
            // 2️⃣ Create Lease (legal terms)
            $lease = Lease::where('tenancy_id', $tenancy->id)->first();
            if ($lease != null) {
                Lease::where('tenancy_id', $tenancy->id)->update([
                    'start_date' => $request->lease_start,
                    'end_date'   => $request->lease_end,
                    'rent_amount' => $request->rent,
                    'status'     => 'active',
                ]);
            } else {
                Lease::create([
                    'tenancy_id' => $tenancy->id,
                    'start_date' => $request->lease_start,
                    'end_date'   => $request->lease_end,
                    'rent_amount' => $request->rent,
                    'status'     => 'active',
                ]);
            }
        }

        if ($request->has('create_invoice')) {
            // STEP 3 → Auto-generate first invoice
            $lease = Lease::where('tenancy_id', $tenancy->id)->first();
            //    dd($lease);
            $this->generateInvoice($tenancy, $lease->rent_amount, $lease);
        }
        logActivity('updated', $tenant, $old);
        return redirect()
            ->route('admin.tenants.index')
            ->with('success', 'Tenant updated successfully');
    }

    public function destroy(User $tenant)
    {
        abort_if($tenant->role !== 'tenant', 404);

        $tenant->delete(); // soft delete

        return back()->with('success', 'Tenant removed');
    }

    public function show(User $tenant)
    {
        // abort_if($tenant->role !== 'tenant', 404);

        $tenant->load([
            'tenancies.property',
            'tenancies.invoices'
        ]);

        $tenant = $tenant->load([
            'tenancies.property',
            'tenancies.agreements',
            'tenancies.invoices' => function ($q) {
                $q->latest()->limit(5);
            },
            'maintenanceRequests.property'
        ]);

        $tenancy = $tenant->tenancies()
            ->where('status', 'active')
            ->with('agreements', 'leases')
            ->first();
        // dd($tenancy);
        // Lease End Date
        $leaseEndDate = optional(
            $tenancy?->leases()->latest()->first()
        )->end_date;



        // Next Month Due Amount
        $nextMonthDue = $tenancy?->invoices()
            ->whereMonth('due_date', now()->addMonth()->month)
            ->where('status', 'issued')
            ->sum('amount');

        $nextMonthDueDate = $tenancy?->invoices()
            ->whereMonth('due_date', now()->addMonth()->month)
            ->where('status', '!=', 'paid')
            ->first('due_date');
        // Lease Expiring Soon (within 30 days)
        $leaseExpiringSoon = $leaseEndDate
            && Carbon::parse($leaseEndDate)->diffInDays(now(), false) <= 30;

            // $lease = Lease::where('tenancy_id', $tenant->id)->first();
        $auditLogs = ActivityLog::where('model_type', User::class)
            ->whereIn('model_id', $tenant->pluck('id'))
            ->latest()
            ->get();
        // dd($tenant,$tenancy, $leaseEndDate, $nextMonthDue, $leaseExpiringSoon);
        return view('admin.tenants.show', compact(
            'tenant',
            'auditLogs',
            'tenancy',
            'nextMonthDueDate',
            'leaseEndDate',
            'nextMonthDue',
            'leaseExpiringSoon'
        ));
    }
}
