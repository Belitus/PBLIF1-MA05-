<?php
session_start();
require_once 'koneksi.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$errorLogin = '';
$errorRegister = '';
$successRegister = '';
$tabAktif = 'login';

// ================== LOGIN ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'login') {
    $tabAktif  = 'login';
    $username  = trim($_POST['loginUsername'] ?? '');
    $password  = trim($_POST['loginPassword'] ?? '');

    if ($username === '' || $password === '') {
        $errorLogin = 'Username dan password wajib diisi.';
    } else {
        $stmt = mysqli_prepare($koneksi, 'SELECT * FROM users WHERE username = ?');
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['nama']     = $user['nama'];
            $_SESSION['username'] = $user['username'];
            header('Location: dashboard.php');
            exit;
        } else {
            $errorLogin = 'Username atau password salah!';
        }
    }
}

// ================== REGISTRASI ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'register') {
    $tabAktif = 'register';
    $nama     = trim($_POST['regNama'] ?? '');
    $username = trim($_POST['regUsername'] ?? '');
    $password = trim($_POST['regPassword'] ?? '');

    if ($nama === '' || $username === '' || $password === '') {
        $errorRegister = 'Semua kolom wajib diisi.';
    } else {
        $stmt = mysqli_prepare($koneksi, 'SELECT id FROM users WHERE username = ?');
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $cek = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($cek) {
            $errorRegister = 'Username sudah digunakan!';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($koneksi, 'INSERT INTO users (nama, username, password) VALUES (?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'sss', $nama, $username, $hash);
            mysqli_stmt_execute($stmt);

            $successRegister = 'Registrasi berhasil! Silakan login.';
            $tabAktif = 'login';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">

  <div class="card shadow-lg p-4 auth-card" style="max-width: 400px; width: 100%;">
    <div class="text-center mb-4">
      <h4 class="fw-bold text-dark mb-1">Selamat Datang</h4>
      <p class="text-muted small">Kelola Stok & Belanja Rumah Mudah</p>
    </div>

    <ul class="nav nav-pills nav-justified mb-4" role="tablist">
      <li class="nav-item">
        <button class="nav-link fw-bold <?= $tabAktif === 'login' ? 'active' : '' ?>" data-bs-toggle="tab" data-bs-target="#login-panel" type="button">Login</button>
      </li>
      <li class="nav-item">
        <button class="nav-link fw-bold <?= $tabAktif === 'register' ? 'active' : '' ?>" data-bs-toggle="tab" data-bs-target="#register-panel" type="button">Registrasi</button>
      </li>
    </ul>

    <div class="tab-content">
      <div class="tab-pane fade <?= $tabAktif === 'login' ? 'show active' : '' ?>" id="login-panel">
        <?php if ($errorLogin): ?><div class="alert alert-danger py-2 small"><?= htmlspecialchars($errorLogin) ?></div><?php endif; ?>
        <?php if ($successRegister): ?><div class="alert alert-success py-2 small"><?= htmlspecialchars($successRegister) ?></div><?php endif; ?>
        <form method="POST" action="login.php">
          <input type="hidden" name="aksi" value="login">
          <div class="mb-3">
            <label class="form-label small fw-bold text-muted">Username</label>
            <input type="text" name="loginUsername" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-bold text-muted">Password</label>
            <input type="password" name="loginPassword" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary w-100 fw-bold mt-3">Masuk</button>
        </form>
      </div>

      <div class="tab-pane fade <?= $tabAktif === 'register' ? 'show active' : '' ?>" id="register-panel">
        <?php if ($errorRegister): ?><div class="alert alert-danger py-2 small"><?= htmlspecialchars($errorRegister) ?></div><?php endif; ?>
        <form method="POST" action="login.php">
          <input type="hidden" name="aksi" value="register">
          <div class="mb-3">
            <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
            <input type="text" name="regNama" class="form-control" required value="<?= htmlspecialchars($_POST['regNama'] ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-bold text-muted">Username</label>
            <input type="text" name="regUsername" class="form-control" required value="<?= htmlspecialchars($_POST['regUsername'] ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-bold text-muted">Password</label>
            <input type="password" name="regPassword" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-success w-100 fw-bold mt-3">Daftar Akun</button>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>