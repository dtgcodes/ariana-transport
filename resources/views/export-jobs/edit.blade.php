@extends('layouts.app')
@section('title','Edit Export Job')
@section('page-title','Edit Export Container Job')
@section('content')
@php $j = $exportJob; @endphp
<div class="card" style="max-width:1000px;">
    <div class="card-header"><span class="card-title">Edit: {{ $j->job_number }}</span><a href="{{ route('export-jobs.show',$j) }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a></div>
    <div class="card-body">
        <form method="POST" action="{{ route('export-jobs.update',$j) }}">
            @csrf @method('PUT')
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:0 0 12px;">Job Details</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Job Number *</label><input type="text" name="job_number" class="form-control" value="{{ old('job_number',$j->job_number) }}" required></div>
                <div class="form-group"><label class="form-label">Booking Number</label><input type="text" name="booking_number" class="form-control" value="{{ old('booking_number',$j->booking_number) }}"></div>
                <div class="form-group"><label class="form-label">Customer *</label><select name="customer_id" class="form-control form-select" required><option value="">Select Customer</option>@foreach($customers as $c)<option value="{{ $c->id }}" {{ old('customer_id',$j->customer_id)==$c->id?'selected':'' }}>{{ $c->customer_name }}</option>@endforeach</select></div>
            </div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">Container & Cargo</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Container Number</label><input type="text" name="container_number" class="form-control" value="{{ old('container_number',$j->container_number) }}"></div>
                <div class="form-group"><label class="form-label">Seal Number</label><input type="text" name="seal_number" class="form-control" value="{{ old('seal_number',$j->seal_number) }}"></div>
                <div class="form-group"><label class="form-label">Container Size</label><select name="container_size" class="form-control form-select"><option value="">Select Size</option><option value="20ft" {{ old('container_size',$j->container_size)=='20ft'?'selected':'' }}>20ft (TEU)</option><option value="40ft" {{ old('container_size',$j->container_size)=='40ft'?'selected':'' }}>40ft (FEU)</option><option value="40ft HC" {{ old('container_size',$j->container_size)=='40ft HC'?'selected':'' }}>40ft HC</option><option value="45ft" {{ old('container_size',$j->container_size)=='45ft'?'selected':'' }}>45ft</option></select></div>
                <div class="form-group"><label class="form-label">Chassis Number</label><input type="text" name="chassis_number" class="form-control" value="{{ old('chassis_number',$j->chassis_number) }}"></div>
                <div class="form-group"><label class="form-label">Commodity</label><input type="text" name="commodity" class="form-control" value="{{ old('commodity',$j->commodity) }}"></div>
                <div class="form-group"><label class="form-label">Weight (lbs)</label><input type="number" step="0.01" name="weight_lbs" class="form-control" value="{{ old('weight_lbs',$j->weight_lbs) }}"></div>
                <div class="form-group"><label class="form-label">Shipper Name</label><input type="text" name="shipper_name" class="form-control" value="{{ old('shipper_name',$j->shipper_name) }}"></div>
                <div class="form-group"><label class="form-label">Consignee Name</label><input type="text" name="consignee_name" class="form-control" value="{{ old('consignee_name',$j->consignee_name) }}"></div>
                <div class="form-group"><label class="form-label">Hazmat?</label><div style="display:flex;align-items:center;gap:10px;height:38px;"><input type="hidden" name="hazmat" value="0"><input type="checkbox" name="hazmat" value="1" id="hazmat_chk" {{ old('hazmat',$j->hazmat)?'checked':'' }} style="width:18px;height:18px;" onchange="toggleHazmat(this)"><label for="hazmat_chk" style="margin:0;font-weight:400;color:#dc2626;">HAZMAT cargo</label></div></div>
                <div class="form-group" id="hazmat_class_row" style="{{ old('hazmat',$j->hazmat)?'':'display:none' }}"><label class="form-label">Hazmat Class</label><select name="hazmat_class" class="form-control form-select"><option value="">Select Class</option>@foreach($hazmatClasses as $k=>$v)<option value="{{ $k }}" {{ old('hazmat_class',$j->hazmat_class)==$k?'selected':'' }}>{{ $v }}</option>@endforeach</select></div>
            </div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">Shipping & Ports</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Steamship Line</label><select name="steamship_line" class="form-control form-select"><option value="">Select Line</option>@foreach($steamshipLines as $l)<option value="{{ $l }}" {{ old('steamship_line',$j->steamship_line)==$l?'selected':'' }}>{{ $l }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Voyage Number</label><input type="text" name="voyage_number" class="form-control" value="{{ old('voyage_number',$j->voyage_number) }}"></div>
                <div class="form-group"><label class="form-label">AES / ITN Filing #</label><input type="text" name="aes_itn" class="form-control" value="{{ old('aes_itn',$j->aes_itn) }}"></div>
                <div class="form-group"><label class="form-label">Port of Loading</label><select name="port_of_loading" class="form-control form-select"><option value="">Select Port</option>@foreach($ports as $p)<option value="{{ $p }}" {{ old('port_of_loading',$j->port_of_loading)==$p?'selected':'' }}>{{ $p }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Port of Discharge</label><select name="port_of_discharge" class="form-control form-select"><option value="">Select Port</option>@foreach($ports as $p)<option value="{{ $p }}" {{ old('port_of_discharge',$j->port_of_discharge)==$p?'selected':'' }}>{{ $p }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Pickup Location</label><input type="text" name="pickup_location" class="form-control" value="{{ old('pickup_location',$j->pickup_location) }}"></div>
                <div class="form-group"><label class="form-label">Delivery Location</label><input type="text" name="delivery_location" class="form-control" value="{{ old('delivery_location',$j->delivery_location) }}"></div>
                <div class="form-group"><label class="form-label">Cut-off Date</label><input type="date" name="cut_off_date" class="form-control" value="{{ old('cut_off_date',$j->cut_off_date?->format('Y-m-d')) }}"></div>
                <div class="form-group"><label class="form-label">Last Free Day (LFD)</label><input type="date" name="last_free_day" class="form-control" value="{{ old('last_free_day',$j->last_free_day?->format('Y-m-d')) }}"></div>
            </div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">Dispatch & Billing</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Driver</label><select name="driver_id" class="form-control form-select"><option value="">Select Driver</option>@foreach($drivers as $d)<option value="{{ $d->id }}" {{ old('driver_id',$j->driver_id)==$d->id?'selected':'' }}>{{ $d->driver_name }}{{ $d->cdl_class ? ' (CDL-'.$d->cdl_class.')' : '' }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Truck</label><select name="vehicle_id" class="form-control form-select"><option value="">Select Truck</option>@foreach($vehicles as $v)<option value="{{ $v->id }}" {{ old('vehicle_id',$j->vehicle_id)==$v->id?'selected':'' }}>{{ $v->vehicle_number }} — {{ $v->plate_number }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Charges ($)</label><input type="number" step="0.01" name="charges" class="form-control" value="{{ old('charges',$j->charges) }}"></div>
                <div class="form-group"><label class="form-label">Status *</label><select name="status" class="form-control form-select" required><option value="pending" {{ old('status',$j->status)=='pending'?'selected':'' }}>Pending</option><option value="assigned" {{ old('status',$j->status)=='assigned'?'selected':'' }}>Assigned</option><option value="in_transit" {{ old('status',$j->status)=='in_transit'?'selected':'' }}>In Transit</option><option value="delivered" {{ old('status',$j->status)=='delivered'?'selected':'' }}>Delivered</option><option value="closed" {{ old('status',$j->status)=='closed'?'selected':'' }}>Closed</option></select></div>
            </div>
            <div class="form-group"><label class="form-label">Notes</label><textarea name="notes" class="form-control">{{ old('notes',$j->notes) }}</textarea></div>
            <div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button><a href="{{ route('export-jobs.show',$j) }}" class="btn btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
<script>function toggleHazmat(cb){document.getElementById('hazmat_class_row').style.display=cb.checked?'':'none';}</script>
@endsection
