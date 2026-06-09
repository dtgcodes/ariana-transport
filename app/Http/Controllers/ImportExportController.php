<?php

namespace App\Http\Controllers;

use App\Exports\CustomersExport;
use App\Exports\DriversExport;
use App\Exports\ExportJobsExport;
use App\Exports\FleetVehiclesExport;
use App\Exports\ImportJobsExport;
use App\Exports\ImportTemplateExport;
use App\Exports\PaymentsExport;
use App\Exports\RecoveryJobsExport;
use App\Exports\VehicleTransportExport;
use App\Imports\CustomersImport;
use App\Imports\DriversImport;
use App\Imports\ExportJobsImport;
use App\Imports\FleetVehiclesImport;
use App\Imports\ImportJobsImport;
use App\Imports\RecoveryJobsImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ImportExportController extends Controller
{
    // ─── EXPORTS ─────────────────────────────────────────────────────────────

    public function exportCustomers()
    {
        return Excel::download(new CustomersExport(), 'customers-' . date('Y-m-d') . '.xlsx');
    }

    public function exportDrivers()
    {
        return Excel::download(new DriversExport(), 'drivers-' . date('Y-m-d') . '.xlsx');
    }

    public function exportFleetVehicles()
    {
        return Excel::download(new FleetVehiclesExport(), 'fleet-vehicles-' . date('Y-m-d') . '.xlsx');
    }

    public function exportExportJobs(Request $request)
    {
        return Excel::download(
            new ExportJobsExport($request->status, $request->customer_id, $request->date_from, $request->date_to),
            'export-jobs-' . date('Y-m-d') . '.xlsx'
        );
    }

    public function exportImportJobs(Request $request)
    {
        return Excel::download(
            new ImportJobsExport($request->status, $request->date_from, $request->date_to),
            'import-jobs-' . date('Y-m-d') . '.xlsx'
        );
    }

    public function exportVehicleTransport(Request $request)
    {
        return Excel::download(
            new VehicleTransportExport($request->status, $request->date_from, $request->date_to),
            'vehicle-transport-' . date('Y-m-d') . '.xlsx'
        );
    }

    public function exportRecoveryJobs(Request $request)
    {
        return Excel::download(
            new RecoveryJobsExport($request->status, $request->date_from, $request->date_to),
            'recovery-jobs-' . date('Y-m-d') . '.xlsx'
        );
    }

    public function exportPayments(Request $request)
    {
        return Excel::download(
            new PaymentsExport($request->status, $request->customer_id),
            'payments-' . date('Y-m-d') . '.xlsx'
        );
    }

    // ─── TEMPLATES ───────────────────────────────────────────────────────────

    public function downloadTemplate(string $type)
    {
        $templates = [
            'customers'         => ['customer_code','customer_name','company_name','mobile','email','address','status','notes'],
            'drivers'           => ['driver_name','mobile','address','license_number','license_expiry','emirates_id','status'],
            'fleet_vehicles'    => ['vehicle_number','plate_number','make','model','year','insurance_expiry','registration_expiry','status'],
            'export_jobs'       => ['job_number','booking_number','customer_name','container_number','seal_number','container_size','pickup_location','delivery_location','port','charges','status','notes'],
            'import_jobs'       => ['job_number','bl_number','customer_name','container_number','vessel_name','arrival_date','delivery_date','empty_return_date','charges','notes'],
            'recovery_jobs'     => ['recovery_number','customer_name','vehicle_make','vehicle_model','vehicle_year','plate_number','recovery_location','destination','charges','notes'],
        ];

        if (!isset($templates[$type])) {
            return redirect()->back()->with('error', 'Invalid template type.');
        }

        return Excel::download(
            new ImportTemplateExport($templates[$type]),
            "template-{$type}.xlsx"
        );
    }

    // ─── IMPORTS ─────────────────────────────────────────────────────────────

    public function importCustomers(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv']);
        Excel::import(new CustomersImport(), $request->file('file'));
        return redirect()->route('customers.index')->with('success', 'Customers imported successfully.');
    }

    public function importDrivers(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv']);
        Excel::import(new DriversImport(), $request->file('file'));
        return redirect()->route('drivers.index')->with('success', 'Drivers imported successfully.');
    }

    public function importFleetVehicles(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv']);
        Excel::import(new FleetVehiclesImport(), $request->file('file'));
        return redirect()->route('fleet-vehicles.index')->with('success', 'Fleet vehicles imported successfully.');
    }

    public function importExportJobs(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv']);
        Excel::import(new ExportJobsImport(), $request->file('file'));
        return redirect()->route('export-jobs.index')->with('success', 'Export jobs imported successfully.');
    }

    public function importImportJobs(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv']);
        Excel::import(new ImportJobsImport(), $request->file('file'));
        return redirect()->route('import-jobs.index')->with('success', 'Import jobs imported successfully.');
    }

    public function importRecoveryJobs(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv']);
        Excel::import(new RecoveryJobsImport(), $request->file('file'));
        return redirect()->route('recovery-jobs.index')->with('success', 'Recovery jobs imported successfully.');
    }
}
