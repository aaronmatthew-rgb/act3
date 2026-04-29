<?php
require_once __DIR__ . '/../classes/Auth.php';
Auth::requireLogin();
$currentUser = Auth::user();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Smart OMS' ?> | Smart Order Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --bg:       #0b0f1a;
            --surface:  #131929;
            --surface2: #1a2235;
            --border:   #243050;
            --accent:   #4f8ef7;
            --accent2:  #22d3a5;
            --danger:   #f75858;
            --warn:     #f7c04f;
            --text:     #e8edf8;
            --muted:    #8898b8;
            --sidebar:  260px;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); display: flex; }

        /* ─── SIDEBAR ─── */
        #sidebar {
            width: var(--sidebar);
            min-height: 100vh;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            z-index: 200;
            overflow-y: auto;
        }
        .sidebar-brand {
            padding: 24px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .brand-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; color: #fff; flex-shrink: 0;
        }
        .logo-title { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1rem; color: var(--text); }
        .logo-sub { font-size: .62rem; color: var(--muted); letter-spacing: 1px; text-transform: uppercase; margin-top: 1px; }

        .nav-section-label {
            padding: 18px 20px 6px;
            font-size: .62rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--muted);
            font-weight: 700;
        }
        .nav-links { padding: 0 10px; display: flex; flex-direction: column; gap: 2px; }
        .nav-links a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            color: var(--muted);
            text-decoration: none;
            font-size: .875rem;
            font-weight: 500;
            border-radius: 10px;
            transition: all .2s;
            position: relative;
        }
        .nav-links a:hover { background: var(--surface2); color: var(--text); }
        .nav-links a.active { background: rgba(79,142,247,.12); color: var(--accent); }
        .nav-links a.active::before {
            content: '';
            position: absolute;
            left: 0; top: 50%;
            transform: translateY(-50%);
            width: 3px; height: 20px;
            background: var(--accent);
            border-radius: 0 3px 3px 0;
        }
        .nav-links a i { font-size: 1rem; width: 20px; text-align: center; flex-shrink: 0; }
        .nav-divider { height: 1px; background: var(--border); margin: 8px 20px; }

        .sidebar-footer { margin-top: auto; padding: 14px; border-top: 1px solid var(--border); }
        .user-card {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .user-avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Syne', sans-serif;
            font-weight: 800; font-size: .8rem; color: #fff; flex-shrink: 0;
        }
        .uname { font-size: .82rem; font-weight: 600; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 140px; }
        .urole { font-size: .63rem; color: var(--accent); text-transform: uppercase; letter-spacing: 1px; font-weight: 600; }
        .btn-logout {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%; padding: 10px;
            background: transparent;
            border: 1px solid rgba(247,88,88,.25);
            color: #f75858; border-radius: 10px;
            font-size: .82rem; font-weight: 600;
            text-decoration: none; transition: all .2s; cursor: pointer;
        }
        .btn-logout:hover { background: rgba(247,88,88,.1); color: #f75858; border-color: rgba(247,88,88,.4); }

        /* ─── MAIN ─── */
        #main-content { margin-left: var(--sidebar); flex: 1; min-height: 100vh; display: flex; flex-direction: column; }
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 16px 28px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
        }
        .topbar h1 { font-family: 'Syne', sans-serif; font-size: 1.15rem; font-weight: 700; color: var(--text); }
        .topbar-sub { font-size: .72rem; color: var(--muted); margin-top: 1px; }
        .date-badge {
            display: flex; align-items: center; gap: 6px;
            padding: 6px 12px;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: .78rem; color: var(--muted);
        }
        .date-badge i { color: var(--accent); }
        .page-content { padding: 28px 28px; flex: 1; }

        /* ─── CARDS ─── */
        .card-custom { background: var(--surface); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; }
        .card-header-custom { padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .card-title { font-family: 'Syne', sans-serif; font-weight: 700; font-size: .95rem; color: var(--text); display: flex; align-items: center; gap: 8px; }
        .card-body-custom { padding: 20px; }

        /* ─── STATS ─── */
        .stat-card { background: var(--surface); border: 1px solid var(--border); border-radius: 14px; padding: 22px; transition: transform .2s, border-color .2s; }
        .stat-card:hover { transform: translateY(-2px); border-color: rgba(79,142,247,.3); }
        .stat-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; margin-bottom: 16px; }
        .stat-icon.blue   { background: rgba(79,142,247,.12); color: var(--accent); }
        .stat-icon.green  { background: rgba(34,211,165,.12); color: var(--accent2); }
        .stat-icon.red    { background: rgba(247,88,88,.12);  color: var(--danger); }
        .stat-icon.yellow { background: rgba(247,192,79,.12); color: var(--warn); }
        .stat-value { font-family: 'Syne', sans-serif; font-size: 2rem; font-weight: 800; color: var(--text); line-height: 1; }
        .stat-label { font-size: .8rem; color: var(--muted); margin-top: 5px; }

        /* ─── TABLE ─── */
        .table-dark-custom { width: 100%; border-collapse: collapse; }
        .table-dark-custom thead th { background: var(--surface2); padding: 12px 16px; font-size: .7rem; text-transform: uppercase; letter-spacing: 1.5px; color: var(--muted); font-weight: 700; border-bottom: 1px solid var(--border); white-space: nowrap; }
        .table-dark-custom tbody tr { border-bottom: 1px solid rgba(36,48,80,.6); transition: background .15s; }
        .table-dark-custom tbody tr:last-child { border-bottom: none; }
        .table-dark-custom tbody tr:hover { background: rgba(26,34,53,.8); }
        .table-dark-custom td { padding: 13px 16px; font-size: .875rem; color: var(--text); vertical-align: middle; }

        /* ─── BADGES ─── */
        .badge-status { padding: 4px 10px; border-radius: 20px; font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .8px; display: inline-block; }
        .badge-pending    { background: rgba(247,192,79,.12); color: var(--warn);   border: 1px solid rgba(247,192,79,.2); }
        .badge-processing { background: rgba(79,142,247,.12); color: var(--accent); border: 1px solid rgba(79,142,247,.2); }
        .badge-completed  { background: rgba(34,211,165,.12); color: var(--accent2);border: 1px solid rgba(34,211,165,.2); }
        .badge-cancelled  { background: rgba(247,88,88,.12);  color: var(--danger); border: 1px solid rgba(247,88,88,.2); }
        .badge-admin      { background: rgba(79,142,247,.12); color: var(--accent); border: 1px solid rgba(79,142,247,.2); }
        .badge-staff      { background: rgba(34,211,165,.12); color: var(--accent2);border: 1px solid rgba(34,211,165,.2); }

        /* ─── BUTTONS ─── */
        .btn-accent { background: var(--accent); border: none; color: #fff; border-radius: 9px; padding: 9px 18px; font-size: .85rem; font-weight: 600; cursor: pointer; transition: all .2s; text-decoration: none; display: inline-flex; align-items: center; gap: 7px; font-family: 'DM Sans', sans-serif; }
        .btn-accent:hover { background: #3d7ef5; color: #fff; transform: translateY(-1px); }
        .btn-icon { width: 32px; height: 32px; border-radius: 8px; border: none; display: inline-flex; align-items: center; justify-content: center; font-size: .85rem; cursor: pointer; transition: all .2s; text-decoration: none; }
        .btn-edit   { background: rgba(79,142,247,.12); color: var(--accent); }
        .btn-delete { background: rgba(247,88,88,.12);  color: var(--danger); }
        .btn-edit:hover   { background: rgba(79,142,247,.25); color: var(--accent); }
        .btn-delete:hover { background: rgba(247,88,88,.25); color: var(--danger); }

        /* ─── FORMS ─── */
        .form-label-custom { font-size: .72rem; font-weight: 700; color: var(--muted); margin-bottom: 7px; display: block; text-transform: uppercase; letter-spacing: .8px; }
        .form-control-custom { width: 100%; background: var(--surface2); border: 1px solid var(--border); color: var(--text); border-radius: 9px; padding: 10px 14px; font-size: .875rem; outline: none; transition: border-color .2s, box-shadow .2s; font-family: 'DM Sans', sans-serif; }
        .form-control-custom:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(79,142,247,.1); }
        .form-control-custom option { background: var(--surface2); }

        /* ─── ALERTS ─── */
        .alert-custom { padding: 13px 18px; border-radius: 11px; margin-bottom: 22px; font-size: .875rem; display: flex; align-items: center; gap: 10px; font-weight: 500; }
        .alert-success { background: rgba(34,211,165,.08); border: 1px solid rgba(34,211,165,.25); color: var(--accent2); }
        .alert-error   { background: rgba(247,88,88,.08);  border: 1px solid rgba(247,88,88,.25);  color: var(--danger); }

        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); transition: transform .3s; }
            #sidebar.open { transform: translateX(0); }
            #main-content { margin-left: 0; }
            .page-content { padding: 20px 16px; }
        }
    </style>
</head>
<body>

<!-- ══ SIDEBAR ══ -->
<aside id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-box-seam-fill"></i></div>
        <div>
            <div class="logo-title">SmartOMS</div>
            <div class="logo-sub">Order Management</div>
        </div>
    </div>

    <div class="nav-section-label">Main</div>
    <div class="nav-links">
        <a href="dashboard.php" class="<?= $currentPage==='dashboard.php'?'active':'' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="customers.php" class="<?= $currentPage==='customers.php'?'active':'' ?>">
            <i class="bi bi-people-fill"></i> Customers
        </a>
        <a href="orders.php" class="<?= $currentPage==='orders.php'?'active':'' ?>">
            <i class="bi bi-cart-fill"></i> Orders
        </a>
        <a href="reports.php" class="<?= $currentPage==='reports.php'?'active':'' ?>">
            <i class="bi bi-bar-chart-fill"></i> Reports
        </a>
    </div>

    <?php if (Auth::isAdmin()): ?>
    <div class="nav-divider"></div>
    <div class="nav-section-label">Admin</div>
    <div class="nav-links">
        <a href="users.php" class="<?= $currentPage==='users.php'?'active':'' ?>">
            <i class="bi bi-person-badge-fill"></i> User Management
        </a>
    </div>
    <?php endif; ?>

    <div class="nav-divider"></div>
    <div class="nav-section-label">Info</div>
    <div class="nav-links">
        <a href="about.php" class="<?= $currentPage==='about.php'?'active':'' ?>">
            <i class="bi bi-info-circle-fill"></i> About Project
        </a>
        <a href="developers.php" class="<?= $currentPage==='developers.php'?'active':'' ?>">
            <i class="bi bi-code-slash"></i> Developers
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar"><?= strtoupper(substr($currentUser['name'], 0, 2)) ?></div>
            <div>
                <div class="uname"><?= htmlspecialchars($currentUser['name']) ?></div>
                <div class="urole"><?= $currentUser['role'] ?></div>
            </div>
        </div>
        <a href="../logout.php" class="btn-logout">
            <i class="bi bi-box-arrow-left"></i> Sign Out
        </a>
    </div>
</aside>

<!-- ══ MAIN ══ -->
<div id="main-content">
    <div class="topbar">
        <div>
            <h1><?= $pageTitle ?? 'Dashboard' ?></h1>
            <div class="topbar-sub">Smart Order Management System</div>
        </div>
        <div class="date-badge">
            <i class="bi bi-calendar3"></i>
            <?= date('D, M j Y') ?>
        </div>
    </div>
    <div class="page-content">