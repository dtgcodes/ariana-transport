@extends('layouts.app')
@section('title','Customer Statement')
@section('page-title','Customer Statement Report')
@section('content')
<div class="card" style="margin-bottom:20px;">
    <div class="card-header"><span class="card-title">Select Customer</span><a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a></div>
    <div class="card-body">
        <form method="GET" style="display:flex;gap:10px;"><select name="customer_id" class="form-control form-select" style="max-width:300px;"><option value="">Select Customer</option>@foreach($customers as $c)<option value="{{ $c->id }}" {{ request('customer_id')==$c->id?'selected':'' }}>{{ $c->customer_name }}</option>@endforeach</select><button type="submit" class="btn btn-primary">View Statement</button></form>
    </div>
</div>
@if($customer)
<div class="card">
    <div class="card-header"><span class="card-title">Statement: {{ $customer->customer_name }}</span></div>
    <div class="card-body"><div class="grid grid-3" style="margin-bottom:20px;"><div class="stat-card"><div class="stat-icon" style="background:#dbeafe;color:#1d4ed8;"><i class="fas fa-file-invoice-dollar"></i></div><div class="stat-info"><div class="stat-value">${{ number_format($invoices->sum('total_amount'),2) }}</div><div class="stat-label">Total Billed</div></div></div><div class="stat-card"><div class="stat-icon" style="background:#dcfce7;color:#16a34a;"><i class="fas fa-check-circle"></i></div><div class="stat-info"><div class="stat-value">${{ number_format($invoices->sum(fn($i)=>$i->payment?->received_amount ?? 0),2) }}</div><div class="stat-label">Paid</div></div></div><div class="stat-card"><div class="stat-icon" style="background:#fee2e2;color:#dc2626;"><i class="fas fa-exclamation-circle"></i></div><div class="stat-info"><div class="stat-value">${{ number_format($invoices->sum(fn($i)=>$i->payment?->remaining_balance ?? $i->total_amount),2) }}</div><div class="stat-label">Outstanding</div></div></div></div></div>
    <div class="table-wrapper"><table><thead><tr><th>Invoice #</th><th>Date</th><th>Job</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th></tr></thead><tbody>
    @forelse($invoices as $inv)<tr><td><a href="{{ route('invoices.show',$inv) }}" style="color:#1d4ed8;font-weight:600;">{{ $inv->invoice_number }}</a></td><td>{{ $inv->invoice_date->format('d M Y') }}</td><td>{{ ucwords(str_replace('_',' ',$inv->job_type)) }}</td><td>${{ number_format($inv->total_amount,2) }}</td><td>${{ number_format($inv->payment?->received_amount ?? 0,2) }}</td><td>${{ number_format($inv->payment?->remaining_balance ?? $inv->total_amount,2) }}</td><td><span class="badge badge-{{ $inv->status }}">{{ ucfirst($inv->status) }}</span></td></tr>
    @empty<tr><td colspan="7" style="text-align:center;color:#94a3b8;padding:20px;">No invoices</td></tr>@endforelse
    </tbody></table></div>
</div>
@endif
@endsection