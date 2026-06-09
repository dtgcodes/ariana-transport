@extends('layouts.app')
@section('title','Export Jobs Report')
@section('page-title','Export Jobs Report')
@section('content')
<div class="card">
    <div class="card-header"><span class="card-title">Export Container Jobs Report</span>
        <form method="GET" class="search-bar">
            <input type="date" name="date_from" class="form-control" style="width:150px;" value="{{ request('date_from') }}" placeholder="From">
            <input type="date" name="date_to" class="form-control" style="width:150px;" value="{{ request('date_to') }}" placeholder="To">
            <select name="status" class="form-control form-select" style="width:140px;"><option value="">All</option><option value="pending">Pending</option><option value="in_transit">In Transit</option><option value="delivered">Delivered</option><option value="closed">Closed</option></select>
            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
            <a href="{{ route('reports.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
        </form>
    </div>
    <div class="card-body"><div style="font-size:13px;color:#64748b;">Total Jobs: <strong>{{ $jobs->count() }}</strong> | Total Revenue: <strong>${{ number_format($jobs->sum('charges'),2) }}</strong></div></div>
    <div class="table-wrapper"><table>
        <thead><tr><th>Job #</th><th>Customer</th><th>Container #</th><th>Driver</th><th>Charges</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
        @forelse($jobs as $j)
        <tr><td>{{ $j->job_number }}</td><td>{{ $j->customer->customer_name ?? '-' }}</td><td>{{ $j->container_number ?? '-' }}</td><td>{{ $j->driver->driver_name ?? '-' }}</td><td>${{ number_format($j->charges,2) }}</td><td><span class="badge badge-{{ $j->status }}">{{ ucfirst(str_replace('_',' ',$j->status)) }}</span></td><td>{{ $j->created_at->format('d M Y') }}</td></tr>
        @empty<tr><td colspan="7" style="text-align:center;color:#94a3b8;padding:20px;">No data</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>
@endsection