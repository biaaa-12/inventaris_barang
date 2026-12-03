
<?php
require_once 'config/config.php';
requireRole(['admin', 'gudang']);

require_once 'models/Barang.php';
require_once 'models/KategoriBarang.php';

$database = new Database();
$db = $database->getConnection();

$barang = new Barang($db);
$kategori = new KategoriBarang($db);

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'create':
        case 'update':
            $barang->kode_barang = sanitizeInput($_POST['kode_barang']);
            $barang->nama_barang = sanitizeInput($_POST['nama_barang']);
            $barang->kategori_id = sanitizeInput($_POST['kategori_id']);
            $barang->satuan = sanitizeInput($_POST['satuan']);
            $barang->harga_beli = sanitizeInput($_POST['harga_beli']);
            $barang->harga_jual = sanitizeInput($_POST['harga_jual']);
            $barang->diskon = sanitizeInput($_POST['diskon'] ?? 0);
            $barang->stok = sanitizeInput($_POST['stok']);
            $barang->stok_minimum = sanitizeInput($_POST['stok_minimum']);
            $barang->tanggal_expired = !empty($_POST['tanggal_expired'])
                ? sanitizeInput($_POST['tanggal_expired'])
                : null;
            $barang->deskripsi = sanitizeInput($_POST['deskripsi'] ?? '');

            if ($_POST['action'] === 'create') {
                $success = $barang->create();
                $message = $success
                    ? 'Data barang berhasil ditambahkan!'
                    : 'Gagal menambahkan barang. Periksa kode barang dan data yang diisi.';
            } else {
                $barang->id = sanitizeInput($_POST['id']);
                $success = $barang->update();
                $message = $success
                    ? 'Data barang berhasil diperbarui!'
                    : 'Gagal memperbarui data barang.';
            }

            $message_type = $success ? 'success' : 'error';
            break;

        case 'delete':
            $barang->id = sanitizeInput($_POST['id']);
            $success = $barang->delete();

            $message = $success
                ? 'Data barang berhasil dihapus!'
                : 'Gagal menghapus barang. Barang mungkin masih digunakan pada transaksi.';

            $message_type = $success ? 'success' : 'error';
            break;
    }
}

$stmt = $barang->readAll();
$kategori_stmt = $kategori->readAll();

$kategori_list = [];
while ($row = $kategori_stmt->fetch(PDO::FETCH_ASSOC)) {
    $kategori_list[] = $row;
}

$barang_list = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $barang_list[] = $row;
}

function h($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang - <?php echo h(APP_NAME); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dynamic.php">
</head>

<body>
<div class="main-container">

    <?php
    $role = $_SESSION['user_role'];
    require_once 'sidebar.php';
    ?>

    <main class="main-content">

        <header class="top-nav">
            <h1>Data Inventaris Barang</h1>

            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['nama_lengkap'], 0, 1)); ?>
                </div>

                <div class="user-details">
                    <div class="user-name">
                        <?php echo h($_SESSION['nama_lengkap']); ?>
                    </div>
                    <div class="user-role">
                        <?php echo ucfirst($_SESSION['user_role']); ?>
                    </div>
                </div>
            </div>
        </header>

        <div class="content">

            <div class="alert alert-info">
                Kelola data inventaris, pantau jumlah stok, dan perbarui informasi barang di sini.
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo h($message_type); ?>">
                    <?php echo h($message); ?>
                </div>
            <?php endif; ?>

            <div class="form-container">
                <h2>➕ Tambah Barang Baru</h2>

                <form method="POST">
                    <input type="hidden" name="action" value="create">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="kode_barang">Kode Barang</label>
                            <input type="text" id="kode_barang" name="kode_barang"
                                   placeholder="Contoh: BRG001" required>
                        </div>

                        <div class="form-group">
                            <label for="nama_barang">Nama Barang</label>
                            <input type="text" id="nama_barang" name="nama_barang"
                                   placeholder="Masukkan nama barang" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="kategori_id">Kategori Barang</label>
                            <select id="kategori_id" name="kategori_id" required>
                                <option value="">Pilih kategori</option>
                                <?php foreach ($kategori_list as $item): ?>
                                    <option value="<?php echo h($item['id']); ?>">
                                        <?php echo h($item['nama_kategori']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="satuan">Satuan</label>
                            <input type="text" id="satuan" name="satuan"
                                   placeholder="Contoh: pcs, box, botol" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="harga_beli">Harga Beli (Rp)</label>
                            <input type="number" id="harga_beli" name="harga_beli"
                                   min="0" step="1" placeholder="0" required>
                        </div>

                        <div class="form-group">
                            <label for="harga_jual">Harga Jual (Rp)</label>
                            <input type="number" id="harga_jual" name="harga_jual"
                                   min="0" step="1" placeholder="0" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="stok">Jumlah Stok</label>
                            <input type="number" id="stok" name="stok"
                                   min="0" value="0" required>
                        </div>

                        <div class="form-group">
                            <label for="stok_minimum">Batas Stok Minimum</label>
                            <input type="number" id="stok_minimum" name="stok_minimum"
                                   min="0" value="5" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="tanggal_expired">Tanggal Kedaluwarsa (Opsional)</label>
                            <input type="date" id="tanggal_expired" name="tanggal_expired">
                        </div>

                        <div class="form-group">
                            <label for="diskon">Diskon Default (Rp)</label>
                            <input type="number" id="diskon" name="diskon"
                                   min="0" step="1" value="0">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi Barang</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3"
                                  placeholder="Tambahkan keterangan barang jika diperlukan"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Barang
                    </button>
                </form>
            </div>

            <div class="table-container">
                <div class="table-header">
                    <h3 class="table-title">
                        📦 Daftar Inventaris Barang (<?php echo count($barang_list); ?>)
                    </h3>
                </div>

                <div style="overflow-x: auto;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Satuan</th>
                                <th>Harga Beli</th>
                                <th>Harga Jual</th>
                                <th>Stok</th>
                                <th>Stok Minimum</th>
                                <th>Kedaluwarsa</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php if (empty($barang_list)): ?>
                            <tr>
                                <td colspan="10" style="text-align:center; padding:25px;">
                                    Belum ada data barang. Silakan tambahkan barang melalui formulir di atas.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($barang_list as $row): ?>
                                <?php
                                $expired = !empty($row['tanggal_expired'])
                                    ? strtotime($row['tanggal_expired'])
                                    : false;

                                $days_left = $expired !== false
                                    ? ($expired - strtotime(date('Y-m-d'))) / 86400
                                    : null;

                                $expired_label = '-';
                                if ($expired !== false) {
                                    if ($days_left < 0) {
                                        $expired_label = '<span class="badge badge-danger">Kedaluwarsa</span>';
                                    } elseif ($days_left <= 30) {
                                        $expired_label = '<span class="badge badge-warning">' .
                                            h(date('d/m/Y', $expired)) . '</span>';
                                    } else {
                                        $expired_label = h(date('d/m/Y', $expired));
                                    }
                                }
                                ?>

                                <tr>
                                    <td><?php echo h($row['kode_barang']); ?></td>
                                    <td><?php echo h($row['nama_barang']); ?></td>
                                    <td><?php echo h($row['nama_kategori'] ?? '-'); ?></td>
                                    <td><?php echo h($row['satuan']); ?></td>
                                    <td><?php echo formatCurrency($row['harga_beli']); ?></td>
                                    <td><?php echo formatCurrency($row['harga_jual']); ?></td>

                                    <td>
                                        <span class="badge <?php echo $row['stok'] <= $row['stok_minimum'] ? 'badge-danger' : 'badge-success'; ?>">
                                            <?php echo h($row['stok']); ?>
                                        </span>
                                    </td>

                                    <td><?php echo h($row['stok_minimum']); ?></td>
                                    <td><?php echo $expired_label; ?></td>

                                    <td style="white-space: nowrap;">
                                        <button type="button"
                                                onclick='editBarang(<?php echo h(json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP)); ?>)'
                                                class="btn btn-warning btn-sm">
                                            Edit
                                        </button>

                                        <button type="button"
                                                onclick="hapusBarang(<?php echo (int)$row['id']; ?>)"
                                                class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</div>

<div id="editModal"
     style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.55); z-index:1000;">

    <div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%);
                background:#fff; padding:25px; border-radius:12px; width:90%;
                max-width:650px; max-height:90vh; overflow-y:auto;">

        <h2>Edit Data Barang</h2>

        <form method="POST" id="editForm">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit_id">

            <div class="form-row">
                <div class="form-group">
                    <label for="edit_kode_barang">Kode Barang</label>
                    <input type="text" id="edit_kode_barang" name="kode_barang" required>
                </div>

                <div class="form-group">
                    <label for="edit_nama_barang">Nama Barang</label>
                    <input type="text" id="edit_nama_barang" name="nama_barang" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="edit_kategori_id">Kategori</label>
                    <select id="edit_kategori_id" name="kategori_id" required>
                        <?php foreach ($kategori_list as $item): ?>
                            <option value="<?php echo h($item['id']); ?>">
                                <?php echo h($item['nama_kategori']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="edit_satuan">Satuan</label>
                    <input type="text" id="edit_satuan" name="satuan" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="edit_harga_beli">Harga Beli (Rp)</label>
                    <input type="number" id="edit_harga_beli" name="harga_beli" min="0" required>
                </div>

                <div class="form-group">
                    <label for="edit_harga_jual">Harga Jual (Rp)</label>
                    <input type="number" id="edit_harga_jual" name="harga_jual" min="0" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="edit_stok">Jumlah Stok</label>
                    <input type="number" id="edit_stok" name="stok" min="0" required>
                </div>

                <div class="form-group">
                    <label for="edit_stok_minimum">Stok Minimum</label>
                    <input type="number" id="edit_stok_minimum" name="stok_minimum" min="0" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="edit_tanggal_expired">Tanggal Kedaluwarsa</label>
                    <input type="date" id="edit_tanggal_expired" name="tanggal_expired">
                </div>

                <div class="form-group">
                    <label for="edit_diskon">Diskon Default (Rp)</label>
                    <input type="number" id="edit_diskon" name="diskon" min="0" value="0">
                </div>
            </div>

            <div class="form-group">
                <label for="edit_deskripsi">Deskripsi Barang</label>
                <textarea id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <button type="button" onclick="tutupModal()" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
function editBarang(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_kode_barang').value = data.kode_barang || '';
    document.getElementById('edit_nama_barang').value = data.nama_barang || '';
    document.getElementById('edit_kategori_id').value = data.kategori_id || '';
    document.getElementById('edit_satuan').value = data.satuan || '';
    document.getElementById('edit_harga_beli').value = data.harga_beli || 0;
    document.getElementById('edit_harga_jual').value = data.harga_jual || 0;
    document.getElementById('edit_diskon').value = data.diskon || 0;
    document.getElementById('edit_stok').value = data.stok || 0;
    document.getElementById('edit_stok_minimum').value = data.stok_minimum || 0;
    document.getElementById('edit_tanggal_expired').value = data.tanggal_expired || '';
    document.getElementById('edit_deskripsi').value = data.deskripsi || '';

    document.getElementById('editModal').style.display = 'block';
}

function tutupModal() {
    document.getElementById('editModal').style.display = 'none';
}

function hapusBarang(id) {
    if (confirm('Yakin ingin menghapus data barang ini?')) {
        const form = document.createElement('form');
        form.method = 'POST';

        const action = document.createElement('input');
        action.type = 'hidden';
        action.name = 'action';
        action.value = 'delete';

        const barangId = document.createElement('input');
        barangId.type = 'hidden';
        barangId.name = 'id';
        barangId.value = id;

        form.appendChild(action);
        form.appendChild(barangId);
        document.body.appendChild(form);
        form.submit();
    }
}

document.getElementById('editModal').addEventListener('click', function(event) {
    if (event.target === this) {
        tutupModal();
    }
});
</script>

</body>
</html>