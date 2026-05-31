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
        /* Page-specific overrides only — layout & base handled by design-system */

        /* Sidebar local style (not in design-system layout.css for this page) */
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
        .sidebar-menu li a:hover { background: var(--blue-l); color: var(--blue); }
        .sidebar-menu li.active a { background: var(--blue-l); color: var(--blue); font-weight: 700; }
        .sidebar-icon { font-size: 16px; }

        /* Desktop layout */
        .dash-layout { display: grid; grid-template-columns: 240px 1fr; min-height: 100vh; }
        .dash-main { padding: 36px 40px; }
        .dash-topbar { display: none; }

        /* Desktop header */
        .dash-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 32px; flex-wrap: wrap; gap: 12px; }
        .dash-header h1 { font-size: 24px; font-weight: 800; }
        .dash-header p { font-size: 14px; color: var(--muted); margin-top: 2px; }

        /* Desktop stat card */
        .stat-card { background: var(--white); border: 1px solid var(--border); border-radius: var(--radius); padding: 22px 24px; }
        .stat-label { font-size: 12px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; margin-bottom: 8px; }
        .stat-value { font-size: 28px; font-weight: 800; color: var(--text); }
        .stat-sub { font-size: 13px; color: var(--muted); margin-top: 4px; }

        /* Desktop order card */
        .order-card { background: var(--white); border: 1px solid var(--border); border-radius: var(--radius); padding: 20px 24px; display: flex; align-items: center; gap: 20px; transition: box-shadow .2s; }
        .order-card:hover { box-shadow: var(--shadow); }
        .order-icon { width: 48px; height: 48px; min-width: 48px; background: var(--blue-l); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; }
        .order-info { flex: 1; min-width: 0; }
        .order-id { font-size: 13px; font-weight: 700; color: var(--muted); }
        .order-name { font-size: 15px; font-weight: 700; margin: 2px 0; }
        .order-date { font-size: 13px; color: var(--muted); }
        .order-progress { width: 160px; flex-shrink: 0; }
        .order-progress-label { font-size: 12px; color: var(--muted); margin-bottom: 6px; display: flex; justify-content: space-between; }

        /* Section helpers */
        .dash-stats-wrap { margin-bottom: 32px; }
        .dash-orders-header { margin-bottom: 12px; display: flex; align-items: center; justify-content: space-between; }
        .dash-orders-header-title { font-size: 16px; font-weight: 700; }
        .dash-orders-header-link { font-size: 13px; color: var(--blue); font-weight: 600; }
        .dash-orders-list { display: flex; flex-direction: column; gap: 12px; }
        .dash-section-header { margin: 32px 0 12px; display: flex; align-items: center; justify-content: space-between; }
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
            <span style="font-size:15px;font-weight:700">🫧 FreshWash</span>
        </div>
        <div class="dash-header">
            <div class="dash-header-text">
                <h1>Selamat datang, <?= $nama ?> 👋</h1>
                <p>Senin, 16 Juni 2025 — Ini ringkasan cucian kamu hari ini.</p>
            </div>
            <a href="order.php" class="btn btn-primary dash-header-btn">+ Buat Pesanan</a>
        </div>

        <!-- STATS -->
        <div class="grid-3 dash-stats-wrap">
            <div class="stat-card">
                <div class="stat-label">Pesanan Aktif</div>
                <div class="stat-value">2</div>
                <div class="stat-sub">Sedang diproses</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Selesai Bulan Ini</div>
                <div class="stat-value">8</div>
                <div class="stat-sub">Total 24 kg</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Pengeluaran</div>
                <div class="stat-value">Rp 168K</div>
                <div class="stat-sub">Bulan Juni 2025</div>
            </div>
        </div>

        <!-- ACTIVE ORDERS -->
        <div class="dash-orders-header">
            <div class="dash-orders-header-title">Pesanan Aktif</div>
            <a href="#" class="dash-orders-header-link">Lihat semua →</a>
        </div>
        <div class="dash-orders-list">

            <div class="order-card">
                <div class="order-icon">👕</div>
                <div class="order-info">
                    <div class="order-id">FW-2025-042</div>
                    <div class="order-name">Cuci Kiloan — 3 kg</div>
                    <div class="order-date">Masuk: 15 Jun 2025</div>
                </div>
                <div class="order-progress">
                    <div class="order-progress-label"><span>Disetrika</span><span>75%</span></div>
                    <div class="progress-bar"><div class="progress-fill" style="width:75%"></div></div>
                </div>
                <span class="badge badge-yellow">Disetrika</span>
            </div>

            <div class="order-card">
                <div class="order-icon">⚡</div>
                <div class="order-info">
                    <div class="order-id">FW-2025-041</div>
                    <div class="order-name">Express — 1.5 kg</div>
                    <div class="order-date">Masuk: 16 Jun 2025</div>
                </div>
                <div class="order-progress">
                    <div class="order-progress-label"><span>Dicuci</span><span>25%</span></div>
                    <div class="progress-bar"><div class="progress-fill" style="width:25%"></div></div>
                </div>
                <span class="badge badge-blue">Dicuci</span>
            </div>

        </div>

        <!-- RECENT HISTORY -->
        <div class="dash-section-header">
            <div class="dash-orders-header-title">Riwayat Terakhir</div>
        </div>
        <div class="card dash-table-wrap" style="padding:0;overflow:hidden">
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
