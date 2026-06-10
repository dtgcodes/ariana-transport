<?php

namespace App\Http\Controllers;

use App\Helpers\USData;
use App\Models\AutoRecoveryJob;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\FleetVehicle;
use App\Models\Yard;
use Illuminate\Http\Request;

class AutoRecoveryJobController extends Controller
{
    public function index(Request $request)
    {
        $query = AutoRecoveryJob::with('customer', 'driver', 'recoveryTruck');
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('recovery_number', 'like', "%{$request->search}%")
                  ->orWhere('plate_number', 'like', "%{$request->search}%")
                  ->orWhere('vin', 'like', "%{$request->search}%")
                  ->orWhere('police_case_number', 'like', "%{$request->search}%");
            });
        }
        if ($request->status) $query->where('status', $request->status);
        $jobs      = $query->latest()->paginate(15)->withQueryString();
        $customers = Customer::where('status','active')->orderBy('customer_name')->get();
        return view('recovery-jobs.index', compact('jobs', 'customers'));
    }

    public function create()
    {
        $recoveryNumber = AutoRecoveryJob::generateRecoveryNumber();
        $customers      = Customer::where('status', 'active')->orderBy('customer_name')->get();
        $drivers        = Driver::where('status', 'active')->orderBy('driver_name')->get();
        $vehicles       = FleetVehicle::where('status', 'active')->orderBy('vehicle_number')->get();
        $states         = USData::states();
        $yards          = Yard::where('status', 'active')->orderBy('name')->get();
        return view('recovery-jobs.create', compact('recoveryNumber', 'customers', 'drivers', 'vehicles', 'states', 'yards'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'recovery_number'    => 'required|unique:auto_recovery_jobs',
            'customer_id'        => 'required|exists:customers,id',
            'vehicle_make'       => 'nullable|string',
            'vehicle_model'      => 'nullable|string',
            'vehicle_year'       => 'nullable|string',
            'vehicle_color'      => 'nullable|string',
            'plate_number'       => 'nullable|string',
            'vin'                => 'nullable|string|max:17',
            'vehicle_vin_extra'  => 'nullable|string',
            'tow_type'           => 'nullable|in:consent_tow,police_ordered,ppi,accident,repo',
            'police_case_number' => 'nullable|string',
            'incident_state'     => 'nullable|string|max:2',
            'recovery_location'  => 'nullable|string',
            'incident_city'      => 'nullable|string',
            'incident_county'    => 'nullable|string',
            'pickup_date'        => 'nullable|date',
            'destination'        => 'nullable|string',
            'dest_city'          => 'nullable|string',
            'dest_county'        => 'nullable|string',
            'dest_state'         => 'nullable|string|max:2',
            'yard_id'            => 'nullable|exists:yards,id',
            'lien_sale_date'     => 'nullable|date',
            'storage_rate'       => 'nullable|numeric|min:0',
            'storage_days'       => 'nullable|integer|min:0',
            'storage_charges'    => 'nullable|numeric|min:0',
            'driver_id'          => 'nullable|exists:drivers,id',
            'recovery_truck_id'  => 'nullable|exists:fleet_vehicles,id',
            'charges'            => 'nullable|numeric|min:0',
            'status'             => 'required|in:open,assigned,in_progress,completed',
            'notes'              => 'nullable|string',
        ]);
        // Auto-calc storage charges if rate and days provided
        if (!empty($validated['storage_rate']) && !empty($validated['storage_days'])) {
            $validated['storage_charges'] = $validated['storage_rate'] * $validated['storage_days'];
        }
        AutoRecoveryJob::create($validated);
        return redirect()->route('recovery-jobs.index')->with('success', 'Recovery job created.');
    }

    public function show(AutoRecoveryJob $recoveryJob)
    {
        $recoveryJob->load('customer', 'driver', 'recoveryTruck', 'documents', 'photos');
        return view('recovery-jobs.show', compact('recoveryJob'));
    }

    public function edit(AutoRecoveryJob $recoveryJob)
    {
        $customers = Customer::where('status', 'active')->orderBy('customer_name')->get();
        $drivers   = Driver::where('status', 'active')->orderBy('driver_name')->get();
        $vehicles  = FleetVehicle::where('status', 'active')->orderBy('vehicle_number')->get();
        $states    = USData::states();
        $yards     = Yard::where('status', 'active')->orderBy('name')->get();
        return view('recovery-jobs.edit', compact('recoveryJob', 'customers', 'drivers', 'vehicles', 'states', 'yards'));
    }

    public function update(Request $request, AutoRecoveryJob $recoveryJob)
    {
        $validated = $request->validate([
            'recovery_number'    => "required|unique:auto_recovery_jobs,recovery_number,{$recoveryJob->id}",
            'customer_id'        => 'required|exists:customers,id',
            'vehicle_make'       => 'nullable|string',
            'vehicle_model'      => 'nullable|string',
            'vehicle_year'       => 'nullable|string',
            'vehicle_color'      => 'nullable|string',
            'plate_number'       => 'nullable|string',
            'vin'                => 'nullable|string|max:17',
            'vehicle_vin_extra'  => 'nullable|string',
            'tow_type'           => 'nullable|in:consent_tow,police_ordered,ppi,accident,repo',
            'police_case_number' => 'nullable|string',
            'incident_state'     => 'nullable|string|max:2',
            'recovery_location'  => 'nullable|string',
            'incident_city'      => 'nullable|string',
            'incident_county'    => 'nullable|string',
            'pickup_date'        => 'nullable|date',
            'destination'        => 'nullable|string',
            'dest_city'          => 'nullable|string',
            'dest_county'        => 'nullable|string',
            'dest_state'         => 'nullable|string|max:2',
            'yard_id'            => 'nullable|exists:yards,id',
            'lien_sale_date'     => 'nullable|date',
            'storage_rate'       => 'nullable|numeric|min:0',
            'storage_days'       => 'nullable|integer|min:0',
            'storage_charges'    => 'nullable|numeric|min:0',
            'driver_id'          => 'nullable|exists:drivers,id',
            'recovery_truck_id'  => 'nullable|exists:fleet_vehicles,id',
            'charges'            => 'nullable|numeric|min:0',
            'status'             => 'required|in:open,assigned,in_progress,completed',
            'notes'              => 'nullable|string',
        ]);
        if (!empty($validated['storage_rate']) && !empty($validated['storage_days'])) {
            $validated['storage_charges'] = $validated['storage_rate'] * $validated['storage_days'];
        }
        $recoveryJob->update($validated);
        return redirect()->route('recovery-jobs.index')->with('success', 'Recovery job updated.');
    }

    public function destroy(AutoRecoveryJob $recoveryJob)
    {
        $recoveryJob->delete();
        return redirect()->route('recovery-jobs.index')->with('success', 'Recovery job deleted.');
    }
}
