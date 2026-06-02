<?php
require_once 'session_config.php';
requireLogin('login.php');
$nama = htmlspecialchars($_SESSION['nama'] ?? 'Pengguna');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — FreshWash</title>
    <link rel="stylesheet" href="style.css">
    <style>
    .dash-layout { display: grid; grid-template-columns: 240px 1fr; min-height: 100vh; }
    .sidebar {
        background: var(--white);
        border-right: 1px solid var(--border);
        padding: 28px 0;
        position: sticky;
        top: 0;
        height: 100vh;
        overflow-y: auto;
    }
    .sidebar-logo { font-size: 18px; font-weight: 800; color: var(--blue); padding: 0 24px 24px; border-bottom: 1px solid var(--border); }
    .sidebar-logo span { color: var(--text); }
    .sidebar-menu { padding: 16px 12px; list-style: none; }
    .sidebar-menu li a { display: flex; align-items: center; gap: 10px; padding: 10px 14px; border-radius: 9px; font-size: 14px; font-weight: 500; color: var(--muted); transition: all .2s; }
    .sidebar-menu li a:hover, .sidebar-menu li.active a { background: var(--blue-l); color: var(--blue); font-weight: 700; }
    .dash-main { padding: 36px 40px; }
    .dash-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 32px; flex-wrap: wrap; gap: 12px; }
    .dash-header h1 { font-size: 24px; font-weight: 800; }
    .dash-stats-wrap { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 28px; }
    .stat-card { background: var(--white); border: 1px solid var(--border); border-radius: var(--radius); padding: 22px 24px; }
    .stat-label { font-size: 12px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; margin-bottom: 8px; line-height: 1.4; }
    .stat-value { font-size: 28px; font-weight: 800; line-height: 1.1; }
    .stat-sub   { font-size: 13px; color: var(--muted); margin-top: 4px; }

    /* Order card desktop */
    .order-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 20px 24px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: box-shadow .2s;
        margin-bottom: 12px;
    }
    .order-card:hover { box-shadow: 0 4px 16px rgba(37,99,235,0.1); }
    .order-icon {
        width: 44px; height: 44px; min-width: 44px;
        background: var(--blue-l);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .order-info { flex: 1; min-width: 0; }
    .order-id   { font-size: 12px; font-weight: 700; color: var(--muted); }
    .order-name { font-size: 14px; font-weight: 700; margin: 2px 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .order-date { font-size: 12px; color: var(--muted); }
    .order-card-right {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-shrink: 0;
        margin-left: auto;
    }
    .order-progress {
        width: 160px;
        flex-shrink: 0;
    }
    .order-progress-label {
        font-size: 11px;
        color: var(--muted);
        margin-bottom: 5px;
        display: flex;
        justify-content: flex-end;
    }
    .order-card-right .badge {
        flex-shrink: 0;
        min-width: 80px;
        justify-content: center;
    }
    .dash-orders-header { display: flex; align-items: center; justify-content: space-between; margin: 24px 0 12px; }
    .dash-orders-header-title { font-size: 16px; font-weight: 700; }
    .dash-orders-header-link  { font-size: 13px; color: var(--blue); font-weight: 600; }
    .dash-orders-list { display: flex; flex-direction: column; gap: 0; }
    .dash-section-header { display: flex; align-items: center; justify-content: space-between; margin: 24px 0 12px; }
    .dash-topbar {
        display: none;
        align-items: center;
        gap: 12px;
        padding: 0 16px;
        height: 52px;
        border-bottom: 1px solid var(--border);
        background: var(--white);
        position: sticky;
        top: 0;
        z-index: 49;
    }

    /* ── MOBILE ── */
    @media (max-width: 768px) {

        /* Layout */
        .dash-layout { grid-template-columns: 1fr; }
        .dash-layout > .sidebar {
            position: fixed;
            top: 0; left: -260px;
            width: 240px; height: 100vh;
            z-index: 150;
            transition: left 0.28s ease;
        }
        .dash-layout > .sidebar.open {
            left: 0;
            box-shadow: 4px 0 24px rgba(0,0,0,0.15);
        }

        /* Topbar */
        .dash-topbar {
            display: flex;
            height: 56px;
            padding: 0 20px;
            justify-content: space-between;
            align-items: center;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            margin: 0 -16px;
        }
        .dash-main { padding: 0 16px 40px; }

        /* Header */
        .dash-header {
            padding: 24px 0 8px;
            margin-bottom: 0;
            flex-direction: column;
            align-items: flex-start;
            gap: 0;
        }
        .dash-header-text { margin-bottom: 16px; }
        .dash-header h1 { font-size: 20px; font-weight: 800; line-height: 1.3; }
        .dash-header p  { font-size: 13px; color: var(--muted); margin-top: 4px; }

        /* CTA button — full width */
        .dash-header-btn {
            display: flex !important;
            width: 100%;
            justify-content: center;
            align-items: center;
            height: 52px;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 8px;
            box-shadow: 0 4px 16px rgba(37,99,235,0.22);
        }

        /* ── STAT CARDS: 1 lebar atas + 2 kecil bawah ── */
        .dash-stats-wrap {
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 12px !important;
            margin: 8px 0 24px !important;
        }

        /* Card 1: full width, layout sama dengan card 2 & 3 */
        .dash-stats-wrap .stat-card:nth-child(1) {
            grid-column: span 2;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 14px;
        }
        .dash-stats-wrap .stat-card:nth-child(1) .stat-card-top {
            margin-bottom: 0;
            flex-shrink: 0;
        }
        .dash-stats-wrap .stat-card:nth-child(1) .stat-icon {
            width: 40px; height: 40px;
            font-size: 18px;
            border-radius: 10px;
        }
        .dash-stats-wrap .stat-card:nth-child(1) .stat-text {
            flex: 1;
            min-width: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .dash-stats-wrap .stat-card:nth-child(1) .stat-text-left {
            min-width: 0;
        }
        .dash-stats-wrap .stat-card:nth-child(1) .stat-value {
            font-size: 28px;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 3px;
        }
        .dash-stats-wrap .stat-card:nth-child(1) .stat-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--muted);
            margin-bottom: 2px;
            line-height: 1.3;
        }
        .dash-stats-wrap .stat-card:nth-child(1) .stat-sub {
            font-size: 10px;
            color: var(--muted);
        }

        /* Card 2 & 3: 2 kolom seimbang, layout horizontal icon + teks */
        .dash-stats-wrap .stat-card:nth-child(2),
        .dash-stats-wrap .stat-card:nth-child(3) {
            grid-column: span 1;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 12px;
            min-width: 0;
        }
        .dash-stats-wrap .stat-card:nth-child(2) .stat-card-top,
        .dash-stats-wrap .stat-card:nth-child(3) .stat-card-top {
            margin-bottom: 0;
            flex-shrink: 0;
        }
        .dash-stats-wrap .stat-card:nth-child(2) .stat-icon,
        .dash-stats-wrap .stat-card:nth-child(3) .stat-icon {
            width: 34px; height: 34px;
            font-size: 15px;
            border-radius: 8px;
        }
        .dash-stats-wrap .stat-card:nth-child(2) .stat-text,
        .dash-stats-wrap .stat-card:nth-child(3) .stat-text {
            flex: 1;
            min-width: 0;
        }
        .dash-stats-wrap .stat-card:nth-child(2) .stat-value,
        .dash-stats-wrap .stat-card:nth-child(3) .stat-value {
            font-size: 18px;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .dash-stats-wrap .stat-card:nth-child(2) .stat-label,
        .dash-stats-wrap .stat-card:nth-child(3) .stat-label {
            font-size: 10px;
            font-weight: 600;
            line-height: 1.3;
            color: var(--muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .dash-stats-wrap .stat-card:nth-child(2) .stat-sub,
        .dash-stats-wrap .stat-card:nth-child(3) .stat-sub { display: none; }

        /* Section headers */
        .dash-orders-header,
        .dash-section-header { margin: 20px 0 10px; }
        .dash-orders-header-title { font-size: 15px; font-weight: 700; }

        /* Order card mobile */
        .order-card {
            padding: 16px;
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
            position: relative;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 10px;
        }
        .order-card-top {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            width: 100%;
        }
        .order-icon  { width: 40px; height: 40px; min-width: 40px; font-size: 18px; border-radius: 12px; }
        .order-info  { flex: 1; min-width: 0; padding-right: 60px; }
        .order-id    { font-size: 11px; }
        .order-name  { font-size: 14px; white-space: normal; }
        .order-date  { font-size: 11px; }
        .order-card > .order-card-right {
            display: flex;
            flex-direction: column;
            width: 100%;
            gap: 6px;
            padding-top: 12px;
            border-top: 1px solid var(--border);
            margin-left: 0;
        }
        .order-card > .order-card-right .order-progress { width: 100%; }
        .order-card > .order-card-right .order-progress-label {
            justify-content: space-between;
            margin-bottom: 6px;
        }
        .order-card > .order-card-right .order-progress-label::before {
            content: attr(data-label);
            font-size: 11px;
            color: var(--muted);
        }
        .order-card > .order-card-right .badge { align-self: flex-start; }
    }
    </style>
</head>
<body>

<div class="dash-layout">
    <!-- SIDEBAR OVERLAY -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="dashSidebar">
        <div class="sidebar-logo">🫧 Fresh<span>Wash</span></div>
        <ul class="sidebar-menu">
            <li class="active"><a href="dashboard.php"><span class="sidebar-icon">🏠</span> Dashboard</a></li>
            <li><a href="order.php"><span class="sidebar-icon">➕</span> Buat Pesanan</a></li>
            <li><a href="tracking.php?from=dashboard"><span class="sidebar-icon">📍</span> Tracking</a></li>
            <li><a href="#"><span class="sidebar-icon">📋</span> Riwayat</a></li>
            <li><a href="#"><span class="sidebar-icon">👤</span> Profil</a></li>
            <li style="margin-top:auto"><a href="auth.php?action=logout"><span class="sidebar-icon">🚪</span> Keluar</a></li>
        </ul>
    </aside>

    <!-- MAIN -->
    <main class="dash-main">
        <!-- Mobile topbar -->
        <div class="dash-topbar" id="dashTopbar">
            <button class="nav-hamburger" id="dashHamburger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
            <span style="font-size:15px;font-weight:800;color:var(--blue);letter-spacing:-0.3px">Fresh<span style="color:var(--text)">Wash</span></span>
            <div style="width:40px"></div>
        </div>
        <div class="dash-header">
            <div class="dash-header-text">
                <h1>Selamat datang, <?= $nama ?> 👋</h1>
                <p>Senin, 16 Juni 2025 — Ini ringkasan cucian kamu hari ini.</p>
            </div>
            <a href="order.php" class="btn btn-primary dash-header-btn">+ Buat Pesanan</a>
        </div>

        <!-- STATS -->
        <div class="dash-stats-wrap">

            <!-- Card 1: full width -->
            <div class="stat-card">
                <div class="stat-card-top">
                    <div class="stat-icon blue">🧺</div>
                </div>
                <div class="stat-text">
                    <div class="stat-text-left">
                        <div class="stat-value">2</div>
                        <div class="stat-label">Pesanan Aktif</div>
                    </div>
                    <div class="stat-sub">Sedang diproses</div>
                </div>
            </div>

            <!-- Card 2: Selesai -->
            <div class="stat-card">
                <div class="stat-card-top">
                    <div class="stat-icon green">✅</div>
                </div>
                <div class="stat-text">
                    <div class="stat-value">8</div>
                    <div class="stat-label">Selesai Bulan Ini</div>
                </div>
            </div>

            <!-- Card 3: Pengeluaran -->
            <div class="stat-card">
                <div class="stat-card-top">
                    <div class="stat-icon yellow">💰</div>
                </div>
                <div class="stat-text">
                    <div class="stat-value">Rp 168K</div>
                    <div class="stat-label">Pengeluaran</div>
                </div>
            </div>

        </div>

        <!-- ACTIVE ORDERS -->
        <div class="dash-orders-header">
            <div class="dash-orders-header-title">Pesanan Aktif</div>
            <a href="#" class="dash-orders-header-link">Lihat semua →</a>
        </div>
        <div class="dash-orders-list">

            <div class="order-card">
                <div class="order-card-top">
                    <div class="order-icon">👕</div>
                    <div class="order-info">
                        <div class="order-id">FW-2025-042</div>
                        <div class="order-name">Cuci Kiloan — 3 kg</div>
                        <div class="order-date">Masuk: 15 Jun 2025</div>
                    </div>
                </div>
                <div class="order-card-right">
                    <div class="order-progress">
                        <div class="order-progress-label" data-label="Disetrika"><span>75%</span></div>
                        <div class="progress-bar"><div class="progress-fill" style="width:75%"></div></div>
                    </div>
                    <span class="badge badge-yellow">Disetrika</span>
                </div>
            </div>

            <div class="order-card">
                <div class="order-card-top">
                    <div class="order-icon">⚡</div>
                    <div class="order-info">
                        <div class="order-id">FW-2025-041</div>
                        <div class="order-name">Express — 1.5 kg</div>
                        <div class="order-date">Masuk: 16 Jun 2025</div>
                    </div>
                </div>
                <div class="order-card-right">
                    <div class="order-progress">
                        <div class="order-progress-label" data-label="Dicuci"><span>25%</span></div>
                        <div class="progress-bar"><div class="progress-fill" style="width:25%"></div></div>
                    </div>
                    <span class="badge badge-blue">Dicuci</span>
                </div>
            </div>

        </div>

        <!-- RECENT HISTORY -->
        <div class="dash-section-header">
            <div class="dash-orders-header-title">Riwayat Terakhir</div>
        </div>
        <div class="card dash-table-wrap" style="padding:0">
            <div style="overflow-x:auto;-webkit-overflow-scrolling:touch">
            <table style="width:100%;border-collapse:collapse;font-size:14px;min-width:460px">
                <thead>
                    <tr style="background:var(--bg)">
                        <th style="padding:12px 20px;text-align:left;font-size:12px;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.05em;border-bottom:1px solid var(--border)">No. Pesanan</th>
                        <th style="padding:12px 20px;text-align:left;font-size:12px;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.05em;border-bottom:1px solid var(--border)">Layanan</th>
                        <th style="padding:12px 20px;text-align:left;font-size:12px;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.05em;border-bottom:1px solid var(--border)">Tanggal</th>
                        <th style="padding:12px 20px;text-align:left;font-size:12px;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.05em;border-bottom:1px solid var(--border)">Total</th>
                        <th style="padding:12px 20px;text-align:left;font-size:12px;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.05em;border-bottom:1px solid var(--border)">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom:1px solid var(--border)">
                        <td style="padding:14px 20px;font-weight:600">FW-2025-040</td>
                        <td style="padding:14px 20px">Cuci Kiloan</td>
                        <td style="padding:14px 20px;color:var(--muted)">10 Jun 2025</td>
                        <td style="padding:14px 20px;font-weight:700">Rp 21.000</td>
                        <td style="padding:14px 20px"><span class="badge badge-green">Selesai</span></td>
                    </tr>
                    <tr style="border-bottom:1px solid var(--border)">
                        <td style="padding:14px 20px;font-weight:600">FW-2025-038</td>
                        <td style="padding:14px 20px">Dry Cleaning</td>
                        <td style="padding:14px 20px;color:var(--muted)">5 Jun 2025</td>
                        <td style="padding:14px 20px;font-weight:700">Rp 75.000</td>
                        <td style="padding:14px 20px"><span class="badge badge-green">Selesai</span></td>
                    </tr>
                    <tr>
                        <td style="padding:14px 20px;font-weight:600">FW-2025-035</td>
                        <td style="padding:14px 20px">Express</td>
                        <td style="padding:14px 20px;color:var(--muted)">1 Jun 2025</td>
                        <td style="padding:14px 20px;font-weight:700">Rp 18.000</td>
                        <td style="padding:14px 20px"><span class="badge badge-green">Selesai</span></td>
                    </tr>
                </tbody>
            </table>
            </div>
        </div>
    </main>
</div>

<script>
(function() {
    const sidebar  = document.getElementById('dashSidebar');
    const overlay  = document.getElementById('sidebarOverlay');
    const hamburger = document.getElementById('dashHamburger');

    function openSidebar() {
        sidebar.classList.add('open');
        overlay.classList.add('open');
        hamburger.classList.add('open');
    }
    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('open');
        hamburger.classList.remove('open');
    }

    if (hamburger) hamburger.addEventListener('click', openSidebar);
    if (overlay)   overlay.addEventListener('click', closeSidebar);

    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) closeSidebar();
    });
})();
</script>
</body>
</html>
