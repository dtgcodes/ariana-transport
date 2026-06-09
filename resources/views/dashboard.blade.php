@extends('layouts.app')
@section('title','Dashboard')
@section('page-title','Dashboard')
@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:#dbeafe;color:#1d4ed8;"><i class="fas fa-ship"></i></div>
        <div class="stat-info"><div class="stat-value">{{ $stats['export_jobs'] }}</div><div class="stat-label">Export Container Jobs</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fef9c3;color:#a16207;"><i class="fas fa-boxes-stacked"></i></div>
        <div class="stat-info"><div class="stat-value">{{ $stats['import_jobs'] }}</div><div class="stat-label">Import Container Jobs</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#dcfce7;color:#16a34a;"><i class="fas fa-car-side"></i></div>
        <div class="stat-info"><div class="stat-value">{{ $stats['vehicle_transport_jobs'] }}</div><div class="stat-label">Vehicle Transport Jobs</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#ffedd5;color:#ea580c;"><i class="fas fa-tow-truck"></i></div>
        <div class="stat-info"><div class="stat-value">{{ $stats['recovery_jobs'] }}</div><div class="stat-label">Recovery Jobs</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fef9c3;color:#a16207;"><i class="fas fa-clock"></i></div>
        <div class="stat-info"><div class="stat-value">{{ $stats['pending_jobs'] }}</div><div class="stat-label">Pending Jobs</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#dcfce7;color:#16a34a;"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info"><div class="stat-value">{{ $stats['completed_jobs'] }}</div><div class="stat-label">Completed Jobs</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#dbeafe;color:#1d4ed8;"><i class="fas fa-dollar-sign"></i></div>
        <div class="stat-info"><div class="stat-value">${{ number_format($stats['revenue_this_month'], 0) }}</div><div class="stat-label">Revenue This Month</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fee2e2;color:#dc2626;"><i class="fas fa-exclamation-circle"></i></div>
        <div class="stat-info"><div class="stat-value">${{ number_format($stats['outstanding_payments'], 0) }}</div><div class="stat-label">Outstanding Payments</div></div>
    </div>
</div>

<div class="grid grid-2" style="margin-bottom:24px;">
    <div class="card">
        <div class="card-header"><span class="card-title">Monthly Revenue ({{ date('Y') }})</span></div>
        <div class="card-body"><canvas id="revenueChart" height="200"></canvas></div>
    </div>
    <div class="card">
        <div class="card-header"><span class="card-title">Jobs Overview</span></div>
        <div class="card-body"><canvas id="jobsChart" height="200"></canvas></div>
    </div>
</div>

<div class="grid grid-2" style="margin-bottom:24px;">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Recent Export Jobs</span>
            <a href="{{ route('export-jobs.index') }}" class="btn btn-sm btn-secondary">View All</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Job #</th><th>Customer</th><th>Container</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($recentExportJobs as $job)
                <tr>
                    <td><a href="{{ route('export-jobs.show', $job) }}" style="color:#1d4ed8;text-decoration:none;font-weight:600;">{{ $job->job_number }}</a></td>
                    <td>{{ $job->customer->customer_name ?? '-' }}</td>
                    <td>{{ $job->container_number ?? '-' }}</td>
                    <td><span class="badge badge-{{ $job->status }}">{{ ucfirst(str_replace('_',' ',$job->status)) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align:center;color:#94a3b8;padding:20px;">No jobs yet</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <span class="card-title">Recent Recovery Jobs</span>
            <a href="{{ route('recovery-jobs.index') }}" class="btn btn-sm btn-secondary">View All</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Recovery #</th><th>Customer</th><th>Location</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($recentRecoveryJobs as $job)
                <tr>
                    <td><a href="{{ route('recovery-jobs.show', $job) }}" style="color:#1d4ed8;text-decoration:none;font-weight:600;">{{ $job->recovery_number }}</a></td>
                    <td>{{ $job->customer->customer_name ?? '-' }}</td>
                    <td>{{ Str::limit($job->recovery_location, 25) ?? '-' }}</td>
                    <td><span class="badge badge-{{ $job->status }}">{{ ucfirst(str_replace('_',' ',$job->status)) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align:center;color:#94a3b8;padding:20px;">No jobs yet</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($expiringVehicles->count() > 0)
<div class="card">
    <div class="card-header"><span class="card-title" style="color:#d97706;"><i class="fas fa-triangle-exclamation"></i> Expiring Documents (Next 30 Days)</span></div>
    <div class="table-wrapper">
        <table>
            <thead><tr><th>Vehicle</th><th>Plate</th><th>Insurance Expiry</th><th>Registration Expiry</th><th>Action</th></tr></thead>
            <tbody>
            @foreach($expiringVehicles as $v)
            <tr>
                <td>{{ $v->vehicle_number }} — {{ $v->make }} {{ $v->model }}</td>
                <td>{{ $v->plate_number }}</td>
                <td>{{ $v->insurance_expiry ? $v->insurance_expiry->format('d M Y') : '-' }}</td>
                <td>{{ $v->registration_expiry ? $v->registration_expiry->format('d M Y') : '-' }}</td>
                <td><a href="{{ route('fleet-vehicles.edit', $v) }}" class="btn btn-sm btn-warning">Update</a></td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<script>
const months=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
const revenueData = @json($monthlyRevenue);
const revenueArr = months.map((_,i) => revenueData[i+1] || 0);
new Chart(document.getElementById('revenueChart'), {
    type:'bar',
    data:{labels:months,datasets:[{label:'Revenue ($)',data:revenueArr,backgroundColor:'rgba(29,78,216,0.85)',borderRadius:6}]},
    options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{callback:v=>'$'+v.toLocaleString()}}}}
});
new Chart(document.getElementById('jobsChart'), {
    type:'doughnut',
    data:{
        labels:['Export','Import','Vehicle Transport','Recovery'],
        datasets:[{data:[{{ $stats['export_jobs'] }},{{ $stats['import_jobs'] }},{{ $stats['vehicle_transport_jobs'] }},{{ $stats['recovery_jobs'] }}],backgroundColor:['#3b82f6','#f59e0b','#10b981','#f97316'],borderWidth:0}]
    },
    options:{responsive:true,cutout:'70%',plugins:{legend:{position:'bottom'}}}
});
</script>
@endsection