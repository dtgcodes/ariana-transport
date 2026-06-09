@extends('layouts.app')
@section('title','Drivers')
@section('page-title','Drivers')
@section('header-actions')<a href="{{ route('drivers.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Driver</a>@endsection
@section('content')
<div class="card">
    <div class="card-header"><span class="card-title">All Drivers</span>
        @include('components.import-export-bar', [
            'exportRoute'  => 'excel.export.drivers',
            'importRoute'  => 'excel.import.drivers',
            'templateType' => 'drivers',
        ])
        <div style="margin-top:12px;"></div>
        <form method="GET" class="search-bar">
            <div class="search-input-wrap"><i class="fas fa-search"></i><input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}"></div>
            <select name="status" class="form-control form-select" style="width:140px;"><option value="">All</option><option value="active" {{ request('status')=='active'?'selected':'' }}>Active</option><option value="inactive" {{ request('status')=='inactive'?'selected':'' }}>Inactive</option></select>
            <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i></button>
            @if(request('search')||request('status'))<a href="{{ route('drivers.index') }}" class="btn btn-secondary">Clear</a>@endif
        </form>
    </div>
    <div class="table-wrapper"><table>
        <thead><tr><th>Name</th><th>Mobile</th><th>License #</th><th>License Expiry</th><th>Emirates ID</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($drivers as $d)
        <tr>
            <td style="font-weight:600;">{{ $d->driver_name }}</td>
            <td>{{ $d->mobile ?? '-' }}</td>
            <td>{{ $d->license_number ?? '-' }}</td>
            <td>
                {{ $d->license_expiry?->format('d M Y') ?? '-' }}
                @if($d->license_expiry && $d->license_expiry->isPast())<span class="badge badge-overdue" style="margin-left:4px;">Expired</span>@elseif($d->isLicenseExpiringSoon())<span class="badge badge-pending" style="margin-left:4px;">Expiring</span>@endif
            </td>
            <td>{{ $d->emirates_id ?? '-' }}</td>
            <td><span class="badge badge-{{ $d->status }}">{{ ucfirst($d->status) }}</span></td>
            <td><div style="display:flex;gap:6px;"><a href="{{ route('drivers.show',$d) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a><a href="{{ route('drivers.edit',$d) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><form method="POST" action="{{ route('drivers.destroy',$d) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></form></div></td>
        </tr>
        @empty<tr><td colspan="7"><div class="empty-state"><i class="fas fa-id-card"></i><h3>No Drivers Found</h3><a href="{{ route('drivers.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Driver</a></div></td></tr>
        @endforelse
        </tbody>
    </table></div>
    @if($drivers->hasPages())<div class="pagination-wrap"><span>Showing {{ $drivers->firstItem() }}–{{ $drivers->lastItem() }} of {{ $drivers->total() }}</span>{{ $drivers->withQueryString()->links('vendor.pagination.simple-tailwind') }}</div>@endif
</div>
@endsection