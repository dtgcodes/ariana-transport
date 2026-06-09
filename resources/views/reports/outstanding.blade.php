@extends('layouts.app')
@section('title','Outstanding Payments')
@section('page-title','Outstanding Payments')
@section('content')
<div class="card">
    <div class="card-header"><span class="card-title">Outstanding Payments</span><a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a></div>
    <div class="card-body"><div style="font-size:16px;font-weight:700;color:#dc2626;">Total Outstanding: ${{ number_format($total,2) }}</div></div>
    <div class="table-wrapper"><table><thead><tr><th>Invoice #</th><th>Customer</th><th>Total</th><th>Received</th><th>Balance</th><th>Status</th><th>Action</th></tr></thead><tbody>
    @forelse($payments as $p)<tr><td><a href="{{ route('invoices.show',$p->invoice) }}" style="color:#1d4ed8;font-weight:600;">{{ $p->invoice->invoice_number ?? '-' }}</a></td><td>{{ $p->customer->customer_name ?? '-' }}</td><td>${{ number_format($p->total_amount,2) }}</td><td>${{ number_format($p->received_amount,2) }}</td><td style="color:#dc2626;font-weight:700;">${{ number_format($p->remaining_balance,2) }}</td><td><span class="badge badge-{{ $p->status }}">{{ ucfirst(str_replace('_',' ',$p->status)) }}</span></td><td><a href="{{ route('payments.edit',$p) }}" class="btn btn-sm btn-success"><i class="fas fa-credit-card"></i> Pay</a></td></tr>
    @empty<tr><td colspan="7" style="text-align:center;color:#94a3b8;padding:20px;">All payments are up to date</td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection