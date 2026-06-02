<?php
require_once 'session_config.php';
$loggedIn = isLoggedIn();
$isAdmin  = $loggedIn && ($_SESSION['role'] ?? '') === 'admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshWash — Laundry Modern</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Hero */
        .hero {
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 50%, #3b82f6 100%);
            color: #fff;
            padding: 90px 40px;
            text-align: center;
        }
        .hero-tag {
            display: inline-block;
            background: rgba(255,255,255,0.15);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 16px;
            border-radius: 20px;
            margin-bottom: 20px;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .hero h1 {
            font-size: 52px;
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 18px;
        }
        .hero h1 span { color: #bfdbfe; }
        .hero p {
            font-size: 18px;
            color: rgba(255,255,255,0.8);
            max-width: 500px;
            margin: 0 auto 36px;
        }
        .hero-btns { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }

        /* Tracking box */
        .tracking-box {
            background: var(--white);
            border-radius: 16px;
            padding: 32px 36px;
            max-width: 600px;
            margin: -40px auto 0;
            position: relative;
            z-index: 10;
            box-shadow: 0 12px 40px rgba(37,99,235,0.15);
            border: 1px solid var(--border);
        }
        .tracking-box h3 { font-size: 16px; font-weight: 700; margin-bottom: 14px; color: var(--text); }
        .tracking-input-row { display: flex; gap: 10px; }
        .tracking-input-row input { flex: 1; }
        .tracking-input-row .btn { flex-shrink: 0; }

        /* Services */
        .service-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 28px 24px;
            text-align: center;
            transition: transform .2s, box-shadow .2s;
        }
        .service-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(37,99,235,0.12); }
        .service-icon {
            width: 60px;
            height: 60px;
            background: var(--blue-l);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin: 0 auto 16px;
        }
        .service-card h4 { font-size: 16px; font-weight: 700; margin-bottom: 8px; }
        .service-card p { font-size: 14px; color: var(--muted); margin-bottom: 14px; }
        .service-price { font-size: 18px; font-weight: 800; color: var(--blue); }

        /* Why us */
        .why-item { display: flex; gap: 16px; align-items: flex-start; }
        .why-icon {
            width: 44px; height: 44px; min-width: 44px;
            background: var(--blue-l);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
        }
        .why-item h4 { font-size: 15px; font-weight: 700; margin-bottom: 4px; }
        .why-item p { font-size: 14px; color: var(--muted); }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav>
    <div class="nav-logo">
        🫧 Fresh<span>Wash</span>
    </div>
    <button class="nav-hamburger" id="navHamburger" aria-label="Menu">
        <span></span><span></span><span></span>
    </button>
    <ul class="nav-links" id="navLinks">
        <li><a href="index.php">Beranda</a></li>
        <li><a href="#">Layanan</a></li>
        <li><a href="tracking.php">Tracking</a></li>
        <?php if ($loggedIn): ?>
        <li><a href="<?= $isAdmin ? 'admin/index.php' : 'dashboard.php' ?>" class="nav-cta">Dashboard</a></li>
        <?php else: ?>
        <li><a href="login.php" class="nav-cta">Masuk</a></li>
        <?php endif; ?>
    </ul>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-tag">Laundry Online Terpercaya</div>
    <h1>Cucian Bersih,<br><span>Tanpa Repot</span></h1>
    <p>Pesan laundry dari rumah, kami jemput dan antar kembali. Cepat, bersih, dan terpercaya.</p>
    <div class="hero-btns">
        <a href="login.php" class="btn btn-white">Buat Pesanan</a>
        <a href="tracking.php" class="btn btn-outline" style="border-color:rgba(255,255,255,0.5);color:#fff;">Cek Status Cucian</a>
    </div>
</section>

<!-- QUICK TRACKING -->
<div class="tracking-box-wrap">
    <div class="tracking-box">
        <h3>🔍 Cek Status Cucian Tanpa Login</h3>
        <div class="tracking-input-row">
            <div class="form-group" style="margin:0;flex:1">
                <input type="text" placeholder="Masukkan nomor pesanan, contoh: FW-2024-001">
            </div>
            <a href="tracking.php" class="btn btn-primary">Cek Sekarang</a>
        </div>
    </div>
</div>

<!-- SERVICES -->
<section class="section section-center" style="padding-top: 80px;">
    <div class="container">
        <div class="section-tag">Layanan Kami</div>
        <h2 class="section-title">Pilih Layanan yang Sesuai</h2>
        <p class="section-sub">Dari cuci kiloan hingga dry cleaning, semua tersedia dengan harga transparan.</p>
        <div class="grid-3">
            <div class="service-card">
                <div class="service-icon">👕</div>
                <h4>Cuci Kiloan</h4>
                <p>Cocok untuk pakaian sehari-hari. Bersih dan wangi dalam 1–2 hari.</p>
                <div class="service-price">Rp 7.000 <small style="font-size:13px;font-weight:500;color:var(--muted)">/kg</small></div>
            </div>
            <div class="service-card">
                <div class="service-icon">⚡</div>
                <h4>Express (6 Jam)</h4>
                <p>Butuh cepat? Layanan express selesai dalam 6 jam saja.</p>
                <div class="service-price">Rp 12.000 <small style="font-size:13px;font-weight:500;color:var(--muted)">/kg</small></div>
            </div>
            <div class="service-card">
                <div class="service-icon">🧥</div>
                <h4>Dry Cleaning</h4>
                <p>Untuk pakaian berbahan khusus seperti jas, gaun, dan jaket kulit.</p>
                <div class="service-price">Rp 25.000 <small style="font-size:13px;font-weight:500;color:var(--muted)">/pcs</small></div>
            </div>
        </div>
    </div>
</section>

<!-- WHY US -->
<section class="section" style="background: var(--blue-l); padding: 60px 40px;">
    <div class="container">
        <div class="why-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;">
            <div>
                <div class="section-tag">Kenapa FreshWash?</div>
                <h2 class="section-title" style="text-align:left;margin-bottom:28px">Lebih dari Sekadar Laundry</h2>
                <div style="display:flex;flex-direction:column;gap:20px">
                    <div class="why-item">
                        <div class="why-icon">📦</div>
                        <div><h4>Jemput & Antar</h4><p>Kami jemput dari rumah kamu dan antar kembali setelah selesai.</p></div>
                    </div>
                    <div class="why-item">
                        <div class="why-icon">📍</div>
                        <div><h4>Tracking Real-time</h4><p>Pantau status cucian kamu kapan saja lewat nomor pesanan.</p></div>
                    </div>
                    <div class="why-item">
                        <div class="why-icon">💰</div>
                        <div><h4>Harga Transparan</h4><p>Tidak ada biaya tersembunyi. Estimasi harga langsung di awal.</p></div>
                    </div>
                </div>
            </div>
            <div class="card" style="padding:32px">
                <div style="font-size:13px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:20px">Statistik Layanan</div>
                <div class="why-stats-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                    <div style="text-align:center;padding:20px;background:var(--blue-l);border-radius:12px">
                        <div style="font-size:32px;font-weight:800;color:var(--blue)">2.4K+</div>
                        <div style="font-size:13px;color:var(--muted);margin-top:4px">Pelanggan</div>
                    </div>
                    <div style="text-align:center;padding:20px;background:var(--blue-l);border-radius:12px">
                        <div style="font-size:32px;font-weight:800;color:var(--blue)">98%</div>
                        <div style="font-size:13px;color:var(--muted);margin-top:4px">Kepuasan</div>
                    </div>
                    <div style="text-align:center;padding:20px;background:var(--blue-l);border-radius:12px">
                        <div style="font-size:32px;font-weight:800;color:var(--blue)">6 Jam</div>
                        <div style="font-size:13px;color:var(--muted);margin-top:4px">Express</div>
                    </div>
                    <div style="text-align:center;padding:20px;background:var(--blue-l);border-radius:12px">
                        <div style="font-size:32px;font-weight:800;color:var(--blue)">3 Thn</div>
                        <div style="font-size:13px;color:var(--muted);margin-top:4px">Pengalaman</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    © 2024 <span>FreshWash</span> — Laundry Modern untuk Kehidupan yang Lebih Mudah
</footer>

<script>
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
