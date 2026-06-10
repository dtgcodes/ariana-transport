@extends('layouts.app')
@section('title','Recovery Job Details')
@section('page-title','Recovery Job Details')
@section('content')
@php $j = $recoveryJob; @endphp
<div class="card" style="max-width:1000px;">
    <div class="card-header"><span class="card-title">{{ $j->recovery_number }}</span><div style="display:flex;gap:8px;"><a href="{{ route('recovery-jobs.edit',$j) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a><a href="{{ route('invoices.create',['job_type'=>'recovery','job_id'=>$j->id]) }}" class="btn btn-sm btn-success"><i class="fas fa-file-invoice-dollar"></i> Invoice</a><a href="{{ route('recovery-jobs.index') }}" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i></a></div></div>
    <div class="card-body">
        <div class="grid grid-2">
            <div>
                <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:0 0 10px;">Job Details</div>
                <div class="detail-row"><span class="detail-label">Recovery Number</span><span class="detail-value" style="font-weight:700;">{{ $j->recovery_number }}</span></div>
                <div class="detail-row"><span class="detail-label">Customer</span><span class="detail-value"><a href="{{ route('customers.show',$j->customer) }}" style="color:#1d4ed8;">{{ $j->customer->customer_name ?? '-' }}</a></span></div>
                <div class="detail-row"><span class="detail-label">Tow Type</span><span class="detail-value">@php $towLabels=['consent_tow'=>'Consent Tow','police_ordered'=>'Police Ordered','ppi'=>'PPI (Private Property Impound)','accident'=>'Accident Recovery','repo'=>'Repossession']; @endphp{{ $towLabels[$j->tow_type] ?? ucfirst(str_replace('_',' ',$j->tow_type ?? '-')) }}</span></div>
                <div class="detail-row"><span class="detail-label">Status</span><span class="detail-value"><span class="badge badge-{{ $j->status }}">{{ ucfirst(str_replace('_',' ',$j->status)) }}</span></span></div>
                <div class="detail-row"><span class="detail-label">Charges</span><span class="detail-value" style="font-weight:700;">${{ number_format($j->charges,2) }}</span></div>

                <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 10px;">Vehicle Being Towed</div>
                <div class="detail-row"><span class="detail-label">Vehicle</span><span class="detail-value">{{ $j->vehicle_year }} {{ $j->vehicle_make }} {{ $j->vehicle_model }}{{ $j->vehicle_color ? ' ('.$j->vehicle_color.')' : '' }}</span></div>
                <div class="detail-row"><span class="detail-label">Plate Number</span><span class="detail-value">{{ $j->plate_number ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">VIN</span><span class="detail-value">{{ $j->vin ?? '-' }}</span></div>
                @if($j->vehicle_vin_extra)<div class="detail-row"><span class="detail-label">Vehicle Info</span><span class="detail-value" style="font-size:12px;color:#64748b;">{{ $j->vehicle_vin_extra }}</span></div>@endif
                <div class="detail-row"><span class="detail-label">Incident State</span><span class="detail-value">{{ $j->incident_state ?? '-' }}</span></div>
                @if($j->police_case_number)<div class="detail-row"><span class="detail-label">Police Case #</span><span class="detail-value" style="font-weight:700;">{{ $j->police_case_number }}</span></div>@endif
            </div>
            <div>
                <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:0 0 10px;">Pickup / Towing Information</div>
                <div class="detail-row"><span class="detail-label">Pickup Location</span><span class="detail-value">{{ $j->recovery_location ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Pickup Date</span><span class="detail-value">{{ $j->pickup_date?->format('m/d/Y') ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">City</span><span class="detail-value">{{ $j->incident_city ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">County</span><span class="detail-value">{{ $j->incident_county ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Destination</span><span class="detail-value">{{ $j->destination ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Yard / Storage Location</span><span class="detail-value">@if($j->yard)<a href="{{ route('yards.show',$j->yard) }}" style="color:#1d4ed8;">{{ $j->yard->name }}</a>@else - @endif</span></div>

                <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 10px;">Storage & Fees</div>
                <div class="detail-row"><span class="detail-label">Storage Rate</span><span class="detail-value">{{ $j->storage_rate ? '$'.number_format($j->storage_rate,2).'/day' : '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Storage Days</span><span class="detail-value">{{ $j->storage_days ?? 0 }} days</span></div>
                <div class="detail-row"><span class="detail-label">Storage Charges</span><span class="detail-value" style="font-weight:700;{{ $j->storage_charges > 0 ? 'color:#dc2626;' : '' }}">${{ number_format($j->storage_charges ?? 0,2) }}</span></div>
                @if($j->lien_sale_date)<div class="detail-row"><span class="detail-label">Lien Sale Date</span><span class="detail-value" style="font-weight:700;color:#dc2626;"><i class="fas fa-gavel"></i> {{ $j->lien_sale_date->format('M d, Y') }}</span></div>@endif

                <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 10px;">Dispatch</div>
                <div class="detail-row"><span class="detail-label">Driver</span><span class="detail-value">{{ $j->driver->driver_name ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Recovery Truck</span><span class="detail-value">{{ $j->recoveryTruck->vehicle_number ?? '-' }}</span></div>
                @if($j->notes)<div class="detail-row"><span class="detail-label">Notes</span><span class="detail-value">{{ $j->notes }}</span></div>@endif
            </div>
        </div>
    </div>
</div>
@include('components.photo-panel', ['model' => $recoveryJob, 'modelType' => 'App\\Models\\AutoRecoveryJob'])
@endsection
