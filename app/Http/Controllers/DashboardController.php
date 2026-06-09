<?php

namespace App\Http\Controllers;

use App\Models\AutoRecoveryJob;
use App\Models\Customer;
use App\Models\ExportContainerJob;
use App\Models\FleetVehicle;
use App\Models\ImportContainerJob;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\VehicleTransportJob;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'export_jobs' => ExportContainerJob::count(),
            'import_jobs' => ImportContainerJob::count(),
            'vehicle_transport_jobs' => VehicleTransportJob::count(),
            'recovery_jobs' => AutoRecoveryJob::count(),
            'pending_jobs' => ExportContainerJob::where('status', 'pending')->count()
                + ImportContainerJob::where('status', 'pending')->count()
                + VehicleTransportJob::where('status', 'scheduled')->count()
                + AutoRecoveryJob::where('status', 'open')->count(),
            'completed_jobs' => ExportContainerJob::where('status', 'closed')->count()
                + ImportContainerJob::where('status', 'closed')->count()
                + VehicleTransportJob::where('status', 'delivered')->count()
                + AutoRecoveryJob::where('status', 'completed')->count(),
            'revenue_this_month' => Payment::whereMonth('payment_date', Carbon::now()->month)
                ->whereYear('payment_date', Carbon::now()->year)
                ->sum('received_amount'),
            'outstanding_payments' => Payment::whereIn('status', ['unpaid', 'partially_paid', 'overdue'])->sum('remaining_balance'),
            'total_customers' => Customer::where('status', 'active')->count(),
            'total_vehicles' => FleetVehicle::where('status', 'active')->count(),
        ];

        $recentExportJobs = ExportContainerJob::with('customer')->latest()->take(5)->get();
        $recentImportJobs = ImportContainerJob::with('customer')->latest()->take(5)->get();
        $recentRecoveryJobs = AutoRecoveryJob::with('customer')->latest()->take(5)->get();

        $monthlyRevenue = Payment::selectRaw('MONTH(payment_date) as month, SUM(received_amount) as total')
            ->whereYear('payment_date', Carbon::now()->year)
            ->whereNotNull('payment_date')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $expiringVehicles = FleetVehicle::where(function ($q) {
            $q->where('insurance_expiry', '<=', Carbon::now()->addDays(30))
              ->orWhere('registration_expiry', '<=', Carbon::now()->addDays(30));
        })->where('status', 'active')->get();

        return view('dashboard', compact('stats', 'recentExportJobs', 'recentImportJobs', 'recentRecoveryJobs', 'monthlyRevenue', 'expiringVehicles'));
    }
}
