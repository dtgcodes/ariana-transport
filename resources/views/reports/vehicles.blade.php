@extends('layouts.app')
@section('title','Vehicle Utilization')
@section('page-title','Vehicle Utilization Report')
@section('content')
<div class="card">
    <div class="card-header"><span class="card-title">Vehicle Utilization Report</span><a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a></div>
    <div class="table-wrapper"><table><thead><tr><th>Vehicle #</th><th>Plate</th><th>Make/Model</th><th>Insurance Expiry</th><th>Registration Expiry</th><th>Maintenance Count</th><th>Maint. Cost</th><th>Status</th></tr></thead><tbody>
    @forelse($vehicles as $v)<tr><td style="font-weight:600;">{{ $v->vehicle_number }}</td><td>{{ $v->plate_number }}</td><td>{{ $v->make }} {{ $v->model }}</td><td>{{ $v->insurance_expiry?->format('d M Y') ?? '-' }} @if($v->insurance_expiry && $v->insurance_expiry->isPast())<span class="badge badge-overdue">Exp</span>@endif</td><td>{{ $v->registration_expiry?->format('d M Y') ?? '-' }}</td><td>{{ $v->maintenance_records_count }}</td><td>${{ number_format($v->maintenanceRecords->sum('cost'),2) }}</td><td><span class="badge badge-{{ $v->status }}">{{ ucfirst($v->status) }}</span></td></tr>
    @empty<tr><td colspan="8" style="text-align:center;color:#94a3b8;padding:20px;">No vehicles</td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection