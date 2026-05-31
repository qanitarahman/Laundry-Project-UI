<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Cek apakah user sudah login.
 * Gunakan di halaman yang butuh login.
 */
function requireLogin(string $redirect = 'login.php'): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . $redirect);
        exit;
    }
}

/**
 * Cek apakah admin sudah login.
 */
function requireAdmin(string $redirect = '../login.php'): void {
    if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
        header('Location: ' . $redirect);
        exit;
    }
}

/**
 * Apakah user sedang login?
 */
function isLoggedIn(): bool {
    return !empty($_SESSION['user_id']);
}
