<?php

namespace App\Http\Controllers;

use App\Models\FleetVehicle;
use App\Models\MaintenanceRecord;
use Illuminate\Http\Request;

class MaintenanceRecordController extends Controller
{
    public function index(FleetVehicle $fleetVehicle)
    {
        $records = $fleetVehicle->maintenanceRecords()->latest()->paginate(15);
        return view('fleet-vehicles.maintenance.index', compact('fleetVehicle', 'records'));
    }

    public function create(FleetVehicle $fleetVehicle)
    {
        return view('fleet-vehicles.maintenance.create', compact('fleetVehicle'));
    }

    public function store(Request $request, FleetVehicle $fleetVehicle)
    {
        $validated = $request->validate([
            'maintenance_type' => 'required|string',
            'maintenance_date' => 'required|date',
            'odometer'         => 'nullable|string',
            'cost'             => 'nullable|numeric|min:0',
            'vendor'           => 'nullable|string',
            'description'      => 'nullable|string',
            'next_service_date'=> 'nullable|date',
        ]);
        $fleetVehicle->maintenanceRecords()->create($validated);
        return redirect()->route('fleet-vehicles.show', $fleetVehicle)->with('success', 'Maintenance record added.');
    }

    public function edit(MaintenanceRecord $maintenance)
    {
        return view('fleet-vehicles.maintenance.edit', compact('maintenance'));
    }

    public function update(Request $request, MaintenanceRecord $maintenance)
    {
        $validated = $request->validate([
            'maintenance_type' => 'required|string',
            'maintenance_date' => 'required|date',
            'odometer'         => 'nullable|string',
            'cost'             => 'nullable|numeric|min:0',
            'vendor'           => 'nullable|string',
            'description'      => 'nullable|string',
            'next_service_date'=> 'nullable|date',
        ]);
        $maintenance->update($validated);
        return redirect()->route('fleet-vehicles.show', $maintenance->vehicle_id)->with('success', 'Maintenance record updated.');
    }

    public function destroy(MaintenanceRecord $maintenance)
    {
        $vehicleId = $maintenance->vehicle_id;
        $maintenance->delete();
        return redirect()->route('fleet-vehicles.show', $vehicleId)->with('success', 'Maintenance record deleted.');
    }
}
