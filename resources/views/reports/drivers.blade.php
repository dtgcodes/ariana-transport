@extends('layouts.app')
@section('title','Driver Report')
@section('page-title','Driver Report')
@section('content')
<div class="card">
    <div class="card-header"><span class="card-title">Driver Activity Report</span><a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a></div>
    <div class="table-wrapper"><table><thead><tr><th>Driver</th><th>Mobile</th><th>Export Jobs</th><th>Import Jobs</th><th>Transport Jobs</th><th>Recovery Jobs</th><th>Total</th><th>License Expiry</th><th>Status</th></tr></thead><tbody>
    @forelse($drivers as $d)<tr><td style="font-weight:600;">{{ $d->driver_name }}</td><td>{{ $d->mobile ?? '-' }}</td><td>{{ $d->export_jobs_count }}</td><td>{{ $d->import_jobs_count }}</td><td>{{ $d->vehicle_transport_jobs_count }}</td><td>{{ $d->recovery_jobs_count }}</td><td style="font-weight:700;">{{ $d->export_jobs_count + $d->import_jobs_count + $d->vehicle_transport_jobs_count + $d->recovery_jobs_count }}</td><td>{{ $d->license_expiry?->format('d M Y') ?? '-' }}</td><td><span class="badge badge-{{ $d->status }}">{{ ucfirst($d->status) }}</span></td></tr>
    @empty<tr><td colspan="9" style="text-align:center;color:#94a3b8;padding:20px;">No drivers</td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection