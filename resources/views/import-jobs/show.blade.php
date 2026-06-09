@extends('layouts.app')
@section('title','Import Job Details')
@section('page-title','Import Job Details')
@section('content')
@php $j = $importJob; @endphp
<div class="card" style="max-width:1000px;">
    <div class="card-header"><span class="card-title">{{ $j->job_number }}</span><div style="display:flex;gap:8px;"><a href="{{ route('import-jobs.edit',$j) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a><a href="{{ route('invoices.create',['job_type'=>'import','job_id'=>$j->id]) }}" class="btn btn-sm btn-success"><i class="fas fa-file-invoice-dollar"></i> Invoice</a><a href="{{ route('import-jobs.index') }}" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i></a></div></div>
    <div class="card-body">
        <div class="grid grid-2">
            <div>
                <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:0 0 10px;">Job Details</div>
                <div class="detail-row"><span class="detail-label">Job Number</span><span class="detail-value" style="font-weight:700;">{{ $j->job_number }}</span></div>
                <div class="detail-row"><span class="detail-label">BL Number</span><span class="detail-value">{{ $j->bl_number ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Customer</span><span class="detail-value"><a href="{{ route('customers.show',$j->customer) }}" style="color:#1d4ed8;">{{ $j->customer->customer_name ?? '-' }}</a></span></div>
                <div class="detail-row"><span class="detail-label">Status</span><span class="detail-value"><span class="badge badge-{{ $j->status }}">{{ ucfirst(str_replace('_',' ',$j->status)) }}</span></span></div>
                <div class="detail-row"><span class="detail-label">Charges</span><span class="detail-value" style="font-weight:700;">${{ number_format($j->charges,2) }}</span></div>

                <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 10px;">US Customs Compliance</div>
                <div class="detail-row"><span class="detail-label">CBP Entry Number</span><span class="detail-value">{{ $j->cbp_entry_number ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">ISF Filing Number</span><span class="detail-value">{{ $j->isf_number ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Port of Entry</span><span class="detail-value">{{ $j->port_of_entry ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Terminal</span><span class="detail-value">{{ $j->terminal_name ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Shipper</span><span class="detail-value">{{ $j->shipper_name ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Consignee</span><span class="detail-value">{{ $j->consignee_name ?? '-' }}</span></div>

                <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 10px;">Container & Vessel</div>
                <div class="detail-row"><span class="detail-label">Container Number</span><span class="detail-value">{{ $j->container_number ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Chassis Number</span><span class="detail-value">{{ $j->chassis_number ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Vessel Name</span><span class="detail-value">{{ $j->vessel_name ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Steamship Line</span><span class="detail-value">{{ $j->steamship_line ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Voyage Number</span><span class="detail-value">{{ $j->voyage_number ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Commodity</span><span class="detail-value">{{ $j->commodity ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Weight</span><span class="detail-value">{{ $j->weight_lbs ? number_format($j->weight_lbs).' lbs' : '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Hazmat</span><span class="detail-value">@if($j->hazmat)<span class="badge badge-overdue"><i class="fas fa-biohazard"></i> YES – Class {{ $j->hazmat_class }}</span>@else No @endif</span></div>
            </div>
            <div>
                <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:0 0 10px;">Key Dates</div>
                <div class="detail-row"><span class="detail-label">Arrival Date</span><span class="detail-value">{{ $j->arrival_date?->format('M d, Y') ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Delivery Date</span><span class="detail-value">{{ $j->delivery_date?->format('M d, Y') ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Empty Return Date</span><span class="detail-value">{{ $j->empty_return_date?->format('M d, Y') ?? '-' }}</span></div>
                <div class="detail-row"><span class="detail-label">Last Free Day (LFD)</span><span class="detail-value">@if($j->last_free_day)<span style="font-weight:700;{{ $j->last_free_day->isPast() ? 'color:#dc2626;' : '' }}">{{ $j->last_free_day->format('M d, Y') }}</span>@if($j->last_free_day->isPast()) <span class="badge badge-overdue">Past</span>@endif@else -@endif</span></div>
                <div class="detail-row"><span class="detail-label">Per Diem Start Date</span><span class="detail-value">{{ $j->per_diem_start_date?->format('M d, Y') ?? '-' }}</span></div>

                @if($j->detention_days > 0 || $j->demurrage_days > 0)
                <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 10px;">Detention & Demurrage</div>
                <div class="detail-row"><span class="detail-label">Detention Days</span><span class="detail-value">{{ $j->detention_days ?? 0 }} days</span></div>
                <div class="detail-row"><span class="detail-label">Detention Charges</span><span class="detail-value" style="color:#dc2626;font-weight:700;">${{ number_format($j->detention_charges ?? 0,2) }}</span></div>
                <div class="detail-row"><span class="detail-label">Demurrage Days</span><span class="detail-value">{{ $j->demurrage_days ?? 0 }} days</span></div>
                <div class="detail-row"><span class="detail-label">Demurrage Charges</span><span class="detail-value" style="color:#dc2626;font-weight:700;">${{ number_format($j->demurrage_charges ?? 0,2) }}</span></div>
                @endif

                <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 10px;">Dispatch</div>
                <div class="detail-row"><span class="detail-label">Driver</span><span class="detail-value">{{ $j->driver->driver_name ?? '-' }}@if($j->driver && $j->driver->cdl_class) <span style="font-size:11px;color:#64748b;">(CDL-{{ $j->driver->cdl_class }})</span>@endif</span></div>
                <div class="detail-row"><span class="detail-label">Truck</span><span class="detail-value">{{ $j->vehicle->vehicle_number ?? '-' }}</span></div>
                @if($j->notes)<div class="detail-row"><span class="detail-label">Notes</span><span class="detail-value">{{ $j->notes }}</span></div>@endif
            </div>
        </div>
    </div>
</div>
@include('components.photo-panel', ['model' => $importJob, 'modelType' => 'App\\Models\\ImportContainerJob'])
@endsection
