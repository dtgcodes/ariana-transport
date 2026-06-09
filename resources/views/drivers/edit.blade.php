@extends('layouts.app')
@section('title','Edit Driver')
@section('page-title','Edit Driver')
@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header"><span class="card-title">Edit: {{ $driver->driver_name }}</span><a href="{{ route('drivers.show',$driver) }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a></div>
    <div class="card-body">
        <form method="POST" action="{{ route('drivers.update',$driver) }}">
            @csrf @method('PUT')
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:0 0 12px;">Personal Information</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Driver Name *</label><input type="text" name="driver_name" class="form-control" value="{{ old('driver_name',$driver->driver_name) }}" required></div>
                <div class="form-group"><label class="form-label">Phone</label><input type="text" name="mobile" class="form-control" placeholder="(555) 000-0000" value="{{ old('mobile',$driver->mobile) }}"></div>
                <div class="form-group"><label class="form-label">State</label><select name="state" class="form-control form-select"><option value="">Select State</option>@foreach($states as $abbr => $name)<option value="{{ $abbr }}" {{ old('state',$driver->state)==$abbr?'selected':'' }}>{{ $abbr }} – {{ $name }}</option>@endforeach</select></div>
                <div class="form-group" style="grid-column:span 3"><label class="form-label">Address</label><input type="text" name="address" class="form-control" value="{{ old('address',$driver->address) }}"></div>
            </div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">CDL & Compliance</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">CDL Number</label><input type="text" name="license_number" class="form-control" value="{{ old('license_number',$driver->license_number) }}"></div>
                <div class="form-group"><label class="form-label">CDL Class</label><select name="cdl_class" class="form-control form-select"><option value="">Select Class</option><option value="A" {{ old('cdl_class',$driver->cdl_class)=='A'?'selected':'' }}>Class A</option><option value="B" {{ old('cdl_class',$driver->cdl_class)=='B'?'selected':'' }}>Class B</option><option value="C" {{ old('cdl_class',$driver->cdl_class)=='C'?'selected':'' }}>Class C</option></select></div>
                <div class="form-group"><label class="form-label">CDL Expiry</label><input type="date" name="license_expiry" class="form-control" value="{{ old('license_expiry',$driver->license_expiry?->format('Y-m-d')) }}"></div>
                <div class="form-group"><label class="form-label">DOT Medical Certificate Expiry</label><input type="date" name="medical_cert_expiry" class="form-control" value="{{ old('medical_cert_expiry',$driver->medical_cert_expiry?->format('Y-m-d')) }}"></div>
                <div class="form-group"><label class="form-label">TWIC Card Number</label><input type="text" name="twic_card_number" class="form-control" value="{{ old('twic_card_number',$driver->twic_card_number) }}"></div>
                <div class="form-group"><label class="form-label">TWIC Expiry</label><input type="date" name="twic_expiry" class="form-control" value="{{ old('twic_expiry',$driver->twic_expiry?->format('Y-m-d')) }}"></div>
                <div class="form-group"><label class="form-label">DOT Driver ID</label><input type="text" name="dot_id" class="form-control" value="{{ old('dot_id',$driver->dot_id) }}"></div>
                <div class="form-group"><label class="form-label">Status *</label><select name="status" class="form-control form-select" required><option value="active" {{ old('status',$driver->status)=='active'?'selected':'' }}>Active</option><option value="inactive" {{ old('status',$driver->status)=='inactive'?'selected':'' }}>Inactive</option></select></div>
            </div>
            <div style="display:flex;gap:10px;margin-top:8px;"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button><a href="{{ route('drivers.show',$driver) }}" class="btn btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
