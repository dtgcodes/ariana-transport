@extends('layouts.app')
@section('title','Edit Vehicle')
@section('page-title','Edit Fleet Vehicle')
@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header"><span class="card-title">Edit: {{ $fleetVehicle->vehicle_number }}</span><a href="{{ route('fleet-vehicles.show',$fleetVehicle) }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a></div>
    <div class="card-body">
        <form method="POST" action="{{ route('fleet-vehicles.update',$fleetVehicle) }}">
            @csrf @method('PUT')
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:0 0 12px;">Vehicle Identity</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Vehicle Number *</label><input type="text" name="vehicle_number" class="form-control" value="{{ old('vehicle_number',$fleetVehicle->vehicle_number) }}" required></div>
                <div class="form-group"><label class="form-label">Plate Number *</label><input type="text" name="plate_number" class="form-control" value="{{ old('plate_number',$fleetVehicle->plate_number) }}" required></div>
                <div class="form-group"><label class="form-label">VIN</label><input type="text" name="vin" class="form-control" maxlength="17" value="{{ old('vin',$fleetVehicle->vin) }}"></div>
                <div class="form-group"><label class="form-label">USDOT Number</label><input type="text" name="usdot_number" class="form-control" value="{{ old('usdot_number',$fleetVehicle->usdot_number) }}"></div>
                <div class="form-group"><label class="form-label">Vehicle Type</label><select name="vehicle_type" class="form-control form-select"><option value="">Select Type</option>@foreach($vehicleTypes as $t)<option value="{{ $t }}" {{ old('vehicle_type',$fleetVehicle->vehicle_type)==$t?'selected':'' }}>{{ $t }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">State Registered</label><select name="state_registered" class="form-control form-select"><option value="">Select State</option>@foreach($states as $abbr => $name)<option value="{{ $abbr }}" {{ old('state_registered',$fleetVehicle->state_registered)==$abbr?'selected':'' }}>{{ $abbr }} – {{ $name }}</option>@endforeach</select></div>
            </div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">Make / Model</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Make</label><input type="text" name="make" class="form-control" value="{{ old('make',$fleetVehicle->make) }}"></div>
                <div class="form-group"><label class="form-label">Model</label><input type="text" name="model" class="form-control" value="{{ old('model',$fleetVehicle->model) }}"></div>
                <div class="form-group"><label class="form-label">Year</label><input type="number" name="year" class="form-control" value="{{ old('year',$fleetVehicle->year) }}" min="1990" max="{{ date('Y')+1 }}"></div>
                <div class="form-group"><label class="form-label">Gross Vehicle Weight (lbs)</label><input type="number" name="gross_vehicle_weight" class="form-control" value="{{ old('gross_vehicle_weight',$fleetVehicle->gross_vehicle_weight) }}"></div>
                <div class="form-group"><label class="form-label">Status *</label><select name="status" class="form-control form-select" required><option value="active" {{ old('status',$fleetVehicle->status)=='active'?'selected':'' }}>Active</option><option value="inactive" {{ old('status',$fleetVehicle->status)=='inactive'?'selected':'' }}>Inactive</option><option value="maintenance" {{ old('status',$fleetVehicle->status)=='maintenance'?'selected':'' }}>Maintenance</option></select></div>
            </div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">Compliance Expiry Dates</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Insurance Expiry</label><input type="date" name="insurance_expiry" class="form-control" value="{{ old('insurance_expiry',$fleetVehicle->insurance_expiry?->format('Y-m-d')) }}"></div>
                <div class="form-group"><label class="form-label">Registration Expiry</label><input type="date" name="registration_expiry" class="form-control" value="{{ old('registration_expiry',$fleetVehicle->registration_expiry?->format('Y-m-d')) }}"></div>
                <div class="form-group"><label class="form-label">DOT Annual Inspection Expiry</label><input type="date" name="dot_inspection_expiry" class="form-control" value="{{ old('dot_inspection_expiry',$fleetVehicle->dot_inspection_expiry?->format('Y-m-d')) }}"></div>
                <div class="form-group"><label class="form-label">IFTA Sticker Expiry</label><input type="date" name="ifta_sticker_expiry" class="form-control" value="{{ old('ifta_sticker_expiry',$fleetVehicle->ifta_sticker_expiry?->format('Y-m-d')) }}"></div>
            </div>
            <div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button><a href="{{ route('fleet-vehicles.show',$fleetVehicle) }}" class="btn btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
