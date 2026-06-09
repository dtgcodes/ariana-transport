@extends('layouts.app')
@section('title','Receipts')
@section('page-title','Receipts')
@section('content')
<div class="card">
    <div class="card-header"><span class="card-title">All Receipts</span>
        <form method="GET" class="search-bar"><div class="search-input-wrap"><i class="fas fa-search"></i><input type="text" name="search" class="form-control" placeholder="Receipt number..." value="{{ request('search') }}"></div><button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i></button></form>
    </div>
    <div class="table-wrapper"><table>
        <thead><tr><th>Receipt #</th><th>Customer</th><th>Invoice</th><th>Amount</th><th>Date</th><th>Method</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($receipts as $r)
        <tr>
            <td><a href="{{ route('receipts.show',$r) }}" style="color:#1d4ed8;font-weight:600;">{{ $r->receipt_number }}</a></td>
            <td>{{ $r->customer->customer_name ?? '-' }}</td>
            <td>{{ $r->payment->invoice->invoice_number ?? '-' }}</td>
            <td style="font-weight:600;color:#16a34a;">${{ number_format($r->amount,2) }}</td>
            <td>{{ $r->receipt_date->format('d M Y') }}</td>
            <td>{{ $r->payment_method ? ucfirst(str_replace('_',' ',$r->payment_method)) : '-' }}</td>
            <td><div style="display:flex;gap:6px;"><a href="{{ route('receipts.show',$r) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a><a href="{{ route('receipts.pdf',$r) }}" class="btn btn-sm btn-secondary" target="_blank"><i class="fas fa-file-pdf"></i></a></div></td>
        </tr>
        @empty<tr><td colspan="7"><div class="empty-state"><i class="fas fa-receipt"></i><h3>No Receipts</h3><p>Receipts are generated automatically when payments are recorded.</p></div></td></tr>
        @endforelse
        </tbody>
    </table></div>
    @if($receipts->hasPages())<div class="pagination-wrap"><span>Showing {{ $receipts->firstItem() }}–{{ $receipts->lastItem() }} of {{ $receipts->total() }}</span>{{ $receipts->withQueryString()->links('vendor.pagination.simple-tailwind') }}</div>@endif
</div>
@endsection