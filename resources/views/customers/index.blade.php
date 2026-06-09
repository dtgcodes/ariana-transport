@extends('layouts.app')
@section('title','Customers')
@section('page-title','Customers')
@section('header-actions')
<a href="{{ route('customers.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Customer</a>
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">All Customers</span>
        @include('components.import-export-bar', [
            'exportRoute'  => 'excel.export.customers',
            'importRoute'  => 'excel.import.customers',
            'templateType' => 'customers',
        ])
        <div style="margin-top:12px;"></div>
        <form method="GET" class="search-bar">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="form-control" placeholder="Search customers..." value="{{ request('search') }}">
            </div>
            <select name="status" class="form-control form-select" style="width:140px;">
                <option value="">All Status</option>
                <option value="active" {{ request('status')=='active'?'selected':'' }}>Active</option>
                <option value="inactive" {{ request('status')=='inactive'?'selected':'' }}>Inactive</option>
            </select>
            <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i></button>
            @if(request('search') || request('status'))
            <a href="{{ route('customers.index') }}" class="btn btn-secondary">Clear</a>
            @endif
        </form>
    </div>
    <div class="table-wrapper">
        <table>
            <thead><tr><th>Code</th><th>Name</th><th>Company</th><th>Mobile</th><th>Email</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($customers as $c)
            <tr>
                <td><span style="font-weight:600;color:#1d4ed8;">{{ $c->customer_code }}</span></td>
                <td>{{ $c->customer_name }}</td>
                <td>{{ $c->company_name ?? '-' }}</td>
                <td>{{ $c->mobile ?? '-' }}</td>
                <td>{{ $c->email ?? '-' }}</td>
                <td><span class="badge badge-{{ $c->status }}">{{ ucfirst($c->status) }}</span></td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ route('customers.show', $c) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('customers.edit', $c) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <a href="{{ route('customers.statement', $c) }}" class="btn btn-sm btn-secondary"><i class="fas fa-file-invoice"></i></a>
                        <form method="POST" action="{{ route('customers.destroy', $c) }}" onsubmit="return confirm('Delete this customer?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7"><div class="empty-state"><i class="fas fa-users"></i><h3>No Customers Found</h3><p>Add your first customer to get started.</p><a href="{{ route('customers.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Customer</a></div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($customers->hasPages())
    <div class="pagination-wrap">
        <span>Showing {{ $customers->firstItem() }}–{{ $customers->lastItem() }} of {{ $customers->total() }}</span>
        {{ $customers->withQueryString()->links('vendor.pagination.simple-tailwind') }}
    </div>
    @endif
</div>
@endsection