<?php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Turnamen Esport Kampus</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700" rel="stylesheet" />

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Vue (untuk halaman dengan data binding) -->
    <script src="https://unpkg.com/vue@3"></script>

    <style>
        :root {
            --bg-gradient: linear-gradient(135deg, #020617 0%, #0f172a 40%, #1d232f 100%);
            --primary: #6366f1;
            --primary-soft: rgba(99, 102, 241, 0.12);
            --accent: #22c55e;
            --danger-soft: rgba(248, 113, 113, 0.12);
            --card-bg: rgba(15, 23, 42, 0.9);
            --border-soft: rgba(148, 163, 184, 0.2);
            --text-muted: #9ca3af;
            --text-vs: #22c55e;
        }

        * {
            box-sizing: border-box;
        }

        .dashboard-floating-logo {
            position: fixed;
            top: 12%;
            right: 25px;
            width: 130px;
            opacity: 0.25; 
            pointer-events: none; 
            user-select: none;
            filter: drop-shadow(0 0 8px rgba(0,0,0,0.4));
            transition: opacity 0.25s ease;
        }

        .dashboard-floating-logo:hover {
            opacity: 0.4;
        }

        .vs{
            color: var(--text-vs);
        }

        .table-hover tbody tr {
            transition: background 0.15s ease;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Poppins', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-image: var(--bg-gradient);
            color: #e5e7eb;
            display: flex;
            flex-direction: column;
        }

        .navbar-glass {
            backdrop-filter: blur(14px);
            background: linear-gradient(120deg, rgba(15,23,42,0.85), rgba(30,64,175,0.85));
            border-bottom: 1px solid var(--border-soft);
        }

        .navbar-brand span {
            font-weight: 700;
            letter-spacing: 0.03em;
        }

        .nav-link {
            font-size: 0.95rem;
            font-weight: 500;
            color: #cbd5f5 !important;
            opacity: 0.75;
            transition: opacity 0.15s ease, transform 0.15s ease, color 0.15s ease;
        }

        .nav-link:hover {
            opacity: 1;
            transform: translateY(-1px);
        }

        .nav-link.active {
            color: #ffffff !important;
            opacity: 1;
        }

        .nav-pill {
            border-radius: 999px;
            padding-inline: 0.9rem !important;
            padding-block: 0.45rem !important;
        }

        .nav-pill-active {
            background: radial-gradient(circle at top left, var(--primary-soft), transparent 55%);
            border: 1px solid rgba(129, 140, 248, 0.35);
        }

        .app-shell {
            flex: 1;
            padding: 1.5rem 0 2rem;
        }

        @media (min-width: 992px) {
            .app-shell {
                padding-top: 2rem;
            }
        }

        .app-container {
            max-width: 1080px;
        }

        .card-soft {
            background: var(--card-bg);
            border-radius: 1.25rem;
            border: 1px solid var(--border-soft);
            box-shadow: 0 22px 60px rgba(15, 23, 42, 0.75);
        }

        .card-soft-header {
            border-bottom: 1px solid rgba(148, 163, 184, 0.2);
        }

        .badge-soft {
            border-radius: 999px;
            padding: 0.25rem 0.8rem;
            font-size: 0.75rem;
            font-weight: 500;
            border: 1px solid rgba(148, 163, 184, 0.3);
            background: rgba(15, 23, 42, 0.8);
            color: var(--text-muted);
        }

        .badge-soft-primary {
            background: rgba(99, 102, 241, 0.12);
            border-color: rgba(129, 140, 248, 0.55);
            color: #c7d2fe;
        }

        .badge-soft-green {
            background: rgba(34, 197, 94, 0.12);
            border-color: rgba(74, 222, 128, 0.55);
            color: #bbf7d0;
        }

        .badge-soft-danger {
            background: rgba(239, 68, 68, 0.08);
            border-color: rgba(248, 113, 113, 0.5);
            color: #fecaca;
        }

        .btn-pill {
            border-radius: 999px;
            font-weight: 500;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .btn-primary-soft {
            background: var(--primary-soft);
            border: 1px solid rgba(129, 140, 248, 0.5);
            color: #e0e7ff;
        }

        .btn-primary-soft:hover {
            background: rgba(79, 70, 229, 0.25);
            color: #ffffff;
        }

        .btn-outline-soft {
            border-color: var(--border-soft);
            color: #e5e7eb;
        }

        .btn-outline-soft:hover {
            border-color: #4b5563;
            background: rgba(15, 23, 42, 0.9);
        }

        .page-header-title {
            font-size: 1.4rem;
            font-weight: 600;
            letter-spacing: 0.02em;
        }

        .page-header-sub {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .table {
            margin-bottom: 0;
            color: #e5e7eb;
            border-color: rgba(55,65,81,0.8);
        }

        .table thead tr {
            background: radial-gradient(circle at top left, rgba(148, 163, 184, 0.12), transparent 60%);
        }

        .table thead th {
            border-bottom-color: rgba(75, 85, 99, 0.9);
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #9ca3af;
        }

        .table tbody tr {
            border-color: rgba(31, 41, 55, 0.9);
        }

        .table-hover tbody tr:hover {
            background: rgba(15, 23, 42, 0.85);
        }

        .form-control, .form-select {
            background-color: rgba(15, 23, 42, 0.85);
            border-radius: 0.9rem;
            border: 1px solid rgba(75, 85, 99, 0.9);
            color: #e5e7eb;
            font-size: 0.9rem;
        }

        .form-control:focus, .form-select:focus {
            background-color: rgba(15, 23, 42, 0.98);
            border-color: rgba(129, 140, 248, 0.8);
            box-shadow: 0 0 0 1px rgba(129, 140, 248, 0.4);
            color: #f9fafb;
        }

        .form-label {
            font-size: 0.85rem;
            color: #9ca3af;
        }

        .search-input {
            max-width: 260px;
        }

        .chip-genre {
            font-size: 0.75rem;
            padding: 0.15rem 0.6rem;
            border-radius: 999px;
            border: 1px solid rgba(148, 163, 184, 0.5);
            color: #e5e7eb;
            background: rgba(30, 64, 175, 0.25);
        }

        .chip-faculty {
            font-size: 0.75rem;
            padding: 0.15rem 0.6rem;
            border-radius: 999px;
            border: 1px solid rgba(52, 211, 153, 0.6);
            background: rgba(16, 185, 129, 0.16);
            color: #bbf7d0;
        }

        .pill-id {
            font-size: 0.7rem;
            border-radius: 999px;
            padding-inline: 0.5rem;
            padding-block: 0.1rem;
            border: 1px solid rgba(55, 65, 81, 0.9);
            color: #9ca3af;
        }

        .hero-gradient {
            border-radius: 1.5rem;
            padding: 1.4rem 1.6rem;
            background: radial-gradient(circle at top left, rgba(129, 140, 248, 0.22), transparent 55%),
                        radial-gradient(circle at bottom right, rgba(34, 197, 94, 0.2), transparent 55%),
                        rgba(15, 23, 42, 0.95);
            border: 1px solid rgba(148, 163, 184, 0.28);
        }

        .stat-card {
            border-radius: 1.2rem;
            padding: 1rem 1.1rem;
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(55, 65, 81, 0.9);
        }

        .stat-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #9ca3af;
            margin-bottom: 0.25rem;
        }

        .stat-value {
            font-size: 1.4rem;
            font-weight: 600;
        }

        .stat-tag {
            font-size: 0.75rem;
            color: #6ee7b7;
        }

        .alert-custom {
            border-radius: 1rem;
            background: rgba(30, 64, 175, 0.12);
            border: 1px solid rgba(129, 140, 248, 0.6);
            color: #e0e7ff;
            font-size: 0.85rem;
        }

        .alert-custom-danger {
            background: rgba(185, 28, 28, 0.12);
            border-color: rgba(248, 113, 113, 0.8);
            color: #fecaca;
        }

        .table-actions .btn {
            font-size: 0.75rem;
            padding: 0.25rem 0.6rem;
            border-radius: 999px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-glass py-2">
    <div class="container app-container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle"
                 style="width: 32px; height: 32px; background: radial-gradient(circle at 30% 20%, #4f46e5, #0f172a); border: 1px solid rgba(129,140,248,0.7);">
                <i class="bi bi-controller text-light"></i>
            </div>
            <span>Esports Campus</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse mt-2 mt-lg-0" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link nav-pill <?= (!isset($_GET['page']) || $_GET['page'] === 'dashboard') ? 'active nav-pill-active' : '' ?>"
                       href="index.php">
                        <i class="bi bi-layout-sidebar"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-pill <?= (($_GET['page'] ?? '') === 'games') ? 'active nav-pill-active' : '' ?>"
                       href="index.php?page=games">
                        <i class="bi bi-joystick"></i> Games
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-pill <?= (($_GET['page'] ?? '') === 'teams') ? 'active nav-pill-active' : '' ?>"
                       href="index.php?page=teams">
                        <i class="bi bi-people"></i> Teams
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-pill <?= (($_GET['page'] ?? '') === 'players') ? 'active nav-pill-active' : '' ?>"
                       href="index.php?page=players">
                        <i class="bi bi-person-badge"></i> Players
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-pill <?= (($_GET['page'] ?? '') === 'matches') ? 'active nav-pill-active' : '' ?>"
                       href="index.php?page=matches">
                        <i class="bi bi-trophy"></i> Matches
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="app-shell">
    <div class="container app-container">
