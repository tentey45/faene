<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" type="image/png">
  <title>@yield('title', 'Feane Admin')</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="{{ asset('css/font-awesome.min.css') }}" rel="stylesheet" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary: #ffbe33;
      --sidebar-bg: #1a1f26;
      --sidebar-hover: #2d3541;
    }
    * { box-sizing: border-box; }
    body {
      font-family: 'Poppins', sans-serif;
      background: #f0f2f5;
      margin: 0;
    }

    /* ── Layout ── */
    .admin-layout { display: flex; min-height: 100vh; }

    /* ── Sidebar ── */
    .sidebar {
      width: 260px;
      background: var(--sidebar-bg);
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      z-index: 1000;
      overflow-y: auto;
    }
    .sidebar-logo {
      padding: 28px 24px 20px;
      border-bottom: 1px solid rgba(255,255,255,0.07);
    }
    .sidebar-logo .logo-text {
      font-size: 26px;
      font-weight: 800;
      color: var(--primary);
      letter-spacing: 1px;
    }
    .sidebar-logo .logo-sub {
      font-size: 11px;
      color: rgba(255,255,255,0.35);
      letter-spacing: 1.5px;
      text-transform: uppercase;
      margin-top: 2px;
    }
    .sidebar-nav { padding: 16px 0; flex: 1; }
    .nav-section-label {
      color: rgba(255,255,255,0.25);
      font-size: 10px;
      text-transform: uppercase;
      letter-spacing: 1.8px;
      font-weight: 600;
      padding: 12px 24px 6px;
    }
    .sidebar-link {
      display: flex;
      align-items: center;
      gap: 13px;
      padding: 12px 24px;
      color: rgba(255,255,255,0.65);
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
      border-radius: 0;
      transition: all 0.2s;
      margin: 1px 0;
    }
    .sidebar-link:hover {
      background: var(--sidebar-hover);
      color: #fff;
      text-decoration: none;
    }
    .sidebar-link.active {
      background: rgba(255,190,51,0.15);
      color: var(--primary);
      border-left: 3px solid var(--primary);
    }
    .sidebar-link i { width: 18px; text-align: center; font-size: 15px; }
    .sidebar-footer {
      padding: 16px 24px;
      border-top: 1px solid rgba(255,255,255,0.07);
    }
    .user-info-sidebar {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 12px 0;
    }
    .user-avatar {
      width: 38px;
      height: 38px;
      background: var(--primary);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      font-weight: 800;
      color: #1a1f26;
      flex-shrink: 0;
    }
    .user-name { color: #fff; font-size: 13px; font-weight: 600; }
    .user-role { color: rgba(255,255,255,0.4); font-size: 11px; }

    /* ── Main Content ── */
    .main-content {
      margin-left: 260px;
      flex: 1;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* ── Top Bar ── */
    .topbar {
      background: #fff;
      padding: 16px 32px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid #eee;
      box-shadow: 0 2px 8px rgba(0,0,0,0.04);
      position: sticky;
      top: 0;
      z-index: 100;
    }
    .topbar-title { font-weight: 700; color: #1a1f26; font-size: 20px; margin: 0; }
    .topbar-right { display: flex; align-items: center; gap: 12px; }

    /* ── Page Content ── */
    .page-content { padding: 28px 32px; flex: 1; }

    /* ── Stat Cards ── */
    .stat-card {
      background: #fff;
      border-radius: 16px;
      padding: 24px;
      border: none;
      box-shadow: 0 4px 16px rgba(0,0,0,0.06);
      position: relative;
      overflow: hidden;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(0,0,0,0.1); }
    .stat-card .stat-icon {
      width: 52px;
      height: 52px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      margin-bottom: 16px;
    }
    .stat-card .stat-count { font-size: 32px; font-weight: 800; color: #1a1f26; line-height: 1; }
    .stat-card .stat-label { font-size: 13px; color: #6c757d; font-weight: 500; margin-top: 6px; }
    .stat-card .stat-link { font-size: 12px; color: var(--primary); font-weight: 600; text-decoration: none; margin-top: 12px; display: inline-block; }

    /* ── Content Cards ── */
    .content-card {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.06);
      border: none;
      overflow: hidden;
    }
    .content-card .card-header-custom {
      padding: 20px 24px;
      border-bottom: 1px solid #f0f0f0;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .content-card .card-header-custom h5 {
      font-weight: 700;
      color: #1a1f26;
      margin: 0;
      font-size: 16px;
    }

    /* Alerts */
    .feane-alert-area {
      position: fixed;
      top: 80px;
      right: 24px;
      z-index: 9999;
      max-width: 340px;
    }
    .feane-alert-area .alert {
      border-radius: 12px;
      font-size: 14px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }

    /* Status badges */
    .badge-status {
      display: inline-block;
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
    }
    .badge-pending { background: #fff3cd; color: #664d03; }
    .badge-approved, .badge-completed { background: #d1e7dd; color: #0a3622; }
    .badge-rejected, .badge-cancelled { background: #f8d7da; color: #58151c; }
    .badge-preparing { background: #cff4fc; color: #055160; }

    /* Tables */
    .table { font-size: 14px; }
    .table th { font-weight: 600; color: #6c757d; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; border-top: none; }
    .table td { vertical-align: middle; color: #1a1f26; }
    .table-hover tbody tr:hover { background: #fffdf5; }

    /* Buttons */
    .btn-primary-feane {
      background: var(--primary);
      color: #1a1f26;
      border: none;
      border-radius: 10px;
      font-weight: 600;
      padding: 8px 20px;
      font-size: 14px;
      transition: all 0.2s;
    }
    .btn-primary-feane:hover { background: #e0a800; }
  </style>
  @yield('styles')
</head>

<body>
  <!-- Flash Alerts -->
  <div class="feane-alert-area">
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fa fa-exclamation-circle me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif
  </div>

  <div class="admin-layout">
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="sidebar-logo">
        <div class="logo-text">Feane</div>
        <div class="logo-sub">Admin Panel</div>
      </div>

      <nav class="sidebar-nav">
        <div class="nav-section-label">Main</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ Route::is('admin.dashboard') ? 'active' : '' }}">
          <i class="fa fa-tachometer"></i> Dashboard
        </a>

        <div class="nav-section-label">Manage</div>
        <a href="{{ route('admin.foods.index') }}" class="sidebar-link {{ Route::is('admin.foods.*') ? 'active' : '' }}">
          <i class="fa fa-cutlery"></i> Food Items
        </a>
        <a href="{{ route('admin.bookings.index') }}" class="sidebar-link {{ Route::is('admin.bookings.index') ? 'active' : '' }}">
          <i class="fa fa-calendar"></i> Bookings
        </a>
        <a href="{{ route('admin.orders.index') }}" class="sidebar-link {{ Route::is('admin.orders.index') ? 'active' : '' }}">
          <i class="fa fa-file-text"></i> Orders
        </a>

        <div class="nav-section-label">Site</div>
        <a href="{{ route('home') }}" target="_blank" class="sidebar-link">
          <i class="fa fa-globe"></i> View Website
        </a>
        <a href="{{ route('menu') }}" target="_blank" class="sidebar-link">
          <i class="fa fa-list"></i> View Menu
        </a>
      </nav>

      <div class="sidebar-footer">
        <div class="user-info-sidebar">
          <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
          <div>
            <div class="user-name">{{ Auth::user()->name }}</div>
            <div class="user-role">Administrator</div>
          </div>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="mt-2">
          @csrf
          <button type="submit" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); color: rgba(255,255,255,0.5); border-radius: 8px; padding: 8px 16px; font-size: 13px; width: 100%; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.background='rgba(220,53,69,0.2)'; this.style.color='#ff6b6b';" onmouseout="this.style.background='rgba(255,255,255,0.06)'; this.style.color='rgba(255,255,255,0.5)';">
            <i class="fa fa-sign-out me-2"></i> Logout
          </button>
        </form>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
      <!-- Top Bar -->
      <div class="topbar">
        <h1 class="topbar-title">@yield('page_title', 'Dashboard')</h1>
        <div class="topbar-right">
          <span style="font-size: 13px; color: #6c757d;">
            <i class="fa fa-clock-o me-1"></i> {{ now()->format('D, M d Y') }}
          </span>
          <span class="badge" style="background: rgba(255,190,51,0.15); color: #ffbe33; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600;">
            Admin
          </span>
        </div>
      </div>

      <!-- Page Content -->
      <div class="page-content">
        @yield('content')
      </div>
    </div>
  </div>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- jQuery -->
  <script src="{{ asset('js/jquery-3.4.1.min.js') }}"></script>

  <script>
    setTimeout(function() {
      document.querySelectorAll('.feane-alert-area .alert').forEach(function(el) {
        var bsAlert = bootstrap.Alert.getOrCreateInstance(el);
        bsAlert.close();
      });
    }, 4500);
  </script>
  @yield('scripts')
</body>
</html>
