<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel — CHO & CO')</title>
<<<<<<< HEAD
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @stack('styles')
    <style>
        :root {
            --cho-green: #75a747;
            --cho-green-dark: #4f6f2e;
            --cho-green-light: #eef4e7;
            --cho-orange: #ed9636;
            --brand-orange: #ed9636;
            --cho-topbar-blue: #8bcddd;
            --admin-bg: #f4f6f8;
            --admin-surface: #ffffff;
            --border-color: #e5e9ed;
            --admin-border: #e5e9ed;
            --text-dark: #1e293b;
            --admin-text: #1e293b;
            --text-muted: #64748b;
            --admin-muted: #64748b;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            min-width: 320px;
            margin: 0;
            background: var(--admin-bg);
            color: var(--admin-text);
            font-size: 13.5px;
        }

        /* GARIS ATAS (persis seperti halaman utama) */
        .top-line {
            height: 8px;
            background-color: var(--cho-topbar-blue);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .admin-layout {
            display: grid;
            grid-template-columns: 230px minmax(0, 1fr);
            min-height: calc(100vh - 8px);
        }

        /* SIDEBAR */
        .admin-sidebar {
            position: sticky;
            top: 8px;
            display: flex;
            flex-direction: column;
            height: calc(100vh - 8px);
            padding: 20px 14px 16px;
            overflow-y: auto;
            background: var(--admin-surface);
            border-right: 1px solid var(--admin-border);
        }

        .admin-brand-wrap {
            padding: 0 10px 18px;
            border-bottom: 1px solid var(--admin-border);
            margin-bottom: 16px;
        }

        /* LOGO (persis seperti halaman utama) */
        .admin-brand,
        .admin-topbar-brand {
            display: inline-flex;
            align-items: baseline;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: var(--cho-green);
            font-size: 18px;
            font-weight: 900;
            letter-spacing: 1px;
            white-space: nowrap;
            line-height: 1;
            text-decoration: none;
        }

        .admin-brand .brand-amp,
        .admin-topbar-brand .brand-amp {
=======

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @stack('styles')

    <style>
        :root {
            --cho-green: #6d9444;
            --cho-orange: #d77b13;
            --cho-yellow: #ffdb00;
            --cho-blue: #2e6f9e;
            --admin-bg: #f6f7f3;
            --admin-border: #e6e9e1;
            --admin-text: #28332b;
            --admin-muted: #748075;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-width: 320px;
            margin: 0;
            background: var(--admin-bg);
            color: var(--admin-text);
        }

        .admin-layout {
            display: grid;
            grid-template-columns: 248px minmax(0, 1fr);
            min-height: 100vh;
        }

        .admin-sidebar {
            position: sticky;
            top: 0;
            display: flex;
            flex-direction: column;
            gap: 24px;
            height: 100vh;
            padding: 28px 18px 20px;
            overflow-y: auto;
            border-right: 1px solid var(--admin-border);
            background: #fff;
        }

        .admin-brand {
            display: inline-flex;
            align-items: baseline;
            align-self: flex-start;
            gap: 3px;
            padding: 0 12px;
            color: var(--cho-green);
            font-size: 23px;
            font-weight: 900;
            letter-spacing: .5px;
            text-decoration: none;
        }

        .admin-brand strong {
>>>>>>> 3b50eb13f074e449caefc18f499851bd509a3b9d
            color: var(--cho-orange);
            font-weight: 900;
        }

<<<<<<< HEAD
        .admin-brand-sub {
            display: block;
            font-size: 11px;
            color: var(--admin-muted);
            margin-top: 6px;
        }

        .sidebar-title {
            margin: 0 10px 8px;
            color: #94a3b8;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 3px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .sidebar-menu a,
        .sidebar-menu .sidebar-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 10px;
            border-radius: 8px;
            color: #475569;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .sidebar-menu .link-content {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-menu i {
            width: 16px;
            font-size: 15px;
            text-align: center;
            color: #64748b;
        }

        .sidebar-menu a:hover {
            background: #f8fafc;
            color: var(--cho-green-dark);
        }

        .sidebar-menu a:hover i {
            color: var(--cho-green);
        }

        .sidebar-menu a.active {
            background: var(--cho-green-light);
            color: var(--cho-green-dark);
            font-weight: 600;
        }

        .sidebar-menu a.active i {
            color: var(--cho-green);
        }

        .sidebar-menu .sidebar-link.is-disabled {
            color: #94a3b8;
            cursor: not-allowed;
        }

        .sidebar-menu .sidebar-link.is-disabled i {
            color: #cbd5e1;
        }

        .badge-pending {
            font-size: 9px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 99px;
            background: #f1f5f9;
            color: #94a3b8;
            text-transform: uppercase;
        }

        /* SIDEBAR FOOTER */
        .sidebar-footer {
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid var(--admin-border);
            display: grid;
            gap: 8px;
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 8px;
        }

        .admin-user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--cho-green-light);
            color: var(--cho-green-dark);
            font-weight: 700;
            font-size: 13px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .admin-user-info { min-width: 0; line-height: 1.25; }

        .admin-user-name {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--admin-text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .admin-user-role {
            font-size: 11px;
            color: var(--admin-muted);
        }

        .admin-logout {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #fee2e2;
            border-radius: 8px;
            background: #fff5f5;
            color: #b91c1c;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .admin-logout:hover { background: #fee2e2; }

        /* MAIN CONTENT */
        .admin-main {
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .admin-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 54px;
            padding: 6px 3%;
            background: var(--admin-surface);
            border-bottom: 1px solid var(--admin-border);
        }

        .admin-topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--admin-text);
        }

        .admin-content {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 22px 28px 36px;
        }

        /* ==========================================
           CSS UNTUK HALAMAN LAMA (PRODUK, PENGGUNA, PENJUAL)
           ========================================== */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }
        .kpi-card {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 16px;
        }
        .kpi-card span { font-size: 12px; color: var(--text-muted); font-weight: 600; }
        .kpi-card h2 { font-size: 22px; margin: 6px 0 0; color: var(--text-dark); font-weight: 700; }

        .panel-box {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 20px;
            overflow-x: auto;
        }
        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }
        .panel-box table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .panel-box th, .panel-box td {
            text-align: left;
            padding: 10px;
            border-bottom: 1px solid var(--border-color);
        }
        .panel-box th {
            color: var(--text-muted);
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
        }
        .status-pill {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
        }
        .status-active { background: #dcfce7; color: #166534; }
        .status-pending { background: #fef9c3; color: #854d0e; }
        .status-rejected { background: #fee2e2; color: #991b1b; }

        .btn-sm {
            padding: 5px 10px;
            border-radius: 6px;
            border: 1px solid var(--border-color);
            background: #fff;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            color: var(--text-dark);
            display: inline-block;
        }
        .btn-sm:hover { border-color: var(--brand-orange); color: var(--brand-orange); }
        .btn-approve { background: #166534; color: #fff; border-color: #166534; }
        .btn-approve:hover { background: #14532d; color: #fff; border-color: #14532d; }
        .btn-reject { background: #dc2626; color: #fff; border-color: #dc2626; }
        .btn-reject:hover { background: #b91c1c; color: #fff; border-color: #b91c1c; }

        .admin-filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 14px;
        }
        .admin-input {
            padding: 7px 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 13px;
            background: #fff;
        }
        .admin-alert {
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 13px;
            font-weight: 600;
        }
        .admin-alert-success { background: #eef4e7; color: #456b2c; border: 1px solid #d1e4c5; }
        .admin-alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        @media (max-width: 900px) {
            .admin-layout { grid-template-columns: 1fr; }
            .admin-sidebar { position: static; height: auto; border-right: 0; border-bottom: 1px solid var(--admin-border); }
            .kpi-grid { grid-template-columns: repeat(2, 1fr); }
            .admin-content { padding: 16px; }
        }
    </style>
    @stack('admin-styles')
</head>
<body>
<!-- GARIS ATAS -->
<div class="top-line"></div>

<div class="admin-layout">
    {{-- SIDEBAR --}}
    <aside class="admin-sidebar">
        <div class="admin-brand-wrap">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <span>CHO</span><span class="brand-amp">&</span><span>CO</span>
            </a>
            <span class="admin-brand-sub">Portal Administrasi</span>
        </div>

        <nav aria-label="Navigasi Admin">
            <p class="sidebar-title">Menu Utama</p>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span class="link-content"><i class="bi bi-grid-1x2"></i>Dashboard</span>
=======
        .sidebar-title {
            margin: 0 12px 10px;
            color: var(--admin-muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 4px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .sidebar-menu a,
        .sidebar-menu .sidebar-link {
            display: flex;
            align-items: center;
            gap: 11px;
            min-height: 42px;
            padding: 9px 12px;
            border-radius: 9px;
            color: #566157;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background-color .15s ease, color .15s ease;
        }

        .sidebar-menu a i,
        .sidebar-menu .sidebar-link i {
            width: 18px;
            color: var(--cho-green);
            font-size: 16px;
            text-align: center;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #f1f5eb;
            color: #496a2b;
        }

        .sidebar-menu a.active {
            box-shadow: inset 3px 0 var(--cho-green);
        }

        .sidebar-menu .sidebar-link.is-disabled {
            color: #9aa198;
            cursor: not-allowed;
        }

        .sidebar-menu .sidebar-link.is-disabled i {
            color: #aeb6aa;
        }

        .sidebar-footer {
            display: grid;
            gap: 14px;
            margin-top: auto;
            padding: 16px 8px 0;
            border-top: 1px solid var(--admin-border);
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            color: var(--admin-text);
            font-size: 13px;
            font-weight: 600;
        }

        .admin-user i {
            display: grid;
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            place-items: center;
            border-radius: 50%;
            background: #f1f5eb;
            color: var(--cho-green);
            font-size: 17px;
        }

        .admin-user span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .admin-logout {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 9px 12px;
            border: 1px solid transparent;
            border-radius: 9px;
            background: transparent;
            color: #a34a37;
            font-size: 13px;
            font-weight: 600;
            text-align: left;
        }

        .admin-logout:hover {
            border-color: #f1d8d1;
            background: #fff5f2;
        }

        .admin-main {
            min-width: 0;
        }

        .admin-topbar {
            display: flex;
            min-height: 76px;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 16px clamp(18px, 3vw, 40px);
            border-bottom: 1px solid var(--admin-border);
            background: #fff;
        }

        .admin-topbar-label {
            margin: 0;
            color: var(--admin-muted);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .admin-topbar-brand {
            color: var(--cho-green);
            font-weight: 800;
        }

        .admin-topbar-brand span {
            color: var(--cho-orange);
        }

        .admin-content {
            width: min(100%, 1440px);
            margin: 0 auto;
            padding: clamp(20px, 3vw, 36px);
        }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .kpi-card,
        .panel-box {
            border: 1px solid var(--admin-border);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 5px 18px rgba(39, 55, 37, .04);
        }

        .kpi-card {
            padding: 18px;
        }

        .kpi-card span {
            color: var(--admin-muted);
            font-size: 12.5px;
            font-weight: 600;
        }

        .kpi-card h2 {
            margin: 7px 0 0;
            color: var(--admin-text);
            font-size: clamp(20px, 2vw, 26px);
            font-weight: 750;
        }

        .panel-box {
            margin-bottom: 24px;
            padding: clamp(16px, 2vw, 22px);
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .panel-header h2,
        .panel-header h3 {
            margin: 0;
            color: var(--admin-text);
            font-size: 17px;
            font-weight: 700;
        }

        .panel-box table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        .panel-box th,
        .panel-box td {
            padding: 12px 10px;
            border-bottom: 1px solid var(--admin-border);
            text-align: left;
            vertical-align: middle;
        }

        .panel-box th {
            color: var(--admin-muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .panel-box tbody tr:last-child td {
            border-bottom: 0;
        }

        .status-pill {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 650;
        }

        .status-active {
            background: #eaf3e3;
            color: #456b2c;
        }

        .status-pending {
            background: #fff5d5;
            color: #85610b;
        }

        .status-rejected {
            background: #fbe9e5;
            color: #9f4533;
        }

        .btn-sm {
            display: inline-block;
            padding: 6px 11px;
            border: 1px solid var(--admin-border);
            border-radius: 7px;
            background: #fff;
            color: var(--admin-text);
            cursor: pointer;
            font-size: 12px;
            font-weight: 650;
            text-decoration: none;
        }

        .btn-sm:hover {
            border-color: var(--cho-orange);
            color: #a65c0d;
        }

        .btn-approve {
            border-color: var(--cho-green);
            background: var(--cho-green);
            color: #fff;
        }

        .btn-approve:hover {
            border-color: #587a34;
            background: #587a34;
            color: #fff;
        }

        .btn-reject {
            border-color: #b94d3b;
            background: #b94d3b;
            color: #fff;
        }

        .btn-reject:hover {
            border-color: #963c2e;
            background: #963c2e;
            color: #fff;
        }

        .admin-filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
        }

        .admin-input {
            min-height: 38px;
            padding: 8px 12px;
            border: 1px solid var(--admin-border);
            border-radius: 8px;
            background: #fff;
            color: var(--admin-text);
            font-size: 13.5px;
        }

        .admin-alert {
            margin-bottom: 16px;
            padding: 12px 16px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 600;
        }

        .admin-alert-success {
            border-color: #d1e4c5;
            background: #edf5e8;
            color: #456b2c;
        }

        .admin-alert-error {
            border-color: #f0cfc7;
            background: #fff1ed;
            color: #9f4533;
        }

        .chart-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .chart-grid canvas {
            max-height: 280px;
        }

        @media (max-width: 1050px) {
            .admin-layout {
                grid-template-columns: 220px minmax(0, 1fr);
            }

            .kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .admin-layout {
                grid-template-columns: minmax(0, 1fr);
            }

            .admin-sidebar {
                position: static;
                height: auto;
                gap: 14px;
                padding: 16px;
                border-right: 0;
                border-bottom: 1px solid var(--admin-border);
            }

            .admin-sidebar nav {
                overflow-x: auto;
            }

            .sidebar-title {
                margin-bottom: 6px;
            }

            .sidebar-menu {
                width: max-content;
                flex-direction: row;
                gap: 6px;
            }

            .sidebar-menu a,
            .sidebar-menu .sidebar-link {
                min-height: 38px;
                padding: 8px 10px;
                white-space: nowrap;
            }

            .sidebar-menu a.active {
                box-shadow: inset 0 -3px var(--cho-green);
            }

            .sidebar-footer {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                margin-top: 0;
                padding: 12px 4px 0;
            }

            .admin-topbar {
                min-height: 60px;
            }

            .chart-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 480px) {
            .kpi-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .sidebar-menu a,
            .sidebar-menu .sidebar-link {
                font-size: 12px;
            }
        }
    </style>
    @stack('admin-styles')
</head>
<body>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}" aria-label="CHO & CO Admin">
            <span>CHO</span><strong>&amp;CO</strong>
        </a>

        <nav aria-label="Navigasi Admin">
            <p class="sidebar-title">Menu Admin</p>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2-fill" aria-hidden="true"></i>Dashboard
>>>>>>> 3b50eb13f074e449caefc18f499851bd509a3b9d
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.pengguna.index') }}" class="{{ request()->routeIs('admin.pengguna.*') || request()->routeIs('admin.users.*') ? 'active' : '' }}">
<<<<<<< HEAD
                        <span class="link-content"><i class="bi bi-people"></i>Pengguna</span>
=======
                        <i class="bi bi-people-fill" aria-hidden="true"></i>Pengguna
>>>>>>> 3b50eb13f074e449caefc18f499851bd509a3b9d
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.penjual.verifikasi') }}" class="{{ request()->routeIs('admin.penjual.*') ? 'active' : '' }}">
<<<<<<< HEAD
                        <span class="link-content"><i class="bi bi-shop"></i>Penjual</span>
=======
                        <i class="bi bi-shop" aria-hidden="true"></i>Penjual
>>>>>>> 3b50eb13f074e449caefc18f499851bd509a3b9d
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.produk.moderasi') }}" class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
<<<<<<< HEAD
                        <span class="link-content"><i class="bi bi-box-seam"></i>Produk</span>
                    </a>
                </li>
                {{-- MENU PENDING --}}
                <li>
                    <span class="sidebar-link is-disabled" title="Fitur sedang dalam pengembangan">
                        <span class="link-content"><i class="bi bi-receipt"></i>Pesanan</span>
                        <span class="badge-pending">Pending</span>
                    </span>
                </li>
                <li>
                    <span class="sidebar-link is-disabled" title="Fitur sedang dalam pengembangan">
                        <span class="link-content"><i class="bi bi-credit-card"></i>Pembayaran</span>
                        <span class="badge-pending">Pending</span>
                    </span>
                </li>
                <li>
                    <span class="sidebar-link is-disabled" title="Fitur sedang dalam pengembangan">
                        <span class="link-content"><i class="bi bi-star"></i>Reviews</span>
                        <span class="badge-pending">Pending</span>
                    </span>
                </li>
                <li>
                    <span class="sidebar-link is-disabled" title="Fitur sedang dalam pengembangan">
                        <span class="link-content"><i class="bi bi-bar-chart-line"></i>Laporan</span>
                        <span class="badge-pending">Pending</span>
=======
                        <i class="bi bi-box-seam" aria-hidden="true"></i>Produk
                    </a>
                </li>
                <li>
                    <span class="sidebar-link is-disabled" aria-disabled="true" title="Route Admin belum tersedia">
                        <i class="bi bi-receipt" aria-hidden="true"></i>Pesanan
                    </span>
                </li>
                <li>
                    <span class="sidebar-link is-disabled" aria-disabled="true" title="Route Admin belum tersedia">
                        <i class="bi bi-credit-card" aria-hidden="true"></i>Pembayaran
                    </span>
                </li>
                <li>
                    <span class="sidebar-link is-disabled" aria-disabled="true" title="Route Admin belum tersedia">
                        <i class="bi bi-star" aria-hidden="true"></i>Reviews
                    </span>
                </li>
                <li>
                    <a href="{{ route('admin.laporan') }}" class="{{ request()->routeIs('admin.laporan') ? 'active' : '' }}">
                        <i class="bi bi-bar-chart-line" aria-hidden="true"></i>Laporan
                    </a>
                </li>
                <li>
                    <span class="sidebar-link is-disabled" aria-disabled="true" title="Route Admin belum tersedia">
                        <i class="bi bi-bell" aria-hidden="true"></i>Notifikasi
>>>>>>> 3b50eb13f074e449caefc18f499851bd509a3b9d
                    </span>
                </li>
            </ul>
        </nav>

        <div class="sidebar-footer">
            <div class="admin-user">
<<<<<<< HEAD
                <div class="admin-user-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="admin-user-info">
                    <span class="admin-user-name">{{ auth()->user()->name ?? 'Admin Utama' }}</span>
                    <span class="admin-user-role">Administrator</span>
                </div>
=======
                <i class="bi bi-person-circle" aria-hidden="true"></i>
                <span>{{ auth()->user()->name ?? 'Admin' }}</span>
>>>>>>> 3b50eb13f074e449caefc18f499851bd509a3b9d
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="admin-logout" type="submit">
<<<<<<< HEAD
                    <i class="bi bi-box-arrow-left"></i>Logout
=======
                    <i class="bi bi-box-arrow-left" aria-hidden="true"></i>Keluar
>>>>>>> 3b50eb13f074e449caefc18f499851bd509a3b9d
                </button>
            </form>
        </div>
    </aside>

<<<<<<< HEAD
    {{-- MAIN AREA --}}
    <div class="admin-main">
        <header class="admin-topbar">
            <a href="{{ route('admin.dashboard') }}" class="admin-topbar-brand">
                <span>CHO</span><span class="brand-amp">&</span><span>CO</span>
            </a>

            <div class="admin-topbar-right">
                <span>{{ auth()->user()->name ?? 'Admin Utama' }}</span>
                <div class="admin-user-avatar" style="width:28px; height:28px; font-size:12px;">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
            </div>
        </header>

=======
    <div class="admin-main">
        <header class="admin-topbar">
            <p class="admin-topbar-label">
                <span class="admin-topbar-brand">CHO<span>&amp;CO</span></span>
                <span aria-hidden="true"> / </span>Panel Administrasi
            </p>
            <span class="small text-muted">Admin</span>
        </header>

>>>>>>> 3b50eb13f074e449caefc18f499851bd509a3b9d
        <main class="admin-content">
            @if (session('success'))
                <div class="admin-alert admin-alert-success" role="status">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="admin-alert admin-alert-error" role="alert">{{ session('error') }}</div>
            @endif

            @yield('admin-content')
<<<<<<< HEAD
            @yield('content')
=======
>>>>>>> 3b50eb13f074e449caefc18f499851bd509a3b9d
        </main>
    </div>
</div>

<<<<<<< HEAD
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
=======
<x-confirm-modal />
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
>>>>>>> 3b50eb13f074e449caefc18f499851bd509a3b9d
