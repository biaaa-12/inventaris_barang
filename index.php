
<?php
require_once 'config/config.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(APP_NAME); ?> - Kelola Inventaris dengan Mudah</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.7;
            color: #1e293b;
            background: #f8fafc;
        }

        .navbar {
            background: linear-gradient(135deg, #111827, #1e3a5f);
            padding: 16px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.15);
        }

        .nav-container {
            max-width: 1200px;
            margin: auto;
            padding: 0 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .logo {
            font-size: 1.15rem;
            font-weight: 800;
            color: white;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: #93c5fd;
        }

        .nav-links .btn-login {
            background: #ffffff;
            color: #1e3a5f;
            padding: 10px 22px;
            border-radius: 30px;
            font-weight: 700;
        }

        .nav-links .btn-login:hover {
            background: #dbeafe;
            transform: translateY(-2px);
        }

        .hero {
            min-height: 650px;
            padding: 170px 24px 110px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            background:
                radial-gradient(circle at top right, rgba(96, 165, 250, 0.3), transparent 35%),
                linear-gradient(135deg, #0f172a 0%, #1e3a5f 55%, #2563a6 100%);
        }

        .hero-content {
            max-width: 850px;
        }

        .badge {
            display: inline-block;
            padding: 7px 16px;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 30px;
            background: rgba(255,255,255,0.1);
            font-size: 0.9rem;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: clamp(2.2rem, 5vw, 3.8rem);
            line-height: 1.2;
            margin-bottom: 22px;
            letter-spacing: -1px;
        }

        .hero p {
            font-size: 1.12rem;
            color: #dbeafe;
            max-width: 700px;
            margin: 0 auto 32px;
        }

        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 13px 25px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-primary {
            background: white;
            color: #1e3a5f;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .btn-secondary {
            border: 1px solid rgba(255,255,255,0.7);
            color: white;
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,0.12);
        }

        .features {
            padding: 85px 24px;
            background: #f8fafc;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-heading {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 45px;
        }

        .section-heading span {
            color: #2563a6;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.8rem;
        }

        .section-heading h2 {
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            margin: 8px 0 12px;
            color: #0f172a;
        }

        .section-heading p {
            color: #64748b;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }

        .feature-card {
            background: white;
            padding: 30px;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(15,23,42,0.04);
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 35px rgba(15,23,42,0.09);
        }

        .feature-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eff6ff;
            border-radius: 15px;
            font-size: 1.8rem;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            font-size: 1.15rem;
            margin-bottom: 10px;
            color: #0f172a;
        }

        .feature-card p {
            color: #64748b;
            font-size: 0.95rem;
        }

        .stats {
            padding: 55px 24px;
            background: linear-gradient(135deg, #1e3a5f, #2563a6);
            color: white;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            text-align: center;
        }

        .stat-item h3 {
            font-size: 2.4rem;
            margin-bottom: 5px;
        }

        .stat-item p {
            color: #dbeafe;
        }

        .cta {
            padding: 85px 24px;
            text-align: center;
            background: white;
        }

        .cta h2 {
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            color: #0f172a;
            margin-bottom: 15px;
        }

        .cta p {
            color: #64748b;
            margin-bottom: 28px;
        }

        .cta .btn-primary {
            background: #1e3a5f;
            color: white;
        }

        .footer {
            background: #0f172a;
            color: white;
            text-align: center;
            padding: 30px 24px;
        }

        .footer p {
            color: #cbd5e1;
            font-size: 0.9rem;
        }

        @media (max-width: 850px) {
            .features-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .nav-container {
                padding: 0 16px;
                flex-wrap: wrap;
            }

            .logo {
                font-size: 0.95rem;
            }

            .nav-links {
                gap: 14px;
                font-size: 0.85rem;
            }

            .nav-links .btn-login {
                padding: 8px 14px;
            }

            .hero {
                min-height: auto;
                padding: 150px 20px 85px;
            }

            .hero p {
                font-size: 1rem;
            }

            .features-grid,
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .feature-card {
                padding: 24px;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">
                📦 <?= htmlspecialchars(APP_NAME); ?>
            </a>

            <div class="nav-links">
                <a href="#features">Fitur</a>
                <a href="#about">Tentang</a>
                <a href="login.php" class="btn-login">Masuk</a>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <div class="badge">Sistem Manajemen Inventaris</div>

            <h1>Kelola Inventaris Barang dengan Lebih Mudah</h1>

            <p>
                Sistem informasi untuk membantu pencatatan data barang,
                pemantauan persediaan, pengelolaan kategori, dan laporan
                inventaris secara lebih teratur.
            </p>

            <div class="hero-buttons">
                <a href="login.php" class="btn btn-primary">Masuk ke Sistem →</a>
                <a href="#features" class="btn btn-secondary">Jelajahi Fitur</a>
            </div>
        </div>
    </section>

    <section class="features" id="features">
        <div class="container">
            <div class="section-heading">
                <span>Fitur Utama</span>
                <h2>Semua Kebutuhan Inventaris dalam Satu Sistem</h2>
                <p>
                    Bantu pengelolaan barang menjadi lebih terorganisasi
                    melalui fitur yang tersedia.
                </p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">📦</div>
                    <h3>Data Barang</h3>
                    <p>Mencatat kode barang, nama, satuan, harga, dan jumlah stok.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🏷️</div>
                    <h3>Kategori Barang</h3>
                    <p>Mengelompokkan barang berdasarkan kategori agar mudah dicari.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Pemantauan Stok</h3>
                    <p>Memeriksa jumlah persediaan dan mengetahui barang dengan stok minimum.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📥</div>
                    <h3>Barang Masuk</h3>
                    <p>Mencatat pembelian barang sebagai bagian dari pengelolaan persediaan.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📋</div>
                    <h3>Laporan</h3>
                    <p>Melihat informasi inventaris berdasarkan data yang tersimpan dalam sistem.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <h3>Manajemen Pengguna</h3>
                    <p>Mendukung pengaturan akses pengguna sesuai peran yang ditetapkan.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <h3>Teratur</h3>
                    <p>Pencatatan Data Barang</p>
                </div>

                <div class="stat-item">
                    <h3>Praktis</h3>
                    <p>Pemantauan Persediaan</p>
                </div>

                <div class="stat-item">
                    <h3>Terpusat</h3>
                    <p>Informasi Inventaris</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta" id="about">
        <div class="container">
            <h2>Mulai Kelola Inventaris Anda</h2>
            <p>
                Masuk ke sistem untuk mengelola data barang dan memantau
                persediaan secara lebih teratur.
            </p>
            <a href="login.php" class="btn btn-primary">Masuk ke Sistem →</a>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>
                &copy; <?= date('Y'); ?> <?= htmlspecialchars(APP_NAME); ?>.
                Hak cipta dilindungi.
            </p>
            <p style="margin-top: 8px;">
                Sistem pengelolaan inventaris barang.
            </p>
        </div>
    </footer>
</body>
</html>