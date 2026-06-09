@extends('layouts.app')
@section('title','Vehicle Details')
@section('page-title','Vehicle Details')
@section('content')
@php $v = $fleetVehicle; @endphp
<div class="grid grid-2" style="margin-bottom:20px;">
    <div class="card">
        <div class="card-header"><span class="card-title">{{ $v->vehicle_number }}</span><div style="display:flex;gap:8px;"><a href="{{ route('fleet-vehicles.edit',$v) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a><a href="{{ route('fleet-vehicles.maintenance.create',$v) }}" class="btn btn-sm btn-success"><i class="fas fa-wrench"></i> Add Maintenance</a><a href="{{ route('fleet-vehicles.index') }}" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i></a></div></div>
        <div class="card-body">
            @if($v->dot_inspection_expiry && $v->dot_inspection_expiry->isPast())
                <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:6px;padding:10px 14px;margin-bottom:12px;color:#dc2626;font-weight:600;font-size:13px;"><i class="fas fa-exclamation-triangle"></i> DOT Inspection EXPIRED ({{ $v->dot_inspection_expiry->format('M d, Y') }})</div>
            @endif
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:0 0 10px;">Identity</div>
            <div class="detail-row"><span class="detail-label">Vehicle Number</span><span class="detail-value" style="font-weight:700;">{{ $v->vehicle_number }}</span></div>
            <div class="detail-row"><span class="detail-label">Plate Number</span><span class="detail-value">{{ $v->plate_number }}</span></div>
            <div class="detail-row"><span class="detail-label">VIN</span><span class="detail-value">{{ $v->vin ?? '-' }}</span></div>
            <div class="detail-row"><span class="detail-label">USDOT Number</span><span class="detail-value">{{ $v->usdot_number ?? '-' }}</span></div>
            <div class="detail-row"><span class="detail-label">Vehicle Type</span><span class="detail-value">{{ $v->vehicle_type ?? '-' }}</span></div>
            <div class="detail-row"><span class="detail-label">State Registered</span><span class="detail-value">{{ $v->state_registered ?? '-' }}</span></div>
            <div class="detail-row"><span class="detail-label">Make / Model</span><span class="detail-value">{{ $v->make }} {{ $v->model }}</span></div>
            <div class="detail-row"><span class="detail-label">Year</span><span class="detail-value">{{ $v->year ?? '-' }}</span></div>
            <div class="detail-row"><span class="detail-label">Gross Vehicle Weight</span><span class="detail-value">{{ $v->gross_vehicle_weight ? number_format($v->gross_vehicle_weight).' lbs' : '-' }}</span></div>
            <div class="detail-row"><span class="detail-label">Status</span><span class="detail-value"><span class="badge badge-{{ $v->status }}">{{ ucfirst($v->status) }}</span></span></div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 10px;">Compliance Dates</div>
            <div class="detail-row"><span class="detail-label">Insurance Expiry</span><span class="detail-value">{{ $v->insurance_expiry?->format('M d, Y') ?? '-' }}@if($v->isInsuranceExpiringSoon())<span class="badge badge-partially_paid" style="margin-left:6px;">Expiring Soon</span>@endif</span></div>
            <div class="detail-row"><span class="detail-label">Registration Expiry</span><span class="detail-value">{{ $v->registration_expiry?->format('M d, Y') ?? '-' }}@if($v->isRegistrationExpiringSoon())<span class="badge badge-partially_paid" style="margin-left:6px;">Expiring Soon</span>@endif</span></div>
            <div class="detail-row"><span class="detail-label">DOT Annual Inspection</span><span class="detail-value">{{ $v->dot_inspection_expiry?->format('M d, Y') ?? '-' }}@if($v->isDotInspectionExpiringSoon())<span class="badge badge-partially_paid" style="margin-left:6px;">Expiring Soon</span>@endif</span></div>
            <div class="detail-row"><span class="detail-label">IFTA Sticker Expiry</span><span class="detail-value">{{ $v->ifta_sticker_expiry?->format('M d, Y') ?? '-' }}@if($v->isIftaExpiringSoon())<span class="badge badge-partially_paid" style="margin-left:6px;">Expiring Soon</span>@endif</span></div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><span class="card-title">Maintenance History</span></div>
        <div class="table-wrapper"><table>
            <thead><tr><th>Date</th><th>Type</th><th>Cost</th></tr></thead>
            <tbody>
            @forelse($v->maintenanceRecords as $m)
            <tr><td>{{ $m->maintenance_date->format('M d, Y') }}</td><td>{{ $m->maintenance_type }}</td><td>${{ number_format($m->cost,2) }}</td></tr>
            @empty<tr><td colspan="3" style="text-align:center;color:#94a3b8;padding:20px;">No records</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </div>
</div>
@include('components.photo-panel', ['model' => $fleetVehicle, 'modelType' => 'App\\Models\\FleetVehicle'])
@endsection
