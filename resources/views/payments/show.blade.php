@extends('layouts.app')
@section('title','Payment Details')
@section('page-title','Payment Details')
@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header"><span class="card-title">Payment for {{ $payment->invoice->invoice_number }}</span><div style="display:flex;gap:8px;">@if($payment->status !== 'paid')<a href="{{ route('payments.edit',$payment) }}" class="btn btn-sm btn-success"><i class="fas fa-credit-card"></i> Record Payment</a>@endif<a href="{{ route('payments.index') }}" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i></a></div></div>
    <div class="card-body">
        <div class="grid grid-2">
            <div>
                <div class="detail-row"><span class="detail-label">Invoice</span><span class="detail-value"><a href="{{ route('invoices.show',$payment->invoice) }}" style="color:#1d4ed8;font-weight:600;">{{ $payment->invoice->invoice_number }}</a></span></div>
                <div class="detail-row"><span class="detail-label">Customer</span><span class="detail-value">{{ $payment->customer->customer_name ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Total Amount</span><span class="detail-value" style="font-weight:700;">${{ number_format($payment->total_amount,2) }}</span></div>
                <div class="detail-row"><span class="detail-label">Advance</span><span class="detail-value">${{ number_format($payment->advance_payment,2) }}</span></div>
                <div class="detail-row"><span class="detail-label">Received</span><span class="detail-value" style="color:#16a34a;font-weight:700;">${{ number_format($payment->received_amount,2) }}</span></div>
                <div class="detail-row"><span class="detail-label">Balance</span><span class="detail-value" style="color:#dc2626;font-weight:700;">${{ number_format($payment->remaining_balance,2) }}</span></div>
                <div class="detail-row"><span class="detail-label">Status</span><span class="detail-value"><span class="badge badge-{{ $payment->status }}">{{ ucfirst(str_replace('_',' ',$payment->status)) }}</span></span></div>
            </div>
            <div>
                <div class="detail-row"><span class="detail-label">Payment Date</span><span class="detail-value">{{ $payment->payment_date?->format('d M Y') ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Payment Method</span><span class="detail-value">{{ $payment->payment_method ? ucfirst(str_replace('_',' ',$payment->payment_method)) : '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Reference</span><span class="detail-value">{{ $payment->reference_number ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Notes</span><span class="detail-value">{{ $payment->notes ?? '-' }}</span></div>
            </div>
        </div>
        @if($payment->receipts->count() > 0)
        <div style="margin-top:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;">Receipts</h3>
            <div class="table-wrapper"><table><thead><tr><th>Receipt #</th><th>Amount</th><th>Date</th><th>Method</th><th>Actions</th></tr></thead><tbody>
            @foreach($payment->receipts as $r)
            <tr><td><a href="{{ route('receipts.show',$r) }}" style="color:#1d4ed8;font-weight:600;">{{ $r->receipt_number }}</a></td><td>${{ number_format($r->amount,2) }}</td><td>{{ $r->receipt_date->format('d M Y') }}</td><td>{{ $r->payment_method ?? '-' }}</td><td><a href="{{ route('receipts.pdf',$r) }}" class="btn btn-sm btn-info" target="_blank"><i class="fas fa-file-pdf"></i></a></td></tr>
            @endforeach
            </tbody></table></div>
        </div>
        @endif
    </div>
</div>
@endsection