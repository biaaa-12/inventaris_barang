<?php
// Script instalasi database Sistem Informasi Inventaris Barang
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Instalasi Database - Sistem Inventaris Barang</h1>";

$host = 'localhost';
$db_name = 'inventaris_barang';
$username = 'root';
$password = '';

try {
    // Koneksi ke MySQL
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<p>✅ Koneksi MySQL berhasil!</p>";

    // Pilih database yang sudah ada
    $pdo->exec("USE `$db_name`");

    echo "<p>✅ Database '$db_name' berhasil dipilih!</p>";

    // Periksa tabel yang tersedia
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo "<h3>Daftar Tabel Database</h3>";

    if (count($tables) > 0) {
        echo "<ul>";

        foreach ($tables as $table) {
            echo "<li>" . htmlspecialchars($table, ENT_QUOTES, 'UTF-8') . "</li>";
        }

        echo "</ul>";
        echo "<p>✅ Tabel database berhasil diperiksa!</p>";
    } else {
        echo "<p>⚠️ Belum ada tabel di database.</p>";
        echo "<p>Silakan import file SQL database melalui phpMyAdmin.</p>";
    }

    // Periksa tabel users
    if (in_array('users', $tables, true)) {
        $stmt = $pdo->query("SELECT COUNT(*) FROM users");
        $jumlah_user = $stmt->fetchColumn();

        echo "<p>✅ Tabel users ditemukan.</p>";
        echo "<p>Jumlah akun pengguna: " . (int) $jumlah_user . "</p>";
    } else {
        echo "<p>⚠️ Tabel users tidak ditemukan.</p>";
    }

    echo "<h2>🎉 Pemeriksaan Database Selesai!</h2>";

    echo "<p><a href='login.php' style='background:#2563eb;color:white;padding:10px 20px;text-decoration:none;border-radius:6px;'>Buka Halaman Login</a></p>";

} catch (PDOException $e) {
    echo "<p style='color:red;'>❌ Terjadi kesalahan: "
        . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
        . "</p>";

    echo "<p>Pastikan:</p>";
    echo "<ul>";
    echo "<li>MySQL di Laragon sudah berjalan.</li>";
    echo "<li>Database inventaris_barang sudah tersedia di phpMyAdmin.</li>";
    echo "<li>Nama database sudah sesuai.</li>";
    echo "</ul>";
}

echo "<hr>";
echo "<p><small>Untuk keamanan, hapus file instalasi ini setelah selesai digunakan.</small></p>";
?>