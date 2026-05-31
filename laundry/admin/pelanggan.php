<?php
require_once '../session_config.php';
requireAdmin('../login.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelanggan — FreshWash Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="admin-layout">
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <aside class="sidebar" id="adminSidebar">
    <?php include 'sidebar.php'; ?>
    </aside>

    <div class="main-content">
        <div class="topbar">
            <div style="display:flex;align-items:center;gap:12px">
                <button class="nav-hamburger" id="adminHamburger" aria-label="Menu">
                    <span></span><span></span><span></span>
                </button>
                <div class="topbar-title">Daftar Pelanggan</div>
            </div>
            <div class="topbar-right">
                <div class="notif-btn">🔔<div class="notif-dot"></div></div>
            </div>
        </div>

        <div class="page-body">

            <!-- STATS -->
            <div class="pelanggan-stats-grid">
                <div class="stat-card">
                    <div class="stat-card-top">
                        <div class="stat-icon blue">👥</div>
                        <span class="stat-change up">+8%</span>
                    </div>
                    <div class="stat-value">248</div>
                    <div class="stat-label">Total Pelanggan</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-top">
                        <div class="stat-icon green">🌟</div>
                    </div>
                    <div class="stat-value">186</div>
                    <div class="stat-label">Pelanggan Aktif</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-top">
                        <div class="stat-icon yellow">🆕</div>
                        <span class="stat-change up">+12</span>
                    </div>
                    <div class="stat-value">12</div>
                    <div class="stat-label">Pelanggan Baru Bulan Ini</div>
                </div>
            </div>

            <!-- TABLE -->
            <div class="table-card">
                <div class="table-header">
                    <div class="table-title">Semua Pelanggan</div>
                    <div class="search-input">
                        <span>🔍</span>
                        <input type="text" placeholder="Cari nama atau nomor HP..." oninput="cari(this.value)">
                    </div>
                </div>
                <div class="table-scroll-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Pelanggan</th>
                            <th>No. HP</th>
                            <th>Total Pesanan</th>
                            <th>Total Belanja</th>
                            <th>Bergabung</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbody">
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px">
                                    <div style="width:36px;height:36px;background:var(--blue-l);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--blue);font-size:14px;flex-shrink:0">S</div>
                                    <div>
                                        <div style="font-weight:600">Siti Rahayu</div>
                                        <div style="font-size:12px;color:var(--muted)">siti@email.com</div>
                                    </div>
                                </div>
                            </td>
                            <td>08123456789</td>
                            <td style="font-weight:700">14</td>
                            <td style="font-weight:700;color:var(--blue)">Rp 392.000</td>
                            <td style="color:var(--muted)">Jan 2025</td>
                            <td><span class="badge badge-green">Aktif</span></td>
                            <td><button class="btn btn-ghost btn-sm" onclick="openDetail('Siti Rahayu')">Detail</button></td>
                        </tr>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px">
                                    <div style="width:36px;height:36px;background:#dcfce7;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:#166534;font-size:14px;flex-shrink:0">B</div>
                                    <div>
                                        <div style="font-weight:600">Budi Santoso</div>
                                        <div style="font-size:12px;color:var(--muted)">budi@email.com</div>
                                    </div>
                                </div>
                            </td>
                            <td>08234567890</td>
                            <td style="font-weight:700">9</td>
                            <td style="font-weight:700;color:var(--blue)">Rp 216.000</td>
                            <td style="color:var(--muted)">Feb 2025</td>
                            <td><span class="badge badge-green">Aktif</span></td>
                            <td><button class="btn btn-ghost btn-sm" onclick="openDetail('Budi Santoso')">Detail</button></td>
                        </tr>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px">
                                    <div style="width:36px;height:36px;background:#fef9c3;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:#854d0e;font-size:14px;flex-shrink:0">D</div>
                                    <div>
                                        <div style="font-weight:600">Dewi Lestari</div>
                                        <div style="font-size:12px;color:var(--muted)">dewi@email.com</div>
                                    </div>
                                </div>
                            </td>
                            <td>08345678901</td>
                            <td style="font-weight:700">21</td>
                            <td style="font-weight:700;color:var(--blue)">Rp 875.000</td>
                            <td style="color:var(--muted)">Nov 2024</td>
                            <td><span class="badge badge-green">Aktif</span></td>
                            <td><button class="btn btn-ghost btn-sm" onclick="openDetail('Dewi Lestari')">Detail</button></td>
                        </tr>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px">
                                    <div style="width:36px;height:36px;background:#ffedd5;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:#9a3412;font-size:14px;flex-shrink:0">A</div>
                                    <div>
                                        <div style="font-weight:600">Andi Wijaya</div>
                                        <div style="font-size:12px;color:var(--muted)">andi@email.com</div>
                                    </div>
                                </div>
                            </td>
                            <td>08456789012</td>
                            <td style="font-weight:700">6</td>
                            <td style="font-weight:700;color:var(--blue)">Rp 168.000</td>
                            <td style="color:var(--muted)">Mar 2025</td>
                            <td><span class="badge badge-green">Aktif</span></td>
                            <td><button class="btn btn-ghost btn-sm" onclick="openDetail('Andi Wijaya')">Detail</button></td>
                        </tr>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px">
                                    <div style="width:36px;height:36px;background:#f1f5f9;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--muted);font-size:14px;flex-shrink:0">R</div>
                                    <div>
                                        <div style="font-weight:600">Rina Marlina</div>
                                        <div style="font-size:12px;color:var(--muted)">rina@email.com</div>
                                    </div>
                                </div>
                            </td>
                            <td>08567890123</td>
                            <td style="font-weight:700">2</td>
                            <td style="font-weight:700;color:var(--blue)">Rp 42.000</td>
                            <td style="color:var(--muted)">Jun 2025</td>
                            <td><span class="badge badge-blue">Baru</span></td>
                            <td><button class="btn btn-ghost btn-sm" onclick="openDetail('Rina Marlina')">Detail</button></td>
                        </tr>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px">
                                    <div style="width:36px;height:36px;background:#f1f5f9;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--muted);font-size:14px;flex-shrink:0">H</div>
                                    <div>
                                        <div style="font-weight:600">Hendra Gunawan</div>
                                        <div style="font-size:12px;color:var(--muted)">hendra@email.com</div>
                                    </div>
                                </div>
                            </td>
                            <td>08678901234</td>
                            <td style="font-weight:700">0</td>
                            <td style="font-weight:700;color:var(--muted)">Rp 0</td>
                            <td style="color:var(--muted)">Jun 2025</td>
                            <td><span class="badge badge-gray">Tidak Aktif</span></td>
                            <td><button class="btn btn-ghost btn-sm" onclick="openDetail('Hendra Gunawan')">Detail</button></td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- MODAL DETAIL PELANGGAN -->
<div class="modal-overlay" id="detailOverlay" onclick="closeDetail(event)">
    <div class="modal" style="max-width:500px">
        <div class="modal-title" id="detailNama">Detail Pelanggan</div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px">
            <div style="background:var(--bg);border-radius:8px;padding:14px">
                <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px">Total Pesanan</div>
                <div style="font-size:22px;font-weight:800">14</div>
            </div>
            <div style="background:var(--bg);border-radius:8px;padding:14px">
                <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px">Total Belanja</div>
                <div style="font-size:22px;font-weight:800;color:var(--blue)">Rp 392K</div>
            </div>
        </div>
        <div style="background:var(--bg);border-radius:8px;padding:14px;font-size:13px;margin-bottom:16px">
            <div style="font-weight:700;margin-bottom:8px">Pesanan Terakhir</div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border)">
                <span>FW-2025-048 · Cuci Kiloan</span><span class="badge badge-gray">Baru Masuk</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border)">
                <span>FW-2025-040 · Express</span><span class="badge badge-green">Selesai</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0">
                <span>FW-2025-035 · Dry Cleaning</span><span class="badge badge-green">Selesai</span>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="document.getElementById('detailOverlay').classList.remove('open')">Tutup</button>
            <a href="pesanan.php" class="btn btn-primary">Lihat Semua Pesanan</a>
        </div>
    </div>
</div>

<script>
function cari(q) {
    q = q.toLowerCase();
    document.querySelectorAll('#tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}

function openDetail(nama) {
    document.getElementById('detailNama').textContent = 'Detail — ' + nama;
    document.getElementById('detailOverlay').classList.add('open');
}

function closeDetail(e) {
    if (e.target === document.getElementById('detailOverlay'))
        document.getElementById('detailOverlay').classList.remove('open');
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
    function checkBreakpoint() {
        hamburger.style.display = window.innerWidth <= 768 ? 'flex' : 'none';
        if (window.innerWidth > 768) closeSidebar();
    }
    checkBreakpoint();
    window.addEventListener('resize', checkBreakpoint);
})();
</script>
</body>
</html>
