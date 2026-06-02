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
    <title>Buat Pesanan — FreshWash</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Page-specific — desktop layout only */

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

        /* Desktop layout */
        .dash-layout { display: grid; grid-template-columns: 240px 1fr; min-height: 100vh; }
        .order-main { padding: 36px 40px; min-width: 0; }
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

        .order-page-header { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 28px; flex-wrap: wrap; gap: 12px; }

        /* Two-column form layout */
        .order-body { display: grid; grid-template-columns: 1fr 320px; gap: 24px; align-items: start; }
        .order-form-col { min-width: 0; }
        .order-summary-col { position: sticky; top: 20px; }

        /* Service selector */
        .service-options { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 4px; }
        .service-opt { border: 2px solid var(--border); border-radius: var(--radius); padding: 18px 14px; cursor: pointer; transition: all .2s; text-align: center; }
        .service-opt:hover  { border-color: var(--blue); background: var(--blue-l); }
        .service-opt.selected { border-color: var(--blue); background: var(--blue-l); }
        .service-opt input[type="radio"] { display: none; }
        .service-opt-icon  { font-size: 28px; margin-bottom: 8px; }
        .service-opt-name  { font-size: 14px; font-weight: 700; }
        .service-opt-price { font-size: 12px; color: var(--muted); margin-top: 3px; }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        /* Summary card */
        .summary-card { background: var(--white); border: 1px solid var(--border); border-radius: var(--radius); padding: 24px; box-shadow: var(--shadow); }
        .summary-title { font-size: 15px; font-weight: 700; margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid var(--border); }
        .summary-row { display: flex; justify-content: space-between; align-items: center; font-size: 13px; padding: 8px 0; border-bottom: 1px solid var(--border); gap: 8px; }
        .summary-row:last-of-type { border-bottom: none; }
        .summary-row-label { color: var(--muted); flex-shrink: 0; }
        .summary-row-value { font-weight: 600; text-align: right; }
        .summary-total { margin-top: 16px; padding-top: 16px; border-top: 2px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
        .summary-total-label { font-size: 14px; font-weight: 700; }
        .summary-total-value { font-size: 22px; font-weight: 800; color: var(--blue); }
        .summary-note { font-size: 11px; color: var(--muted); margin-top: 8px; text-align: center; }

        .step-label-header { font-size: 15px; font-weight: 700; margin-bottom: 16px; display: flex; align-items: center; gap: 10px; }
        .step-num { width: 24px; height: 24px; background: var(--blue); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; flex-shrink: 0; }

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

            /* Topbar & main padding */
            .dash-topbar {
                display: flex !important;
                margin: -16px -16px 16px -16px;
            }
            .order-main { padding: 16px; }

            /* Page header */
            .order-page-header { margin-bottom: 16px; padding-top: 20px; }
            .order-page-header h1 { font-size: 20px !important; }

            /* Form & summary: stack jadi 1 kolom */
            .order-body {
                grid-template-columns: 1fr !important;
                gap: 16px;
            }

            /* Summary naik ke atas */
            .order-summary-col {
                position: static !important;
                order: -1;
            }

            /* Summary card compact */
            .summary-card { padding: 16px; }
            .summary-title { font-size: 14px; margin-bottom: 12px; padding-bottom: 12px; }
            .summary-row { font-size: 13px; padding: 6px 0; }
            .summary-total-value { font-size: 18px; }

            /* Card padding */
            .card { padding: 16px !important; }

            /* Service options: 3 kolom tetap tapi lebih compact */
            .service-options {
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 8px;
            }
            .service-opt { padding: 12px 8px; }
            .service-opt-icon { font-size: 22px; margin-bottom: 6px; }
            .service-opt-name { font-size: 12px; }
            .service-opt-price { font-size: 10px; }

            /* Form row: 2 kolom di mobile masih oke, tapi form group lebih compact */
            .form-row { gap: 10px; }
            .form-group { margin-bottom: 12px; }

            /* Tombol submit mobile */
            .order-submit-mobile {
                font-size: 15px !important;
                padding: 14px !important;
            }
        }

        /* XS: 480px ke bawah */
        @media (max-width: 480px) {
            .service-options { grid-template-columns: 1fr !important; gap: 8px; }
            .form-row { grid-template-columns: 1fr !important; }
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
            <li><a href="dashboard.php"><span>🏠</span> Dashboard</a></li>
            <li class="active"><a href="order.php"><span>➕</span> Buat Pesanan</a></li>
            <li><a href="tracking.php?from=dashboard"><span>📍</span> Tracking</a></li>
            <li><a href="#"><span>📋</span> Riwayat</a></li>
            <li><a href="#"><span>👤</span> Profil</a></li>
            <li><a href="auth.php?action=logout"><span>🚪</span> Keluar</a></li>
        </ul>
    </aside>

    <!-- MAIN -->
    <main class="order-main">

        <!-- Mobile topbar -->
        <div class="dash-topbar" id="dashTopbar">
            <button class="nav-hamburger" id="dashHamburger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
            <span style="font-size:15px;font-weight:700">🫧 FreshWash</span>
        </div>

        <div class="order-page-header">
            <div>
                <h1 style="font-size:24px;font-weight:800">Buat Pesanan Baru</h1>
                <p style="font-size:14px;color:var(--muted);margin-top:4px">Isi detail pesanan kamu di bawah ini.</p>
            </div>
        </div>

        <form action="dashboard.php" id="orderForm">

            <div class="order-body">

                <!-- KIRI: Form steps -->
                <div class="order-form-col">

                    <!-- STEP 1 -->
                    <div class="card" style="margin-bottom:20px">
                        <div class="step-label-header">
                            <div class="step-num">1</div> Pilih Layanan
                        </div>
                        <div class="service-options">
                            <label class="service-opt selected">
                                <input type="radio" name="service" value="kiloan" checked>
                                <div class="service-opt-icon">👕</div>
                                <div class="service-opt-name">Cuci Kiloan</div>
                                <div class="service-opt-price">Rp 7.000/kg</div>
                            </label>
                            <label class="service-opt">
                                <input type="radio" name="service" value="express">
                                <div class="service-opt-icon">⚡</div>
                                <div class="service-opt-name">Express</div>
                                <div class="service-opt-price">Rp 12.000/kg</div>
                            </label>
                            <label class="service-opt">
                                <input type="radio" name="service" value="dry">
                                <div class="service-opt-icon">🧥</div>
                                <div class="service-opt-name">Dry Cleaning</div>
                                <div class="service-opt-price">Rp 25.000/pcs</div>
                            </label>
                        </div>
                    </div>

                    <!-- STEP 2 -->
                    <div class="card" style="margin-bottom:20px">
                        <div class="step-label-header">
                            <div class="step-num">2</div> Detail Pesanan
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Estimasi Berat (kg)</label>
                                <input type="number" placeholder="Contoh: 3" min="1" id="beratInput" oninput="hitungEstimasi()">
                            </div>
                            <div class="form-group">
                                <label>Catatan Khusus</label>
                                <input type="text" placeholder="Contoh: jangan pakai pewangi">
                            </div>
                        </div>
                    </div>

                    <!-- STEP 3 -->
                    <div class="card" style="margin-bottom:20px">
                        <div class="step-label-header">
                            <div class="step-num">3</div> Alamat Penjemputan
                        </div>
                        <div class="form-group">
                            <label>Alamat Lengkap</label>
                            <textarea placeholder="Jl. Contoh No. 12, RT 01/RW 02, Kelurahan, Kecamatan, Kota"></textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group" style="margin-bottom:0">
                                <label>Kota</label>
                                <input type="text" placeholder="Kota kamu">
                            </div>
                            <div class="form-group" style="margin-bottom:0">
                                <label>Kode Pos</label>
                                <input type="text" placeholder="12345">
                            </div>
                        </div>
                    </div>

                    <!-- STEP 4 -->
                    <div class="card" style="margin-bottom:20px">
                        <div class="step-label-header">
                            <div class="step-num">4</div> Jadwal Penjemputan
                        </div>
                        <div class="form-row">
                            <div class="form-group" style="margin-bottom:0">
                                <label>Tanggal Jemput</label>
                                <input type="date">
                            </div>
                            <div class="form-group" style="margin-bottom:0">
                                <label>Waktu Jemput</label>
                                <select>
                                    <option>08:00 – 10:00</option>
                                    <option>10:00 – 12:00</option>
                                    <option>13:00 – 15:00</option>
                                    <option>15:00 – 17:00</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Submit mobile (muncul di bawah form di mobile) -->
                    <button type="submit" class="btn btn-primary btn-full order-submit-mobile" style="font-size:16px;padding:15px;display:none">
                        Konfirmasi Pesanan
                    </button>

                </div>

                <!-- KANAN: Summary sticky -->
                <div class="order-summary-col">
                    <div class="summary-card">
                        <div class="summary-title">📋 Ringkasan Pesanan</div>

                        <div class="summary-row">
                            <span class="summary-row-label">Layanan</span>
                            <span class="summary-row-value" id="sumLayanan">Cuci Kiloan</span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-row-label">Estimasi Berat</span>
                            <span class="summary-row-value" id="sumBerat">— kg</span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-row-label">Tarif</span>
                            <span class="summary-row-value" id="sumTarif">Rp 7.000/kg</span>
                        </div>

                        <div class="summary-total">
                            <span class="summary-total-label">Estimasi Total</span>
                            <span class="summary-total-value" id="sumTotal">Rp 0</span>
                        </div>
                        <div class="summary-note">*Harga final sesuai timbangan aktual</div>

                        <button type="submit" form="orderForm" class="btn btn-primary btn-full order-submit-desktop" style="margin-top:20px;font-size:15px;padding:14px">
                            Konfirmasi Pesanan
                        </button>
                    </div>
                </div>

            </div>
        </form>
    </main>
</div>

<script>
const tarifMap  = { kiloan: 7000, express: 12000, dry: 25000 };
const namaMap   = { kiloan: 'Cuci Kiloan', express: 'Express', dry: 'Dry Cleaning' };
const tarifLabel = { kiloan: 'Rp 7.000/kg', express: 'Rp 12.000/kg', dry: 'Rp 25.000/pcs' };

document.querySelectorAll('.service-opt').forEach(opt => {
    opt.addEventListener('click', () => {
        document.querySelectorAll('.service-opt').forEach(o => o.classList.remove('selected'));
        opt.classList.add('selected');
        hitungEstimasi();
    });
});

function hitungEstimasi() {
    const berat   = parseFloat(document.getElementById('beratInput').value) || 0;
    const sel     = document.querySelector('.service-opt.selected input');
    const key     = sel ? sel.value : 'kiloan';
    const total   = berat * tarifMap[key];

    document.getElementById('sumLayanan').textContent = namaMap[key];
    document.getElementById('sumBerat').textContent   = berat ? berat + ' kg' : '— kg';
    document.getElementById('sumTarif').textContent   = tarifLabel[key];
    document.getElementById('sumTotal').textContent   = 'Rp ' + total.toLocaleString('id-ID');
}

// Sidebar offcanvas (mobile)
(function() {
    const sidebar   = document.getElementById('dashSidebar');
    const overlay   = document.getElementById('sidebarOverlay');
    const hamburger = document.getElementById('dashHamburger');

    function openSidebar()  { sidebar.classList.add('open'); overlay.classList.add('open'); hamburger.classList.add('open'); }
    function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('open'); hamburger.classList.remove('open'); }

    if (hamburger) hamburger.addEventListener('click', openSidebar);
    if (overlay)   overlay.addEventListener('click', closeSidebar);

    function checkBreakpoint() {
        if (window.innerWidth <= 768) {
            document.querySelector('.order-submit-mobile').style.display = 'block';
            document.querySelector('.order-submit-desktop').style.display = 'none';
        } else {
            document.querySelector('.order-submit-mobile').style.display = 'none';
            document.querySelector('.order-submit-desktop').style.display = 'block';
            closeSidebar();
        }
    }
    checkBreakpoint();
    window.addEventListener('resize', checkBreakpoint);
})();
</script>
</body>
</html>
