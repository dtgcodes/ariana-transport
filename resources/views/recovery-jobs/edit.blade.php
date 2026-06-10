@extends('layouts.app')
@section('title','Edit Recovery Job')
@section('page-title','Edit Recovery / Tow Job')
@section('content')
@php $j = $recoveryJob; @endphp
<div class="card" style="max-width:1000px;">
    <div class="card-header"><span class="card-title">Edit: {{ $j->recovery_number }}</span><a href="{{ route('recovery-jobs.show',$j) }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a></div>
    <div class="card-body">
        <form method="POST" action="{{ route('recovery-jobs.update',$j) }}">
            @csrf @method('PUT')
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Recovery Number *</label><input type="text" name="recovery_number" class="form-control" value="{{ old('recovery_number',$j->recovery_number) }}" required></div>
                <div class="form-group"><label class="form-label">Customer *</label><select name="customer_id" class="form-control form-select" required><option value="">Select Customer</option>@foreach($customers as $c)<option value="{{ $c->id }}" {{ old('customer_id',$j->customer_id)==$c->id?'selected':'' }}>{{ $c->customer_name }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Tow Type</label><select name="tow_type" class="form-control form-select"><option value="">Select Type</option><option value="consent_tow" {{ old('tow_type',$j->tow_type)=='consent_tow'?'selected':'' }}>Consent Tow</option><option value="police_ordered" {{ old('tow_type',$j->tow_type)=='police_ordered'?'selected':'' }}>Police Ordered</option><option value="ppi" {{ old('tow_type',$j->tow_type)=='ppi'?'selected':'' }}>PPI (Private Property Impound)</option><option value="accident" {{ old('tow_type',$j->tow_type)=='accident'?'selected':'' }}>Accident Recovery</option><option value="repo" {{ old('tow_type',$j->tow_type)=='repo'?'selected':'' }}>Repossession</option></select></div>
            </div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">Vehicle Being Towed</div>
            <div class="grid grid-3">
                <div class="form-group">
                    <label class="form-label">VIN</label>
                    <div style="display:flex;gap:6px;">
                        <input type="text" name="vin" id="vin" class="form-control" maxlength="17" value="{{ old('vin',$j->vin) }}" style="text-transform:uppercase;">
                        <button type="button" class="btn btn-secondary" onclick="decodeVin()" id="vinDecodeBtn" title="Auto-fill vehicle details from VIN"><i class="fas fa-magnifying-glass"></i> Decode</button>
                    </div>
                    <small id="vinDecodeStatus" style="color:#64748b;"></small>
                </div>
                <div class="form-group"><label class="form-label">Vehicle Make</label><input type="text" name="vehicle_make" id="vehicle_make" class="form-control" value="{{ old('vehicle_make',$j->vehicle_make) }}"></div>
                <div class="form-group"><label class="form-label">Vehicle Model</label><input type="text" name="vehicle_model" id="vehicle_model" class="form-control" value="{{ old('vehicle_model',$j->vehicle_model) }}"></div>
                <div class="form-group"><label class="form-label">Year</label><input type="text" name="vehicle_year" id="vehicle_year" class="form-control" value="{{ old('vehicle_year',$j->vehicle_year) }}"></div>
                <div class="form-group"><label class="form-label">Color</label><input type="text" name="vehicle_color" id="vehicle_color" class="form-control" value="{{ old('vehicle_color',$j->vehicle_color) }}"></div>
                <div class="form-group"><label class="form-label">Plate Number</label><input type="text" name="plate_number" class="form-control" value="{{ old('plate_number',$j->plate_number) }}"></div>
                <div class="form-group"><label class="form-label">Incident State</label><select name="incident_state" class="form-control form-select"><option value="">Select State</option>@foreach($states as $abbr => $name)<option value="{{ $abbr }}" {{ old('incident_state',$j->incident_state)==$abbr?'selected':'' }}>{{ $abbr }} – {{ $name }}</option>@endforeach</select></div>
                <div class="form-group" style="grid-column:span 3;"><label class="form-label">Vehicle Info (from VIN decode)</label><input type="text" name="vehicle_vin_extra" id="vehicle_vin_extra" class="form-control" value="{{ old('vehicle_vin_extra',$j->vehicle_vin_extra) }}" readonly></div>
            </div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">Pickup / Towing Information</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Pickup Location</label><input type="text" name="recovery_location" class="form-control" value="{{ old('recovery_location',$j->recovery_location) }}"></div>
                <div class="form-group"><label class="form-label">Pickup Date</label><input type="date" name="pickup_date" class="form-control" value="{{ old('pickup_date',$j->pickup_date?->format('Y-m-d')) }}"></div>
                <div class="form-group"><label class="form-label">Police Case Number</label><input type="text" name="police_case_number" class="form-control" value="{{ old('police_case_number',$j->police_case_number) }}"></div>
                <div class="form-group"><label class="form-label">City</label><input type="text" name="incident_city" class="form-control" value="{{ old('incident_city',$j->incident_city) }}"></div>
                <div class="form-group"><label class="form-label">County</label><input type="text" name="incident_county" class="form-control" value="{{ old('incident_county',$j->incident_county) }}"></div>
                <div class="form-group"><label class="form-label">Destination (Drop-off Address)</label><input type="text" name="destination" class="form-control" value="{{ old('destination',$j->destination) }}"></div>
                <div class="form-group">
                    <label class="form-label">Yard / Storage Location</label>
                    <select name="yard_id" class="form-control form-select">
                        <option value="">Select Yard</option>
                        @foreach($yards as $y)<option value="{{ $y->id }}" {{ old('yard_id',$j->yard_id)==$y->id?'selected':'' }}>{{ $y->name }}{{ $y->city ? ' — '.$y->city.($y->state?', '.$y->state:'') : '' }}</option>@endforeach
                    </select>
                    <small><a href="{{ route('yards.create') }}" target="_blank">+ Add new yard</a></small>
                </div>
            </div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">Storage & Fees</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Storage Rate ($/day)</label><input type="number" step="0.01" name="storage_rate" id="storage_rate" class="form-control" value="{{ old('storage_rate',$j->storage_rate) }}" oninput="calcStorage()"></div>
                <div class="form-group"><label class="form-label">Storage Days</label><input type="number" name="storage_days" id="storage_days" class="form-control" value="{{ old('storage_days',$j->storage_days) }}" oninput="calcStorage()"></div>
                <div class="form-group"><label class="form-label">Storage Charges ($)</label><input type="number" step="0.01" name="storage_charges" id="storage_charges" class="form-control" value="{{ old('storage_charges',$j->storage_charges) }}"></div>
                <div class="form-group"><label class="form-label">Lien Sale Date</label><input type="date" name="lien_sale_date" class="form-control" value="{{ old('lien_sale_date',$j->lien_sale_date?->format('Y-m-d')) }}"></div>
            </div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">Dispatch & Billing</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Driver</label><select name="driver_id" class="form-control form-select"><option value="">Select Driver</option>@foreach($drivers as $d)<option value="{{ $d->id }}" {{ old('driver_id',$j->driver_id)==$d->id?'selected':'' }}>{{ $d->driver_name }}{{ $d->cdl_class ? ' (CDL-'.$d->cdl_class.')' : '' }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Recovery Truck</label><select name="recovery_truck_id" class="form-control form-select"><option value="">Select Truck</option>@foreach($vehicles as $v)<option value="{{ $v->id }}" {{ old('recovery_truck_id',$j->recovery_truck_id)==$v->id?'selected':'' }}>{{ $v->vehicle_number }} — {{ $v->plate_number }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Charges ($)</label><input type="number" step="0.01" name="charges" class="form-control" value="{{ old('charges',$j->charges) }}"></div>
                <div class="form-group"><label class="form-label">Status *</label><select name="status" class="form-control form-select" required><option value="open" {{ old('status',$j->status)=='open'?'selected':'' }}>Open</option><option value="assigned" {{ old('status',$j->status)=='assigned'?'selected':'' }}>Assigned</option><option value="in_progress" {{ old('status',$j->status)=='in_progress'?'selected':'' }}>In Progress</option><option value="completed" {{ old('status',$j->status)=='completed'?'selected':'' }}>Completed</option></select></div>
            </div>
            <div class="form-group"><label class="form-label">Notes</label><textarea name="notes" class="form-control">{{ old('notes',$j->notes) }}</textarea></div>
            <div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button><a href="{{ route('recovery-jobs.show',$j) }}" class="btn btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
<script>
function calcStorage(){const r=parseFloat(document.getElementById('storage_rate').value)||0;const d=parseInt(document.getElementById('storage_days').value)||0;document.getElementById('storage_charges').value=(r*d).toFixed(2);}

async function decodeVin() {
    const vin = document.getElementById('vin').value.trim().toUpperCase();
    const status = document.getElementById('vinDecodeStatus');
    const btn = document.getElementById('vinDecodeBtn');
    if (vin.length !== 17) {
        status.style.color = '#dc2626';
        status.textContent = 'VIN must be 17 characters.';
        return;
    }
    status.style.color = '#64748b';
    status.textContent = 'Decoding VIN via NHTSA vPIC...';
    btn.disabled = true;
    try {
        const res = await fetch(`https://vpic.nhtsa.dot.gov/api/vehicles/decodevinvaluesextended/${vin}?format=json`);
        const data = await res.json();
        const r = data.Results && data.Results[0];
        if (!r || r.ErrorCode !== '0') {
            status.style.color = '#dc2626';
            status.textContent = 'Could not decode VIN: ' + (r?.ErrorText || 'Unknown error');
            btn.disabled = false;
            return;
        }
        if (r.Make) document.getElementById('vehicle_make').value = r.Make;
        if (r.Model) document.getElementById('vehicle_model').value = r.Model;
        if (r.ModelYear) document.getElementById('vehicle_year').value = r.ModelYear;

        const extras = [];
        if (r.BodyClass) extras.push('Body: ' + r.BodyClass);
        if (r.VehicleType) extras.push('Type: ' + r.VehicleType);
        if (r.DriveType) extras.push('Drive: ' + r.DriveType);
        if (r.EngineCylinders) extras.push('Cyl: ' + r.EngineCylinders);
        if (r.FuelTypePrimary) extras.push('Fuel: ' + r.FuelTypePrimary);
        if (r.GVWR) extras.push('GVWR: ' + r.GVWR);
        if (r.PlantCountry) extras.push('Made in: ' + r.PlantCountry);
        document.getElementById('vehicle_vin_extra').value = extras.join(' | ');

        status.style.color = '#16a34a';
        status.textContent = 'VIN decoded successfully — make/model/year filled in. (Color is not provided by NHTSA, please enter manually.)';
    } catch (e) {
        status.style.color = '#dc2626';
        status.textContent = 'Error decoding VIN: ' + e.message;
    }
    btn.disabled = false;
}
</script>
@endsection
