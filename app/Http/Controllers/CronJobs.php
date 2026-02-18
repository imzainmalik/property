<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\Notification;
use App\Models\Tenancy;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CronJobs extends Controller
{
    public function agreement()
    {
        $leases = Lease::where('status', 'active')
            ->whereDate('end_date', '<=', now()->addDays(30))
            ->get();

        foreach ($leases as $lease) {

            // Notify admin
            // Notification::route('mail', 'admin@admin.com')
            //     ->notify(new AgreementExpiryReminder($lease));
        }
    }


    public function monthly_rent()
    {
        Tenancy::where('status', 'active')->each(function ($tenancy) {

            $exists = $tenancy->invoices()
                ->whereMonth('due_date', now()->month)
                ->exists();

            if (!$exists) {
                $lease = Lease::where('tenancy_id', $tenancy->id)->first();
                if ($lease) {
                    // dd($tenancy->invoices());
                    $tenancy->invoices()->create([
                        'amount'   => $lease->rent_amount,
                        'due_date' => Carbon::now()->addDays(30),
                        'status'   => 'issued',
                        'lease_id' => $lease->id,
                        'invoice_number' => random_int(0, 100),
                        'status' => 'issued'
                    ]);
                    $action = 'System generated Monthly rent inovice';
                    logActivity($action, $tenancy);
                }


                // Notification::route('mail', 'admin@admin.com')
                //     ->notify(new MonthlyRentReminder($lease));
            }
        });
    }


    public function monthly_rent_overdue()
    {
        Tenancy::where('status', 'active')->each(function ($tenancy) {

            $overdueInvoices = $tenancy->invoices()
                ->whereDate('due_date', '<', now())
                ->where('status', '!=', 'paid')
                ->get();

            if ($overdueInvoices->isNotEmpty()) {

                $overdueInvoices->each(function ($invoice) {
                    $invoice->update(['status' => 'overdue']);
                });

                logActivity('System marked invoice as Overdue', $tenancy);
            }
        });
    }

    public function leaseExpiry()
    {
        $leases = Lease::where('status', 'active')
            ->whereDate('end_date', '<=', now()->addDays(30))
            ->get();

        foreach ($leases as $lease) {

            // Notify admin
            // Notification::route('mail', 'admin@example.com')
            //     ->notify(new LeaseExpiryReminder($lease));
        }
    }
}
