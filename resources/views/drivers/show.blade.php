@extends('layouts.app')
@section('title','Driver Details')
@section('page-title','Driver Details')
@section('content')
<div class="card" style="max-width:1000px;">
    <div class="card-header"><span class="card-title">{{ $driver->driver_name }}</span><div style="display:flex;gap:8px;"><a href="{{ route('drivers.edit',$driver) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a><a href="{{ route('drivers.index') }}" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i></a></div></div>
    <div class="card-body">
        @if($driver->license_expiry && $driver->license_expiry->isPast())
            <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:12px 16px;margin-bottom:16px;color:#dc2626;font-weight:600;"><i class="fas fa-exclamation-triangle"></i> CDL License has EXPIRED ({{ $driver->license_expiry->format('M d, Y') }})</div>
        @endif
        @if($driver->medical_cert_expiry && $driver->medical_cert_expiry->isPast())
            <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:12px 16px;margin-bottom:16px;color:#dc2626;font-weight:600;"><i class="fas fa-exclamation-triangle"></i> DOT Medical Certificate has EXPIRED ({{ $driver->medical_cert_expiry->format('M d, Y') }})</div>
        @endif
        @if($driver->twic_expiry && $driver->twic_expiry->isPast())
            <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:12px 16px;margin-bottom:16px;color:#dc2626;font-weight:600;"><i class="fas fa-exclamation-triangle"></i> TWIC Card has EXPIRED ({{ $driver->twic_expiry->format('M d, Y') }})</div>
        @endif
        <div class="grid grid-2">
            <div>
                <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:0 0 10px;">Personal</div>
                <div class="detail-row"><span class="detail-label">Phone</span><span class="detail-value">{{ $driver->mobile ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">State</span><span class="detail-value">{{ $driver->state ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Address</span><span class="detail-value">{{ $driver->address ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Status</span><span class="detail-value"><span class="badge badge-{{ $driver->status }}">{{ ucfirst($driver->status) }}</span></span></div>
                <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 10px;">CDL & Compliance</div>
                <div class="detail-row"><span class="detail-label">CDL Number</span><span class="detail-value">{{ $driver->license_number ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">CDL Class</span><span class="detail-value">{{ $driver->cdl_class ? 'Class '.$driver->cdl_class : '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">CDL Expiry</span><span class="detail-value">{{ $driver->license_expiry?->format('M d, Y') ?? '-' }} @if($driver->license_expiry && $driver->license_expiry->isPast())<span class="badge badge-overdue">Expired</span>@elseif($driver->isLicenseExpiringSoon())<span class="badge badge-partially_paid">Expiring Soon</span>@endif</span></div>
                <div class="detail-row"><span class="detail-label">DOT Medical Cert Expiry</span><span class="detail-value">{{ $driver->medical_cert_expiry?->format('M d, Y') ?? '-' }} @if($driver->medical_cert_expiry && $driver->medical_cert_expiry->isPast())<span class="badge badge-overdue">Expired</span>@elseif($driver->isMedicalCertExpiringSoon())<span class="badge badge-partially_paid">Expiring Soon</span>@endif</span></div>
                <div class="detail-row"><span class="detail-label">TWIC Card #</span><span class="detail-value">{{ $driver->twic_card_number ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">TWIC Expiry</span><span class="detail-value">{{ $driver->twic_expiry?->format('M d, Y') ?? '-' }} @if($driver->twic_expiry && $driver->twic_expiry->isPast())<span class="badge badge-overdue">Expired</span>@elseif($driver->isTwicExpiringSoon())<span class="badge badge-partially_paid">Expiring Soon</span>@endif</span></div>
                <div class="detail-row"><span class="detail-label">DOT Driver ID</span><span class="detail-value">{{ $driver->dot_id ?? '-' }}</span></div>
            </div>
            <div>
                <div class="stats-grid" style="grid-template-columns:repeat(2,1fr);gap:12px;">
                    <div class="stat-card" style="padding:14px;"><div class="stat-icon" style="width:36px;height:36px;background:#dbeafe;color:#1d4ed8;font-size:16px;border-radius:8px;"><i class="fas fa-ship"></i></div><div class="stat-info"><div class="stat-value" style="font-size:20px;">{{ $driver->exportJobs->count() }}</div><div class="stat-label">Export Jobs</div></div></div>
                    <div class="stat-card" style="padding:14px;"><div class="stat-icon" style="width:36px;height:36px;background:#fef9c3;color:#a16207;font-size:16px;border-radius:8px;"><i class="fas fa-boxes-stacked"></i></div><div class="stat-info"><div class="stat-value" style="font-size:20px;">{{ $driver->importJobs->count() }}</div><div class="stat-label">Import Jobs</div></div></div>
                    <div class="stat-card" style="padding:14px;"><div class="stat-icon" style="width:36px;height:36px;background:#dcfce7;color:#16a34a;font-size:16px;border-radius:8px;"><i class="fas fa-car-side"></i></div><div class="stat-info"><div class="stat-value" style="font-size:20px;">{{ $driver->vehicleTransportJobs->count() }}</div><div class="stat-label">Transport Jobs</div></div></div>
                    <div class="stat-card" style="padding:14px;"><div class="stat-icon" style="width:36px;height:36px;background:#ffedd5;color:#ea580c;font-size:16px;border-radius:8px;"><i class="fas fa-tow-truck"></i></div><div class="stat-info"><div class="stat-value" style="font-size:20px;">{{ $driver->recoveryJobs->count() }}</div><div class="stat-label">Recovery Jobs</div></div></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
