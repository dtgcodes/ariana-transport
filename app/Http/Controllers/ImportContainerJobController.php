<?php

namespace App\Http\Controllers;

use App\Helpers\USData;
use App\Models\SettingOption;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\FleetVehicle;
use App\Models\ImportContainerJob;
use Illuminate\Http\Request;

class ImportContainerJobController extends Controller
{
    public function index(Request $request)
    {
        $query = ImportContainerJob::with('customer', 'driver', 'vehicle');
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('job_number', 'like', "%{$request->search}%")
                  ->orWhere('container_number', 'like', "%{$request->search}%")
                  ->orWhere('bl_number', 'like', "%{$request->search}%")
                  ->orWhere('cbp_entry_number', 'like', "%{$request->search}%");
            });
        }
        if ($request->status) $query->where('status', $request->status);
        $jobs      = $query->latest()->paginate(15)->withQueryString();
        $customers = Customer::where('status', 'active')->orderBy('customer_name')->get();
        return view('import-jobs.index', compact('jobs', 'customers'));
    }

    public function create()
    {
        $jobNumber      = ImportContainerJob::generateJobNumber();
        $customers      = Customer::where('status', 'active')->orderBy('customer_name')->get();
        $drivers        = Driver::where('status', 'active')->orderBy('driver_name')->get();
        $vehicles       = FleetVehicle::where('status', 'active')->orderBy('vehicle_number')->get();
        $ports          = SettingOption::valuesFor('ports');
        $steamshipLines = SettingOption::valuesFor('steamship_lines');
        $hazmatClasses  = SettingOption::valuesFor('hazmat_classes');
        return view('import-jobs.create', compact('jobNumber', 'customers', 'drivers', 'vehicles', 'ports', 'steamshipLines', 'hazmatClasses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_number'          => 'required|unique:import_container_jobs',
            'bl_number'           => 'nullable|string',
            'customer_id'         => 'required|exists:customers,id',
            'container_number'    => 'nullable|string',
            'vessel_name'         => 'nullable|string',
            'port_of_entry'       => 'nullable|string',
            'terminal_name'       => 'nullable|string',
            'steamship_line'      => 'nullable|string',
            'voyage_number'       => 'nullable|string',
            'chassis_number'      => 'nullable|string',
            'cbp_entry_number'    => 'nullable|string',
            'isf_number'          => 'nullable|string',
            'shipper_name'        => 'nullable|string',
            'consignee_name'      => 'nullable|string',
            'commodity'           => 'nullable|string',
            'weight_lbs'          => 'nullable|numeric',
            'hazmat'              => 'boolean',
            'hazmat_class'        => 'nullable|string',
            'arrival_date'        => 'nullable|date',
            'delivery_date'       => 'nullable|date',
            'empty_return_date'   => 'nullable|date',
            'last_free_day'       => 'nullable|date',
            'per_diem_start_date' => 'nullable|date',
            'detention_days'      => 'nullable|integer|min:0',
            'detention_charges'   => 'nullable|numeric|min:0',
            'demurrage_days'      => 'nullable|integer|min:0',
            'demurrage_charges'   => 'nullable|numeric|min:0',
            'driver_id'           => 'nullable|exists:drivers,id',
            'vehicle_id'          => 'nullable|exists:fleet_vehicles,id',
            'charges'             => 'nullable|numeric|min:0',
            'status'              => 'required|in:pending,assigned,in_transit,delivered,closed',
            'notes'               => 'nullable|string',
        ]);
        $validated['hazmat'] = $request->boolean('hazmat');
        ImportContainerJob::create($validated);
        return redirect()->route('import-jobs.index')->with('success', 'Import job created successfully.');
    }

    public function show(ImportContainerJob $importJob)
    {
        $importJob->load('customer', 'driver', 'vehicle', 'documents', 'photos');
        return view('import-jobs.show', compact('importJob'));
    }

    public function edit(ImportContainerJob $importJob)
    {
        $customers      = Customer::where('status', 'active')->orderBy('customer_name')->get();
        $drivers        = Driver::where('status', 'active')->orderBy('driver_name')->get();
        $vehicles       = FleetVehicle::where('status', 'active')->orderBy('vehicle_number')->get();
        $ports          = SettingOption::valuesFor('ports');
        $steamshipLines = SettingOption::valuesFor('steamship_lines');
        $hazmatClasses  = SettingOption::valuesFor('hazmat_classes');
        return view('import-jobs.edit', compact('importJob', 'customers', 'drivers', 'vehicles', 'ports', 'steamshipLines', 'hazmatClasses'));
    }

    public function update(Request $request, ImportContainerJob $importJob)
    {
        $validated = $request->validate([
            'job_number'          => "required|unique:import_container_jobs,job_number,{$importJob->id}",
            'bl_number'           => 'nullable|string',
            'customer_id'         => 'required|exists:customers,id',
            'container_number'    => 'nullable|string',
            'vessel_name'         => 'nullable|string',
            'port_of_entry'       => 'nullable|string',
            'terminal_name'       => 'nullable|string',
            'steamship_line'      => 'nullable|string',
            'voyage_number'       => 'nullable|string',
            'chassis_number'      => 'nullable|string',
            'cbp_entry_number'    => 'nullable|string',
            'isf_number'          => 'nullable|string',
            'shipper_name'        => 'nullable|string',
            'consignee_name'      => 'nullable|string',
            'commodity'           => 'nullable|string',
            'weight_lbs'          => 'nullable|numeric',
            'hazmat'              => 'boolean',
            'hazmat_class'        => 'nullable|string',
            'arrival_date'        => 'nullable|date',
            'delivery_date'       => 'nullable|date',
            'empty_return_date'   => 'nullable|date',
            'last_free_day'       => 'nullable|date',
            'per_diem_start_date' => 'nullable|date',
            'detention_days'      => 'nullable|integer|min:0',
            'detention_charges'   => 'nullable|numeric|min:0',
            'demurrage_days'      => 'nullable|integer|min:0',
            'demurrage_charges'   => 'nullable|numeric|min:0',
            'driver_id'           => 'nullable|exists:drivers,id',
            'vehicle_id'          => 'nullable|exists:fleet_vehicles,id',
            'charges'             => 'nullable|numeric|min:0',
            'status'              => 'required|in:pending,assigned,in_transit,delivered,closed',
            'notes'               => 'nullable|string',
        ]);
        $validated['hazmat'] = $request->boolean('hazmat');
        $importJob->update($validated);
        return redirect()->route('import-jobs.index')->with('success', 'Import job updated.');
    }

    public function destroy(ImportContainerJob $importJob)
    {
        $importJob->delete();
        return redirect()->route('import-jobs.index')->with('success', 'Import job deleted.');
    }
}
