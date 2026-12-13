<?php
require_once 'koneksi.php';
require_once 'auth.php';

$halamanAktif = 'data.php';
$pesanError = '';

// ================== SIMPAN (TAMBAH / UPDATE) ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
    $idEdit     = trim($_POST['idEdit'] ?? '');
    $namaBarang = trim($_POST['namaBarang'] ?? '');
    $kategori   = trim($_POST['kategori'] ?? '');
    $stok       = (int) ($_POST['stok'] ?? 0);
    $stokMin    = (int) ($_POST['stokMin'] ?? 5);

    if ($namaBarang === '') {
        $pesanError = 'Nama barang wajib diisi.';
    } else {
        if ($idEdit === '') {
            $stmt = mysqli_prepare($koneksi, 'INSERT INTO barang (nama_barang, kategori, stok, stok_min) VALUES (?, ?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'ssii', $namaBarang, $kategori, $stok, $stokMin);
            mysqli_stmt_execute($stmt);
        } else {
            $idEdit = (int) $idEdit;
            $stmt = mysqli_prepare($koneksi, 'UPDATE barang SET nama_barang = ?, kategori = ?, stok = ?, stok_min = ? WHERE id = ?');
            mysqli_stmt_bind_param($stmt, 'ssiii', $namaBarang, $kategori, $stok, $stokMin, $idEdit);
            mysqli_stmt_execute($stmt);
        }
        header('Location: data.php');
        exit;
    }
}

// ================== HAPUS ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    $id = (int) $_POST['hapus_id'];
    $stmt = mysqli_prepare($koneksi, 'DELETE FROM barang WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    header('Location: data.php');
    exit;
}

// ================== MODE EDIT ==================
$dataEdit = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = mysqli_prepare($koneksi, 'SELECT * FROM barang WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $dataEdit = mysqli_fetch_assoc($result);
}

// ================== PENCARIAN ==================
$kataKunci = trim($_GET['cari'] ?? '');
if ($kataKunci !== '') {
    $stmt = mysqli_prepare($koneksi, 'SELECT * FROM barang WHERE nama_barang LIKE ? ORDER BY nama_barang ASC');
    $like = '%' . $kataKunci . '%';
    mysqli_stmt_bind_param($stmt, 's', $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($koneksi, 'SELECT * FROM barang ORDER BY nama_barang ASC');
}
$daftarBarang = [];
while ($row = mysqli_fetch_assoc($result)) { $daftarBarang[] = $row; }

$daftarKategori = ['Elektronik', 'Pakaian', 'Makanan'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <div class="container">
    <h2 class="mb-4"><i class="fa-solid fa-box text-primary me-2"></i>Kelola Data Barang</h2>

    <div class="row">
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
          <div class="card-header bg-white fw-bold">
            <?= $dataEdit ? 'Edit Data Barang' : 'Form Input Data Baru' ?>
          </div>
          <div class="card-body">
            <?php if ($pesanError): ?>
              <div class="alert alert-danger py-2 small"><?= htmlspecialchars($pesanError) ?></div>
            <?php endif; ?>
            <form method="POST" action="data.php">
              <input type="hidden" name="idEdit" value="<?= htmlspecialchars($dataEdit['id'] ?? '') ?>">
              <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="namaBarang" class="form-control" required
                       value="<?= htmlspecialchars($dataEdit['nama_barang'] ?? '') ?>">
              </div>
              <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select">
                  <?php foreach ($daftarKategori as $kat): ?>
                    <option value="<?= htmlspecialchars($kat) ?>" <?= (($dataEdit['kategori'] ?? '') === $kat) ? 'selected' : '' ?>>
                      <?= htmlspecialchars($kat) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" required min="0"
                       value="<?= htmlspecialchars($dataEdit['stok'] ?? '') ?>">
              </div>
              <div class="mb-3">
                <label class="form-label">Stok Minimum</label>
                <input type="number" name="stokMin" class="form-control" required min="0"
                       value="<?= htmlspecialchars($dataEdit['stok_min'] ?? 5) ?>">
              </div>
              <button type="submit" name="simpan" class="btn <?= $dataEdit ? 'btn-success' : 'btn-primary' ?> w-100">
                <?= $dataEdit ? 'Update Data' : 'Tambah Data' ?>
              </button>
              <?php if ($dataEdit): ?>
                <a href="data.php" class="btn btn-outline-secondary w-100 mt-2">Batal Edit</a>
              <?php endif; ?>
            </form>
          </div>
        </div>
      </div>

      <div class="col-md-8">
        <div class="card shadow-sm">
          <div class="card-body">
            <form method="GET" action="data.php" class="row mb-3">
              <div class="col-md-8 ms-auto d-flex gap-2">
                <input type="text" name="cari" class="form-control" placeholder="Cari nama barang..." value="<?= htmlspecialchars($kataKunci) ?>">
                <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
                <?php if ($kataKunci !== ''): ?>
                  <a href="data.php" class="btn btn-outline-secondary">Reset</a>
                <?php endif; ?>
              </div>
            </form>

            <div class="table-responsive">
              <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                  <tr>
                    <th>No</th><th>Nama Barang</th><th>Kategori</th>
                    <th>Stok</th><th>Stok Min</th><th class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (count($daftarBarang) === 0): ?>
                    <tr><td colspan="6" class="text-center text-muted">Belum ada data barang.</td></tr>
                  <?php else: ?>
                    <?php foreach ($daftarBarang as $no => $item): ?>
                      <tr>
                        <td><?= $no + 1 ?></td>
                        <td><?= htmlspecialchars($item['nama_barang']) ?></td>
                        <td><?= htmlspecialchars($item['kategori']) ?></td>
                        <td><?= (int) $item['stok'] ?></td>
                        <td><?= (int) $item['stok_min'] ?></td>
                        <td class="text-center">
                          <a href="data.php?edit=<?= $item['id'] ?>" class="btn btn-sm btn-warning me-1">
                            <i class="fa-solid fa-pen"></i> Edit
                          </a>
                          <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $item['id'] ?>">
                            <i class="fa-solid fa-trash"></i> Hapus
                          </button>
                          <div class="modal fade" id="modalHapus<?= $item['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                              <div class="modal-content">
                                <form method="POST" action="data.php">
                                  <div class="modal-header">
                                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                  </div>
                                  <div class="modal-body">
                                    Yakin hapus <strong><?= htmlspecialchars($item['nama_barang']) ?></strong>?
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <input type="hidden" name="hapus_id" value="<?= $item['id'] ?>">
                                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                                  </div>
                                </form>
                              </div>
                            </div>
                          </div>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include 'footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>