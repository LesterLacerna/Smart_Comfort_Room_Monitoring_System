<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart CR Monitor</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --green-dark:   #1a4731;
            --green-mid:    #2d6a4f;
            --green-light:  #52b788;
            --green-pale:   #d8f3dc;
            --accent:       #f9a825;
            --white:        #ffffff;
            --gray-light:   #f0f7f1;
            --gray-mid:     #cde8d4;
            --text-dark:    #1a3a2a;
            --text-mid:     #4a7a5a;
            --red:          #e63946;
            --shadow:       0 4px 24px rgba(26,71,49,0.10);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--gray-light);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--green-dark);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            box-shadow: 4px 0 24px rgba(0,0,0,0.15);
        }

        .sidebar-logo {
            padding: 32px 24px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-logo .logo-icon {
            font-size: 36px;
            margin-bottom: 8px;
        }

        .sidebar-logo h2 {
            font-family: 'Playfair Display', serif;
            color: var(--white);
            font-size: 20px;
            line-height: 1.2;
        }

        .sidebar-logo p {
            color: var(--green-light);
            font-size: 11px;
            margin-top: 4px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .sidebar-nav {
            flex: 1;
            padding: 24px 16px;
        }

        .nav-label {
            color: rgba(255,255,255,0.3);
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 0 8px;
            margin-bottom: 8px;
            margin-top: 16px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s;
            margin-bottom: 4px;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.08);
            color: var(--white);
        }

        .nav-item.active {
            background: var(--green-light);
            color: var(--green-dark);
        }

        .nav-item .nav-icon {
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            margin-bottom: 8px;
        }

        .admin-avatar {
            width: 36px;
            height: 36px;
            background: var(--green-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: var(--green-dark);
            font-weight: 800;
        }

        .admin-name {
            color: var(--white);
            font-size: 13px;
            font-weight: 700;
        }

        .admin-role {
            color: var(--green-light);
            font-size: 11px;
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            padding: 10px 16px;
            background: rgba(230,57,70,0.15);
            border: 1px solid rgba(230,57,70,0.3);
            border-radius: 10px;
            color: #ff6b7a;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            justify-content: center;
        }

        .btn-logout:hover {
            background: rgba(230,57,70,0.3);
        }

        /* ── MAIN CONTENT ── */
        .main {
            margin-left: 260px;
            flex: 1;
            min-height: 100vh;
        }

        .topbar {
            background: var(--white);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 12px rgba(26,71,49,0.06);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar h1 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: var(--green-dark);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .status-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: var(--green-pale);
            border-radius: 20px;
            font-size: 12px;
            color: var(--green-mid);
            font-weight: 700;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: var(--green-light);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.3); }
        }

        .content {
            padding: 32px;
        }

        /* ── DECORATIVE LEAVES ── */
        .leaf-decoration {
            position: fixed;
            bottom: 0;
            right: 0;
            font-size: 120px;
            opacity: 0.04;
            pointer-events: none;
            z-index: 0;
            line-height: 1;
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">🌿</div>
        <h2>Smart CR<br>Monitor</h2>
        <p>Park Management</p>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Main Menu</div>

        <a href="/dashboard" class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
            <span class="nav-icon">🏡</span>
            Dashboard
        </a>

        <a href="/cr-monitor" class="nav-item {{ request()->is('cr-monitor') ? 'active' : '' }}">
            <span class="nav-icon">🚻</span>
            CR Monitor
        </a>

        <div class="nav-label">Reports</div>

        <a href="/cr-logs" class="nav-item {{ request()->is('cr-logs') ? 'active' : '' }}">
            <span class="nav-icon">📋</span>
            CR Logs History
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="admin-info">
            <div class="admin-avatar">A</div>
            <div>
                <div class="admin-name">{{ auth('admin')->user()->name }}</div>
                <div class="admin-role">Administrator</div>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                🚪 Logout
            </button>
        </form>
    </div>
</aside>

<!-- Main Content -->
<main class="main">
    <div class="topbar">
        <h1>@yield('page-title')</h1>
        <div class="topbar-right">
            <div class="status-badge">
                <div class="status-dot"></div>
                System Online
            </div>
        </div>
    </div>

    <div class="content">
        @yield('content')
    </div>
</main>

<div class="leaf-decoration">🍃</div>

@stack('scripts')
</body>
</html>