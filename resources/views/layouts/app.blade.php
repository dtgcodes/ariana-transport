<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ariana Towing & Transport') - ERP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        :root{--sidebar-width:260px;--sidebar-bg:#0f172a;--sidebar-hover:#1e293b;--sidebar-active:#1d4ed8;--accent:#3b82f6;--header-height:64px}
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Inter',system-ui,-apple-system,sans-serif;background:#f1f5f9;color:#334155}
        #sidebar{position:fixed;top:0;left:0;width:var(--sidebar-width);height:100vh;background:var(--sidebar-bg);overflow-y:auto;transition:transform 0.3s ease;z-index:1000;display:flex;flex-direction:column}
        #sidebar::-webkit-scrollbar{width:4px}#sidebar::-webkit-scrollbar-thumb{background:#334155;border-radius:4px}
        .sidebar-logo{padding:16px 20px;border-bottom:1px solid #1e293b;display:flex;align-items:center;gap:12px}
        .logo-img{width:46px;height:46px;border-radius:10px;object-fit:cover;flex-shrink:0;box-shadow:0 0 0 2px rgba(59,130,246,.4)}
        .logo-text{color:#fff}.logo-text strong{display:block;font-size:13px;font-weight:700;line-height:1.2}
        .logo-text span{font-size:11px;color:#94a3b8}
        .sidebar-nav{flex:1;padding:12px 0}
        .nav-section{padding:16px 16px 6px}
        .nav-section-label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#475569}
        .nav-item{display:flex;align-items:center;gap:10px;padding:9px 16px;margin:1px 8px;border-radius:8px;color:#94a3b8;text-decoration:none;font-size:13.5px;font-weight:500;transition:all 0.15s}
        .nav-item:hover{background:var(--sidebar-hover);color:#e2e8f0}
        .nav-item.active{background:var(--sidebar-active);color:#fff}
        .nav-item i{width:18px;text-align:center;font-size:14px}
        .sidebar-bottom{padding:12px;border-top:1px solid #1e293b}
        .user-card{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:8px;background:#1e293b}
        .user-avatar{width:34px;height:34px;background:var(--accent);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:13px;flex-shrink:0}
        .user-info{flex:1;min-width:0}.user-name{color:#e2e8f0;font-size:13px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .user-role{color:#64748b;font-size:11px}
        #main-content{margin-left:var(--sidebar-width);min-height:100vh;display:flex;flex-direction:column}
        .top-header{height:var(--header-height);background:#fff;border-bottom:1px solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;padding:0 24px;position:sticky;top:0;z-index:100}
        .page-title{font-size:18px;font-weight:700;color:#0f172a}
        .header-actions{display:flex;align-items:center;gap:12px}
        .btn-icon{width:36px;height:36px;border:1px solid #e2e8f0;border-radius:8px;display:flex;align-items:center;justify-content:center;cursor:pointer;color:#64748b;background:#fff;transition:all 0.15s;text-decoration:none}
        .btn-icon:hover{background:#f8fafc;color:#0f172a}
        .page-content{flex:1;padding:24px}
        .card{background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,.07),0 1px 2px rgba(0,0,0,.04)}
        .card-header{padding:16px 20px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between}
        .card-title{font-size:15px;font-weight:600;color:#0f172a}
        .card-body{padding:20px}
        .stats-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px;margin-bottom:24px}
        .stat-card{background:#fff;border-radius:12px;padding:20px;box-shadow:0 1px 3px rgba(0,0,0,.07);display:flex;align-items:flex-start;gap:16px}
        .stat-icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
        .stat-value{font-size:24px;font-weight:700;color:#0f172a;line-height:1}
        .stat-label{font-size:13px;color:#64748b;margin-top:4px}
        .table-wrapper{overflow-x:auto;border-radius:12px}
        table{width:100%;border-collapse:collapse}
        thead th{background:#f8fafc;padding:11px 14px;text-align:left;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:#64748b;border-bottom:1px solid #e2e8f0;white-space:nowrap}
        tbody td{padding:13px 14px;border-bottom:1px solid #f1f5f9;font-size:13.5px;vertical-align:middle}
        tbody tr:hover{background:#f8fafc}
        tbody tr:last-child td{border-bottom:none}
        .badge{display:inline-flex;align-items:center;padding:3px 10px;border-radius:20px;font-size:11.5px;font-weight:600;white-space:nowrap}
        .badge-pending{background:#fef9c3;color:#a16207}
        .badge-assigned{background:#dbeafe;color:#1d4ed8}
        .badge-in_transit,.badge-in-transit,.badge-in_progress{background:#fef3c7;color:#d97706}
        .badge-delivered,.badge-completed,.badge-paid,.badge-closed{background:#dcfce7;color:#16a34a}
        .badge-open,.badge-scheduled,.badge-draft{background:#f1f5f9;color:#475569}
        .badge-overdue{background:#fee2e2;color:#dc2626}
        .badge-partially_paid{background:#ffedd5;color:#ea580c}
        .badge-active{background:#dcfce7;color:#16a34a}
        .badge-inactive{background:#fee2e2;color:#dc2626}
        .badge-maintenance{background:#fef9c3;color:#a16207}
        .badge-sent{background:#dbeafe;color:#1d4ed8}
        .badge-picked_up{background:#fef9c3;color:#a16207}
        .badge-unpaid{background:#fee2e2;color:#dc2626}
        .badge-cancelled{background:#f1f5f9;color:#64748b}
        .btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;font-size:13.5px;font-weight:500;cursor:pointer;text-decoration:none;border:none;transition:all 0.15s}
        .btn-sm{padding:5px 12px;font-size:12.5px}
        .btn-primary{background:#1d4ed8;color:#fff}.btn-primary:hover{background:#1e40af;color:#fff}
        .btn-secondary{background:#f1f5f9;color:#334155;border:1px solid #e2e8f0}.btn-secondary:hover{background:#e2e8f0}
        .btn-success{background:#16a34a;color:#fff}.btn-success:hover{background:#15803d;color:#fff}
        .btn-danger{background:#dc2626;color:#fff}.btn-danger:hover{background:#b91c1c;color:#fff}
        .btn-warning{background:#d97706;color:#fff}.btn-warning:hover{background:#b45309;color:#fff}
        .btn-info{background:#0891b2;color:#fff}.btn-info:hover{background:#0e7490;color:#fff}
        .form-group{margin-bottom:18px}
        .form-label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px}
        .form-control{width:100%;padding:9px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:13.5px;color:#374151;outline:none;transition:border-color .15s;background:#fff}
        .form-control:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(59,130,246,.1)}
        .form-select{appearance:none;background-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");background-repeat:no-repeat;background-position:right 10px center;background-size:16px}
        textarea.form-control{resize:vertical;min-height:80px}
        .invalid-feedback{color:#dc2626;font-size:12px;margin-top:4px}
        .is-invalid{border-color:#dc2626!important}
        .grid{display:grid;gap:20px}
        .grid-2{grid-template-columns:repeat(2,1fr)}
        .grid-3{grid-template-columns:repeat(3,1fr)}
        .grid-4{grid-template-columns:repeat(4,1fr)}
        .search-bar{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
        .search-input-wrap{position:relative;flex:1;min-width:200px}
        .search-input-wrap i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:14px}
        .search-input-wrap .form-control{padding-left:36px}
        .pagination-wrap{display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-top:1px solid #f1f5f9;font-size:13px;color:#64748b}
        .alert{padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:13.5px;display:flex;align-items:flex-start;gap:10px}
        .alert-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d}
        .alert-danger{background:#fef2f2;border:1px solid #fecaca;color:#dc2626}
        .alert-warning{background:#fffbeb;border:1px solid #fde68a;color:#d97706}
        .alert-info{background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8}
        .detail-row{display:flex;padding:10px 0;border-bottom:1px solid #f1f5f9}
        .detail-row:last-child{border-bottom:none}
        .detail-label{width:200px;font-size:13px;font-weight:600;color:#64748b;flex-shrink:0}
        .detail-value{font-size:13.5px;color:#0f172a}
        .empty-state{text-align:center;padding:60px 20px}
        .empty-state i{font-size:48px;color:#cbd5e1;margin-bottom:16px;display:block}
        .empty-state h3{font-size:18px;font-weight:600;color:#374151;margin-bottom:8px}
        .empty-state p{color:#94a3b8;margin-bottom:20px}
        @media(max-width:768px){#sidebar{transform:translateX(-100%)}#sidebar.open{transform:translateX(0)}#main-content{margin-left:0}.grid-2,.grid-3,.grid-4{grid-template-columns:1fr}.stats-grid{grid-template-columns:repeat(2,1fr)}}
    </style>
</head>
<body>
<nav id="sidebar">
    <div class="sidebar-logo">
        <img src="/logoarianatransport.jpg" alt="Logo" class="logo-img">
        <div class="logo-text">
            <strong>Ariana Towing</strong>
            <span>&amp; Transport ERP</span>
        </div>
    </div>
    <div class="sidebar-nav">
        <div class="nav-section"><div class="nav-section-label">Main</div></div>
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fas fa-gauge-high"></i> Dashboard</a>

        <div class="nav-section"><div class="nav-section-label">Operations</div></div>
        <a href="{{ route('export-jobs.index') }}" class="nav-item {{ request()->routeIs('export-jobs.*') ? 'active' : '' }}"><i class="fas fa-ship"></i> Export Containers</a>
        <a href="{{ route('import-jobs.index') }}" class="nav-item {{ request()->routeIs('import-jobs.*') ? 'active' : '' }}"><i class="fas fa-boxes-stacked"></i> Import Containers</a>
        <a href="{{ route('vehicle-transport-jobs.index') }}" class="nav-item {{ request()->routeIs('vehicle-transport-jobs.*') ? 'active' : '' }}"><i class="fas fa-car-side"></i> Vehicle Transport</a>
        <a href="{{ route('recovery-jobs.index') }}" class="nav-item {{ request()->routeIs('recovery-jobs.*') ? 'active' : '' }}"><i class="fas fa-tow-truck"></i> Auto Recovery</a>
        <a href="{{ route('yards.index') }}" class="nav-item {{ request()->routeIs('yards.*') ? 'active' : '' }}"><i class="fas fa-warehouse"></i> Yards / Storage</a>

        <div class="nav-section"><div class="nav-section-label">Finance</div></div>
        <a href="{{ route('invoices.index') }}" class="nav-item {{ request()->routeIs('invoices.*') ? 'active' : '' }}"><i class="fas fa-file-invoice-dollar"></i> Invoices</a>
        <a href="{{ route('payments.index') }}" class="nav-item {{ request()->routeIs('payments.*') ? 'active' : '' }}"><i class="fas fa-credit-card"></i> Payments</a>
        <a href="{{ route('receipts.index') }}" class="nav-item {{ request()->routeIs('receipts.*') ? 'active' : '' }}"><i class="fas fa-receipt"></i> Receipts</a>

        <div class="nav-section"><div class="nav-section-label">Management</div></div>
        <a href="{{ route('customers.index') }}" class="nav-item {{ request()->routeIs('customers.*') ? 'active' : '' }}"><i class="fas fa-users"></i> Customers</a>
        <a href="{{ route('drivers.index') }}" class="nav-item {{ request()->routeIs('drivers.*') ? 'active' : '' }}"><i class="fas fa-id-card"></i> Drivers</a>
        <a href="{{ route('fleet-vehicles.index') }}" class="nav-item {{ request()->routeIs('fleet-vehicles.*') ? 'active' : '' }}"><i class="fas fa-truck-moving"></i> Fleet Vehicles</a>
        <a href="{{ route('documents.index') }}" class="nav-item {{ request()->routeIs('documents.*') ? 'active' : '' }}"><i class="fas fa-folder-open"></i> Documents</a>

        <div class="nav-section"><div class="nav-section-label">Analytics</div></div>
        <a href="{{ route('reports.index') }}" class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}"><i class="fas fa-chart-bar"></i> Reports</a>

        <div class="nav-section"><div class="nav-section-label">System</div></div>
        <a href="{{ route('settings.options.index') }}" class="nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}"><i class="fas fa-list-check"></i> Dynamic Lists</a>
    </div>
    <div class="sidebar-bottom">
        <div class="user-card">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}</div>
            <div class="user-info">
                <div class="user-name">{{ auth()->user()->name ?? '' }}</div>
                <div class="user-role">{{ auth()->user()->getRoleNames()->first() ?? 'User' }}</div>
            </div>
        </div>
    </div>
</nav>

<div id="main-content">
    <header class="top-header">
        <div style="display:flex;align-items:center;gap:12px;">
            <button class="btn-icon" id="sidebarToggle" style="display:none;border:none;" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
            <h1 class="page-title">@yield('page-title','Dashboard')</h1>
        </div>
        <div class="header-actions">
            @yield('header-actions')
            <a href="{{ route('profile.edit') }}" class="btn-icon" title="Profile"><i class="fas fa-user"></i></a>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn-icon" title="Logout" style="border:1px solid #e2e8f0;"><i class="fas fa-sign-out-alt"></i></button>
            </form>
        </div>
    </header>
    <main class="page-content">
        @if(session('success'))<div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>@endif
        @if(session('info'))<div class="alert alert-info"><i class="fas fa-info-circle"></i> {{ session('info') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i><div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div></div>@endif
        @yield('content')
    </main>
</div>

<script>
function toggleSidebar(){document.getElementById('sidebar').classList.toggle('open');}
window.addEventListener('resize',()=>{const t=document.getElementById('sidebarToggle');if(t)t.style.display=window.innerWidth<768?'flex':'none';});
window.dispatchEvent(new Event('resize'));
setTimeout(()=>{document.querySelectorAll('.alert').forEach(el=>{el.style.transition='opacity 0.5s';el.style.opacity='0';setTimeout(()=>el.remove(),500);});},4000);
</script>
</body>
</html>
