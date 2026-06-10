@extends('layouts.app')
@section('title','Yard Details')
@section('page-title','Yard: '.$yard->name)
@section('header-actions')
<a href="{{ route('yards.edit',$yard) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
<a href="{{ route('yards.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><span class="card-title"><i class="fas fa-warehouse"></i> {{ $yard->name }} <span class="badge badge-{{ $yard->status }}">{{ ucfirst($yard->status) }}</span></span></div>
    <div class="card-body">
        <div class="grid grid-3">
            <div><div style="font-size:11px;color:#64748b;text-transform:uppercase;">Address</div><div style="font-weight:600;">{{ $yard->fullAddress() ?: '-' }}</div></div>
            <div><div style="font-size:11px;color:#64748b;text-transform:uppercase;">Phone</div><div style="font-weight:600;">{{ $yard->phone ?? '-' }}</div></div>
            <div><div style="font-size:11px;color:#64748b;text-transform:uppercase;">Daily Storage Rate</div><div style="font-weight:600;">{{ $yard->daily_rate ? '$'.number_format($yard->daily_rate,2) : '-' }}</div></div>
            <div><div style="font-size:11px;color:#64748b;text-transform:uppercase;">City</div><div style="font-weight:600;">{{ $yard->city ?? '-' }}</div></div>
            <div><div style="font-size:11px;color:#64748b;text-transform:uppercase;">County</div><div style="font-weight:600;">{{ $yard->county ?? '-' }}</div></div>
            <div><div style="font-size:11px;color:#64748b;text-transform:uppercase;">State</div><div style="font-weight:600;">{{ $yard->state ?? '-' }}</div></div>
        </div>
        @if($yard->notes)
        <div style="margin-top:16px;"><div style="font-size:11px;color:#64748b;text-transform:uppercase;">Notes</div><div>{{ $yard->notes }}</div></div>
        @endif
    </div>
</div>

<div class="card" style="margin-top:20px;">
    <div class="card-header"><span class="card-title">Recent Vehicles at this Yard</span></div>
    <div class="table-wrapper">
        <table>
            <thead><tr><th>Recovery #</th><th>Customer</th><th>Vehicle</th><th>VIN</th><th>Pickup Date</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($yard->recoveryJobs as $job)
            <tr>
                <td style="font-weight:600;color:#1d4ed8;">{{ $job->recovery_number }}</td>
                <td>{{ $job->customer->customer_name ?? '-' }}</td>
                <td>{{ trim(($job->vehicle_year.' '.$job->vehicle_make.' '.$job->vehicle_model)) ?: '-' }}</td>
                <td>{{ $job->vin ?? '-' }}</td>
                <td>{{ $job->pickup_date?->format('m/d/Y') ?? '-' }}</td>
                <td><span class="badge badge-{{ $job->status }}">{{ ucfirst(str_replace('_',' ',$job->status)) }}</span></td>
                <td><a href="{{ route('recovery-jobs.show',$job) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:#94a3b8;padding:24px;">No vehicles recorded at this yard yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
