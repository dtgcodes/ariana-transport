@extends('layouts.app')
@section('title','Yards / Storage Locations')
@section('page-title','Yards & Storage Locations')
@section('header-actions')
<a href="{{ route('yards.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Yard</a>
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">All Yards / Storage Locations</span>
        <form method="GET" class="search-bar">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="form-control" placeholder="Search yards..." value="{{ request('search') }}">
            </div>
            <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i></button>
            @if(request('search'))
            <a href="{{ route('yards.index') }}" class="btn btn-secondary">Clear</a>
            @endif
        </form>
    </div>
    @if(session('success'))
        <div style="background:#dcfce7;border:1px solid #bbf7d0;border-radius:8px;padding:10px 14px;margin:14px;color:#16a34a;font-weight:600;font-size:13px;"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    <div class="table-wrapper">
        <table>
            <thead><tr><th>Name</th><th>Address</th><th>City</th><th>County</th><th>State</th><th>ZIP</th><th>Phone</th><th>Daily Rate</th><th>Status</th><th>Recovery Jobs</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($yards as $y)
            <tr>
                <td style="font-weight:600;">{{ $y->name }}</td>
                <td>{{ $y->address ?? '-' }}</td>
                <td>{{ $y->city ?? '-' }}</td>
                <td>{{ $y->county ?? '-' }}</td>
                <td>{{ $y->state ?? '-' }}</td>
                <td>{{ $y->zip ?? '-' }}</td>
                <td>{{ $y->phone ?? '-' }}</td>
                <td>{{ $y->daily_rate ? '$'.number_format($y->daily_rate,2) : '-' }}</td>
                <td><span class="badge badge-{{ $y->status }}">{{ ucfirst($y->status) }}</span></td>
                <td>{{ $y->recovery_jobs_count }}</td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ route('yards.show', $y) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('yards.edit', $y) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('yards.destroy', $y) }}" onsubmit="return confirm('Delete this yard?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="11"><div class="empty-state"><i class="fas fa-warehouse"></i><h3>No Yards Found</h3><p>Add your first storage yard / impound lot to get started.</p><a href="{{ route('yards.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Yard</a></div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($yards->hasPages())
    <div class="pagination-wrap">
        <span>Showing {{ $yards->firstItem() }}–{{ $yards->lastItem() }} of {{ $yards->total() }}</span>
        {{ $yards->withQueryString()->links('vendor.pagination.simple-tailwind') }}
    </div>
    @endif
</div>
@endsection
