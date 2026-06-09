@extends('layouts.app')
@section('title','Add Vehicle')
@section('page-title','Add Fleet Vehicle')
@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header"><span class="card-title">New Vehicle</span><a href="{{ route('fleet-vehicles.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a></div>
    <div class="card-body">
        <form method="POST" action="{{ route('fleet-vehicles.store') }}">
            @csrf
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:0 0 12px;">Vehicle Identity</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Vehicle Number *</label><input type="text" name="vehicle_number" class="form-control" value="{{ old('vehicle_number') }}" required placeholder="VH-001"></div>
                <div class="form-group"><label class="form-label">Plate Number *</label><input type="text" name="plate_number" class="form-control" value="{{ old('plate_number') }}" required placeholder="ABC1234"></div>
                <div class="form-group"><label class="form-label">VIN (17 chars)</label><input type="text" name="vin" class="form-control" maxlength="17" value="{{ old('vin') }}" placeholder="Vehicle Identification Number"></div>
                <div class="form-group"><label class="form-label">USDOT Number</label><input type="text" name="usdot_number" class="form-control" value="{{ old('usdot_number') }}" placeholder="USDOT #"></div>
                <div class="form-group"><label class="form-label">Vehicle Type</label><select name="vehicle_type" class="form-control form-select"><option value="">Select Type</option>@foreach($vehicleTypes as $t)<option value="{{ $t }}" {{ old('vehicle_type')==$t?'selected':'' }}>{{ $t }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">State Registered</label><select name="state_registered" class="form-control form-select"><option value="">Select State</option>@foreach($states as $abbr => $name)<option value="{{ $abbr }}" {{ old('state_registered')==$abbr?'selected':'' }}>{{ $abbr }} – {{ $name }}</option>@endforeach</select></div>
            </div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">Make / Model</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Make</label><input type="text" name="make" class="form-control" value="{{ old('make') }}" placeholder="e.g. Kenworth"></div>
                <div class="form-group"><label class="form-label">Model</label><input type="text" name="model" class="form-control" value="{{ old('model') }}" placeholder="e.g. T680"></div>
                <div class="form-group"><label class="form-label">Year</label><input type="number" name="year" class="form-control" value="{{ old('year') }}" min="1990" max="{{ date('Y')+1 }}"></div>
                <div class="form-group"><label class="form-label">Gross Vehicle Weight (lbs)</label><input type="number" name="gross_vehicle_weight" class="form-control" value="{{ old('gross_vehicle_weight') }}" placeholder="80000"></div>
                <div class="form-group"><label class="form-label">Status *</label><select name="status" class="form-control form-select" required><option value="active">Active</option><option value="inactive">Inactive</option><option value="maintenance">Maintenance</option></select></div>
            </div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">Compliance Expiry Dates</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Insurance Expiry</label><input type="date" name="insurance_expiry" class="form-control" value="{{ old('insurance_expiry') }}"></div>
                <div class="form-group"><label class="form-label">Registration Expiry</label><input type="date" name="registration_expiry" class="form-control" value="{{ old('registration_expiry') }}"></div>
                <div class="form-group"><label class="form-label">DOT Annual Inspection Expiry</label><input type="date" name="dot_inspection_expiry" class="form-control" value="{{ old('dot_inspection_expiry') }}"></div>
                <div class="form-group"><label class="form-label">IFTA Sticker Expiry</label><input type="date" name="ifta_sticker_expiry" class="form-control" value="{{ old('ifta_sticker_expiry') }}"></div>
            </div>
            <div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Vehicle</button><a href="{{ route('fleet-vehicles.index') }}" class="btn btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
