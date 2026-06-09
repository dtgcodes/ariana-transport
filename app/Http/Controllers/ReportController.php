<?php

namespace App\Http\Controllers;

use App\Models\AutoRecoveryJob;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\ExportContainerJob;
use App\Models\FleetVehicle;
use App\Models\ImportContainerJob;
use App\Models\Payment;
use App\Models\VehicleTransportJob;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function exportJobs(Request $request)
    {
        $query = ExportContainerJob::with('customer', 'driver', 'vehicle');
        $this->applyDateFilter($query, $request);
        if ($request->status) $query->where('status', $request->status);
        $jobs = $query->latest()->get();
        return view('reports.export-jobs', compact('jobs'));
    }

    public function importJobs(Request $request)
    {
        $query = ImportContainerJob::with('customer', 'driver', 'vehicle');
        $this->applyDateFilter($query, $request);
        if ($request->status) $query->where('status', $request->status);
        $jobs = $query->latest()->get();
        return view('reports.import-jobs', compact('jobs'));
    }

    public function vehicleTransport(Request $request)
    {
        $query = VehicleTransportJob::with('customer', 'driver', 'fleetVehicle');
        $this->applyDateFilter($query, $request);
        $jobs = $query->latest()->get();
        return view('reports.vehicle-transport', compact('jobs'));
    }

    public function recoveryJobs(Request $request)
    {
        $query = AutoRecoveryJob::with('customer', 'driver', 'recoveryTruck');
        $this->applyDateFilter($query, $request);
        $jobs = $query->latest()->get();
        return view('reports.recovery-jobs', compact('jobs'));
    }

    public function revenue(Request $request)
    {
        $query = Payment::with('customer', 'invoice');
        $this->applyDateFilter($query, $request, 'payment_date');
        $payments = $query->latest()->get();
        $totalRevenue = $payments->sum('received_amount');
        $totalOutstanding = $payments->sum('remaining_balance');
        return view('reports.revenue', compact('payments', 'totalRevenue', 'totalOutstanding'));
    }

    public function outstanding(Request $request)
    {
        $payments = Payment::with('customer', 'invoice')
            ->whereIn('status', ['unpaid', 'partially_paid', 'overdue'])
            ->latest()->get();
        $total = $payments->sum('remaining_balance');
        return view('reports.outstanding', compact('payments', 'total'));
    }

    public function customerStatement(Request $request)
    {
        $customers = Customer::where('status', 'active')->orderBy('customer_name')->get();
        $customer = null;
        $invoices = collect();
        if ($request->customer_id) {
            $customer = Customer::with(['invoices.payment'])->find($request->customer_id);
            $invoices = $customer?->invoices ?? collect();
        }
        return view('reports.customer-statement', compact('customers', 'customer', 'invoices'));
    }

    public function drivers(Request $request)
    {
        $drivers = Driver::withCount(['exportJobs', 'importJobs', 'vehicleTransportJobs', 'recoveryJobs'])->get();
        return view('reports.drivers', compact('drivers'));
    }

    public function vehicles(Request $request)
    {
        $vehicles = FleetVehicle::with('maintenanceRecords')->withCount('maintenanceRecords')->get();
        return view('reports.vehicles', compact('vehicles'));
    }

    public function export(Request $request, string $type)
    {
        // Simple PDF export for now
        return redirect()->back()->with('info', 'Export coming soon.');
    }

    private function applyDateFilter($query, Request $request, string $field = 'created_at')
    {
        if ($request->date_from) $query->whereDate($field, '>=', $request->date_from);
        if ($request->date_to) $query->whereDate($field, '<=', $request->date_to);
    }
}
