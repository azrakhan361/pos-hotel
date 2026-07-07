<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Royal Grand Hotel') | POS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        :root{
            --black:#000000;--dark:#0d0d0d;--dark2:#111111;--dark3:#1a1a1a;
            --white:#ffffff;--light:#f8f8f8;--light2:#f0f0f0;
            --gray:#888888;--gray2:#cccccc;--border:#e5e5e5;
            --accent:#000000;--gold:#c9a227;
        }
        body{font-family:'Inter',sans-serif;background:var(--light);color:var(--dark);display:flex;min-height:100vh;}
        /* SIDEBAR */
        .sidebar{width:240px;min-height:100vh;background:var(--dark);position:fixed;top:0;left:0;z-index:100;display:flex;flex-direction:column;border-right:1px solid #222;}
        .sidebar-brand{padding:24px 20px;border-bottom:1px solid #222;}
        .sidebar-brand .hotel-name{color:var(--white);font-size:16px;font-weight:800;letter-spacing:1px;text-transform:uppercase;line-height:1.2;}
        .sidebar-brand .hotel-sub{color:var(--gold);font-size:11px;font-weight:500;letter-spacing:2px;text-transform:uppercase;margin-top:4px;}
        .sidebar-brand .crown{font-size:28px;color:var(--gold);display:block;margin-bottom:8px;}
        .sidebar-nav{flex:1;padding:16px 0;}
        .nav-label{color:#555;font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase;padding:12px 20px 6px;}
        .sidebar-nav a{display:flex;align-items:center;gap:12px;padding:11px 20px;color:#aaa;text-decoration:none;font-size:14px;font-weight:500;transition:all 0.2s;border-left:3px solid transparent;}
        .sidebar-nav a:hover,.sidebar-nav a.active{color:var(--white);background:rgba(255,255,255,0.06);border-left-color:var(--white);}
        .sidebar-nav a i{width:18px;text-align:center;font-size:15px;}
        .sidebar-footer{padding:16px 20px;border-top:1px solid #222;}
        .sidebar-footer form button{display:flex;align-items:center;gap:10px;color:#888;background:none;border:none;cursor:pointer;font-size:14px;font-weight:500;transition:color 0.2s;width:100%;padding:8px 0;}
        .sidebar-footer form button:hover{color:var(--white);}
        /* MAIN */
        .main-wrapper{margin-left:240px;flex:1;display:flex;flex-direction:column;min-height:100vh;}
        .topbar{background:var(--white);border-bottom:1px solid var(--border);padding:0 28px;height:64px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;}
        .topbar-title{font-size:20px;font-weight:700;color:var(--dark);}
        .topbar-right{display:flex;align-items:center;gap:16px;}
        .user-badge{background:var(--dark);color:var(--white);border-radius:50%;width:36px;height:36px;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;}
        .user-name{font-size:14px;font-weight:600;color:var(--dark);}
        .content{padding:28px;flex:1;}
        /* CARDS */
        .card{background:var(--white);border-radius:12px;border:1px solid var(--border);overflow:hidden;}
        .card-header{padding:18px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
        .card-header h5{font-size:16px;font-weight:700;color:var(--dark);margin:0;}
        .card-body{padding:22px;}
        /* BUTTONS */
        .btn{display:inline-flex;align-items:center;gap:8px;padding:9px 18px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;transition:all 0.2s;border:none;text-decoration:none;}
        .btn-dark{background:var(--dark);color:var(--white);}
        .btn-dark:hover{background:#222;color:var(--white);}
        .btn-outline{background:transparent;color:var(--dark);border:1.5px solid var(--dark);}
        .btn-outline:hover{background:var(--dark);color:var(--white);}
        .btn-danger{background:#dc3545;color:var(--white);}
        .btn-danger:hover{background:#c82333;color:var(--white);}
        .btn-sm{padding:6px 12px;font-size:13px;}
        /* TABLES */
        .table{width:100%;border-collapse:collapse;}
        .table th{padding:12px 16px;background:var(--light);font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--gray);border-bottom:2px solid var(--border);}
        .table td{padding:14px 16px;border-bottom:1px solid var(--border);font-size:14px;color:var(--dark);}
        .table tr:last-child td{border-bottom:none;}
        .table tr:hover td{background:var(--light);}
        /* FORMS */
        .form-group{margin-bottom:20px;}
        .form-label{display:block;font-size:13px;font-weight:600;color:var(--dark);margin-bottom:6px;}
        .form-control{width:100%;padding:10px 14px;border:1.5px solid var(--border);border-radius:8px;font-size:14px;color:var(--dark);background:var(--white);transition:border-color 0.2s;font-family:'Inter',sans-serif;}
        .form-control:focus{outline:none;border-color:var(--dark);box-shadow:0 0 0 3px rgba(0,0,0,0.06);}
        select.form-control{cursor:pointer;}
        /* ALERTS */
        .alert{padding:12px 18px;border-radius:8px;margin-bottom:20px;font-size:14px;font-weight:500;}
        .alert-success{background:#d4edda;color:#155724;border:1px solid #c3e6cb;}
        .alert-danger{background:#f8d7da;color:#721c24;border:1px solid #f5c6cb;}
        /* BADGES */
        .badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;}
        .badge-success{background:#d4edda;color:#155724;}
        .badge-danger{background:#f8d7da;color:#721c24;}
        .badge-dark{background:var(--dark);color:var(--white);}
        .badge-gray{background:#e9ecef;color:#6c757d;}
        /* STATS */
        .stat-card{background:var(--white);border-radius:12px;border:1px solid var(--border);padding:22px;display:flex;flex-direction:column;gap:6px;}
        .stat-card .stat-label{font-size:12px;font-weight:600;color:var(--gray);text-transform:uppercase;letter-spacing:0.5px;}
        .stat-card .stat-value{font-size:28px;font-weight:800;color:var(--dark);}
        .stat-card .stat-icon{width:44px;height:44px;background:var(--light2);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;color:var(--dark);}
        /* GRID */
        .grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;}
        .grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;}
        .grid-2{display:grid;grid-template-columns:repeat(2,1fr);gap:20px;}
        /* RESPONSIVE */
        @media(max-width:768px){
            .sidebar{transform:translateX(-100%);}
            .main-wrapper{margin-left:0;}
            .grid-4,.grid-3{grid-template-columns:repeat(2,1fr);}
            .grid-2{grid-template-columns:1fr;}
        }
        /* PAGINATION */
        .pagination{display:flex;gap:6px;justify-content:flex-end;margin-top:20px;}
        .pagination a,.pagination span{padding:7px 13px;border-radius:7px;font-size:13px;font-weight:600;text-decoration:none;border:1.5px solid var(--border);color:var(--dark);}
        .pagination .active span{background:var(--dark);color:var(--white);border-color:var(--dark);}
        .page-link:hover{background:var(--dark);color:var(--white);}
        .empty-state{text-align:center;padding:60px 20px;color:var(--gray);}
        .empty-state i{font-size:48px;margin-bottom:16px;display:block;}
        .empty-state p{font-size:16px;}
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="sidebar-brand">
            <span class="crown">&#9813;</span>
            <div class="hotel-name">Royal Grand<br>Hotel</div>
            <div class="hotel-sub">POS System</div>
        </div>
        <div class="sidebar-nav">
            <div class="nav-label">Main Menu</div>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>
            <a href="{{ route('pos.index') }}" class="{{ request()->routeIs('pos.*') ? 'active' : '' }}">
                <i class="fas fa-cash-register"></i> POS Billing
            </a>
            <a href="{{ route('sales.index') }}" class="{{ request()->routeIs('sales.*') ? 'active' : '' }}">
                <i class="fas fa-receipt"></i> Sales Reports
            </a>
            <div class="nav-label">Management</div>
            <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="fas fa-box"></i> Products
            </a>
            <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="fas fa-tags"></i> Categories
            </a>
            <a href="{{ route('tables.index') }}" class="{{ request()->routeIs('tables.*') ? 'active' : '' }}">
                <i class="fas fa-chair"></i> Tables / KOT
            </a>
            <a href="{{ route('expenses.index') }}" class="{{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                <i class="fas fa-money-bill-wave"></i> Expenses
            </a>
            <a href="{{ route('staff.index') }}" class="{{ request()->routeIs('staff.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Staff
            </a>
        </div>
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-wrapper">
        <div class="topbar">
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            <div class="topbar-right">
                <span style="font-size:13px;color:#888;">{{ now()->format('D, d M Y') }}</span>
                <div class="user-name">{{ Auth::user()->name ?? 'Admin' }}</div>
                <div class="user-badge">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</div>
            </div>
        </div>
        <div class="content">
            @if(session('success'))
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
            @endif
            @yield('content')
        </div>
    </div>
    @stack('scripts')
</body>
</html>
