@extends('layouts.app')
@section('title','Customer Details')
@section('page-title','Customer Details')
@section('content')
<div class="grid grid-2" style="margin-bottom:20px;">
    <div class="card">
        <div class="card-header">
            <span class="card-title">{{ $customer->customer_name }}</span>
            <div style="display:flex;gap:8px;">
                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                <a href="{{ route('customers.statement', $customer) }}" class="btn btn-sm btn-info"><i class="fas fa-file-invoice"></i> Statement</a>
                <a href="{{ route('customers.index') }}" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i></a>
            </div>
        </div>
        <div class="card-body">
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:0 0 10px;">Contact</div>
            <div class="detail-row"><span class="detail-label">Code</span><span class="detail-value">{{ $customer->customer_code }}</span></div>
            <div class="detail-row"><span class="detail-label">Company</span><span class="detail-value">{{ $customer->company_name ?? '-' }}</span></div>
            <div class="detail-row"><span class="detail-label">Phone</span><span class="detail-value">{{ $customer->mobile ?? '-' }}</span></div>
            <div class="detail-row"><span class="detail-label">Email</span><span class="detail-value">{{ $customer->email ?? '-' }}</span></div>
            <div class="detail-row"><span class="detail-label">Address</span><span class="detail-value">{{ $customer->address ?? '-' }}</span></div>
            @if($customer->city || $customer->state || $customer->zip_code)
            <div class="detail-row"><span class="detail-label">City / State / ZIP</span><span class="detail-value">{{ implode(', ', array_filter([$customer->city, $customer->state, $customer->zip_code])) }}</span></div>
            @endif
            <div class="detail-row"><span class="detail-label">Status</span><span class="detail-value"><span class="badge badge-{{ $customer->status }}">{{ ucfirst($customer->status) }}</span></span></div>

            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 10px;">Billing & Tax</div>
            @if($customer->ein_number)<div class="detail-row"><span class="detail-label">EIN / Tax ID</span><span class="detail-value">{{ $customer->ein_number }}</span></div>@endif
            <div class="detail-row"><span class="detail-label">Tax Exempt</span><span class="detail-value">@if($customer->tax_exempt)<span class="badge badge-active">Yes</span>@if($customer->tax_exempt_number) – {{ $customer->tax_exempt_number }}@endif@else No @endif</span></div>
            @if($customer->payment_terms)<div class="detail-row"><span class="detail-label">Payment Terms</span><span class="detail-value">{{ strtoupper(str_replace('_',' ',$customer->payment_terms)) }}</span></div>@endif
            @if($customer->credit_limit)<div class="detail-row"><span class="detail-label">Credit Limit</span><span class="detail-value">${{ number_format($customer->credit_limit,2) }}</span></div>@endif
            <div class="detail-row"><span class="detail-label">Outstanding Balance</span><span class="detail-value" style="font-weight:700;color:#dc2626;">${{ number_format($customer->total_outstanding, 2) }}</span></div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><span class="card-title">Job Summary</span></div>
        <div class="card-body">
            <div class="stats-grid" style="grid-template-columns:repeat(2,1fr);gap:12px;">
                <div class="stat-card" style="padding:14px;"><div class="stat-icon" style="width:36px;height:36px;background:#dbeafe;color:#1d4ed8;font-size:16px;border-radius:8px;"><i class="fas fa-ship"></i></div><div class="stat-info"><div class="stat-value" style="font-size:20px;">{{ $customer->exportJobs->count() }}</div><div class="stat-label">Export Jobs</div></div></div>
                <div class="stat-card" style="padding:14px;"><div class="stat-icon" style="width:36px;height:36px;background:#fef9c3;color:#a16207;font-size:16px;border-radius:8px;"><i class="fas fa-boxes-stacked"></i></div><div class="stat-info"><div class="stat-value" style="font-size:20px;">{{ $customer->importJobs->count() }}</div><div class="stat-label">Import Jobs</div></div></div>
                <div class="stat-card" style="padding:14px;"><div class="stat-icon" style="width:36px;height:36px;background:#dcfce7;color:#16a34a;font-size:16px;border-radius:8px;"><i class="fas fa-car-side"></i></div><div class="stat-info"><div class="stat-value" style="font-size:20px;">{{ $customer->vehicleTransportJobs->count() }}</div><div class="stat-label">Transport Jobs</div></div></div>
                <div class="stat-card" style="padding:14px;"><div class="stat-icon" style="width:36px;height:36px;background:#ffedd5;color:#ea580c;font-size:16px;border-radius:8px;"><i class="fas fa-tow-truck"></i></div><div class="stat-info"><div class="stat-value" style="font-size:20px;">{{ $customer->autoRecoveryJobs->count() }}</div><div class="stat-label">Recovery Jobs</div></div></div>
            </div>
        </div>
    </div>
</div>
@endsection
