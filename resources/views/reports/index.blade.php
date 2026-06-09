@extends('layouts.app')
@section('title','Reports')
@section('page-title','Reports')
@section('content')
<div class="grid grid-3">
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fas fa-clipboard-list" style="color:#1d4ed8;"></i> Operations Reports</span></div>
        <div class="card-body" style="display:flex;flex-direction:column;gap:10px;">
            <a href="{{ route('reports.export_jobs') }}" class="btn btn-secondary" style="justify-content:flex-start;"><i class="fas fa-ship"></i> Export Container Jobs</a>
            <a href="{{ route('reports.import_jobs') }}" class="btn btn-secondary" style="justify-content:flex-start;"><i class="fas fa-boxes-stacked"></i> Import Container Jobs</a>
            <a href="{{ route('reports.vehicle_transport') }}" class="btn btn-secondary" style="justify-content:flex-start;"><i class="fas fa-car-side"></i> Vehicle Transport</a>
            <a href="{{ route('reports.recovery_jobs') }}" class="btn btn-secondary" style="justify-content:flex-start;"><i class="fas fa-tow-truck"></i> Recovery Jobs</a>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fas fa-chart-line" style="color:#16a34a;"></i> Financial Reports</span></div>
        <div class="card-body" style="display:flex;flex-direction:column;gap:10px;">
            <a href="{{ route('reports.revenue') }}" class="btn btn-secondary" style="justify-content:flex-start;"><i class="fas fa-dollar-sign"></i> Revenue Report</a>
            <a href="{{ route('reports.outstanding') }}" class="btn btn-secondary" style="justify-content:flex-start;"><i class="fas fa-exclamation-circle"></i> Outstanding Payments</a>
            <a href="{{ route('reports.customer_statement') }}" class="btn btn-secondary" style="justify-content:flex-start;"><i class="fas fa-file-invoice"></i> Customer Statement</a>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fas fa-truck-moving" style="color:#ea580c;"></i> Fleet Reports</span></div>
        <div class="card-body" style="display:flex;flex-direction:column;gap:10px;">
            <a href="{{ route('reports.drivers') }}" class="btn btn-secondary" style="justify-content:flex-start;"><i class="fas fa-id-card"></i> Driver Report</a>
            <a href="{{ route('reports.vehicles') }}" class="btn btn-secondary" style="justify-content:flex-start;"><i class="fas fa-truck"></i> Vehicle Utilization</a>
        </div>
    </div>
</div>
@endsection