@extends('layouts.app')
@section('title','Documents')
@section('page-title','Documents')
@section('content')
<div class="card">
    <div class="card-header"><span class="card-title">All Documents</span>
        <form method="GET" class="search-bar"><div class="search-input-wrap"><i class="fas fa-search"></i><input type="text" name="search" class="form-control" placeholder="Document name..." value="{{ request('search') }}"></div><select name="type" class="form-control form-select" style="width:160px;"><option value="">All Types</option><option value="license">License</option><option value="registration">Registration</option><option value="insurance">Insurance</option><option value="delivery_note">Delivery Note</option><option value="pod">POD</option><option value="customer_doc">Customer Doc</option><option value="vehicle_photo">Vehicle Photo</option></select><button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i></button></form>
    </div>
    <div class="table-wrapper"><table>
        <thead><tr><th>Name</th><th>Type</th><th>Related To</th><th>Size</th><th>Uploaded</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($documents as $d)
        <tr>
            <td style="font-weight:600;">{{ $d->document_name }}</td>
            <td>{{ ucwords(str_replace('_',' ',$d->document_type)) }}</td>
            <td>{{ class_basename($d->documentable_type) }} #{{ $d->documentable_id }}</td>
            <td>{{ $d->file_size ? number_format($d->file_size/1024,1).' KB' : '-' }}</td>
            <td>{{ $d->created_at->format('d M Y') }}</td>
            <td><div style="display:flex;gap:6px;"><a href="{{ route('documents.show',$d) }}" class="btn btn-sm btn-info"><i class="fas fa-download"></i></a><form method="POST" action="{{ route('documents.destroy',$d) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></form></div></td>
        </tr>
        @empty<tr><td colspan="6"><div class="empty-state"><i class="fas fa-folder-open"></i><h3>No Documents</h3><p>Documents can be uploaded from job and driver detail pages.</p></div></td></tr>
        @endforelse
        </tbody>
    </table></div>
    @if($documents->hasPages())<div class="pagination-wrap"><span>Showing {{ $documents->firstItem() }}–{{ $documents->lastItem() }} of {{ $documents->total() }}</span>{{ $documents->withQueryString()->links('vendor.pagination.simple-tailwind') }}</div>@endif
</div>
@endsection