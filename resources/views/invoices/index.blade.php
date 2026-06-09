@extends('layouts.app')
@section('title','Invoices')
@section('page-title','Invoices')
@section('header-actions')<a href="{{ route('invoices.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> New Invoice</a>@endsection
@section('content')
<div class="card">
    <div class="card-header"><span class="card-title">All Invoices</span>
        <form method="GET" class="search-bar">
            <div class="search-input-wrap"><i class="fas fa-search"></i><input type="text" name="search" class="form-control" placeholder="Invoice number..." value="{{ request('search') }}"></div>
            <select name="status" class="form-control form-select" style="width:150px;"><option value="">All Status</option><option value="draft" {{ request('status')=='draft'?'selected':'' }}>Draft</option><option value="sent" {{ request('status')=='sent'?'selected':'' }}>Sent</option><option value="paid" {{ request('status')=='paid'?'selected':'' }}>Paid</option><option value="overdue" {{ request('status')=='overdue'?'selected':'' }}>Overdue</option><option value="cancelled" {{ request('status')=='cancelled'?'selected':'' }}>Cancelled</option></select>
            <select name="customer_id" class="form-control form-select" style="width:180px;"><option value="">All Customers</option>@foreach($customers as $c)<option value="{{ $c->id }}" {{ request('customer_id')==$c->id?'selected':'' }}>{{ $c->customer_name }}</option>@endforeach</select>
            <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i></button>
            @if(request()->hasAny(['search','status','customer_id']))<a href="{{ route('invoices.index') }}" class="btn btn-secondary">Clear</a>@endif
        </form>
    </div>
    <div class="table-wrapper"><table>
        <thead><tr><th>Invoice #</th><th>Customer</th><th>Job Type</th><th>Date</th><th>Due Date</th><th>Total</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($invoices as $inv)
        <tr>
            <td><a href="{{ route('invoices.show',$inv) }}" style="color:#1d4ed8;font-weight:600;">{{ $inv->invoice_number }}</a></td>
            <td>{{ $inv->customer->customer_name ?? '-' }}</td>
            <td><span style="text-transform:capitalize;">{{ str_replace('_',' ',$inv->job_type) }}</span></td>
            <td>{{ $inv->invoice_date->format('d M Y') }}</td>
            <td>{{ $inv->due_date?->format('d M Y') ?? '-' }}</td>
            <td style="font-weight:600;">${{ number_format($inv->total_amount,2) }}</td>
            <td><span class="badge badge-{{ $inv->status }}">{{ ucfirst($inv->status) }}</span></td>
            <td><div style="display:flex;gap:6px;"><a href="{{ route('invoices.show',$inv) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a><a href="{{ route('invoices.pdf',$inv) }}" class="btn btn-sm btn-secondary" target="_blank"><i class="fas fa-file-pdf"></i></a><a href="{{ route('invoices.edit',$inv) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><form method="POST" action="{{ route('invoices.destroy',$inv) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></form></div></td>
        </tr>
        @empty<tr><td colspan="8"><div class="empty-state"><i class="fas fa-file-invoice-dollar"></i><h3>No Invoices Found</h3><a href="{{ route('invoices.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> New Invoice</a></div></td></tr>
        @endforelse
        </tbody>
    </table></div>
    @if($invoices->hasPages())<div class="pagination-wrap"><span>Showing {{ $invoices->firstItem() }}–{{ $invoices->lastItem() }} of {{ $invoices->total() }}</span>{{ $invoices->withQueryString()->links('vendor.pagination.simple-tailwind') }}</div>@endif
</div>
@endsection