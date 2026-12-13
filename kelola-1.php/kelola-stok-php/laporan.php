<?php
require_once 'koneksi.php';
require_once 'auth.php';

$halamanAktif = 'laporan.php';

$rekapKategori = [];
$r = mysqli_query($koneksi,
    'SELECT kategori, COUNT(*) AS jumlah_jenis, SUM(stok) AS total_stok
     FROM barang GROUP BY kategori ORDER BY kategori ASC');
while ($row = mysqli_fetch_assoc($r)) { $rekapKategori[] = $row; }

$mutasiTerbaru = [];
$r = mysqli_query($koneksi, 'SELECT * FROM mutasi ORDER BY tanggal DESC LIMIT 5');
while ($row = mysqli_fetch_assoc($r)) { $mutasiTerbaru[] = $row; }

$semuaBarang = [];
$r = mysqli_query($koneksi, 'SELECT * FROM barang ORDER BY nama_barang ASC');
while ($row = mysqli_fetch_assoc($r)) { $semuaBarang[] = $row; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2><i class="fa-solid fa-file-lines text-primary me-2"></i>Laporan Rekapitulasi</h2>
        <p class="text-muted mb-0">Ringkasan stok barang dan daftar kebutuhan</p>
      </div>
      <span class="text-muted small d-print-none">Tekan Ctrl+P untuk mencetak</span>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-md-6">
        <div class="card shadow-sm h-100">
          <div class="card-header bg-primary text-white fw-bold">Rekap Stok per Kategori</div>
          <div class="card-body p-0">
            <ul class="list-group list-group-flush">
              <?php if (count($rekapKategori) === 0): ?>
                <li class="list-group-item text-muted text-center py-3">Belum ada data.</li>
              <?php else: ?>
                <?php foreach ($rekapKategori as $kat): ?>
                  <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                      <strong><?= htmlspecialchars($kat['kategori'] ?: 'Tanpa Kategori') ?></strong>
                      <span class="text-muted small d-block"><?= (int) $kat['jumlah_jenis'] ?> jenis</span>
                    </div>
                    <span class="badge bg-primary rounded-pill">Stok: <?= (int) $kat['total_stok'] ?></span>
                  </li>
                <?php endforeach; ?>
              <?php endif; ?>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card shadow-sm h-100">
          <div class="card-header bg-dark text-white fw-bold">5 Mutasi Terakhir</div>
          <div class="card-body p-0">
            <ul class="list-group list-group-flush">
              <?php if (count($mutasiTerbaru) === 0): ?>
                <li class="list-group-item text-muted text-center py-3">Belum ada mutasi.</li>
              <?php else: ?>
                <?php foreach ($mutasiTerbaru as $m): ?>
                  <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                      <strong><?= htmlspecialchars($m['nama_barang']) ?></strong> (<?= (int) $m['jumlah'] ?>)
                      <span class="text-muted small d-block"><?= date('d-m-Y H:i', strtotime($m['tanggal'])) ?> - <?= htmlspecialchars($m['keterangan']) ?></span>
                    </div>
                    <?php if ($m['jenis'] === 'MASUK'): ?>
                      <span class="badge bg-success">MASUK</span>
                    <?php else: ?>
                      <span class="badge bg-danger">KELUAR</span>
                    <?php endif; ?>
                  </li>
                <?php endforeach; ?>
              <?php endif; ?>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-header bg-light fw-bold">Daftar Seluruh Inventory</div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-bordered align-middle mb-0">
            <thead class="table-secondary">
              <tr>
                <th>No</th><th>Nama Barang</th><th>Kategori</th>
                <th>Lokasi</th><th>Stok</th><th>Stok Min</th><th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (count($semuaBarang) === 0): ?>
                <tr><td colspan="7" class="text-center text-muted py-3">Belum ada data.</td></tr>
              <?php else: ?>
                <?php foreach ($semuaBarang as $no => $item): ?>
                  <tr>
                    <td><?= $no + 1 ?></td>
                    <td class="fw-bold"><?= htmlspecialchars($item['nama_barang']) ?></td>
                    <td><?= htmlspecialchars($item['kategori'] ?: '-') ?></td>
                    <td>Utama / Gudang</td>
                    <td><?= (int) $item['stok'] ?></td>
                    <td><?= (int) $item['stok_min'] ?></td>
                    <td>
                      <?php if ($item['stok'] <= $item['stok_min']): ?>
                        <span class="badge bg-danger">Kritis</span>
                      <?php else: ?>
                        <span class="badge bg-success">Aman</span>
                      <?php endif; ?>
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

  <?php include 'footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>