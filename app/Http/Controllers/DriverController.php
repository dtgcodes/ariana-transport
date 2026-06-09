<?php

namespace App\Http\Controllers;

use App\Helpers\USData;
use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index(Request $request)
    {
        $query = Driver::query();
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('driver_name', 'like', "%{$request->search}%")
                  ->orWhere('mobile', 'like', "%{$request->search}%")
                  ->orWhere('license_number', 'like', "%{$request->search}%");
            });
        }
        if ($request->status) $query->where('status', $request->status);
        $drivers = $query->latest()->paginate(15)->withQueryString();
        return view('drivers.index', compact('drivers'));
    }

    public function create()
    {
        $states = USData::states();
        return view('drivers.create', compact('states'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'driver_name'        => 'required|string|max:255',
            'mobile'             => 'nullable|string|max:20',
            'address'            => 'nullable|string',
            'state'              => 'nullable|string|max:2',
            'license_number'     => 'nullable|string|max:100',
            'license_expiry'     => 'nullable|date',
            'cdl_class'          => 'nullable|in:A,B,C',
            'medical_cert_expiry'=> 'nullable|date',
            'twic_card_number'   => 'nullable|string',
            'twic_expiry'        => 'nullable|date',
            'dot_id'             => 'nullable|string',
            'status'             => 'required|in:active,inactive',
        ]);
        Driver::create($validated);
        return redirect()->route('drivers.index')->with('success', 'Driver created successfully.');
    }

    public function show(Driver $driver)
    {
        $driver->load(['exportJobs', 'importJobs', 'vehicleTransportJobs', 'recoveryJobs', 'documents']);
        return view('drivers.show', compact('driver'));
    }

    public function edit(Driver $driver)
    {
        $states = USData::states();
        return view('drivers.edit', compact('driver', 'states'));
    }

    public function update(Request $request, Driver $driver)
    {
        $validated = $request->validate([
            'driver_name'        => 'required|string|max:255',
            'mobile'             => 'nullable|string|max:20',
            'address'            => 'nullable|string',
            'state'              => 'nullable|string|max:2',
            'license_number'     => 'nullable|string|max:100',
            'license_expiry'     => 'nullable|date',
            'cdl_class'          => 'nullable|in:A,B,C',
            'medical_cert_expiry'=> 'nullable|date',
            'twic_card_number'   => 'nullable|string',
            'twic_expiry'        => 'nullable|date',
            'dot_id'             => 'nullable|string',
            'status'             => 'required|in:active,inactive',
        ]);
        $driver->update($validated);
        return redirect()->route('drivers.index')->with('success', 'Driver updated.');
    }

    public function destroy(Driver $driver)
    {
        $driver->delete();
        return redirect()->route('drivers.index')->with('success', 'Driver deleted.');
    }
}
