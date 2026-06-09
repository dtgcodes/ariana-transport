@extends('layouts.app')
@section('title','Edit Import Job')
@section('page-title','Edit Import Container Job')
@section('content')
@php $j = $importJob; @endphp
<div class="card" style="max-width:1000px;">
    <div class="card-header"><span class="card-title">Edit: {{ $j->job_number }}</span><a href="{{ route('import-jobs.show',$j) }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a></div>
    <div class="card-body">
        <form method="POST" action="{{ route('import-jobs.update',$j) }}">
            @csrf @method('PUT')
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:0 0 12px;">Job Details</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Job Number *</label><input type="text" name="job_number" class="form-control" value="{{ old('job_number',$j->job_number) }}" required></div>
                <div class="form-group"><label class="form-label">B/L Number</label><input type="text" name="bl_number" class="form-control" value="{{ old('bl_number',$j->bl_number) }}"></div>
                <div class="form-group"><label class="form-label">Customer *</label><select name="customer_id" class="form-control form-select" required><option value="">Select Customer</option>@foreach($customers as $c)<option value="{{ $c->id }}" {{ old('customer_id',$j->customer_id)==$c->id?'selected':'' }}>{{ $c->customer_name }}</option>@endforeach</select></div>
            </div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">US Customs Compliance</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">CBP Entry Number</label><input type="text" name="cbp_entry_number" class="form-control" value="{{ old('cbp_entry_number',$j->cbp_entry_number) }}"></div>
                <div class="form-group"><label class="form-label">ISF Number (10+2)</label><input type="text" name="isf_number" class="form-control" value="{{ old('isf_number',$j->isf_number) }}"></div>
                <div class="form-group"><label class="form-label">Port of Entry</label><select name="port_of_entry" class="form-control form-select"><option value="">Select Port</option>@foreach($ports as $p)<option value="{{ $p }}" {{ old('port_of_entry',$j->port_of_entry)==$p?'selected':'' }}>{{ $p }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Terminal Name</label><input type="text" name="terminal_name" class="form-control" value="{{ old('terminal_name',$j->terminal_name) }}"></div>
                <div class="form-group"><label class="form-label">Shipper</label><input type="text" name="shipper_name" class="form-control" value="{{ old('shipper_name',$j->shipper_name) }}"></div>
                <div class="form-group"><label class="form-label">Consignee</label><input type="text" name="consignee_name" class="form-control" value="{{ old('consignee_name',$j->consignee_name) }}"></div>
            </div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">Container & Vessel</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Container Number</label><input type="text" name="container_number" class="form-control" value="{{ old('container_number',$j->container_number) }}"></div>
                <div class="form-group"><label class="form-label">Chassis Number</label><input type="text" name="chassis_number" class="form-control" value="{{ old('chassis_number',$j->chassis_number) }}"></div>
                <div class="form-group"><label class="form-label">Vessel Name</label><input type="text" name="vessel_name" class="form-control" value="{{ old('vessel_name',$j->vessel_name) }}"></div>
                <div class="form-group"><label class="form-label">Steamship Line</label><select name="steamship_line" class="form-control form-select"><option value="">Select Line</option>@foreach($steamshipLines as $l)<option value="{{ $l }}" {{ old('steamship_line',$j->steamship_line)==$l?'selected':'' }}>{{ $l }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Voyage Number</label><input type="text" name="voyage_number" class="form-control" value="{{ old('voyage_number',$j->voyage_number) }}"></div>
                <div class="form-group"><label class="form-label">Commodity</label><input type="text" name="commodity" class="form-control" value="{{ old('commodity',$j->commodity) }}"></div>
                <div class="form-group"><label class="form-label">Weight (lbs)</label><input type="number" step="0.01" name="weight_lbs" class="form-control" value="{{ old('weight_lbs',$j->weight_lbs) }}"></div>
                <div class="form-group"><label class="form-label">Hazmat?</label><div style="display:flex;align-items:center;gap:10px;height:38px;"><input type="hidden" name="hazmat" value="0"><input type="checkbox" name="hazmat" value="1" id="hazmat_chk" {{ old('hazmat',$j->hazmat)?'checked':'' }} style="width:18px;height:18px;" onchange="toggleHazmat(this)"><label for="hazmat_chk" style="margin:0;font-weight:400;color:#dc2626;">HAZMAT cargo</label></div></div>
                <div class="form-group" id="hazmat_class_row" style="{{ old('hazmat',$j->hazmat)?'':'display:none' }}"><label class="form-label">Hazmat Class</label><select name="hazmat_class" class="form-control form-select"><option value="">Select Class</option>@foreach($hazmatClasses as $k=>$v)<option value="{{ $k }}" {{ old('hazmat_class',$j->hazmat_class)==$k?'selected':'' }}>{{ $v }}</option>@endforeach</select></div>
            </div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">Key Dates</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Arrival Date (ETA)</label><input type="date" name="arrival_date" class="form-control" value="{{ old('arrival_date',$j->arrival_date?->format('Y-m-d')) }}"></div>
                <div class="form-group"><label class="form-label">Delivery Date</label><input type="date" name="delivery_date" class="form-control" value="{{ old('delivery_date',$j->delivery_date?->format('Y-m-d')) }}"></div>
                <div class="form-group"><label class="form-label">Empty Return Date</label><input type="date" name="empty_return_date" class="form-control" value="{{ old('empty_return_date',$j->empty_return_date?->format('Y-m-d')) }}"></div>
                <div class="form-group"><label class="form-label">Last Free Day (LFD)</label><input type="date" name="last_free_day" class="form-control" value="{{ old('last_free_day',$j->last_free_day?->format('Y-m-d')) }}"></div>
                <div class="form-group"><label class="form-label">Per Diem Start Date</label><input type="date" name="per_diem_start_date" class="form-control" value="{{ old('per_diem_start_date',$j->per_diem_start_date?->format('Y-m-d')) }}"></div>
            </div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">Detention & Demurrage</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Detention Days</label><input type="number" name="detention_days" class="form-control" value="{{ old('detention_days',$j->detention_days) }}" min="0"></div>
                <div class="form-group"><label class="form-label">Detention Charges ($)</label><input type="number" step="0.01" name="detention_charges" class="form-control" value="{{ old('detention_charges',$j->detention_charges) }}"></div>
                <div class="form-group"><label class="form-label">Demurrage Days</label><input type="number" name="demurrage_days" class="form-control" value="{{ old('demurrage_days',$j->demurrage_days) }}" min="0"></div>
                <div class="form-group"><label class="form-label">Demurrage Charges ($)</label><input type="number" step="0.01" name="demurrage_charges" class="form-control" value="{{ old('demurrage_charges',$j->demurrage_charges) }}"></div>
            </div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">Dispatch & Billing</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Driver</label><select name="driver_id" class="form-control form-select"><option value="">Select Driver</option>@foreach($drivers as $d)<option value="{{ $d->id }}" {{ old('driver_id',$j->driver_id)==$d->id?'selected':'' }}>{{ $d->driver_name }}{{ $d->cdl_class ? ' (CDL-'.$d->cdl_class.')' : '' }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Truck</label><select name="vehicle_id" class="form-control form-select"><option value="">Select Truck</option>@foreach($vehicles as $v)<option value="{{ $v->id }}" {{ old('vehicle_id',$j->vehicle_id)==$v->id?'selected':'' }}>{{ $v->vehicle_number }} — {{ $v->plate_number }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Charges ($)</label><input type="number" step="0.01" name="charges" class="form-control" value="{{ old('charges',$j->charges) }}"></div>
                <div class="form-group"><label class="form-label">Status *</label><select name="status" class="form-control form-select" required><option value="pending" {{ old('status',$j->status)=='pending'?'selected':'' }}>Pending</option><option value="assigned" {{ old('status',$j->status)=='assigned'?'selected':'' }}>Assigned</option><option value="in_transit" {{ old('status',$j->status)=='in_transit'?'selected':'' }}>In Transit</option><option value="delivered" {{ old('status',$j->status)=='delivered'?'selected':'' }}>Delivered</option><option value="closed" {{ old('status',$j->status)=='closed'?'selected':'' }}>Closed</option></select></div>
            </div>
            <div class="form-group"><label class="form-label">Notes</label><textarea name="notes" class="form-control">{{ old('notes',$j->notes) }}</textarea></div>
            <div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button><a href="{{ route('import-jobs.show',$j) }}" class="btn btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
<script>function toggleHazmat(cb){document.getElementById('hazmat_class_row').style.display=cb.checked?'':'none';}</script>
@endsection
