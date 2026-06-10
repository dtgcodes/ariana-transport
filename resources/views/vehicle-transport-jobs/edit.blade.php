@extends('layouts.app')
@section('title','Edit Vehicle Transport Job')
@section('page-title','Edit Vehicle Transport Job')
@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header"><span class="card-title">Edit: {{ $vehicleTransportJob->job_number }}</span><a href="{{ route('vehicle-transport-jobs.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a></div>
    <div class="card-body">
        <form method="POST" action="{{ route('vehicle-transport-jobs.update',$vehicleTransportJob) }}">
            @csrf @method('PUT')
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Job Number *</label><input type="text" name="job_number" class="form-control" value="{{ old('job_number',$vehicleTransportJob->job_number) }}" required></div>
                <div class="form-group"><label class="form-label">Customer *</label><select name="customer_id" class="form-control form-select" required><option value="">Select Customer</option>@foreach($customers as $c)<option value="{{ $c->id }}" {{ old('customer_id',$vehicleTransportJob->customer_id)==$c->id?'selected':'' }}>{{ $c->customer_name }}</option>@endforeach</select></div>
                <div class="form-group">
                    <label class="form-label">VIN</label>
                    <div style="display:flex;gap:6px;">
                        <input type="text" name="vin" id="vin" class="form-control" maxlength="17" value="{{ old('vin',$vehicleTransportJob->vin) }}" style="text-transform:uppercase;">
                        <button type="button" class="btn btn-secondary" onclick="decodeVin()" id="vinDecodeBtn" title="Auto search VIN (NHTSA)"><i class="fas fa-magnifying-glass"></i> Auto Search</button>
                    </div>
                    <small id="vinDecodeStatus" style="color:#64748b;"></small>
                </div>
                <div class="form-group"><label class="form-label">Vehicle Make</label><input type="text" name="vehicle_make" id="vehicle_make" class="form-control" value="{{ old('vehicle_make',$vehicleTransportJob->vehicle_make) }}"></div>
                <div class="form-group"><label class="form-label">Vehicle Model</label><input type="text" name="vehicle_model" id="vehicle_model" class="form-control" value="{{ old('vehicle_model',$vehicleTransportJob->vehicle_model) }}"></div>
                <div class="form-group"><label class="form-label">Year</label><input type="text" name="vehicle_year" id="vehicle_year" class="form-control" value="{{ old('vehicle_year',$vehicleTransportJob->vehicle_year) }}"></div>
                <div class="form-group"><label class="form-label">Color</label><input type="text" name="vehicle_color" id="vehicle_color" class="form-control" value="{{ old('vehicle_color',$vehicleTransportJob->vehicle_color) }}"></div>
                <div class="form-group"><label class="form-label">Registration Number</label><input type="text" name="registration_number" class="form-control" value="{{ old('registration_number',$vehicleTransportJob->registration_number) }}"></div>
                <div class="form-group" style="grid-column:span 3;"><label class="form-label">Vehicle Info (from VIN search)</label><input type="text" name="vehicle_vin_extra" id="vehicle_vin_extra" class="form-control" value="{{ old('vehicle_vin_extra',$vehicleTransportJob->vehicle_vin_extra) }}" readonly></div>
                <div class="form-group"><label class="form-label">Driver</label><select name="driver_id" class="form-control form-select"><option value="">Select Driver</option>@foreach($drivers as $d)<option value="{{ $d->id }}" {{ old('driver_id',$vehicleTransportJob->driver_id)==$d->id?'selected':'' }}>{{ $d->driver_name }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Truck</label><select name="fleet_vehicle_id" class="form-control form-select"><option value="">Select Truck</option>@foreach($vehicles as $v)<option value="{{ $v->id }}" {{ old('fleet_vehicle_id',$vehicleTransportJob->fleet_vehicle_id)==$v->id?'selected':'' }}>{{ $v->vehicle_number }} — {{ $v->plate_number }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Charges ($)</label><input type="number" step="0.01" name="charges" class="form-control" value="{{ old('charges',$vehicleTransportJob->charges) }}"></div>
                <div class="form-group"><label class="form-label">Status *</label><select name="status" class="form-control form-select" required><option value="scheduled" {{ old('status',$vehicleTransportJob->status)=='scheduled'?'selected':'' }}>Scheduled</option><option value="picked_up" {{ old('status',$vehicleTransportJob->status)=='picked_up'?'selected':'' }}>Picked Up</option><option value="in_transit" {{ old('status',$vehicleTransportJob->status)=='in_transit'?'selected':'' }}>In Transit</option><option value="delivered" {{ old('status',$vehicleTransportJob->status)=='delivered'?'selected':'' }}>Delivered</option></select></div>
            </div>

            @include('components.location-fields', [
                'prefix' => 'pickup',
                'addressField' => 'pickup_location',
                'addressLabel' => 'Pickup Address',
                'addressPlaceholder' => 'Street address for pickup',
                'sectionLabel' => 'Pickup Location',
                'states' => $states,
                'model' => $vehicleTransportJob,
            ])

            @include('components.location-fields', [
                'prefix' => 'delivery',
                'addressField' => 'delivery_location',
                'addressLabel' => 'Delivery Address',
                'addressPlaceholder' => 'Street address for delivery',
                'sectionLabel' => 'Delivery Location',
                'states' => $states,
                'model' => $vehicleTransportJob,
            ])

            <div class="grid grid-2">
                <div class="form-group"><label class="form-label">Damage Notes (Before)</label><textarea name="damage_notes_before" class="form-control">{{ old('damage_notes_before',$vehicleTransportJob->damage_notes_before) }}</textarea></div>
                <div class="form-group"><label class="form-label">Damage Notes (After)</label><textarea name="damage_notes_after" class="form-control">{{ old('damage_notes_after',$vehicleTransportJob->damage_notes_after) }}</textarea></div>
            </div>
            <div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button><a href="{{ route('vehicle-transport-jobs.index') }}" class="btn btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
@include('components.vin-decode-script')
@endsection