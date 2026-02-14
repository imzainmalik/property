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
                $tenancy->invoices()->create([
                    'amount' => $tenancy->unit?->rent ?? 0,
                    'due_date' => Carbon::now()->addDays(5),
                    'status' => 'issued',
                ]);
                // Notification::route('mail', 'admin@admin.com')
                //     ->notify(new MonthlyRentReminder($lease));
            }
        });

        $this->info('Monthly rent generated');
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
