@extends('layouts.app')
@section('title','Export Job Details')
@section('page-title','Export Job Details')
@section('content')
@php $j = $exportJob; @endphp
<div class="card" style="max-width:1000px;">
    <div class="card-header">
        <span class="card-title">{{ $j->job_number }}</span>
        <div style="display:flex;gap:8px;">
            <a href="{{ route('export-jobs.edit',$j) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
            <a href="{{ route('invoices.create',['job_type'=>'export','job_id'=>$j->id]) }}" class="btn btn-sm btn-success"><i class="fas fa-file-invoice-dollar"></i> Invoice</a>
            <a href="{{ route('export-jobs.index') }}" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i></a>
        </div>
    </div>
    <div class="card-body">
        <div class="grid grid-2">
            <div>
                <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:0 0 10px;">Job Details</div>
                <div class="detail-row"><span class="detail-label">Job Number</span><span class="detail-value" style="font-weight:700;">{{ $j->job_number }}</span></div>
                <div class="detail-row"><span class="detail-label">Booking Number</span><span class="detail-value">{{ $j->booking_number ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Customer</span><span class="detail-value"><a href="{{ route('customers.show',$j->customer) }}" style="color:#1d4ed8;">{{ $j->customer->customer_name ?? '-' }}</a></span></div>
                <div class="detail-row"><span class="detail-label">Status</span><span class="detail-value"><span class="badge badge-{{ $j->status }}">{{ ucfirst(str_replace('_',' ',$j->status)) }}</span></span></div>
                <div class="detail-row"><span class="detail-label">Charges</span><span class="detail-value" style="font-weight:700;">${{ number_format($j->charges,2) }}</span></div>

                <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 10px;">Container & Cargo</div>
                <div class="detail-row"><span class="detail-label">Container Number</span><span class="detail-value">{{ $j->container_number ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Seal Number</span><span class="detail-value">{{ $j->seal_number ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Container Size</span><span class="detail-value">{{ $j->container_size ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Chassis Number</span><span class="detail-value">{{ $j->chassis_number ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Commodity</span><span class="detail-value">{{ $j->commodity ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Weight</span><span class="detail-value">{{ $j->weight_lbs ? number_format($j->weight_lbs).' lbs' : '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Shipper</span><span class="detail-value">{{ $j->shipper_name ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Consignee</span><span class="detail-value">{{ $j->consignee_name ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Hazmat</span><span class="detail-value">@if($j->hazmat)<span class="badge badge-overdue"><i class="fas fa-biohazard"></i> YES – Class {{ $j->hazmat_class }}</span>@else No @endif</span></div>
            </div>
            <div>
                <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:0 0 10px;">US Customs & Shipping</div>
                <div class="detail-row"><span class="detail-label">AES / ITN Filing</span><span class="detail-value">{{ $j->aes_itn ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Steamship Line</span><span class="detail-value">{{ $j->steamship_line ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Voyage Number</span><span class="detail-value">{{ $j->voyage_number ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Port of Loading</span><span class="detail-value">{{ $j->port_of_loading ?? $j->port ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Port of Discharge</span><span class="detail-value">{{ $j->port_of_discharge ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Cut-Off Date</span><span class="detail-value">{{ $j->cut_off_date?->format('M d, Y') ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Last Free Day (LFD)</span><span class="detail-value">{{ $j->last_free_day?->format('M d, Y') ?? '-' }}</span></div>

                <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 10px;">Dispatch</div>
                <div class="detail-row"><span class="detail-label">Pickup Location</span><span class="detail-value">{{ $j->pickup_location ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Delivery Location</span><span class="detail-value">{{ $j->delivery_location ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Driver</span><span class="detail-value">{{ $j->driver->driver_name ?? '-' }}@if($j->driver && $j->driver->cdl_class) <span style="font-size:11px;color:#64748b;">(CDL-{{ $j->driver->cdl_class }})</span>@endif</span></div>
                <div class="detail-row"><span class="detail-label">Truck</span><span class="detail-value">{{ $j->vehicle->vehicle_number ?? '-' }}</span></div>
                @if($j->notes)<div class="detail-row"><span class="detail-label">Notes</span><span class="detail-value">{{ $j->notes }}</span></div>@endif
            </div>
        </div>
    </div>
</div>
@include('components.photo-panel', ['model' => $exportJob, 'modelType' => 'App\\Models\\ExportContainerJob'])
@endsection
