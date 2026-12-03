
<?php
require_once 'config/config.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username !== '' && $password !== '') {
        $database = new Database();
        $db = $database->getConnection();

        $user = new User($db);

        if ($user->login($username, $password)) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['username'] = $user->username;
            $_SESSION['nama_lengkap'] = $user->nama_lengkap;
            $_SESSION['user_role'] = $user->role;
            $_SESSION['email'] = $user->email;

            header('Location: dashboard.php');
            exit();
        } else {
            $error_message = 'Username atau password salah!';
        }
    } else {
        $error_message = 'Username dan password harus diisi!';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - <?= htmlspecialchars(APP_NAME); ?></title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dynamic.php">

    <style>
        body.login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: linear-gradient(135deg, #0f172a, #1e3a5f, #2563a6);
        }

        .login-container {
            width: 100%;
            max-width: 440px;
        }

        .login-box {
            background: #fff;
            border-radius: 20px;
            padding: 36px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        }

        .login-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .login-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            background: #eff6ff;
            font-size: 36px;
        }

        .login-header h1 {
            font-size: 24px;
            line-height: 1.4;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .login-header p {
            color: #64748b;
        }

        .login-form .form-group {
            margin-bottom: 18px;
        }

        .login-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #334155;
        }

        .login-form input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 15px;
        }

        .login-form input:focus {
            outline: none;
            border-color: #2563a6;
            box-shadow: 0 0 0 3px rgba(37, 99, 166, 0.12);
        }

        .login-form .btn-full {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 10px;
            background: #1e3a5f;
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }

        .login-form .btn-full:hover {
            background: #2563a6;
        }

        .login-footer {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 13px;
            color: #64748b;
        }

        .login-footer strong {
            display: block;
            margin-bottom: 8px;
            color: #334155;
        }

        .login-footer a {
            color: #2563a6;
            text-decoration: none;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .login-box {
                padding: 26px 22px;
            }

            .login-header h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body class="login-page">
    <div class="login-container">
        <div class="login-box">

            <div class="login-header">
                <div class="login-icon">📦</div>
                <h1><?= htmlspecialchars(APP_NAME); ?></h1>
                <p>Silakan masuk untuk mengelola inventaris barang.</p>
            </div>

            <?php if ($error_message !== ''): ?>
                <div class="alert alert-error">
                    <?= htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="login-form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        autocomplete="username"
                        required
                        value="<?= htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    Masuk ke Sistem
                </button>
            </form>

            <div class="login-footer">
                <strong>Informasi Akun Demo</strong>
                <p>Administrator: admin / password</p>
                <p>Pengelola Stok: gudang1 / password</p>
                <p>Kasir: kasir1 / password</p>

                <p style="margin-top: 18px;">
                    <a href="index.php">← Kembali ke Beranda</a>
                </p>
            </div>

        </div>
    </div>
</body>
</html>
