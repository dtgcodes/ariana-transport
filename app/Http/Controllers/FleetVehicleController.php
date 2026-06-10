<?php

namespace App\Http\Controllers;

use App\Helpers\USData;
use App\Models\SettingOption;
use App\Models\FleetVehicle;
use Illuminate\Http\Request;

class FleetVehicleController extends Controller
{
    public function index(Request $request)
    {
        $query = FleetVehicle::withCount('maintenanceRecords');
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('vehicle_number', 'like', "%{$request->search}%")
                  ->orWhere('plate_number', 'like', "%{$request->search}%")
                  ->orWhere('make', 'like', "%{$request->search}%")
                  ->orWhere('usdot_number', 'like', "%{$request->search}%")
                  ->orWhere('vin', 'like', "%{$request->search}%");
            });
        }
        if ($request->status) $query->where('status', $request->status);
        $vehicles = $query->latest()->paginate(15)->withQueryString();
        return view('fleet-vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $states       = USData::states();
        $vehicleTypes = SettingOption::valuesFor('vehicle_types');
        return view('fleet-vehicles.create', compact('states', 'vehicleTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_number'        => 'required|unique:fleet_vehicles',
            'plate_number'          => 'required|unique:fleet_vehicles',
            'vin'                   => 'nullable|string|max:17',
            'usdot_number'          => 'nullable|string',
            'vehicle_type'          => 'nullable|string',
            'state_registered'      => 'nullable|string|max:2',
            'make'                  => 'nullable|string',
            'model'                 => 'nullable|string',
            'year'                  => 'nullable|integer|min:1990|max:' . (date('Y') + 1),
            'gross_vehicle_weight'  => 'nullable|numeric',
            'insurance_expiry'      => 'nullable|date',
            'registration_expiry'   => 'nullable|date',
            'dot_inspection_expiry' => 'nullable|date',
            'ifta_sticker_expiry'   => 'nullable|date',
            'status'                => 'required|in:active,inactive,maintenance',
        ]);
        FleetVehicle::create($validated);
        return redirect()->route('fleet-vehicles.index')->with('success', 'Vehicle added successfully.');
    }

    public function show(FleetVehicle $fleetVehicle)
    {
        $fleetVehicle->load(['maintenanceRecords' => fn($q) => $q->latest(), 'documents', 'photos']);
        return view('fleet-vehicles.show', compact('fleetVehicle'));
    }

    public function edit(FleetVehicle $fleetVehicle)
    {
        $states       = USData::states();
        $vehicleTypes = SettingOption::valuesFor('vehicle_types');
        return view('fleet-vehicles.edit', compact('fleetVehicle', 'states', 'vehicleTypes'));
    }

    public function update(Request $request, FleetVehicle $fleetVehicle)
    {
        $validated = $request->validate([
            'vehicle_number'        => "required|unique:fleet_vehicles,vehicle_number,{$fleetVehicle->id}",
            'plate_number'          => "required|unique:fleet_vehicles,plate_number,{$fleetVehicle->id}",
            'vin'                   => 'nullable|string|max:17',
            'usdot_number'          => 'nullable|string',
            'vehicle_type'          => 'nullable|string',
            'state_registered'      => 'nullable|string|max:2',
            'make'                  => 'nullable|string',
            'model'                 => 'nullable|string',
            'year'                  => 'nullable|integer|min:1990|max:' . (date('Y') + 1),
            'gross_vehicle_weight'  => 'nullable|numeric',
            'insurance_expiry'      => 'nullable|date',
            'registration_expiry'   => 'nullable|date',
            'dot_inspection_expiry' => 'nullable|date',
            'ifta_sticker_expiry'   => 'nullable|date',
            'status'                => 'required|in:active,inactive,maintenance',
        ]);
        $fleetVehicle->update($validated);
        return redirect()->route('fleet-vehicles.index')->with('success', 'Vehicle updated.');
    }

    public function destroy(FleetVehicle $fleetVehicle)
    {
        $fleetVehicle->delete();
        return redirect()->route('fleet-vehicles.index')->with('success', 'Vehicle deleted.');
    }
}
