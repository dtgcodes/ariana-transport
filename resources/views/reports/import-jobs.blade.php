@extends('layouts.app')
@section('title','Import Jobs Report')
@section('page-title','Import Jobs Report')
@section('content')
<div class="card">
    <div class="card-header"><span class="card-title">Import Container Jobs Report</span><a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a></div>
    <div class="card-body"><div style="font-size:13px;color:#64748b;">Total: <strong>{{ $jobs->count() }}</strong> | Revenue: <strong>${{ number_format($jobs->sum('charges'),2) }}</strong></div></div>
    <div class="table-wrapper"><table><thead><tr><th>Job #</th><th>Customer</th><th>BL Number</th><th>Vessel</th><th>Charges</th><th>Status</th></tr></thead><tbody>
    @forelse($jobs as $j)<tr><td>{{ $j->job_number }}</td><td>{{ $j->customer->customer_name ?? '-' }}</td><td>{{ $j->bl_number ?? '-' }}</td><td>{{ $j->vessel_name ?? '-' }}</td><td>${{ number_format($j->charges,2) }}</td><td><span class="badge badge-{{ $j->status }}">{{ ucfirst(str_replace('_',' ',$j->status)) }}</span></td></tr>
    @empty<tr><td colspan="6" style="text-align:center;color:#94a3b8;padding:20px;">No data</td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection