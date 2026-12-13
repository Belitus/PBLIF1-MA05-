<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/koneksi.php';

$halamanAktif = 'dashboard.php';

// Statistik
$r = mysqli_query($koneksi, 'SELECT COUNT(*) AS total FROM barang');
$totalBarang = (int) mysqli_fetch_assoc($r)['total'];

$r = mysqli_query($koneksi, 'SELECT COUNT(DISTINCT kategori) AS total FROM barang');
$totalKategori = (int) mysqli_fetch_assoc($r)['total'];

$r = mysqli_query($koneksi, 'SELECT COUNT(*) AS total FROM mutasi');
$totalMutasi = (int) mysqli_fetch_assoc($r)['total'];

$r = mysqli_query($koneksi, 'SELECT * FROM barang WHERE stok <= stok_min ORDER BY nama_barang ASC');
$barangKritis = [];
while ($row = mysqli_fetch_assoc($r)) { $barangKritis[] = $row; }
$totalKritis = count($barangKritis);

$namaHari  = ['Minggu','Senin','Selasa','Rabu','Kamis',"Jum'at",'Sabtu'][date('w')];
$namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'][(int) date('n')];
$tanggalFormat = $namaHari . ', ' . date('j') . ' ' . $namaBulan . ' ' . date('Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Kelola Stok</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2><i class="fa-solid fa-chart-line text-primary me-2"></i>Dashboard Ringkasan</h2>
      <span class="badge bg-info text-dark p-2"><?= htmlspecialchars($tanggalFormat) ?></span>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-md-3">
        <div class="card bg-primary text-white shadow-sm">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <h6 class="text-uppercase mb-0">Total Jenis Barang</h6>
              <h2 class="display-6 fw-bold mb-0"><?= $totalBarang ?></h2>
            </div>
            <i class="fa-solid fa-box fa-2x opacity-50"></i>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card bg-danger text-white shadow-sm">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <h6 class="text-uppercase mb-0">Perlu Dibeli / Kritis</h6>
              <h2 class="display-6 fw-bold mb-0"><?= $totalKritis ?></h2>
            </div>
            <i class="fa-solid fa-triangle-exclamation fa-2x opacity-50"></i>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card bg-success text-white shadow-sm">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <h6 class="text-uppercase mb-0">Total Kategori</h6>
              <h2 class="display-6 fw-bold mb-0"><?= $totalKategori ?></h2>
            </div>
            <i class="fa-solid fa-tags fa-2x opacity-50"></i>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card bg-info text-white shadow-sm">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <h6 class="text-uppercase mb-0">Total Mutasi Stok</h6>
              <h2 class="display-6 fw-bold mb-0"><?= $totalMutasi ?></h2>
            </div>
            <i class="fa-solid fa-list-check fa-2x opacity-50"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="card shadow-sm mb-4">
      <div class="card-header bg-warning text-dark fw-bold">
        <i class="fa-solid fa-bell me-1"></i> Perhatian: Barang Hampir / Sudah Habis
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Nama Barang</th><th>Kategori</th><th>Stok</th>
                <th>Stok Min</th><th>Lokasi</th><th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($totalKritis === 0): ?>
                <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada barang kritis.</td></tr>
              <?php else: ?>
                <?php foreach ($barangKritis as $item): ?>
                  <tr>
                    <td class="fw-bold"><?= htmlspecialchars($item['nama_barang']) ?></td>
                    <td><?= htmlspecialchars($item['kategori'] ?: '-') ?></td>
                    <td><span class="badge bg-danger"><?= (int) $item['stok'] ?></span></td>
                    <td><?= (int) $item['stok_min'] ?></td>
                    <td>Utama</td>
                    <td><a href="mutasi.php" class="btn btn-sm btn-success"><i class="fa-solid fa-cart-plus"></i> Restock</a></td>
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