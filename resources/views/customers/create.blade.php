@extends('layouts.app')
@section('title','Add Customer')
@section('page-title','Add Customer')
@section('content')
@php $usStates = $states; @endphp
<div class="card" style="max-width:900px;">
    <div class="card-header">
        <span class="card-title">New Customer</span>
        <a href="{{ route('customers.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('customers.store') }}">
            @csrf
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:0 0 12px;">Basic Information</div>
            <div class="grid grid-3">
                <div class="form-group">
                    <label class="form-label">Customer Code *</label>
                    <input type="text" name="customer_code" class="form-control {{ $errors->has('customer_code')?'is-invalid':'' }}" value="{{ old('customer_code', $code) }}" required>
                    @error('customer_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Customer Name *</label>
                    <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Company Name</label>
                    <input type="text" name="company_name" class="form-control" value="{{ old('company_name') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="text" name="mobile" class="form-control" placeholder="(555) 000-0000" value="{{ old('mobile') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-control form-select" required>
                        <option value="active" {{ old('status','active')=='active'?'selected':'' }}>Active</option>
                        <option value="inactive" {{ old('status')=='inactive'?'selected':'' }}>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Street Address</label>
                <input type="text" name="address" class="form-control" value="{{ old('address') }}" placeholder="123 Main St">
            </div>
            <div class="grid grid-3">
                <div class="form-group">
                    <label class="form-label">City</label>
                    <input type="text" name="city" class="form-control" value="{{ old('city') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">State</label>
                    <select name="state" class="form-control form-select">
                        <option value="">Select State</option>
                        @foreach($usStates as $abbr => $name)
                        <option value="{{ $abbr }}" {{ old('state')==$abbr?'selected':'' }}>{{ $abbr }} – {{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">ZIP Code</label>
                    <input type="text" name="zip_code" class="form-control" maxlength="10" value="{{ old('zip_code') }}" placeholder="00000">
                </div>
            </div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">Billing & Tax</div>
            <div class="grid grid-3">
                <div class="form-group">
                    <label class="form-label">EIN / Tax ID</label>
                    <input type="text" name="ein_number" class="form-control" placeholder="XX-XXXXXXX" value="{{ old('ein_number') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Tax Exempt?</label>
                    <div style="display:flex;align-items:center;gap:10px;height:38px;">
                        <input type="hidden" name="tax_exempt" value="0">
                        <input type="checkbox" name="tax_exempt" value="1" id="tax_exempt" {{ old('tax_exempt')?'checked':'' }} style="width:18px;height:18px;">
                        <label for="tax_exempt" style="margin:0;font-weight:400;">Yes, tax exempt</label>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Tax Exempt Certificate #</label>
                    <input type="text" name="tax_exempt_number" class="form-control" value="{{ old('tax_exempt_number') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Payment Terms</label>
                    <select name="payment_terms" class="form-control form-select">
                        <option value="due_on_receipt" {{ old('payment_terms')=='due_on_receipt'?'selected':'' }}>Due on Receipt</option>
                        <option value="net_15" {{ old('payment_terms')=='net_15'?'selected':'' }}>Net 15</option>
                        <option value="net_30" {{ old('payment_terms','net_30')=='net_30'?'selected':'' }}>Net 30</option>
                        <option value="net_45" {{ old('payment_terms')=='net_45'?'selected':'' }}>Net 45</option>
                        <option value="net_60" {{ old('payment_terms')=='net_60'?'selected':'' }}>Net 60</option>
                        <option value="net_90" {{ old('payment_terms')=='net_90'?'selected':'' }}>Net 90</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Credit Limit ($)</label>
                    <input type="number" step="0.01" name="credit_limit" class="form-control" value="{{ old('credit_limit',0) }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
            </div>
            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Customer</button>
                <a href="{{ route('customers.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
