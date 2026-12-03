<?php
require_once 'config/config.php';
requireRole(['admin']);

require_once 'models/Vendor.php';

$database = new Database();
$db = $database->getConnection();

$vendor = new Vendor($db);

$message = '';
$message_type = '';

function escapeVendor($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Proses tambah, edit, dan hapus vendor
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    try {
        switch ($action) {
            case 'create':
                $vendor->nama_vendor = sanitizeInput($_POST['nama_vendor'] ?? '');
                $vendor->alamat = sanitizeInput($_POST['alamat'] ?? '');
                $vendor->telepon = sanitizeInput($_POST['telepon'] ?? '');
                $vendor->email = sanitizeInput($_POST['email'] ?? '');

                if (trim($vendor->nama_vendor) === '') {
                    throw new Exception('Nama vendor wajib diisi.');
                }

                if ($vendor->create()) {
                    $message = 'Vendor berhasil ditambahkan!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal menambahkan vendor.';
                    $message_type = 'error';
                }
                break;

            case 'update':
                $vendor->id = (int)($_POST['id'] ?? 0);
                $vendor->nama_vendor = sanitizeInput($_POST['nama_vendor'] ?? '');
                $vendor->alamat = sanitizeInput($_POST['alamat'] ?? '');
                $vendor->telepon = sanitizeInput($_POST['telepon'] ?? '');
                $vendor->email = sanitizeInput($_POST['email'] ?? '');

                if ($vendor->id <= 0 || trim($vendor->nama_vendor) === '') {
                    throw new Exception('Data vendor tidak valid.');
                }

                if ($vendor->update()) {
                    $message = 'Vendor berhasil diperbarui!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal memperbarui vendor.';
                    $message_type = 'error';
                }
                break;

            case 'delete':
                $vendor->id = (int)($_POST['id'] ?? 0);

                if ($vendor->id <= 0) {
                    throw new Exception('ID vendor tidak valid.');
                }

                if ($vendor->delete()) {
                    $message = 'Vendor berhasil dihapus!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal menghapus vendor.';
                    $message_type = 'error';
                }
                break;
        }
    } catch (PDOException $e) {
        $message = 'Operasi gagal. Periksa struktur tabel atau apakah vendor masih digunakan dalam transaksi.';
        $message_type = 'error';
    } catch (Exception $e) {
        $message = $e->getMessage();
        $message_type = 'error';
    }
}

// Ambil daftar vendor
try {
    $stmt = $vendor->readAll();
    $daftar_vendor = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $daftar_vendor = [];
    $message = 'Data vendor gagal dimuat. Periksa tabel dan kolom database.';
    $message_type = 'error';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Vendor - <?= escapeVendor(APP_NAME) ?></title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .form-container,
        .table-container {
            background: #fff;
            padding: 24px;
            border-radius: 12px;
            margin-bottom: 24px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .06);
        }

        .form-row {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .form-group {
            flex: 1;
            min-width: 220px;
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        .table-container {
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        .table th {
            background: #f6f7fb;
        }

        .alert {
            padding: 14px;
            margin-bottom: 18px;
            border-radius: 8px;
        }

        .alert-success {
            background: #e7f7ed;
            color: #176b36;
        }

        .alert-error {
            background: #fdeaea;
            color: #a32121;
        }

        .btn-sm {
            padding: 7px 11px;
            margin: 2px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-warning {
            background: #ffc107;
            color: #222;
        }

        .btn-danger {
            background: #dc3545;
            color: #fff;
        }

        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(0, 0, 0, .5);
            padding: 20px;
            overflow-y: auto;
        }

        .modal-box {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            max-width: 600px;
            width: 100%;
            box-sizing: border-box;
            margin: 5vh auto;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
    </style>
</head>

<body>
<div class="main-container">

    <?php
    $role = $_SESSION['user_role'] ?? '';
    require_once 'sidebar.php';
    ?>

    <main class="main-content">

        <header class="top-nav">
            <h1>Manajemen Vendor</h1>

            <div class="user-info">
                <div class="user-avatar">
                    <?= escapeVendor(substr($_SESSION['nama_lengkap'] ?? 'U', 0, 1)) ?>
                </div>

                <div class="user-details">
                    <div class="user-name">
                        <?= escapeVendor($_SESSION['nama_lengkap'] ?? 'Pengguna') ?>
                    </div>

                    <div class="user-role">
                        <?= escapeVendor(ucfirst($role)) ?>
                    </div>
                </div>
            </div>
        </header>

        <div class="content">

            <?php if ($message !== ''): ?>
                <div class="alert alert-<?= escapeVendor($message_type) ?>">
                    <?= escapeVendor($message) ?>
                </div>
            <?php endif; ?>

            <section class="form-container">
                <h2>Tambah Vendor Baru</h2>

                <form method="POST">
                    <input type="hidden" name="action" value="create">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="nama_vendor">Nama Vendor *</label>
                            <input type="text"
                                   id="nama_vendor"
                                   name="nama_vendor"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="telepon">Telepon</label>
                            <input type="text"
                                   id="telepon"
                                   name="telepon">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email"
                                   id="email"
                                   name="email">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea id="alamat"
                                  name="alamat"
                                  rows="3"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        + Tambah Vendor
                    </button>
                </form>
            </section>

            <section class="table-container">
                <div class="table-header">
                    <h2 class="table-title">Daftar Vendor</h2>
                </div>

                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Vendor</th>
                            <th>Alamat</th>
                            <th>Telepon</th>
                            <th>Email</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (!empty($daftar_vendor)): ?>

                        <?php foreach ($daftar_vendor as $row): ?>
                            <tr>
                                <td><?= escapeVendor($row['id'] ?? '') ?></td>

                                <td>
                                    <?= escapeVendor($row['nama_vendor'] ?? '') ?>
                                </td>

                                <td>
                                    <?= escapeVendor(($row['alamat'] ?? '') ?: '-') ?>
                                </td>

                                <td>
                                    <?= escapeVendor(($row['telepon'] ?? '') ?: '-') ?>
                                </td>

                                <td>
                                    <?= escapeVendor(($row['email'] ?? '') ?: '-') ?>
                                </td>

                                <td>
                                    <?php
                                    if (!empty($row['created_at'])) {
                                        echo escapeVendor(
                                            date('d/m/Y', strtotime($row['created_at']))
                                        );
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </td>

                                <td>
                                    <button
                                        type="button"
                                        class="btn btn-warning btn-sm"
                                        onclick='editVendor(<?= json_encode(
                                            $row,
                                            JSON_HEX_TAG |
                                            JSON_HEX_APOS |
                                            JSON_HEX_QUOT |
                                            JSON_HEX_AMP
                                        ) ?>)'>
                                        Edit
                                    </button>

                                    <form method="POST"
                                          style="display:inline"
                                          onsubmit="return confirm('Yakin ingin menghapus vendor ini?')">

                                        <input type="hidden"
                                               name="action"
                                               value="delete">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= (int)$row['id'] ?>">

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align:center;">
                                Belum ada data vendor.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </section>

        </div>
    </main>
</div>

<!-- Modal Edit Vendor -->
<div id="editModal" class="modal-overlay">
    <div class="modal-box">
        <h2>Edit Vendor</h2>

        <form method="POST">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit_id">

            <div class="form-group">
                <label for="edit_nama_vendor">Nama Vendor *</label>
                <input type="text"
                       id="edit_nama_vendor"
                       name="nama_vendor"
                       required>
            </div>

            <div class="form-group">
                <label for="edit_telepon">Telepon</label>
                <input type="text"
                       id="edit_telepon"
                       name="telepon">
            </div>

            <div class="form-group">
                <label for="edit_email">Email</label>
                <input type="email"
                       id="edit_email"
                       name="email">
            </div>

            <div class="form-group">
                <label for="edit_alamat">Alamat</label>
                <textarea id="edit_alamat"
                          name="alamat"
                          rows="3"></textarea>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <button type="button"
                        class="btn btn-secondary"
                        onclick="closeEditModal()">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function editVendor(data) {
    document.getElementById('edit_id').value = data.id ?? '';
    document.getElementById('edit_nama_vendor').value = data.nama_vendor ?? '';
    document.getElementById('edit_alamat').value = data.alamat ?? '';
    document.getElementById('edit_telepon').value = data.telepon ?? '';
    document.getElementById('edit_email').value = data.email ?? '';

    document.getElementById('editModal').style.display = 'block';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

document.getElementById('editModal').addEventListener('click', function(event) {
    if (event.target === this) {
        closeEditModal();
    }
});

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeEditModal();
    }
});
</script>

</body>
</html>