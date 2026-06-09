@extends('layouts.app')
@section('title','Payments')
@section('page-title','Payments')
@section('header-actions')
<a href="{{ route('excel.export.payments') }}" class="btn btn-success"><i class="fas fa-file-excel"></i> Export Excel</a>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><span class="card-title">All Payments</span>
        <form method="GET" class="search-bar">
            <div class="search-input-wrap"><i class="fas fa-search"></i><input type="text" name="search" class="form-control" placeholder="Invoice number..." value="{{ request('search') }}"></div>
            <select name="status" class="form-control form-select" style="width:160px;"><option value="">All Status</option><option value="unpaid" {{ request('status')=='unpaid'?'selected':'' }}>Unpaid</option><option value="partially_paid" {{ request('status')=='partially_paid'?'selected':'' }}>Partially Paid</option><option value="paid" {{ request('status')=='paid'?'selected':'' }}>Paid</option><option value="overdue" {{ request('status')=='overdue'?'selected':'' }}>Overdue</option></select>
            <select name="customer_id" class="form-control form-select" style="width:180px;"><option value="">All Customers</option>@foreach($customers as $c)<option value="{{ $c->id }}" {{ request('customer_id')==$c->id?'selected':'' }}>{{ $c->customer_name }}</option>@endforeach</select>
            <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i></button>
        </form>
    </div>
    <div class="table-wrapper"><table>
        <thead><tr><th>Invoice #</th><th>Customer</th><th>Total</th><th>Received</th><th>Balance</th><th>Payment Date</th><th>Method</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($payments as $p)
        <tr>
            <td><a href="{{ route('invoices.show',$p->invoice) }}" style="color:#1d4ed8;font-weight:600;">{{ $p->invoice->invoice_number }}</a></td>
            <td>{{ $p->customer->customer_name ?? '-' }}</td>
            <td>${{ number_format($p->total_amount,2) }}</td>
            <td style="color:#16a34a;font-weight:600;">${{ number_format($p->received_amount,2) }}</td>
            <td style="color:#dc2626;font-weight:600;">${{ number_format($p->remaining_balance,2) }}</td>
            <td>{{ $p->payment_date?->format('d M Y') ?? '-' }}</td>
            <td>{{ $p->payment_method ? ucfirst(str_replace('_',' ',$p->payment_method)) : '-' }}</td>
            <td><span class="badge badge-{{ $p->status }}">{{ ucfirst(str_replace('_',' ',$p->status)) }}</span></td>
            <td><div style="display:flex;gap:6px;"><a href="{{ route('payments.show',$p) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>@if($p->status !== 'paid')<a href="{{ route('payments.edit',$p) }}" class="btn btn-sm btn-success"><i class="fas fa-credit-card"></i></a>@endif</div></td>
        </tr>
        @empty<tr><td colspan="9"><div class="empty-state"><i class="fas fa-credit-card"></i><h3>No Payments</h3><p>Payments are created automatically with invoices.</p></div></td></tr>
        @endforelse
        </tbody>
    </table></div>
    @if($payments->hasPages())<div class="pagination-wrap"><span>Showing {{ $payments->firstItem() }}–{{ $payments->lastItem() }} of {{ $payments->total() }}</span>{{ $payments->withQueryString()->links('vendor.pagination.simple-tailwind') }}</div>@endif
</div>
@endsection