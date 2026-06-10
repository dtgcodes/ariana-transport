<?php

namespace App\Http\Controllers;

use App\Helpers\USData;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\FleetVehicle;
use App\Models\VehicleTransportJob;
use Illuminate\Http\Request;

class VehicleTransportJobController extends Controller
{
    public function index(Request $request)
    {
        $query = VehicleTransportJob::with('customer', 'driver', 'fleetVehicle');
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('job_number', 'like', "%{$request->search}%")
                  ->orWhere('vin', 'like', "%{$request->search}%")
                  ->orWhere('registration_number', 'like', "%{$request->search}%");
            });
        }
        if ($request->status) $query->where('status', $request->status);
        $jobs = $query->latest()->paginate(15)->withQueryString();
        $customers = Customer::where('status','active')->orderBy('customer_name')->get();
        return view('vehicle-transport-jobs.index', compact('jobs', 'customers'));
    }

    public function create()
    {
        $jobNumber = VehicleTransportJob::generateJobNumber();
        $customers = Customer::where('status', 'active')->orderBy('customer_name')->get();
        $drivers = Driver::where('status', 'active')->orderBy('driver_name')->get();
        $vehicles = FleetVehicle::where('status', 'active')->orderBy('vehicle_number')->get();
        $states = USData::states();
        return view('vehicle-transport-jobs.create', compact('jobNumber', 'customers', 'drivers', 'vehicles', 'states'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_number'          => 'required|unique:vehicle_transport_jobs',
            'customer_id'         => 'required|exists:customers,id',
            'vehicle_make'        => 'nullable|string',
            'vehicle_model'       => 'nullable|string',
            'vehicle_year'        => 'nullable|string',
            'vehicle_color'       => 'nullable|string',
            'vin'                 => 'nullable|string|max:17',
            'vehicle_vin_extra'   => 'nullable|string',
            'registration_number' => 'nullable|string',
            'pickup_location'     => 'nullable|string',
            'pickup_city'         => 'nullable|string',
            'pickup_county'       => 'nullable|string',
            'pickup_state'        => 'nullable|string|max:2',
            'delivery_location'   => 'nullable|string',
            'delivery_city'       => 'nullable|string',
            'delivery_county'     => 'nullable|string',
            'delivery_state'      => 'nullable|string|max:2',
            'driver_id'           => 'nullable|exists:drivers,id',
            'fleet_vehicle_id'    => 'nullable|exists:fleet_vehicles,id',
            'charges'             => 'nullable|numeric|min:0',
            'damage_notes_before' => 'nullable|string',
            'damage_notes_after'  => 'nullable|string',
            'status'              => 'required|in:scheduled,picked_up,in_transit,delivered',
            'notes'               => 'nullable|string',
        ]);
        VehicleTransportJob::create($validated);
        return redirect()->route('vehicle-transport-jobs.index')->with('success', 'Vehicle transport job created.');
    }

    public function show(VehicleTransportJob $vehicleTransportJob)
    {
        $vehicleTransportJob->load('customer', 'driver', 'fleetVehicle', 'documents', 'photos');
        return view('vehicle-transport-jobs.show', compact('vehicleTransportJob'));
    }

    public function edit(VehicleTransportJob $vehicleTransportJob)
    {
        $customers = Customer::where('status', 'active')->orderBy('customer_name')->get();
        $drivers = Driver::where('status', 'active')->orderBy('driver_name')->get();
        $vehicles = FleetVehicle::where('status', 'active')->orderBy('vehicle_number')->get();
        $states = USData::states();
        return view('vehicle-transport-jobs.edit', compact('vehicleTransportJob', 'customers', 'drivers', 'vehicles', 'states'));
    }

    public function update(Request $request, VehicleTransportJob $vehicleTransportJob)
    {
        $validated = $request->validate([
            'job_number'          => "required|unique:vehicle_transport_jobs,job_number,{$vehicleTransportJob->id}",
            'customer_id'         => 'required|exists:customers,id',
            'vehicle_make'        => 'nullable|string',
            'vehicle_model'       => 'nullable|string',
            'vehicle_year'        => 'nullable|string',
            'vehicle_color'       => 'nullable|string',
            'vin'                 => 'nullable|string|max:17',
            'vehicle_vin_extra'   => 'nullable|string',
            'registration_number' => 'nullable|string',
            'pickup_location'     => 'nullable|string',
            'pickup_city'         => 'nullable|string',
            'pickup_county'       => 'nullable|string',
            'pickup_state'        => 'nullable|string|max:2',
            'delivery_location'   => 'nullable|string',
            'delivery_city'       => 'nullable|string',
            'delivery_county'     => 'nullable|string',
            'delivery_state'      => 'nullable|string|max:2',
            'driver_id'           => 'nullable|exists:drivers,id',
            'fleet_vehicle_id'    => 'nullable|exists:fleet_vehicles,id',
            'charges'             => 'nullable|numeric|min:0',
            'damage_notes_before' => 'nullable|string',
            'damage_notes_after'  => 'nullable|string',
            'status'              => 'required|in:scheduled,picked_up,in_transit,delivered',
            'notes'               => 'nullable|string',
        ]);
        $vehicleTransportJob->update($validated);
        return redirect()->route('vehicle-transport-jobs.index')->with('success', 'Job updated.');
    }

    public function destroy(VehicleTransportJob $vehicleTransportJob)
    {
        $vehicleTransportJob->delete();
        return redirect()->route('vehicle-transport-jobs.index')->with('success', 'Job deleted.');
    }
}
