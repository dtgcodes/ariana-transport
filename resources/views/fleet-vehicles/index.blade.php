@extends('layouts.app')
@section('title','Fleet Vehicles')
@section('page-title','Fleet Vehicles')
@section('header-actions')<a href="{{ route('fleet-vehicles.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Vehicle</a>@endsection
@section('content')
<div class="card">
    <div class="card-header"><span class="card-title">All Vehicles</span>
        @include('components.import-export-bar', [
            'exportRoute'  => 'excel.export.fleet',
            'importRoute'  => 'excel.import.fleet',
            'templateType' => 'fleet_vehicles',
        ])
        <div style="margin-top:12px;"></div>
        <form method="GET" class="search-bar">
            <div class="search-input-wrap"><i class="fas fa-search"></i><input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}"></div>
            <select name="status" class="form-control form-select" style="width:150px;"><option value="">All Status</option><option value="active" {{ request('status')=='active'?'selected':'' }}>Active</option><option value="inactive" {{ request('status')=='inactive'?'selected':'' }}>Inactive</option><option value="maintenance" {{ request('status')=='maintenance'?'selected':'' }}>Maintenance</option></select>
            <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i></button>
        </form>
    </div>
    <div class="table-wrapper"><table>
        <thead><tr><th>Vehicle #</th><th>Plate</th><th>Make/Model</th><th>Year</th><th>Insurance Expiry</th><th>Registration Expiry</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($vehicles as $v)
        <tr>
            <td style="font-weight:600;">{{ $v->vehicle_number }}</td>
            <td>{{ $v->plate_number }}</td>
            <td>{{ $v->make }} {{ $v->model }}</td>
            <td>{{ $v->year ?? '-' }}</td>
            <td>{{ $v->insurance_expiry?->format('d M Y') ?? '-' }} @if($v->insurance_expiry && $v->insurance_expiry->isPast())<span class="badge badge-overdue">Expired</span>@elseif($v->isInsuranceExpiringSoon())<span class="badge badge-pending">Expiring</span>@endif</td>
            <td>{{ $v->registration_expiry?->format('d M Y') ?? '-' }} @if($v->registration_expiry && $v->registration_expiry->isPast())<span class="badge badge-overdue">Expired</span>@elseif($v->isRegistrationExpiringSoon())<span class="badge badge-pending">Expiring</span>@endif</td>
            <td><span class="badge badge-{{ $v->status }}">{{ ucfirst($v->status) }}</span></td>
            <td><div style="display:flex;gap:6px;"><a href="{{ route('fleet-vehicles.show',$v) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a><a href="{{ route('fleet-vehicles.edit',$v) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><form method="POST" action="{{ route('fleet-vehicles.destroy',$v) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></form></div></td>
        </tr>
        @empty<tr><td colspan="8"><div class="empty-state"><i class="fas fa-truck-moving"></i><h3>No Vehicles Found</h3><a href="{{ route('fleet-vehicles.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Vehicle</a></div></td></tr>
        @endforelse
        </tbody>
    </table></div>
    @if($vehicles->hasPages())<div class="pagination-wrap"><span>Showing {{ $vehicles->firstItem() }}–{{ $vehicles->lastItem() }} of {{ $vehicles->total() }}</span>{{ $vehicles->withQueryString()->links('vendor.pagination.simple-tailwind') }}</div>@endif
</div>
@endsection