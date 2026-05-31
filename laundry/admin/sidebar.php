<?php
$current = basename($_SERVER['PHP_SELF']);
function isActive($page) {
    global $current;
    return $current === $page ? 'active' : '';
}
?>
<aside class="sidebar">

    <div class="sidebar-logo">
        <span class="sidebar-logo-icon">🫧</span>
        <div class="sidebar-logo-text">
            <span class="sidebar-logo-brand">FreshWash</span>
            <span class="sidebar-logo-badge">Admin Panel</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-group">
            <div class="sidebar-section">Menu Utama</div>
            <ul class="sidebar-menu">
                <li class="<?= isActive('index.php') ?>">
                    <a href="index.php"><span class="sidebar-icon">🏠</span><span>Dashboard</span></a>
                </li>
                <li class="<?= isActive('pesanan.php') ?>">
                    <a href="pesanan.php"><span class="sidebar-icon">📦</span><span>Pesanan</span></a>
                </li>
                <li class="<?= isActive('pelanggan.php') ?>">
                    <a href="pelanggan.php"><span class="sidebar-icon">👥</span><span>Pelanggan</span></a>
                </li>
            </ul>
        </div>

        <div class="sidebar-group">
            <div class="sidebar-section">Operasional</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="#"><span class="sidebar-icon">🚗</span><span>Penjemputan</span></a>
                </li>
                <li>
                    <a href="#"><span class="sidebar-icon">📊</span><span>Laporan</span></a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="sidebar-bottom">
        <div class="admin-profile">
            <div class="admin-avatar">A</div>
            <div class="admin-info">
                <div class="admin-name">Admin</div>
                <div class="admin-role">Super Admin</div>
            </div>
        </div>
        <a href="../auth.php?action=logout" class="sidebar-logout">
            <span class="sidebar-icon">🚪</span>
            <span>Keluar</span>
        </a>
    </div>

</aside>
