@extends('layouts.app')
@section('title','Vehicle Transport Jobs')
@section('page-title','Vehicle Transport Jobs')
@section('header-actions')<a href="{{ route('vehicle-transport-jobs.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> New Job</a>@endsection
@section('content')
<div class="card">
    <div class="card-header"><span class="card-title">All Vehicle Transport Jobs</span>
        <div style='display:flex;gap:8px;flex-wrap:wrap;'><a href="{{ route('excel.export.vehicle_transport') }}" class="btn btn-success btn-sm"><i class="fas fa-file-excel"></i> Export Excel</a></div><div style='margin-top:12px;'></div>
        <form method="GET" class="search-bar">
            <div class="search-input-wrap"><i class="fas fa-search"></i><input type="text" name="search" class="form-control" placeholder="Search VIN, job#..." value="{{ request('search') }}"></div>
            <select name="status" class="form-control form-select" style="width:150px;"><option value="">All Status</option><option value="scheduled" {{ request('status')=='scheduled'?'selected':'' }}>Scheduled</option><option value="picked_up" {{ request('status')=='picked_up'?'selected':'' }}>Picked Up</option><option value="in_transit" {{ request('status')=='in_transit'?'selected':'' }}>In Transit</option><option value="delivered" {{ request('status')=='delivered'?'selected':'' }}>Delivered</option></select>
            <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i></button>
            @if(request('search')||request('status'))<a href="{{ route('vehicle-transport-jobs.index') }}" class="btn btn-secondary">Clear</a>@endif
        </form>
    </div>
    <div class="table-wrapper"><table>
        <thead><tr><th>Job #</th><th>Customer</th><th>Vehicle</th><th>VIN</th><th>Pickup</th><th>Delivery</th><th>Driver</th><th>Charges</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($jobs as $job)
        <tr>
            <td><a href="{{ route('vehicle-transport-jobs.show',$job) }}" style="color:#1d4ed8;font-weight:600;">{{ $job->job_number }}</a></td>
            <td>{{ $job->customer->customer_name ?? '-' }}</td>
            <td>{{ $job->vehicle_make }} {{ $job->vehicle_model }} {{ $job->vehicle_year }}</td>
            <td>{{ $job->vin ?? '-' }}</td>
            <td>{{ Str::limit($job->pickup_location,20) ?? '-' }}</td>
            <td>{{ Str::limit($job->delivery_location,20) ?? '-' }}</td>
            <td>{{ $job->driver->driver_name ?? '-' }}</td>
            <td>${{ number_format($job->charges,2) }}</td>
            <td><span class="badge badge-{{ $job->status }}">{{ ucfirst(str_replace('_',' ',$job->status)) }}</span></td>
            <td><div style="display:flex;gap:6px;"><a href="{{ route('vehicle-transport-jobs.show',$job) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a><a href="{{ route('vehicle-transport-jobs.edit',$job) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><form method="POST" action="{{ route('vehicle-transport-jobs.destroy',$job) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></form></div></td>
        </tr>
        @empty<tr><td colspan="10"><div class="empty-state"><i class="fas fa-car-side"></i><h3>No Vehicle Transport Jobs</h3><a href="{{ route('vehicle-transport-jobs.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> New Job</a></div></td></tr>
        @endforelse
        </tbody>
    </table></div>
    @if($jobs->hasPages())<div class="pagination-wrap"><span>Showing {{ $jobs->firstItem() }}–{{ $jobs->lastItem() }} of {{ $jobs->total() }}</span>{{ $jobs->withQueryString()->links('vendor.pagination.simple-tailwind') }}</div>@endif
</div>
@endsection