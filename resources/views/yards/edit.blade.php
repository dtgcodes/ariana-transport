@extends('layouts.app')
@section('title','Edit Yard')
@section('page-title','Edit Yard / Storage Location')
@section('content')
<div class="card" style="max-width:800px;">
    <div class="card-header"><span class="card-title">Edit: {{ $yard->name }}</span><a href="{{ route('yards.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a></div>
    <div class="card-body">
        <form method="POST" action="{{ route('yards.update',$yard) }}">
            @csrf @method('PUT')
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Yard Name *</label><input type="text" name="name" class="form-control" value="{{ old('name',$yard->name) }}" required></div>
                <div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone',$yard->phone) }}"></div>
                <div class="form-group"><label class="form-label">Status *</label><select name="status" class="form-control form-select" required><option value="active" {{ old('status',$yard->status)=='active'?'selected':'' }}>Active</option><option value="inactive" {{ old('status',$yard->status)=='inactive'?'selected':'' }}>Inactive</option></select></div>
            </div>
            <div class="grid grid-3">
                <div class="form-group" style="grid-column:span 2;"><label class="form-label">Address</label><input type="text" name="address" class="form-control" value="{{ old('address',$yard->address) }}"></div>
                <div class="form-group"><label class="form-label">Daily Storage Rate ($)</label><input type="number" step="0.01" name="daily_rate" class="form-control" value="{{ old('daily_rate',$yard->daily_rate) }}"></div>
            </div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">City</label><input type="text" name="city" class="form-control" value="{{ old('city',$yard->city) }}"></div>
                <div class="form-group"><label class="form-label">County</label><input type="text" name="county" class="form-control" value="{{ old('county',$yard->county) }}"></div>
                <div class="form-group"><label class="form-label">State</label><select name="state" class="form-control form-select"><option value="">Select State</option>@foreach($states as $abbr => $name)<option value="{{ $abbr }}" {{ old('state',$yard->state)==$abbr?'selected':'' }}>{{ $abbr }} – {{ $name }}</option>@endforeach</select></div>
            </div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">ZIP Code</label><input type="text" name="zip" class="form-control" value="{{ old('zip',$yard->zip) }}" maxlength="10"></div>
            </div>
            <div class="form-group"><label class="form-label">Notes</label><textarea name="notes" class="form-control">{{ old('notes',$yard->notes) }}</textarea></div>
            <div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button><a href="{{ route('yards.index') }}" class="btn btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
