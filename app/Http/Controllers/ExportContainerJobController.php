<?php

namespace App\Http\Controllers;

use App\Helpers\USData;
use App\Models\SettingOption;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\ExportContainerJob;
use App\Models\FleetVehicle;
use Illuminate\Http\Request;

class ExportContainerJobController extends Controller
{
    public function index(Request $request)
    {
        $query = ExportContainerJob::with('customer', 'driver', 'vehicle');
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('job_number', 'like', "%{$request->search}%")
                  ->orWhere('container_number', 'like', "%{$request->search}%")
                  ->orWhere('booking_number', 'like', "%{$request->search}%")
                  ->orWhere('aes_itn', 'like', "%{$request->search}%");
            });
        }
        if ($request->status) $query->where('status', $request->status);
        if ($request->customer_id) $query->where('customer_id', $request->customer_id);
        $jobs      = $query->latest()->paginate(15)->withQueryString();
        $customers = Customer::where('status', 'active')->orderBy('customer_name')->get();
        return view('export-jobs.index', compact('jobs', 'customers'));
    }

    public function create()
    {
        $jobNumber      = ExportContainerJob::generateJobNumber();
        $customers      = Customer::where('status', 'active')->orderBy('customer_name')->get();
        $drivers        = Driver::where('status', 'active')->orderBy('driver_name')->get();
        $vehicles       = FleetVehicle::where('status', 'active')->orderBy('vehicle_number')->get();
        $ports          = SettingOption::valuesFor('ports');
        $steamshipLines = SettingOption::valuesFor('steamship_lines');
        $hazmatClasses  = SettingOption::valuesFor('hazmat_classes');
        $containerSizes = SettingOption::valuesFor('container_sizes');
        return view('export-jobs.create', compact('jobNumber', 'customers', 'drivers', 'vehicles', 'ports', 'steamshipLines', 'hazmatClasses', 'containerSizes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_number'        => 'required|unique:export_container_jobs',
            'booking_number'    => 'nullable|string',
            'customer_id'       => 'required|exists:customers,id',
            'container_number'  => 'nullable|string',
            'seal_number'       => 'nullable|string',
            'container_size'    => 'nullable|string',
            'pickup_location'   => 'nullable|string',
            'delivery_location' => 'nullable|string',
            'port_of_loading'   => 'nullable|string',
            'port_of_discharge' => 'nullable|string',
            'shipper_name'      => 'nullable|string',
            'consignee_name'    => 'nullable|string',
            'commodity'         => 'nullable|string',
            'weight_lbs'        => 'nullable|numeric',
            'steamship_line'    => 'nullable|string',
            'voyage_number'     => 'nullable|string',
            'chassis_number'    => 'nullable|string',
            'cut_off_date'      => 'nullable|date',
            'last_free_day'     => 'nullable|date',
            'hazmat'            => 'boolean',
            'hazmat_class'      => 'nullable|string',
            'aes_itn'           => 'nullable|string',
            'driver_id'         => 'nullable|exists:drivers,id',
            'vehicle_id'        => 'nullable|exists:fleet_vehicles,id',
            'charges'           => 'nullable|numeric|min:0',
            'status'            => 'required|in:pending,assigned,in_transit,delivered,closed',
            'notes'             => 'nullable|string',
        ]);
        $validated['hazmat'] = $request->boolean('hazmat');
        ExportContainerJob::create($validated);
        return redirect()->route('export-jobs.index')->with('success', 'Export job created successfully.');
    }

    public function show(ExportContainerJob $exportJob)
    {
        $exportJob->load('customer', 'driver', 'vehicle', 'documents', 'photos');
        return view('export-jobs.show', compact('exportJob'));
    }

    public function edit(ExportContainerJob $exportJob)
    {
        $customers      = Customer::where('status', 'active')->orderBy('customer_name')->get();
        $drivers        = Driver::where('status', 'active')->orderBy('driver_name')->get();
        $vehicles       = FleetVehicle::where('status', 'active')->orderBy('vehicle_number')->get();
        $ports          = SettingOption::valuesFor('ports');
        $steamshipLines = SettingOption::valuesFor('steamship_lines');
        $hazmatClasses  = SettingOption::valuesFor('hazmat_classes');
        $containerSizes = SettingOption::valuesFor('container_sizes');
        return view('export-jobs.edit', compact('exportJob', 'customers', 'drivers', 'vehicles', 'ports', 'steamshipLines', 'hazmatClasses', 'containerSizes'));
    }

    public function update(Request $request, ExportContainerJob $exportJob)
    {
        $validated = $request->validate([
            'job_number'        => "required|unique:export_container_jobs,job_number,{$exportJob->id}",
            'booking_number'    => 'nullable|string',
            'customer_id'       => 'required|exists:customers,id',
            'container_number'  => 'nullable|string',
            'seal_number'       => 'nullable|string',
            'container_size'    => 'nullable|string',
            'pickup_location'   => 'nullable|string',
            'delivery_location' => 'nullable|string',
            'port_of_loading'   => 'nullable|string',
            'port_of_discharge' => 'nullable|string',
            'shipper_name'      => 'nullable|string',
            'consignee_name'    => 'nullable|string',
            'commodity'         => 'nullable|string',
            'weight_lbs'        => 'nullable|numeric',
            'steamship_line'    => 'nullable|string',
            'voyage_number'     => 'nullable|string',
            'chassis_number'    => 'nullable|string',
            'cut_off_date'      => 'nullable|date',
            'last_free_day'     => 'nullable|date',
            'hazmat'            => 'boolean',
            'hazmat_class'      => 'nullable|string',
            'aes_itn'           => 'nullable|string',
            'driver_id'         => 'nullable|exists:drivers,id',
            'vehicle_id'        => 'nullable|exists:fleet_vehicles,id',
            'charges'           => 'nullable|numeric|min:0',
            'status'            => 'required|in:pending,assigned,in_transit,delivered,closed',
            'notes'             => 'nullable|string',
        ]);
        $validated['hazmat'] = $request->boolean('hazmat');
        $exportJob->update($validated);
        return redirect()->route('export-jobs.index')->with('success', 'Export job updated.');
    }

    public function destroy(ExportContainerJob $exportJob)
    {
        $exportJob->delete();
        return redirect()->route('export-jobs.index')->with('success', 'Export job deleted.');
    }
}
