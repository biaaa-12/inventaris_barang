<?php
// Deteksi halaman yang sedang dibuka
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">📦</div>
        <div>
            <h2><?php echo htmlspecialchars(APP_NAME); ?></h2>
            <small>Inventory Management</small>
        </div>
    </div>

    <ul class="sidebar-nav">
        <!-- Dashboard -->
        <li class="nav-item">
            <a href="dashboard.php"
               class="nav-link <?php echo ($current_page === 'dashboard.php') ? 'active' : ''; ?>">
                <i>📊</i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- Data barang -->
        <?php if ($role === 'admin' || $role === 'gudang'): ?>
        <li class="nav-item">
            <a href="barang.php"
               class="nav-link <?php echo ($current_page === 'barang.php') ? 'active' : ''; ?>">
                <i>📦</i>
                <span>Data Barang</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="kategori.php"
               class="nav-link <?php echo ($current_page === 'kategori.php') ? 'active' : ''; ?>">
                <i>🏷️</i>
                <span>Kategori Barang</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="stok.php"
               class="nav-link <?php echo ($current_page === 'stok.php') ? 'active' : ''; ?>">
                <i>📋</i>
                <span>Manajemen Stok</span>
            </a>
        </li>
        <?php endif; ?>

        <!-- Pembelian dan pemasok -->
        <?php if ($role === 'admin' || $role === 'gudang'): ?>
        <li class="nav-item">
            <a href="pembelian.php"
               class="nav-link <?php echo ($current_page === 'pembelian.php') ? 'active' : ''; ?>">
                <i>🛒</i>
                <span>Pembelian Barang</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="laporan_pembelian.php"
               class="nav-link <?php echo ($current_page === 'laporan_pembelian.php') ? 'active' : ''; ?>">
                <i>📉</i>
                <span>Laporan Pembelian</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="vendor.php"
               class="nav-link <?php echo ($current_page === 'vendor.php') ? 'active' : ''; ?>">
                <i>🏢</i>
                <span>Pemasok</span>
            </a>
        </li>
        <?php endif; ?>

        <!-- Penjualan -->
        <?php if ($role === 'admin' || $role === 'kasir'): ?>
        <li class="nav-item">
            <a href="penjualan.php"
               class="nav-link <?php echo ($current_page === 'penjualan.php') ? 'active' : ''; ?>">
                <i>💳</i>
                <span>Penjualan</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="laporan_penjualan.php"
               class="nav-link <?php echo ($current_page === 'laporan_penjualan.php') ? 'active' : ''; ?>">
                <i>📈</i>
                <span>Laporan Penjualan</span>
            </a>
        </li>
        <?php endif; ?>

        <!-- Pengelolaan sistem -->
        <?php if ($role === 'admin'): ?>
        <li class="nav-item">
            <a href="customer.php"
               class="nav-link <?php echo ($current_page === 'customer.php') ? 'active' : ''; ?>">
                <i>👤</i>
                <span>Data Customer</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="users.php"
               class="nav-link <?php echo ($current_page === 'users.php') ? 'active' : ''; ?>">
                <i>👥</i>
                <span>Manajemen User</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="pengaturan.php"
               class="nav-link <?php echo ($current_page === 'pengaturan.php') ? 'active' : ''; ?>">
                <i>⚙️</i>
                <span>Pengaturan</span>
            </a>
        </li>
        <?php endif; ?>

        <!-- Logout -->
        <li class="nav-item nav-logout">
            <a href="logout.php"
               class="nav-link <?php echo ($current_page === 'logout.php') ? 'active' : ''; ?>">
                <i>🚪</i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</nav>