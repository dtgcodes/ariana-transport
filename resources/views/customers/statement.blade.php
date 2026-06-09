@extends('layouts.app')
@section('title','Customer Statement')
@section('page-title','Customer Statement')
@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header">
        <span class="card-title">Statement: {{ $customer->customer_name }}</span>
        <a href="{{ route('customers.show', $customer) }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="card-body">
        <div class="grid grid-3" style="margin-bottom:20px;">
            <div class="stat-card"><div class="stat-icon" style="background:#dbeafe;color:#1d4ed8;"><i class="fas fa-file-invoice-dollar"></i></div><div class="stat-info"><div class="stat-value">${{ number_format($totalBilled,2) }}</div><div class="stat-label">Total Billed</div></div></div>
            <div class="stat-card"><div class="stat-icon" style="background:#dcfce7;color:#16a34a;"><i class="fas fa-check-circle"></i></div><div class="stat-info"><div class="stat-value">${{ number_format($totalPaid,2) }}</div><div class="stat-label">Total Paid</div></div></div>
            <div class="stat-card"><div class="stat-icon" style="background:#fee2e2;color:#dc2626;"><i class="fas fa-exclamation-circle"></i></div><div class="stat-info"><div class="stat-value">${{ number_format($outstanding,2) }}</div><div class="stat-label">Outstanding</div></div></div>
        </div>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Invoice #</th><th>Date</th><th>Job Type</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($customer->invoices as $inv)
                <tr>
                    <td><a href="{{ route('invoices.show',$inv) }}" style="color:#1d4ed8;font-weight:600;">{{ $inv->invoice_number }}</a></td>
                    <td>{{ $inv->invoice_date->format('d M Y') }}</td>
                    <td>{{ ucwords(str_replace('_',' ',$inv->job_type)) }}</td>
                    <td>${{ number_format($inv->total_amount,2) }}</td>
                    <td>${{ number_format($inv->payment?->received_amount ?? 0,2) }}</td>
                    <td>${{ number_format($inv->payment?->remaining_balance ?? $inv->total_amount,2) }}</td>
                    <td><span class="badge badge-{{ $inv->status }}">{{ ucfirst($inv->status) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;color:#94a3b8;padding:20px;">No invoices found</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection