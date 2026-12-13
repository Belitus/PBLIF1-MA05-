<?php
$halamanAktif = $halamanAktif ?? '';
$namaUser = $_SESSION['nama'] ?? 'User';

function navActive($file, $halamanAktif) {
    return $file === $halamanAktif ? 'active' : '';
}

$menuSidebar = [
    ['file' => 'dashboard.php', 'icon' => 'fa-chart-line',              'label' => 'Dashboard'],
    ['file' => 'data.php',      'icon' => 'fa-box',                     'label' => 'Data Barang'],
    ['file' => 'mutasi.php',    'icon' => 'fa-arrow-right-arrow-left',  'label' => 'Mutasi & Belanja'],
    ['file' => 'laporan.php',   'icon' => 'fa-file-lines',              'label' => 'Laporan'],
];
?>
<div class="d-flex" id="layoutWrapper">

  <nav class="sidebar bg-primary text-white d-none d-md-flex flex-column flex-shrink-0 p-3 d-print-none">
    <a href="dashboard.php" class="d-flex align-items-center mb-3 text-white text-decoration-none">
      <i class="fa-solid fa-boxes-packing fa-lg me-2"></i>
      <span class="fw-bold">Kelola Stok &amp; Belanja</span>
    </a>
    <hr class="text-white-50 mt-0">
    <ul class="nav nav-pills flex-column mb-auto">
      <?php foreach ($menuSidebar as $m): ?>
        <li class="nav-item mb-1">
          <a href="<?= $m['file'] ?>" class="nav-link text-white <?= navActive($m['file'], $halamanAktif) ?>">
            <i class="fa-solid <?= $m['icon'] ?> me-2"></i><?= htmlspecialchars($m['label']) ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
    <hr class="text-white-50">
    <div class="small mb-2 text-truncate"><i class="fa-solid fa-user me-1"></i> <strong><?= htmlspecialchars($namaUser) ?></strong></div>
    <a href="logout.php" class="btn btn-outline-light btn-sm w-100"><i class="fa-solid fa-right-from-bracket me-1"></i> Logout</a>
  </nav>

  <nav class="navbar navbar-dark bg-primary d-md-none w-100 px-2 d-print-none">
    <div class="container-fluid px-1">
      <button class="btn btn-outline-light btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas">
        <i class="fa-solid fa-bars"></i>
      </button>
      <span class="navbar-brand mb-0 small fw-bold text-white">
        <i class="fa-solid fa-boxes-packing me-1"></i>Kelola Stok &amp; Belanja
      </span>
      <span style="width: 2.2rem;"></span>
    </div>
  </nav>

  <div class="offcanvas offcanvas-start text-bg-primary d-md-none" tabindex="-1" id="sidebarOffcanvas">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title"><i class="fa-solid fa-boxes-packing me-2"></i>Menu</h5>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
      <ul class="nav nav-pills flex-column mb-auto">
        <?php foreach ($menuSidebar as $m): ?>
          <li class="nav-item mb-1">
            <a href="<?= $m['file'] ?>" class="nav-link text-white <?= navActive($m['file'], $halamanAktif) ?>">
              <i class="fa-solid <?= $m['icon'] ?> me-2"></i><?= htmlspecialchars($m['label']) ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
      <hr class="text-white-50">
      <div class="small mb-2"><i class="fa-solid fa-user me-1"></i> <strong><?= htmlspecialchars($namaUser) ?></strong></div>
      <a href="logout.php" class="btn btn-outline-light btn-sm w-100"><i class="fa-solid fa-right-from-bracket me-1"></i> Logout</a>
    </div>
  </div>

  <main class="flex-grow-1 main-content">