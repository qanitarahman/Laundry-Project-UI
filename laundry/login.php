<?php
require_once 'session_config.php';
if (isLoggedIn()) {
    header('Location: ' . ($_SESSION['role'] === 'admin' ? 'admin/index.php' : 'dashboard.php'));
    exit;
}
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — FreshWash</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); }
        .auth-wrap {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        .auth-card {
            background: var(--white);
            border-radius: 20px;
            padding: 44px 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 16px 48px rgba(37,99,235,0.12);
            border: 1px solid var(--border);
        }
        .auth-logo {
            text-align: center;
            font-size: 22px;
            font-weight: 800;
            color: var(--blue);
            margin-bottom: 28px;
        }
        .tab-switch {
            display: flex;
            background: var(--bg);
            border-radius: 10px;
            padding: 4px;
            margin-bottom: 28px;
        }
        .tab-btn {
            flex: 1;
            padding: 9px;
            border: none;
            background: transparent;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            color: var(--muted);
            cursor: pointer;
            transition: all .2s;
        }
        .tab-btn.active {
            background: var(--white);
            color: var(--blue);
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .tab-panel { display: none; }
        .tab-panel.active { display: block; }
        .auth-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: var(--muted);
        }
        .auth-footer a { color: var(--blue); font-weight: 600; }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-logo">🫧 FreshWash</div>

        <div class="tab-switch">
            <button class="tab-btn active" onclick="switchTab('login', this)">Masuk</button>
            <button class="tab-btn" onclick="switchTab('register', this)">Daftar</button>
        </div>

        <!-- LOGIN -->
        <div class="tab-panel active" id="panel-login">
            <?php if ($error): ?>
            <div class="alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="auth.php">
                <input type="hidden" name="action" value="login">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="nama@email.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Password kamu" required>
                </div>
                <div style="text-align:right;margin-top:-10px;margin-bottom:18px">
                    <a href="#" style="font-size:13px;color:var(--blue);font-weight:600">Lupa password?</a>
                </div>
                <button type="submit" class="btn btn-primary btn-full">Masuk</button>
            </form>
            <div class="divider">atau</div>
            <div class="auth-footer">Belum punya akun? <a href="#" onclick="switchTabByName('register')">Daftar sekarang</a></div>
        </div>

        <!-- REGISTER -->
        <div class="tab-panel" id="panel-register">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" placeholder="Nama kamu">
            </div>
            <div class="form-group">
                <label>Nomor HP</label>
                <input type="tel" placeholder="08xxxxxxxxxx">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" placeholder="nama@email.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" placeholder="Min. 8 karakter">
            </div>
            <a href="#" class="btn btn-primary btn-full">Buat Akun</a>
            <div class="auth-footer" style="margin-top:16px">Sudah punya akun? <a href="#" onclick="switchTabByName('login')">Masuk di sini</a></div>
        </div>
    </div>
</div>

<script>
function switchTab(name, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('panel-' + name).classList.add('active');
}
function switchTabByName(name) {
    const btn = [...document.querySelectorAll('.tab-btn')].find(b => b.textContent.trim() === (name === 'login' ? 'Masuk' : 'Daftar'));
    switchTab(name, btn);
}
</script>
</body>
</html>
