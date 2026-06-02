<?php
require_once '../session_config.php';
requireAdmin('../login.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan — FreshWash Admin</title>
    <link rel="stylesheet" href="admin.css?v=4">
    <style>
    /* ── PESANAN MOBILE ── */
    @media (max-width: 768px) {

        .admin-layout { grid-template-columns: 1fr; }

        .admin-layout > .sidebar {
            position: fixed;
            top: 0; left: -260px;
            width: 240px; height: 100vh;
            z-index: 150;
            transition: left 0.28s ease;
        }
        .admin-layout > .sidebar.open {
            left: 0;
            box-shadow: 4px 0 24px rgba(0,0,0,0.15);
        }

        .topbar { padding: 0 16px; }
        .topbar .nav-hamburger { display: flex; }
        .topbar-date { display: none; }
        .page-body { padding: 16px; }

        /* Filter area: stack vertikal */
        .pesanan-filter-area {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 10px !important;
            margin-bottom: 16px !important;
        }

        /* Scroll container untuk tabs */
        .filter-tabs-scroll {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            /* padding kanan agar tab terakhir tidak mepet */
            padding-bottom: 4px;
            /* negative margin trick agar scroll area full width */
            margin-left: -16px;
            margin-right: -16px;
            padding-left: 16px;
            padding-right: 16px;
        }
        .filter-tabs-scroll::-webkit-scrollbar { display: none; }

        /* Inner wrapper: flex nowrap */
        .filter-tabs-inner {
            display: flex;
            gap: 8px;
            flex-wrap: nowrap;
            width: max-content;
            /* padding kanan ekstra agar tab terakhir kelihatan penuh */
            padding-right: 16px;
        }

        /* Search full width */
        .pesanan-filter-area .search-input {
            width: 100%;
            box-sizing: border-box;
        }

        /* Table scroll */
        .table-card { overflow: hidden; border-radius: 12px; }
        .table-card .table-scroll-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .table-card .table-scroll-wrap table {
            min-width: 600px;
        }
        thead th { padding: 10px 14px; font-size: 10px; }
        tbody td { padding: 10px 14px; font-size: 13px; }

        /* Modal bottom sheet */
        .modal-overlay { align-items: flex-end; }
        .modal {
            border-radius: 16px 16px 0 0;
            padding: 24px 20px 28px;
            max-width: 100%;
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal-footer { flex-direction: column-reverse; gap: 8px; }
        .modal-footer .btn { width: 100%; justify-content: center; }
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
                <div class="topbar-title">Manajemen Pesanan</div>
            </div>
            <div class="topbar-right">
                <div class="notif-btn">🔔<div class="notif-dot"></div></div>
            </div>
        </div>

        <div class="page-body">

            <!-- FILTER TABS -->
            <div class="pesanan-filter-area" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;gap:12px">
                <div class="filter-tabs-scroll">
                    <div class="filter-tabs-inner" id="filterTabs">
                        <button class="filter-tab active" onclick="filterTab(this,'semua')">Semua <span class="badge badge-gray" style="margin-left:4px">42</span></button>
                        <button class="filter-tab" onclick="filterTab(this,'baru')">Baru Masuk <span class="badge badge-gray" style="margin-left:4px">6</span></button>
                        <button class="filter-tab" onclick="filterTab(this,'dicuci')">Dicuci <span class="badge badge-blue" style="margin-left:4px">8</span></button>
                        <button class="filter-tab" onclick="filterTab(this,'dijemur')">Dijemur <span class="badge badge-orange" style="margin-left:4px">5</span></button>
                        <button class="filter-tab" onclick="filterTab(this,'disetrika')">Disetrika <span class="badge badge-yellow" style="margin-left:4px">4</span></button>
                        <button class="filter-tab" onclick="filterTab(this,'selesai')">Selesai <span class="badge badge-green" style="margin-left:4px">19</span></button>
                    </div>
                </div>
                <div class="search-input" style="flex-shrink:0;width:220px">
                    <span>🔍</span>
                    <input type="text" placeholder="Cari pesanan atau pelanggan..." oninput="cariPesanan(this.value)">
                </div>
            </div>

            <!-- TABLE -->
            <div class="table-card">
                <div class="table-scroll-wrap">
                <table id="tabelPesanan">
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Berat</th>
                            <th>Total</th>
                            <th>Tanggal Masuk</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbody">
                        <tr data-status="baru">
                            <td class="font-bold">FW-2025-048</td>
                            <td><div style="font-weight:600">Siti Rahayu</div><div style="font-size:12px;color:var(--muted)">08123456789</div></td>
                            <td>Cuci Kiloan</td>
                            <td>4 kg</td>
                            <td class="font-bold">Rp 28.000</td>
                            <td style="color:var(--muted)">16 Jun 2025, 08:15</td>
                            <td><span class="badge badge-gray">Baru Masuk</span></td>
                            <td>
                                <div style="display:flex;gap:6px">
                                    <button class="btn btn-primary btn-sm" onclick="openModal('FW-2025-048','Siti Rahayu','Cuci Kiloan · 4 kg','baru')">Update</button>
                                    <button class="btn btn-ghost btn-sm" onclick="openDetail('FW-2025-048')">Detail</button>
                                </div>
                            </td>
                        </tr>
                        <tr data-status="baru">
                            <td class="font-bold">FW-2025-047</td>
                            <td><div style="font-weight:600">Budi Santoso</div><div style="font-size:12px;color:var(--muted)">08234567890</div></td>
                            <td>Express</td>
                            <td>2 kg</td>
                            <td class="font-bold">Rp 24.000</td>
                            <td style="color:var(--muted)">16 Jun 2025, 07:50</td>
                            <td><span class="badge badge-gray">Baru Masuk</span></td>
                            <td>
                                <div style="display:flex;gap:6px">
                                    <button class="btn btn-primary btn-sm" onclick="openModal('FW-2025-047','Budi Santoso','Express · 2 kg','baru')">Update</button>
                                    <button class="btn btn-ghost btn-sm">Detail</button>
                                </div>
                            </td>
                        </tr>
                        <tr data-status="dicuci">
                            <td class="font-bold">FW-2025-046</td>
                            <td><div style="font-weight:600">Dewi Lestari</div><div style="font-size:12px;color:var(--muted)">08345678901</div></td>
                            <td>Dry Cleaning</td>
                            <td>3 pcs</td>
                            <td class="font-bold">Rp 75.000</td>
                            <td style="color:var(--muted)">16 Jun 2025, 07:30</td>
                            <td><span class="badge badge-blue">Dicuci</span></td>
                            <td>
                                <div style="display:flex;gap:6px">
                                    <button class="btn btn-primary btn-sm" onclick="openModal('FW-2025-046','Dewi Lestari','Dry Cleaning · 3 pcs','dicuci')">Update</button>
                                    <button class="btn btn-ghost btn-sm">Detail</button>
                                </div>
                            </td>
                        </tr>
                        <tr data-status="dijemur">
                            <td class="font-bold">FW-2025-045</td>
                            <td><div style="font-weight:600">Andi Wijaya</div><div style="font-size:12px;color:var(--muted)">08456789012</div></td>
                            <td>Cuci Kiloan</td>
                            <td>5 kg</td>
                            <td class="font-bold">Rp 35.000</td>
                            <td style="color:var(--muted)">15 Jun 2025, 14:00</td>
                            <td><span class="badge badge-orange">Dijemur</span></td>
                            <td>
                                <div style="display:flex;gap:6px">
                                    <button class="btn btn-primary btn-sm" onclick="openModal('FW-2025-045','Andi Wijaya','Cuci Kiloan · 5 kg','dijemur')">Update</button>
                                    <button class="btn btn-ghost btn-sm">Detail</button>
                                </div>
                            </td>
                        </tr>
                        <tr data-status="disetrika">
                            <td class="font-bold">FW-2025-044</td>
                            <td><div style="font-weight:600">Rina Marlina</div><div style="font-size:12px;color:var(--muted)">08567890123</div></td>
                            <td>Cuci Kiloan</td>
                            <td>3 kg</td>
                            <td class="font-bold">Rp 21.000</td>
                            <td style="color:var(--muted)">15 Jun 2025, 10:00</td>
                            <td><span class="badge badge-yellow">Disetrika</span></td>
                            <td>
                                <div style="display:flex;gap:6px">
                                    <button class="btn btn-primary btn-sm" onclick="openModal('FW-2025-044','Rina Marlina','Cuci Kiloan · 3 kg','disetrika')">Update</button>
                                    <button class="btn btn-ghost btn-sm">Detail</button>
                                </div>
                            </td>
                        </tr>
                        <tr data-status="selesai">
                            <td class="font-bold">FW-2025-043</td>
                            <td><div style="font-weight:600">Hendra Gunawan</div><div style="font-size:12px;color:var(--muted)">08678901234</div></td>
                            <td>Express</td>
                            <td>2 kg</td>
                            <td class="font-bold">Rp 24.000</td>
                            <td style="color:var(--muted)">15 Jun 2025, 08:00</td>
                            <td><span class="badge badge-green">Selesai</span></td>
                            <td>
                                <div style="display:flex;gap:6px">
                                    <button class="btn btn-ghost btn-sm">Detail</button>
                                </div>
                            </td>
                        </tr>
                        <tr data-status="selesai">
                            <td class="font-bold">FW-2025-042</td>
                            <td><div style="font-weight:600">Maya Sari</div><div style="font-size:12px;color:var(--muted)">08789012345</div></td>
                            <td>Dry Cleaning</td>
                            <td>2 pcs</td>
                            <td class="font-bold">Rp 50.000</td>
                            <td style="color:var(--muted)">14 Jun 2025, 09:00</td>
                            <td><span class="badge badge-green">Selesai</span></td>
                            <td>
                                <div style="display:flex;gap:6px">
                                    <button class="btn btn-ghost btn-sm">Detail</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </div>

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
                <option value="baru">Baru Masuk</option>
                <option value="dicuci">Dicuci</option>
                <option value="dijemur">Dijemur</option>
                <option value="disetrika">Disetrika</option>
                <option value="selesai">Selesai / Siap Diambil</option>
            </select>
        </div>
        <div class="form-group">
            <label>Catatan (opsional)</label>
            <input type="text" placeholder="Contoh: selesai lebih cepat dari estimasi">
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModalDirect()">Batal</button>
            <button class="btn btn-primary" onclick="closeModalDirect()">Simpan</button>
        </div>
    </div>
</div>

<!-- MODAL DETAIL -->
<div class="modal-overlay" id="detailOverlay" onclick="closeDetail(event)">
    <div class="modal" style="max-width:520px">
        <div class="modal-title">Detail Pesanan FW-2025-048</div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:20px">
            <div style="background:var(--bg);border-radius:8px;padding:14px">
                <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px">Pelanggan</div>
                <div style="font-weight:700">Siti Rahayu</div>
                <div style="font-size:13px;color:var(--muted)">08123456789</div>
            </div>
            <div style="background:var(--bg);border-radius:8px;padding:14px">
                <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px">Layanan</div>
                <div style="font-weight:700">Cuci Kiloan</div>
                <div style="font-size:13px;color:var(--muted)">4 kg · Rp 28.000</div>
            </div>
            <div style="background:var(--bg);border-radius:8px;padding:14px">
                <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px">Alamat Jemput</div>
                <div style="font-size:13px">Jl. Merdeka No.5, RT 02/RW 03</div>
            </div>
            <div style="background:var(--bg);border-radius:8px;padding:14px">
                <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px">Jadwal Jemput</div>
                <div style="font-size:13px">16 Jun 2025, 09:00–11:00</div>
            </div>
        </div>
        <div style="background:var(--bg);border-radius:8px;padding:14px;font-size:13px;color:var(--muted)">
            <span style="font-weight:700;color:var(--text)">Catatan:</span> Tidak ada catatan khusus.
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="document.getElementById('detailOverlay').classList.remove('open')">Tutup</button>
            <button class="btn btn-primary" onclick="document.getElementById('detailOverlay').classList.remove('open');openModal('FW-2025-048','Siti Rahayu','Cuci Kiloan · 4 kg','baru')">Update Status</button>
        </div>
    </div>
</div>

<style>
.filter-tab {
    padding: 8px 16px;
    border: 1.5px solid var(--border);
    border-radius: 8px;
    background: var(--white);
    font-size: 13px;
    font-weight: 600;
    font-family: 'Inter', sans-serif;
    color: var(--muted);
    cursor: pointer;
    transition: all .2s;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.filter-tab:hover { border-color: var(--blue); color: var(--blue); }
.filter-tab.active { background: var(--blue); border-color: var(--blue); color: #fff; }
.filter-tab.active .badge { background: rgba(255,255,255,0.25); color: #fff; }
</style>

<script>
function filterTab(btn, status) {
    document.querySelectorAll('.filter-tab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('#tbody tr').forEach(row => {
        row.style.display = (status === 'semua' || row.dataset.status === status) ? '' : 'none';
    });
}

function cariPesanan(q) {
    q = q.toLowerCase();
    document.querySelectorAll('#tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}

function openModal(id, nama, detail, status) {
    document.getElementById('modalId').textContent = id + ' · ' + nama;
    document.getElementById('modalDetail').textContent = detail;
    document.getElementById('modalStatus').value = status;
    document.getElementById('modalOverlay').classList.add('open');
}

function openDetail(id) {
    document.getElementById('detailOverlay').classList.add('open');
}

function closeModal(e) {
    if (e.target === document.getElementById('modalOverlay')) closeModalDirect();
}

function closeDetail(e) {
    if (e.target === document.getElementById('detailOverlay'))
        document.getElementById('detailOverlay').classList.remove('open');
}

function closeModalDirect() {
    document.getElementById('modalOverlay').classList.remove('open');
}

// Sidebar offcanvas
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
