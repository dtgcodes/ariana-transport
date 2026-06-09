@extends('layouts.app')
@section('title','Add Maintenance')
@section('page-title','Add Maintenance Record')
@section('content')
<div class="card" style="max-width:700px;">
    <div class="card-header"><span class="card-title">Maintenance for: {{ $fleetVehicle->vehicle_number }}</span><a href="{{ route('fleet-vehicles.show',$fleetVehicle) }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a></div>
    <div class="card-body">
        <form method="POST" action="{{ route('fleet-vehicles.maintenance.store',$fleetVehicle) }}">
            @csrf
            <div class="grid grid-2">
                <div class="form-group"><label class="form-label">Maintenance Type *</label><select name="maintenance_type" class="form-control form-select" required><option value="">Select Type</option><option value="service">Service</option><option value="repair">Repair</option><option value="oil_change">Oil Change</option><option value="tire">Tire</option><option value="inspection">Inspection</option><option value="other">Other</option></select></div>
                <div class="form-group"><label class="form-label">Date *</label><input type="date" name="maintenance_date" class="form-control" value="{{ old('maintenance_date', date('Y-m-d')) }}" required></div>
                <div class="form-group"><label class="form-label">Odometer</label><input type="text" name="odometer" class="form-control" value="{{ old('odometer') }}" placeholder="e.g. 120000 km"></div>
                <div class="form-group"><label class="form-label">Cost ($)</label><input type="number" step="0.01" name="cost" class="form-control" value="{{ old('cost',0) }}"></div>
                <div class="form-group"><label class="form-label">Vendor</label><input type="text" name="vendor" class="form-control" value="{{ old('vendor') }}"></div>
                <div class="form-group"><label class="form-label">Next Service Date</label><input type="date" name="next_service_date" class="form-control" value="{{ old('next_service_date') }}"></div>
            </div>
            <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control">{{ old('description') }}</textarea></div>
            <div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Record</button><a href="{{ route('fleet-vehicles.show',$fleetVehicle) }}" class="btn btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
@endsection