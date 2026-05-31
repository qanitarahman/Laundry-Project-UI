<?php
require_once 'session_config.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

/* ── LOGOUT ── */
if ($action === 'logout') {
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit;
}

/* ── LOGIN ── */
if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    /*
     * TODO: ganti blok ini dengan query database yang sesungguhnya.
     * Contoh sementara pakai kredensial hardcoded untuk development.
     */
    $users = [
        ['id' => 1, 'email' => 'admin@freshwash.id',  'password' => 'admin123',  'nama' => 'Admin',      'role' => 'admin'],
        ['id' => 2, 'email' => 'budi@email.com',       'password' => 'budi123',   'nama' => 'Budi',       'role' => 'user'],
    ];

    $found = null;
    foreach ($users as $u) {
        if ($u['email'] === $email && $u['password'] === $password) {
            $found = $u;
            break;
        }
    }

    if ($found) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $found['id'];
        $_SESSION['nama']    = $found['nama'];
        $_SESSION['email']   = $found['email'];
        $_SESSION['role']    = $found['role'];

        if ($found['role'] === 'admin') {
            header('Location: admin/index.php');
        } else {
            header('Location: dashboard.php');
        }
        exit;
    }

    /* Login gagal — kembali ke login dengan pesan error */
    $_SESSION['login_error'] = 'Email atau password salah.';
    header('Location: login.php');
    exit;
}

/* Akses langsung tanpa action — redirect ke login */
header('Location: login.php');
exit;
