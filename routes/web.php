<?php

use App\Http\Controllers\AdminBillingController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AgreementController;
use App\Http\Controllers\CronJobs;
use App\Http\Controllers\PropertyUnitController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('properties', PropertyController::class);
    Route::resource('tenants', TenantController::class);
    Route::resource('invoices', InvoiceController::class);
    Route::resource('maintenance', MaintenanceController::class);
    Route::resource('units', PropertyUnitController::class);
    Route::resource('documents', DocumentController::class);
    Route::resource('agreements', AgreementController::class);
    Route::resource('billing', AdminBillingController::class);
    Route::resource('vendors', VendorController::class);
    Route::get('report',[AdminReportController::class, 'index'])->name('report.index');
    Route::get('rent-collection',[AdminReportController::class, 'rentCollection'])->name('report.rent');
    Route::get('overdue',[AdminReportController::class, 'overdue'])->name('report.overdue');
    Route::get('maintenance-summary',[AdminReportController::class, 'maintenanceSummary'])->name('report.maintenance');
    Route::get('property-performance',[AdminReportController::class, 'propertyPerformance'])->name('report.property');
    Route::get('financial',[AdminReportController::class, 'financial'])->name('report.financial');

    Route::get('agreements/{agreement}/download', [AgreementController::class, 'download'])->name('agreements.download');
    Route::get('agreements/{agreement}/renew', [AgreementController::class, 'renew'])->name('agreements.renew');
    Route::post('assignVendor/assign/{maintance_id}', [MaintenanceController::class, 'assignVendor'])->name('maintenance.assignVendor');
    Route::post('maintenance/updateStatus/{maintance_id}', [MaintenanceController::class, 'updateStatus'])->name('maintenance.updateStatus');

    Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::get('get_units/{property_id}', [PropertyController::class, 'get_units'])->name('admin.get_units');
    Route::post('invoices/pay/{invoice}', [AdminBillingController::class, 'recordPayment'])->name('invoices.pay');
    Route::get('pdf/{invoice}', [AdminBillingController::class, 'pdf'])->name('invoices.pdf');
        Route::get('export/excel', [AdminReportController::class, 'exportReports'])->name('exportReports');

    // Route::resource('tenancies', TenancyController::class)
    //         ->only(['create','store','index']);

});

Route::prefix('cronjob')->name('cronjob.')->group(function () {
    Route::get('monthly_rent', [CronJobs::class, 'monthly_rent'])->name('monthly_rent');
    Route::get('monthly_rent_overdue', [CronJobs::class, 'monthly_rent_overdue'])->name('monthly_rent_overdue');
});
