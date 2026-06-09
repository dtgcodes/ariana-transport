@extends('layouts.app')
@section('title','Auto Recovery Jobs')
@section('page-title','Auto Recovery Jobs')
@section('header-actions')<a href="{{ route('recovery-jobs.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> New Recovery</a>@endsection
@section('content')
<div class="card">
    <div class="card-header"><span class="card-title">All Recovery Jobs</span>
        @include('components.import-export-bar', [
            'exportRoute'  => 'excel.export.recovery_jobs',
            'importRoute'  => 'excel.import.recovery_jobs',
            'templateType' => 'recovery_jobs',
        ])
        <div style="margin-top:12px;"></div>
        <form method="GET" class="search-bar">
            <div class="search-input-wrap"><i class="fas fa-search"></i><input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}"></div>
            <select name="status" class="form-control form-select" style="width:150px;"><option value="">All Status</option><option value="open" {{ request('status')=='open'?'selected':'' }}>Open</option><option value="assigned" {{ request('status')=='assigned'?'selected':'' }}>Assigned</option><option value="in_progress" {{ request('status')=='in_progress'?'selected':'' }}>In Progress</option><option value="completed" {{ request('status')=='completed'?'selected':'' }}>Completed</option></select>
            <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i></button>
            @if(request('search')||request('status'))<a href="{{ route('recovery-jobs.index') }}" class="btn btn-secondary">Clear</a>@endif
        </form>
    </div>
    <div class="table-wrapper"><table>
        <thead><tr><th>Recovery #</th><th>Customer</th><th>Vehicle</th><th>Plate</th><th>Recovery Location</th><th>Driver</th><th>Charges</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($jobs as $job)
        <tr>
            <td><a href="{{ route('recovery-jobs.show',$job) }}" style="color:#1d4ed8;font-weight:600;">{{ $job->recovery_number }}</a></td>
            <td>{{ $job->customer->customer_name ?? '-' }}</td>
            <td>{{ $job->vehicle_make }} {{ $job->vehicle_model }} {{ $job->vehicle_year }}</td>
            <td>{{ $job->plate_number ?? '-' }}</td>
            <td>{{ Str::limit($job->recovery_location,25) ?? '-' }}</td>
            <td>{{ $job->driver->driver_name ?? '-' }}</td>
            <td>${{ number_format($job->charges,2) }}</td>
            <td><span class="badge badge-{{ $job->status }}">{{ ucfirst(str_replace('_',' ',$job->status)) }}</span></td>
            <td><div style="display:flex;gap:6px;"><a href="{{ route('recovery-jobs.show',$job) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a><a href="{{ route('recovery-jobs.edit',$job) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><form method="POST" action="{{ route('recovery-jobs.destroy',$job) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></form></div></td>
        </tr>
        @empty<tr><td colspan="9"><div class="empty-state"><i class="fas fa-tow-truck"></i><h3>No Recovery Jobs</h3><a href="{{ route('recovery-jobs.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> New Recovery</a></div></td></tr>
        @endforelse
        </tbody>
    </table></div>
    @if($jobs->hasPages())<div class="pagination-wrap"><span>Showing {{ $jobs->firstItem() }}–{{ $jobs->lastItem() }} of {{ $jobs->total() }}</span>{{ $jobs->withQueryString()->links('vendor.pagination.simple-tailwind') }}</div>@endif
</div>
@endsection