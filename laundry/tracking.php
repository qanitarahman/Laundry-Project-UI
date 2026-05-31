<?php
require_once 'session_config.php';
$loggedIn  = isLoggedIn();
$isAdmin   = $loggedIn && ($_SESSION['role'] ?? '') === 'admin';
$backUrl   = $isAdmin ? 'admin/index.php' : ($loggedIn ? 'dashboard.php' : 'index.php');
$backLabel = $isAdmin ? 'Admin Panel' : ($loggedIn ? 'Dashboard' : 'Beranda');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Pesanan — FreshWash</title>
    <link rel="stylesheet" href="style.css">
    <style>
        nav { position: sticky; top: 0; z-index: 100; }

        .tracking-wrap {
            max-width: 680px;
            margin: 48px auto;
            padding: 0 20px;
        }

        .tracking-header {
            text-align: center;
            margin-bottom: 36px;
        }

        /* Input box */
        .search-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px 32px;
            box-shadow: var(--shadow);
            margin-bottom: 28px;
        }

        .search-row {
            display: flex;
            gap: 10px;
        }

        .search-row input { flex: 1; }
        .search-row .btn { flex-shrink: 0; }

        /* Result card */
        .result-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px;
            box-shadow: var(--shadow);
        }

        .result-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }

        .result-id {
            font-size: 13px;
            font-weight: 700;
            color: var(--muted);
            margin-bottom: 4px;
        }

        .result-name {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .result-meta {
            font-size: 13px;
            color: var(--muted);
            display: flex;
            gap: 16px;
        }

        /* Steps */
        .steps-wrap {
            margin: 28px 0;
        }

        .step-row {
            display: flex;
            gap: 16px;
            margin-bottom: 8px;
        }

        .step-left {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 40px;
            flex-shrink: 0;
        }

        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 700;
            border: 2.5px solid var(--border);
            background: var(--white);
            color: var(--muted);
            flex-shrink: 0;
        }

        .step-circle.done {
            background: var(--blue);
            border-color: var(--blue);
            color: #fff;
        }

        .step-circle.active {
            background: var(--white);
            border-color: var(--blue);
            color: var(--blue);
            box-shadow: 0 0 0 4px var(--blue-m);
        }

        .step-line {
            width: 2px;
            flex: 1;
            min-height: 28px;
            background: var(--border);
            margin: 4px 0;
        }

        .step-line.done { background: var(--blue); }

        .step-content {
            padding-top: 8px;
            padding-bottom: 20px;
        }

        .step-title {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .step-title.done, .step-title.active { color: var(--blue); }
        .step-title.pending { color: var(--muted); }

        .step-time {
            font-size: 13px;
            color: var(--muted);
        }

        /* Info rows */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid var(--border);
        }

        .info-item-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .05em;
            margin-bottom: 4px;
        }

        .info-item-value {
            font-size: 15px;
            font-weight: 600;
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 48px 20px;
            color: var(--muted);
        }

        .empty-icon { font-size: 48px; margin-bottom: 16px; }
        .empty-title { font-size: 16px; font-weight: 700; color: var(--text); margin-bottom: 6px; }
        .empty-sub { font-size: 14px; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav>
    <div class="nav-logo">🫧 Fresh<span>Wash</span></div>
    <button class="nav-hamburger" id="navHamburger" aria-label="Menu">
        <span></span><span></span><span></span>
    </button>
    <ul class="nav-links" id="navLinks">
        <li><a href="<?= $backUrl ?>"><?= $backLabel ?></a></li>
        <li><a href="tracking.php" style="color:var(--blue);font-weight:700">Tracking</a></li>
        <?php if ($loggedIn): ?>
        <li><a href="auth.php?action=logout" class="nav-cta">Keluar</a></li>
        <?php else: ?>
        <li><a href="login.php" class="nav-cta">Masuk</a></li>
        <?php endif; ?>
    </ul>
</nav>

<div class="tracking-wrap">

    <!-- HEADER -->
    <div class="tracking-header">
        <div class="section-tag">Cek Status Cucian</div>
        <h1 class="section-title">Tracking Pesanan</h1>
        <p style="font-size:15px;color:var(--muted)">Masukkan nomor pesanan untuk melihat status cucian kamu secara real-time.</p>
    </div>

    <!-- SEARCH -->
    <div class="search-card">
        <div class="form-group" style="margin-bottom:12px">
            <label>Nomor Pesanan</label>
        </div>
        <div class="search-row">
            <input type="text" id="nomorInput" placeholder="Contoh: FW-2025-042" value="FW-2025-042">
            <button class="btn btn-primary" onclick="cekPesanan()">Cek Status</button>
        </div>
        <div style="margin-top:12px;font-size:13px;color:var(--muted)">
            Coba contoh: <a href="#" onclick="isiContoh('FW-2025-042')" style="color:var(--blue);font-weight:600">FW-2025-042</a> &nbsp;|&nbsp;
            <a href="#" onclick="isiContoh('FW-2025-041')" style="color:var(--blue);font-weight:600">FW-2025-041</a> &nbsp;|&nbsp;
            <a href="#" onclick="isiContoh('FW-2025-040')" style="color:var(--blue);font-weight:600">FW-2025-040</a>
        </div>
    </div>

    <!-- RESULT -->
    <div id="resultArea"></div>

</div>

<footer>
    © 2024 <span>FreshWash</span> — Laundry Modern untuk Kehidupan yang Lebih Mudah
</footer>

<script>
const orders = {
    'FW-2025-042': {
        id: 'FW-2025-042',
        layanan: 'Cuci Kiloan',
        berat: '3 kg',
        masuk: '15 Jun 2025, 09:30',
        estimasi: '17 Jun 2025',
        total: 'Rp 21.000',
        status: 2, // 0=diterima, 1=dicuci, 2=dijemur, 3=disetrika, 4=selesai
        badge: 'badge-yellow',
        badgeText: 'Disetrika'
    },
    'FW-2025-041': {
        id: 'FW-2025-041',
        layanan: 'Express',
        berat: '1.5 kg',
        masuk: '16 Jun 2025, 08:00',
        estimasi: '16 Jun 2025',
        total: 'Rp 18.000',
        status: 1,
        badge: 'badge-blue',
        badgeText: 'Dicuci'
    },
    'FW-2025-040': {
        id: 'FW-2025-040',
        layanan: 'Cuci Kiloan',
        berat: '3 kg',
        masuk: '10 Jun 2025, 10:00',
        estimasi: '12 Jun 2025',
        total: 'Rp 21.000',
        status: 4,
        badge: 'badge-green',
        badgeText: 'Selesai'
    }
};

const steps = [
    { label: 'Pesanan Diterima', icon: '📦', times: ['15 Jun, 09:30', '16 Jun, 08:00', '10 Jun, 10:00', '', ''] },
    { label: 'Sedang Dicuci',    icon: '🫧', times: ['15 Jun, 11:00', '16 Jun, 09:00', '10 Jun, 12:00', '', ''] },
    { label: 'Dijemur',          icon: '☀️', times: ['15 Jun, 14:00', '',               '10 Jun, 15:00', '', ''] },
    { label: 'Disetrika',        icon: '👔', times: ['16 Jun, 08:00', '',               '11 Jun, 09:00', '', ''] },
    { label: 'Siap Diambil',     icon: '✅', times: ['',              '',               '12 Jun, 10:00', '', ''] },
];

function cekPesanan() {
    const nomor = document.getElementById('nomorInput').value.trim().toUpperCase();
    const area = document.getElementById('resultArea');
    const order = orders[nomor];

    if (!order) {
        area.innerHTML = `
            <div class="result-card">
                <div class="empty-state">
                    <div class="empty-icon">🔍</div>
                    <div class="empty-title">Pesanan tidak ditemukan</div>
                    <div class="empty-sub">Pastikan nomor pesanan kamu sudah benar.</div>
                </div>
            </div>`;
        return;
    }

    let stepsHTML = '';
    steps.forEach((s, i) => {
        const isDone   = i < order.status;
        const isActive = i === order.status;
        const isPending = i > order.status;
        const circleClass = isDone ? 'done' : isActive ? 'active' : '';
        const titleClass  = isDone ? 'done' : isActive ? 'active' : 'pending';
        const lineClass   = isDone ? 'done' : '';
        const timeText    = s.times[Object.keys(orders).indexOf(nomor)] || '';

        stepsHTML += `
        <div class="step-row">
            <div class="step-left">
                <div class="step-circle ${circleClass}">${isDone ? '✓' : s.icon}</div>
                ${i < steps.length - 1 ? `<div class="step-line ${lineClass}"></div>` : ''}
            </div>
            <div class="step-content">
                <div class="step-title ${titleClass}">${s.label}</div>
                <div class="step-time">${timeText || (isPending ? 'Menunggu...' : '')}</div>
            </div>
        </div>`;
    });

    const pct = Math.round((order.status / (steps.length - 1)) * 100);

    area.innerHTML = `
        <div class="result-card">
            <div class="result-top">
                <div>
                    <div class="result-id">${order.id}</div>
                    <div class="result-name">${order.layanan}</div>
                    <div class="result-meta">
                        <span>📦 ${order.berat}</span>
                        <span>📅 Masuk: ${order.masuk}</span>
                    </div>
                </div>
                <span class="badge ${order.badge}">${order.badgeText}</span>
            </div>

            <div style="margin-bottom:20px">
                <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--muted);margin-bottom:8px">
                    <span>Progress</span><span>${pct}%</span>
                </div>
                <div class="progress-bar" style="height:10px">
                    <div class="progress-fill" style="width:${pct}%"></div>
                </div>
            </div>

            <div class="steps-wrap">${stepsHTML}</div>

            <div class="info-grid">
                <div>
                    <div class="info-item-label">Estimasi Selesai</div>
                    <div class="info-item-value">📅 ${order.estimasi}</div>
                </div>
                <div>
                    <div class="info-item-label">Total Biaya</div>
                    <div class="info-item-value">💰 ${order.total}</div>
                </div>
            </div>
        </div>`;
}

function isiContoh(nomor) {
    document.getElementById('nomorInput').value = nomor;
    cekPesanan();
}

// Auto load contoh pertama
window.onload = () => cekPesanan();

// Hamburger menu
const hamburger = document.getElementById('navHamburger');
const navLinks  = document.getElementById('navLinks');
if (hamburger) {
    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('open');
        navLinks.classList.toggle('open');
    });
    navLinks.querySelectorAll('a').forEach(a => {
        a.addEventListener('click', () => {
            hamburger.classList.remove('open');
            navLinks.classList.remove('open');
        });
    });
}
</script>
</body>
</html>
