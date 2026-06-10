@extends('layouts.app')
@section('title','Vehicle Transport Job')
@section('page-title','Vehicle Transport Job')
@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header"><span class="card-title">{{ $vehicleTransportJob->job_number }}</span><div style="display:flex;gap:8px;"><a href="{{ route('vehicle-transport-jobs.edit',$vehicleTransportJob) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a><a href="{{ route('invoices.create',['job_type'=>'vehicle_transport','job_id'=>$vehicleTransportJob->id]) }}" class="btn btn-sm btn-success"><i class="fas fa-file-invoice-dollar"></i> Invoice</a><a href="{{ route('vehicle-transport-jobs.index') }}" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i></a></div></div>
    <div class="card-body">
        <div class="grid grid-2">
            <div>
                <div class="detail-row"><span class="detail-label">Job Number</span><span class="detail-value" style="font-weight:700;">{{ $vehicleTransportJob->job_number }}</span></div>
                <div class="detail-row"><span class="detail-label">Customer</span><span class="detail-value">{{ $vehicleTransportJob->customer->customer_name ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Vehicle</span><span class="detail-value">{{ $vehicleTransportJob->vehicle_make }} {{ $vehicleTransportJob->vehicle_model }} {{ $vehicleTransportJob->vehicle_year }}{{ $vehicleTransportJob->vehicle_color ? ' ('.$vehicleTransportJob->vehicle_color.')' : '' }}</span></div>
                <div class="detail-row"><span class="detail-label">VIN</span><span class="detail-value">{{ $vehicleTransportJob->vin ?? '-' }}</span></div>
                @if($vehicleTransportJob->vehicle_vin_extra)<div class="detail-row"><span class="detail-label">Vehicle Info</span><span class="detail-value" style="font-size:12px;color:#64748b;">{{ $vehicleTransportJob->vehicle_vin_extra }}</span></div>@endif
                <div class="detail-row"><span class="detail-label">Registration</span><span class="detail-value">{{ $vehicleTransportJob->registration_number ?? '-' }}</span></div>
            </div>
            <div>
                @php
                    $pickupLine = collect([$vehicleTransportJob->pickup_location, $vehicleTransportJob->pickup_city, $vehicleTransportJob->pickup_county ? $vehicleTransportJob->pickup_county.' County' : null, $vehicleTransportJob->pickup_state])->filter()->implode(', ');
                    $deliveryLine = collect([$vehicleTransportJob->delivery_location, $vehicleTransportJob->delivery_city, $vehicleTransportJob->delivery_county ? $vehicleTransportJob->delivery_county.' County' : null, $vehicleTransportJob->delivery_state])->filter()->implode(', ');
                @endphp
                <div class="detail-row"><span class="detail-label">Pickup</span><span class="detail-value">{{ $pickupLine ?: '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Delivery</span><span class="detail-value">{{ $deliveryLine ?: '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Driver</span><span class="detail-value">{{ $vehicleTransportJob->driver->driver_name ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Charges</span><span class="detail-value" style="font-weight:700;">${{ number_format($vehicleTransportJob->charges,2) }}</span></div>
                <div class="detail-row"><span class="detail-label">Status</span><span class="detail-value"><span class="badge badge-{{ $vehicleTransportJob->status }}">{{ ucfirst(str_replace('_',' ',$vehicleTransportJob->status)) }}</span></span></div>
            </div>
        </div>
        @if($vehicleTransportJob->damage_notes_before || $vehicleTransportJob->damage_notes_after)
        <div style="margin-top:20px;" class="grid grid-2">
            <div><strong style="font-size:13px;color:#64748b;">Pre-Transport Condition</strong><p style="margin-top:6px;font-size:13.5px;">{{ $vehicleTransportJob->damage_notes_before ?? 'None noted' }}</p></div>
            <div><strong style="font-size:13px;color:#64748b;">Post-Transport Condition</strong><p style="margin-top:6px;font-size:13.5px;">{{ $vehicleTransportJob->damage_notes_after ?? 'None noted' }}</p></div>
        </div>
        @endif
    </div>
</div>

@include('components.photo-panel', ['model' => $vehicleTransportJob, 'modelType' => 'App\\Models\\VehicleTransportJob'])
@endsection