<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\FleetVehicleController;
use App\Http\Controllers\ExportContainerJobController;
use App\Http\Controllers\ImportContainerJobController;
use App\Http\Controllers\VehicleTransportJobController;
use App\Http\Controllers\AutoRecoveryJobController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\MaintenanceRecordController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\ImportExportController;
use App\Http\Controllers\SettingOptionController;
use App\Http\Controllers\YardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    Route::resource('customers', CustomerController::class);
    Route::get('customers/{customer}/statement', [CustomerController::class, 'statement'])->name('customers.statement');

    Route::resource('drivers', DriverController::class);

    Route::resource('fleet-vehicles', FleetVehicleController::class);
    Route::resource('fleet-vehicles.maintenance', MaintenanceRecordController::class)->shallow();

    Route::resource('export-jobs', ExportContainerJobController::class);
    Route::resource('import-jobs', ImportContainerJobController::class);
    Route::resource('vehicle-transport-jobs', VehicleTransportJobController::class);
    Route::resource('recovery-jobs', AutoRecoveryJobController::class);
    Route::resource('yards', YardController::class);

    Route::resource('invoices', InvoiceController::class);
    Route::get('invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');
    Route::get('invoices/{invoice}/send', [InvoiceController::class, 'send'])->name('invoices.send');

    Route::resource('payments', PaymentController::class);

    Route::resource('receipts', ReceiptController::class);

    // ─── Dynamic Lists / Settings ─────────────────────────────────────────────
    Route::get('settings/options', [SettingOptionController::class, 'index'])->name('settings.options.index');
    Route::post('settings/options', [SettingOptionController::class, 'store'])->name('settings.options.store');
    Route::put('settings/options/{option}', [SettingOptionController::class, 'update'])->name('settings.options.update');
    Route::delete('settings/options/{option}', [SettingOptionController::class, 'destroy'])->name('settings.options.destroy');
    Route::post('settings/options/seed-defaults', [SettingOptionController::class, 'seedDefaults'])->name('settings.options.seed');
    Route::get('receipts/{receipt}/pdf', [ReceiptController::class, 'pdf'])->name('receipts.pdf');

    Route::resource('documents', DocumentController::class);

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/export-jobs', [ReportController::class, 'exportJobs'])->name('export_jobs');
        Route::get('/import-jobs', [ReportController::class, 'importJobs'])->name('import_jobs');
        Route::get('/vehicle-transport', [ReportController::class, 'vehicleTransport'])->name('vehicle_transport');
        Route::get('/recovery-jobs', [ReportController::class, 'recoveryJobs'])->name('recovery_jobs');
        Route::get('/revenue', [ReportController::class, 'revenue'])->name('revenue');
        Route::get('/outstanding', [ReportController::class, 'outstanding'])->name('outstanding');
        Route::get('/customer-statement', [ReportController::class, 'customerStatement'])->name('customer_statement');
        Route::get('/drivers', [ReportController::class, 'drivers'])->name('drivers');
        Route::get('/vehicles', [ReportController::class, 'vehicles'])->name('vehicles');
        Route::get('/export/{type}', [ReportController::class, 'export'])->name('export');
    });

    // ─── Photos ──────────────────────────────────────────────────────────────
    Route::post('photos', [PhotoController::class, 'store'])->name('photos.store');
    Route::delete('photos/{photo}', [PhotoController::class, 'destroy'])->name('photos.destroy');

    // ─── Export (Excel) ───────────────────────────────────────────────────────
    Route::prefix('excel')->name('excel.')->group(function () {
        Route::get('export/customers',         [ImportExportController::class, 'exportCustomers'])->name('export.customers');
        Route::get('export/drivers',           [ImportExportController::class, 'exportDrivers'])->name('export.drivers');
        Route::get('export/fleet-vehicles',    [ImportExportController::class, 'exportFleetVehicles'])->name('export.fleet');
        Route::get('export/export-jobs',       [ImportExportController::class, 'exportExportJobs'])->name('export.export_jobs');
        Route::get('export/import-jobs',       [ImportExportController::class, 'exportImportJobs'])->name('export.import_jobs');
        Route::get('export/vehicle-transport', [ImportExportController::class, 'exportVehicleTransport'])->name('export.vehicle_transport');
        Route::get('export/recovery-jobs',     [ImportExportController::class, 'exportRecoveryJobs'])->name('export.recovery_jobs');
        Route::get('export/payments',          [ImportExportController::class, 'exportPayments'])->name('export.payments');
        Route::get('template/{type}',          [ImportExportController::class, 'downloadTemplate'])->name('template');
        Route::post('import/customers',        [ImportExportController::class, 'importCustomers'])->name('import.customers');
        Route::post('import/drivers',          [ImportExportController::class, 'importDrivers'])->name('import.drivers');
        Route::post('import/fleet-vehicles',   [ImportExportController::class, 'importFleetVehicles'])->name('import.fleet');
        Route::post('import/export-jobs',      [ImportExportController::class, 'importExportJobs'])->name('import.export_jobs');
        Route::post('import/import-jobs',      [ImportExportController::class, 'importImportJobs'])->name('import.import_jobs');
        Route::post('import/recovery-jobs',    [ImportExportController::class, 'importRecoveryJobs'])->name('import.recovery_jobs');
    });
});

require __DIR__.'/auth.php';
