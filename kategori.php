<?php
require_once 'config/config.php';
requireRole(['admin']);
require_once 'models/KategoriBarang.php';

$database = new Database();
$db = $database->getConnection();
$kategori = new KategoriBarang($db);

$message = '';
$message_type = '';

function h($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Proses form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'create' || $action === 'update') {
        $kategori->nama_kategori = sanitizeInput($_POST['nama_kategori'] ?? '');
        $kategori->deskripsi = sanitizeInput($_POST['deskripsi'] ?? '');

        if ($action === 'update') {
            $kategori->id = (int)($_POST['id'] ?? 0);
        }

        if ($action === 'create') {
            if ($kategori->create()) {
                $message = 'Kategori barang berhasil ditambahkan!';
                $message_type = 'success';
            } else {
                $message = 'Gagal menambahkan kategori barang!';
                $message_type = 'error';
            }
        } else {
            if ($kategori->update()) {
                $message = 'Kategori barang berhasil diperbarui!';
                $message_type = 'success';
            } else {
                $message = 'Gagal memperbarui kategori barang!';
                $message_type = 'error';
            }
        }
    } elseif ($action === 'delete') {
        $kategori->id = (int)($_POST['id'] ?? 0);

        if ($kategori->delete()) {
            $message = 'Kategori barang berhasil dihapus!';
            $message_type = 'success';
        } else {
            $message = 'Gagal menghapus kategori barang! Pastikan kategori tidak sedang digunakan.';
            $message_type = 'error';
        }
    }
}

$stmt = $kategori->readAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Barang - <?= h(APP_NAME); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="main-container">

    <?php
    $role = $_SESSION['user_role'];
    require_once 'sidebar.php';
    ?>

    <main class="main-content">
        <header class="top-nav">
            <h1>Kategori Barang</h1>

            <div class="user-info">
                <div class="user-avatar">
                    <?= h(strtoupper(substr($_SESSION['nama_lengkap'] ?? 'U', 0, 1))); ?>
                </div>
                <div class="user-details">
                    <div class="user-name"><?= h($_SESSION['nama_lengkap'] ?? 'Pengguna'); ?></div>
                    <div class="user-role"><?= h(ucfirst($_SESSION['user_role'] ?? '')); ?></div>
                </div>
            </div>
        </header>

        <div class="content">

            <?php if ($message !== ''): ?>
                <div class="alert alert-<?= h($message_type); ?>">
                    <?= h($message); ?>
                </div>
            <?php endif; ?>

            <div class="form-container">
                <h2>Tambah Kategori Baru</h2>

                <form method="POST">
                    <input type="hidden" name="action" value="create">

                    <div class="form-group">
                        <label for="nama_kategori">Nama Kategori</label>
                        <input
                            type="text"
                            id="nama_kategori"
                            name="nama_kategori"
                            maxlength="100"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            rows="3"
                        ></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Tambah Kategori
                    </button>
                </form>
            </div>

            <div class="table-container">
                <div class="table-header">
                    <h3 class="table-title">Daftar Kategori Barang</h3>
                </div>

                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if ($stmt): ?>
                        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?= h($row['id'] ?? ''); ?></td>
                                <td><?= h($row['nama_kategori'] ?? ''); ?></td>
                                <td><?= h($row['deskripsi'] ?? '-'); ?></td>
                                <td>
                                    <?php
                                    if (!empty($row['created_at'])) {
                                        echo h(date('d/m/Y', strtotime($row['created_at'])));
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <button
                                        type="button"
                                        class="btn btn-warning btn-sm"
                                        onclick='editKategori(<?= h(json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP)); ?>)'
                                    >
                                        Edit
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-danger btn-sm"
                                        onclick="deleteKategori(<?= (int)$row['id']; ?>)"
                                    >
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </main>
</div>

<div id="editModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:1000;">
    <div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); background:white; padding:30px; border-radius:10px; width:90%; max-width:500px;">
        <h2>Edit Kategori</h2>

        <form method="POST" id="editForm">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit_id">

            <div class="form-group">
                <label for="edit_nama_kategori">Nama Kategori</label>
                <input
                    type="text"
                    id="edit_nama_kategori"
                    name="nama_kategori"
                    maxlength="100"
                    required
                >
            </div>

            <div class="form-group">
                <label for="edit_deskripsi">Deskripsi</label>
                <textarea
                    id="edit_deskripsi"
                    name="deskripsi"
                    rows="3"
                ></textarea>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <button type="button" onclick="closeEditModal()" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
function editKategori(data) {
    document.getElementById('edit_id').value = data.id ?? '';
    document.getElementById('edit_nama_kategori').value = data.nama_kategori ?? '';
    document.getElementById('edit_deskripsi').value = data.deskripsi ?? '';
    document.getElementById('editModal').style.display = 'block';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

function deleteKategori(id) {
    if (confirm('Apakah kamu yakin ingin menghapus kategori ini?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML =
            '<input type="hidden" name="action" value="delete">' +
            '<input type="hidden" name="id" value="' + Number(id) + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

document.getElementById('editModal').addEventListener('click', function(event) {
    if (event.target === this) {
        closeEditModal();
    }
});
</script>

</body>
</html>