<?php
session_start();
require_once 'config.php';
$db = new Database();
$error = '';

if (isset($_POST['daftar'])) {
    $nama  = $db->escape($_POST['tnama']);
    $email = $db->escape($_POST['temail']);
    $pass  = $db->escape($_POST['tpass']);
    $hp    = $db->escape($_POST['thp']);

    if ($db->getWhere("users", ['email' => $email])) {
        $error = 'Email sudah terdaftar.';
    } else {
        $db->query("INSERT INTO users (nama, email, password, no_hp, role)
                    VALUES ('$nama', '$email', '$pass', '$hp', 'pelanggan')");
        echo "<script>alert('Berhasil daftar. Silakan login.'); location.href='index.php';</script>";
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SIRENKA | Daftar Member</title>
  <link rel="stylesheet" href="assets/css/adminlte.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body class="login-page bg-body-secondary">
  <main class="login-box">
    <h1 class="login-logo"><a href="index.php">SIRENKA</a></h1>
    <div class="card">
      <div class="card-body login-card-body">
        <p class="login-box-msg">Daftar member baru</p>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <form method="post" action="">
          <div class="input-group mb-3">
            <input name="tnama" class="form-control" placeholder="Nama lengkap" required>
            <div class="input-group-text"><i class="bi bi-person"></i></div>
          </div>
          <div class="input-group mb-3">
            <input name="temail" type="email" class="form-control" placeholder="Email" required>
            <div class="input-group-text"><i class="bi bi-envelope"></i></div>
          </div>
          <div class="input-group mb-3">
            <input name="thp" class="form-control" placeholder="No. HP" required>
            <div class="input-group-text"><i class="bi bi-phone"></i></div>
          </div>
          <div class="input-group mb-3">
            <input name="tpass" type="password" class="form-control" placeholder="Password" required>
            <div class="input-group-text"><i class="bi bi-lock-fill"></i></div>
          </div>
          <button type="submit" name="daftar" class="btn btn-primary w-100">Daftar</button>
        </form>
        <p class="mt-3 mb-0 text-center">
          Sudah punya akun? <a href="index.php">Login</a>
        </p>
      </div>
    </div>
  </main>
</body>
</html>