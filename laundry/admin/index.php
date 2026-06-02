<?php
require_once '../session_config.php';
requireAdmin('../login.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — FreshWash</title>
    <link rel="stylesheet" href="admin.css?v=4">
    <style>
    /* ── DASHBOARD ADMIN MOBILE ── */
    @media (max-width: 768px) {

        /* Layout utama: sidebar hilang dari grid */
        .admin-layout {
            grid-template-columns: 1fr;
        }

        /* Sidebar offcanvas */
        .admin-layout > .sidebar {
            position: fixed;
            top: 0;
            left: -260px;
            width: 240px;
            height: 100vh;
            z-index: 150;
            transition: left 0.28s ease;
        }
        .admin-layout > .sidebar.open {
            left: 0;
            box-shadow: 4px 0 24px rgba(0,0,0,0.15);
        }
        .sidebar-overlay.open { display: block; }

        /* Topbar */
        .topbar {
            padding: 0 16px;
        }
        .topbar .nav-hamburger {
            display: flex;
        }
        .topbar-date { display: none; }

        /* Page body */
        .page-body {
            padding: 16px;
        }

        /* Stat cards: 2x2 grid, equal height */
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 16px;
        }
        .stats-grid .stat-card {
            padding: 14px;
            display: flex;
            flex-direction: column;
            min-height: 110px;
        }
        .stats-grid .stat-card-top {
            min-height: 40px;
            margin-bottom: 8px;
        }
        .stats-grid .stat-icon {
            width: 34px;
            height: 34px;
            font-size: 15px;
            border-radius: 8px;
        }
        .stats-grid .stat-value {
            font-size: 20px;
            line-height: 1.1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .stats-grid .stat-label {
            font-size: 11px;
            line-height: 1.4;
            margin-top: 4px;
        }
        .stats-grid .stat-change {
            font-size: 10px;
            padding: 2px 5px;
        }

        /* Dash grid: stack vertikal */
        .admin-dash-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        /* Table card: biarkan melebar, container yang scroll */
        .table-card {
            overflow: hidden;
            border-radius: 12px;
        }
        .table-card .table-scroll-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .table-card .table-scroll-wrap table {
            min-width: 500px;
            width: 100%;
        }

        /* Table header stack */
        .table-header {
            flex-direction: row;
            align-items: center;
            padding: 14px 16px;
            gap: 8px;
        }
        .table-header .table-title {
            font-size: 14px;
        }
        .table-header .btn-sm {
            font-size: 12px;
            padding: 6px 12px;
            white-space: nowrap;
        }
        thead th {
            padding: 10px 14px;
            font-size: 10px;
        }
        tbody td {
            padding: 10px 14px;
            font-size: 13px;
        }

        /* Modal: bottom sheet */
        .modal-overlay {
            align-items: flex-end;
        }
        .modal {
            border-radius: 16px 16px 0 0;
            padding: 24px 20px 28px;
            max-width: 100%;
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal-footer {
            flex-direction: column-reverse;
            gap: 8px;
        }
        .modal-footer .btn {
            width: 100%;
            justify-content: center;
        }
    }
    </style>
</head>
<body>

<div class="admin-layout">

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <aside class="sidebar" id="adminSidebar">
    <?php include 'sidebar.php'; ?>
    </aside>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-left">
                <button class="nav-hamburger" id="adminHamburger" aria-label="Menu">
                    <span></span><span></span><span></span>
                </button>
                <div class="topbar-title">Dashboard</div>
            </div>
            <div class="topbar-right">
                <div class="notif-btn">🔔<div class="notif-dot"></div></div>
                <div class="topbar-date">Senin, 16 Juni 2025</div>
            </div>
        </div>

        <div class="page-body">

            <!-- STATS -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-card-top">
                        <div class="stat-icon blue">📦</div>
                        <span class="stat-change up">+12%</span>
                    </div>
                    <div class="stat-value">24</div>
                    <div class="stat-label">Pesanan Masuk Hari Ini</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-top">
                        <div class="stat-icon yellow">⏳</div>
                        <span class="stat-change up">+3</span>
                    </div>
                    <div class="stat-value">8</div>
                    <div class="stat-label">Sedang Diproses</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-top">
                        <div class="stat-icon green">✅</div>
                        <span class="stat-change up">+5%</span>
                    </div>
                    <div class="stat-value">16</div>
                    <div class="stat-label">Selesai Hari Ini</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-top">
                        <div class="stat-icon green">💰</div>
                        <span class="stat-change up">+8%</span>
                    </div>
                    <div class="stat-value">Rp 1.2jt</div>
                    <div class="stat-label">Pendapatan Hari Ini</div>
                </div>
            </div>

            <!-- DASH GRID: table + side panel -->
            <div class="admin-dash-grid">

                <!-- PESANAN MASUK -->
                <div class="table-card">
                    <div class="table-header">
                        <div class="table-title">Pesanan Masuk Hari Ini</div>
                        <a href="pesanan.php" class="btn btn-outline btn-sm">Lihat Semua</a>
                    </div>
                    <div class="table-scroll-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>No. Pesanan</th>
                                    <th>Pelanggan</th>
                                    <th>Layanan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="font-bold">FW-2025-048</td>
                                    <td>
                                        <div style="font-weight:600">Siti Rahayu</div>
                                        <div style="font-size:12px;color:var(--muted)">08:15 WIB</div>
                                    </td>
                                    <td>Cuci Kiloan · 4 kg</td>
                                    <td><span class="badge badge-gray">Baru Masuk</span></td>
                                    <td><button class="btn btn-primary btn-sm" onclick="openModal('FW-2025-048','Siti Rahayu','Cuci Kiloan · 4 kg','Baru Masuk')">Update</button></td>
                                </tr>
                                <tr>
                                    <td class="font-bold">FW-2025-047</td>
                                    <td>
                                        <div style="font-weight:600">Budi Santoso</div>
                                        <div style="font-size:12px;color:var(--muted)">07:50 WIB</div>
                                    </td>
                                    <td>Express · 2 kg</td>
                                    <td><span class="badge badge-blue">Dicuci</span></td>
                                    <td><button class="btn btn-primary btn-sm" onclick="openModal('FW-2025-047','Budi Santoso','Express · 2 kg','Dicuci')">Update</button></td>
                                </tr>
                                <tr>
                                    <td class="font-bold">FW-2025-046</td>
                                    <td>
                                        <div style="font-weight:600">Dewi Lestari</div>
                                        <div style="font-size:12px;color:var(--muted)">07:30 WIB</div>
                                    </td>
                                    <td>Dry Cleaning · 3 pcs</td>
                                    <td><span class="badge badge-yellow">Disetrika</span></td>
                                    <td><button class="btn btn-primary btn-sm" onclick="openModal('FW-2025-046','Dewi Lestari','Dry Cleaning · 3 pcs','Disetrika')">Update</button></td>
                                </tr>
                                <tr>
                                    <td class="font-bold">FW-2025-045</td>
                                    <td>
                                        <div style="font-weight:600">Andi Wijaya</div>
                                        <div style="font-size:12px;color:var(--muted)">07:00 WIB</div>
                                    </td>
                                    <td>Cuci Kiloan · 5 kg</td>
                                    <td><span class="badge badge-green">Selesai</span></td>
                                    <td><button class="btn btn-ghost btn-sm">Detail</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- SIDE PANEL -->
                <div class="admin-dash-side">

                    <!-- Perlu Dijemput -->
                    <div class="table-card">
                        <div class="table-header">
                            <div class="table-title">Perlu Dijemput</div>
                            <span class="badge badge-red">3</span>
                        </div>
                        <div class="pickup-list">
                            <div class="pickup-item">
                                <div>
                                    <div class="pickup-name">Rina Marlina</div>
                                    <div class="pickup-meta">Jl. Merdeka No.5 · 09:00–11:00</div>
                                </div>
                                <button class="btn btn-success btn-sm">Jemput</button>
                            </div>
                            <div class="pickup-item">
                                <div>
                                    <div class="pickup-name">Hendra Gunawan</div>
                                    <div class="pickup-meta">Jl. Sudirman No.12 · 10:00–12:00</div>
                                </div>
                                <button class="btn btn-success btn-sm">Jemput</button>
                            </div>
                            <div class="pickup-item" style="border-bottom:none">
                                <div>
                                    <div class="pickup-name">Maya Sari</div>
                                    <div class="pickup-meta">Jl. Pahlawan No.3 · 13:00–15:00</div>
                                </div>
                                <button class="btn btn-success btn-sm">Jemput</button>
                            </div>
                        </div>
                    </div>

                    <!-- Siap Diantar -->
                    <div class="table-card">
                        <div class="table-header">
                            <div class="table-title">Siap Diantar</div>
                            <span class="badge badge-green">2</span>
                        </div>
                        <div class="pickup-list">
                            <div class="pickup-item">
                                <div>
                                    <div class="pickup-name">FW-2025-040 · Budi</div>
                                    <div class="pickup-meta">Cuci Kiloan · 3 kg</div>
                                </div>
                                <button class="btn btn-primary btn-sm">Antar</button>
                            </div>
                            <div class="pickup-item" style="border-bottom:none">
                                <div>
                                    <div class="pickup-name">FW-2025-039 · Sari</div>
                                    <div class="pickup-meta">Express · 1.5 kg</div>
                                </div>
                                <button class="btn btn-primary btn-sm">Antar</button>
                            </div>
                        </div>
                    </div>

                </div><!-- /admin-dash-side -->
            </div><!-- /admin-dash-grid -->

        </div>
    </div>
</div>

<!-- MODAL UPDATE STATUS -->
<div class="modal-overlay" id="modalOverlay" onclick="closeModal(event)">
    <div class="modal">
        <div class="modal-title">Update Status Pesanan</div>
        <div style="background:var(--bg);border-radius:8px;padding:14px 16px;margin-bottom:20px;font-size:13px">
            <div style="font-weight:700" id="modalId"></div>
            <div style="color:var(--muted);margin-top:2px" id="modalDetail"></div>
        </div>
        <div class="form-group">
            <label>Status Baru</label>
            <select id="modalStatus">
                <option value="Baru Masuk">Baru Masuk</option>
                <option value="Dicuci">Dicuci</option>
                <option value="Dijemur">Dijemur</option>
                <option value="Disetrika">Disetrika</option>
                <option value="Selesai">Siap Diambil / Selesai</option>
            </select>
        </div>
        <div class="form-group">
            <label>Catatan (opsional)</label>
            <input type="text" placeholder="Contoh: selesai lebih cepat">
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModalDirect()">Batal</button>
            <button class="btn btn-primary" onclick="closeModalDirect()">Simpan Perubahan</button>
        </div>
    </div>
</div>

<script>
function openModal(id, nama, detail, status) {
    document.getElementById('modalId').textContent = id + ' · ' + nama;
    document.getElementById('modalDetail').textContent = detail;
    document.getElementById('modalStatus').value = status;
    document.getElementById('modalOverlay').classList.add('open');
}
function closeModal(e) {
    if (e.target === document.getElementById('modalOverlay')) closeModalDirect();
}
function closeModalDirect() {
    document.getElementById('modalOverlay').classList.remove('open');
}

(function() {
    const sidebar   = document.getElementById('adminSidebar');
    const overlay   = document.getElementById('sidebarOverlay');
    const hamburger = document.getElementById('adminHamburger');

    function openSidebar()  { sidebar.classList.add('open'); overlay.classList.add('open'); hamburger.classList.add('open'); }
    function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('open'); hamburger.classList.remove('open'); }

    if (hamburger) hamburger.addEventListener('click', openSidebar);
    if (overlay)   overlay.addEventListener('click', closeSidebar);

    window.addEventListener('resize', () => { if (window.innerWidth > 768) closeSidebar(); });
})();
</script>
</body>
</html>
