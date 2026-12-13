<?php
require_once 'koneksi.php';
require_once 'auth.php';

$halamanAktif = 'mutasi.php';
$pesanError = '';

// ================== SIMPAN MUTASI ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_mutasi'])) {
    $barangId   = (int) ($_POST['mutasiBarangId'] ?? 0);
    $jenis      = ($_POST['mutasiJenis'] ?? 'MASUK') === 'KELUAR' ? 'KELUAR' : 'MASUK';
    $jumlah     = (int) ($_POST['mutasiJumlah'] ?? 0);
    $keterangan = trim($_POST['mutasiKeterangan'] ?? '') ?: '-';

    if ($barangId <= 0 || $jumlah <= 0) {
        $pesanError = 'Pilih barang dan masukkan jumlah yang valid.';
    } else {
        $stmt = mysqli_prepare($koneksi, 'SELECT * FROM barang WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $barangId);
        mysqli_stmt_execute($stmt);
        $barang = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($barang) {
            $stokBaru = $jenis === 'MASUK'
                ? $barang['stok'] + $jumlah
                : max(0, $barang['stok'] - $jumlah);

            mysqli_begin_transaction($koneksi);
            try {
                $u = mysqli_prepare($koneksi, 'UPDATE barang SET stok = ? WHERE id = ?');
                mysqli_stmt_bind_param($u, 'ii', $stokBaru, $barangId);
                mysqli_stmt_execute($u);

                $m = mysqli_prepare($koneksi, 'INSERT INTO mutasi (barang_id, nama_barang, jenis, jumlah, keterangan) VALUES (?, ?, ?, ?, ?)');
                mysqli_stmt_bind_param($m, 'issis', $barangId, $barang['nama_barang'], $jenis, $jumlah, $keterangan);
                mysqli_stmt_execute($m);

                mysqli_commit($koneksi);
                header('Location: mutasi.php');
                exit;
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                $pesanError = 'Gagal simpan mutasi: ' . $e->getMessage();
            }
        } else {
            $pesanError = 'Barang tidak ditemukan.';
        }
    }
}

// ================== RESTOCK CEPAT (+10) ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['restock_cepat_id'])) {
    $barangId = (int) $_POST['restock_cepat_id'];
    $stmt = mysqli_prepare($koneksi, 'SELECT * FROM barang WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $barangId);
    mysqli_stmt_execute($stmt);
    $barang = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($barang) {
        $stokBaru = $barang['stok'] + 10;
        $ket = 'Restock Cepat dari Daftar Belanja';
        mysqli_begin_transaction($koneksi);
        try {
            $u = mysqli_prepare($koneksi, 'UPDATE barang SET stok = ? WHERE id = ?');
            mysqli_stmt_bind_param($u, 'ii', $stokBaru, $barangId);
            mysqli_stmt_execute($u);

            $m = mysqli_prepare($koneksi, 'INSERT INTO mutasi (barang_id, nama_barang, jenis, jumlah, keterangan) VALUES (?, ?, "MASUK", 10, ?)');
            mysqli_stmt_bind_param($m, 'iss', $barangId, $barang['nama_barang'], $ket);
            mysqli_stmt_execute($m);

            mysqli_commit($koneksi);
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
        }
    }
    header('Location: mutasi.php');
    exit;
}

// ================== AMBIL DATA ==================
$daftarBelanja = [];
$r = mysqli_query($koneksi, 'SELECT * FROM barang WHERE stok <= stok_min ORDER BY nama_barang ASC');
while ($row = mysqli_fetch_assoc($r)) { $daftarBelanja[] = $row; }

$semuaBarang = [];
$r = mysqli_query($koneksi, 'SELECT * FROM barang ORDER BY nama_barang ASC');
while ($row = mysqli_fetch_assoc($r)) { $semuaBarang[] = $row; }

$riwayatMutasi = [];
$r = mysqli_query($koneksi, 'SELECT * FROM mutasi ORDER BY tanggal DESC');
while ($row = mysqli_fetch_assoc($r)) { $riwayatMutasi[] = $row; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mutasi Stok & Daftar Belanja</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2><i class="fa-solid fa-arrow-right-arrow-left text-primary me-2"></i>Mutasi Stok & Daftar Belanja</h2>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalMutasi">
        <i class="fa-solid fa-plus me-1"></i> Catat Stok Masuk / Keluar
      </button>
    </div>

    <?php if ($pesanError): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($pesanError) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4 border-warning">
      <div class="card-header bg-warning text-dark fw-bold d-flex justify-content-between align-items-center">
        <span><i class="fa-solid fa-cart-shopping me-2"></i>Daftar Belanja Otomatis</span>
        <span class="badge bg-dark"><?= count($daftarBelanja) ?> Barang</span>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Nama Barang</th><th>Kategori</th><th>Stok</th>
                <th>Stok Min</th><th>Lokasi</th><th>Status</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (count($daftarBelanja) === 0): ?>
                <tr><td colspan="7" class="text-center text-muted py-3">Semua stok aman.</td></tr>
              <?php else: ?>
                <?php foreach ($daftarBelanja as $item): ?>
                  <tr>
                    <td class="fw-bold"><?= htmlspecialchars($item['nama_barang']) ?></td>
                    <td><?= htmlspecialchars($item['kategori'] ?: '-') ?></td>
                    <td><span class="badge bg-danger"><?= (int) $item['stok'] ?></span></td>
                    <td><?= (int) $item['stok_min'] ?></td>
                    <td>Rumah / Utama</td>
                    <td><span class="badge bg-warning text-dark">Perlu Dibeli</span></td>
                    <td class="text-center">
                      <form method="POST" action="mutasi.php" class="d-inline">
                        <input type="hidden" name="restock_cepat_id" value="<?= $item['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-success">
                          <i class="fa-solid fa-cart-plus"></i> Restock
                        </button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-header bg-dark text-white fw-bold">
        <i class="fa-solid fa-history me-2"></i>Riwayat Perubahan Stok
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-light">
              <tr><th>Tanggal</th><th>Nama Barang</th><th>Jenis</th><th>Jumlah</th><th>Keterangan</th></tr>
            </thead>
            <tbody>
              <?php if (count($riwayatMutasi) === 0): ?>
                <tr><td colspan="5" class="text-center text-muted py-3">Belum ada riwayat mutasi.</td></tr>
              <?php else: ?>
                <?php foreach ($riwayatMutasi as $mutasi): ?>
                  <tr>
                    <td><?= date('d-m-Y H:i', strtotime($mutasi['tanggal'])) ?></td>
                    <td class="fw-bold"><?= htmlspecialchars($mutasi['nama_barang']) ?></td>
                    <td>
                      <?php if ($mutasi['jenis'] === 'MASUK'): ?>
                        <span class="badge bg-success">MASUK (+)</span>
                      <?php else: ?>
                        <span class="badge bg-danger">KELUAR (-)</span>
                      <?php endif; ?>
                    </td>
                    <td><?= (int) $mutasi['jumlah'] ?></td>
                    <td><?= htmlspecialchars($mutasi['keterangan']) ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalMutasi" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST" action="mutasi.php">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title">Catat Perubahan Stok</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Pilih Barang</label>
              <select name="mutasiBarangId" class="form-select" required>
                <option value="" selected disabled>-- Pilih Barang --</option>
                <?php foreach ($semuaBarang as $barang): ?>
                  <option value="<?= $barang['id'] ?>">
                    <?= htmlspecialchars($barang['nama_barang']) ?> (Stok: <?= (int) $barang['stok'] ?>)
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Jenis</label>
              <select name="mutasiJenis" class="form-select" required>
                <option value="MASUK">Stok Masuk (+)</option>
                <option value="KELUAR">Stok Keluar (-)</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Jumlah</label>
              <input type="number" name="mutasiJumlah" class="form-control" min="1" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Keterangan</label>
              <input type="text" name="mutasiKeterangan" class="form-control">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" name="simpan_mutasi" class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <?php include 'footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>