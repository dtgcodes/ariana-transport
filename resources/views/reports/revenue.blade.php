@extends('layouts.app')
@section('title','Revenue Report')
@section('page-title','Revenue Report')
@section('content')
<div class="card">
    <div class="card-header"><span class="card-title">Revenue Report</span>
        <form method="GET" class="search-bar"><input type="date" name="date_from" class="form-control" style="width:150px;" value="{{ request('date_from') }}"><input type="date" name="date_to" class="form-control" style="width:150px;" value="{{ request('date_to') }}"><button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button><a href="{{ route('reports.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i></a></form>
    </div>
    <div class="card-body">
        <div class="grid grid-2" style="max-width:500px;">
            <div class="stat-card"><div class="stat-icon" style="background:#dcfce7;color:#16a34a;"><i class="fas fa-dollar-sign"></i></div><div class="stat-info"><div class="stat-value">${{ number_format($totalRevenue,2) }}</div><div class="stat-label">Total Revenue</div></div></div>
            <div class="stat-card"><div class="stat-icon" style="background:#fee2e2;color:#dc2626;"><i class="fas fa-exclamation-circle"></i></div><div class="stat-info"><div class="stat-value">${{ number_format($totalOutstanding,2) }}</div><div class="stat-label">Outstanding</div></div></div>
        </div>
    </div>
    <div class="table-wrapper"><table><thead><tr><th>Invoice #</th><th>Customer</th><th>Total</th><th>Received</th><th>Balance</th><th>Date</th><th>Status</th></tr></thead><tbody>
    @forelse($payments as $p)<tr><td>{{ $p->invoice->invoice_number ?? '-' }}</td><td>{{ $p->customer->customer_name ?? '-' }}</td><td>${{ number_format($p->total_amount,2) }}</td><td style="color:#16a34a;font-weight:600;">${{ number_format($p->received_amount,2) }}</td><td style="color:#dc2626;font-weight:600;">${{ number_format($p->remaining_balance,2) }}</td><td>{{ $p->payment_date?->format('d M Y') ?? '-' }}</td><td><span class="badge badge-{{ $p->status }}">{{ ucfirst(str_replace('_',' ',$p->status)) }}</span></td></tr>
    @empty<tr><td colspan="7" style="text-align:center;color:#94a3b8;padding:20px;">No data</td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection