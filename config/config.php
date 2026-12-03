<?php
// Konfigurasi umum aplikasi
define('BASE_URL', 'http://localhost/inventaris_barang/');
define('APP_NAME', 'Sistem Informasi Inventaris Barang');

// Konfigurasi session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Autoload classes
spl_autoload_register(function ($class_name) {
    $directories = [
        'classes/',
        'models/',
        'controllers/'
    ];

    foreach ($directories as $directory) {
        $file = $directory . $class_name . '.php';

        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Koneksi database
require_once 'config/database.php';

// Memeriksa status login
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

// Mengharuskan pengguna login
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

// Membatasi akses berdasarkan role
function requireRole($allowedRoles) {
    requireLogin();

    if (!in_array($_SESSION['user_role'], $allowedRoles)) {
        header('Location: unauthorized.php');
        exit();
    }
}

// Membersihkan input pengguna
function sanitizeInput($data) {
    if (!is_string($data)) {
        return $data;
    }

    return htmlspecialchars(
        trim(stripslashes($data)),
        ENT_QUOTES,
        'UTF-8'
    );
}

// Mengubah angka menjadi format Rupiah
function formatCurrency($amount) {
    return 'Rp ' . number_format((float)$amount, 0, ',', '.');
}
?>
```