<?php
session_start();
if (isset($_SESSION['login']) && isset($_SESSION['role'])) {
    header("Location: " . $_SESSION['role'] . "/index.php");
    exit;
}
require_once 'config.php';
$db = new Database();
$publik = $db->tampil_data("SELECT * FROM unit WHERE status='Tersedia' LIMIT 3");

?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SIRENKA | Sewa Kamera & Lensa</title>
  <link rel="stylesheet" href="assets/css/adminlte.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body class="bg-body-tertiary"
  style="background:linear-gradient(rgba(241, 241, 241, 0.75),rgba(130, 130, 130, 0.85)),
            url('assets/img/backgound_1.jpg') center/cover no-repeat;">

<nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">
      <i class="bi bi-camera text-primary"></i> SIRENKA
    </a>
    <div class="ms-auto d-flex gap-2">
      <a href="login.php" class="btn btn-outline-primary btn-sm">Login</a>
      <a href="register.php" class="btn btn-primary btn-sm">Daftar</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="p-5 rounded-4 text-white shadow"
            style="background:linear-gradient(rgb(15, 23, 42),rgb(6, 78, 59)),
             center/cover no-repeat;">
    <span class="badge text-bg-success rounded-pill mb-3">Sistem Rental Kamera</span>
    <h1 class="fw-bold display-6">Sewa Kamera & Lensa Tanpa Ribet</h1>
    <p class="fs-5 text-white-50">
      Cek ketersediaan unit secara real-time, hitung biaya otomatis,
      dan pantau status sewa dalam satu tempat.
    </p>
    <a href="login.php" class="btn btn-success btn-lg mt-3">
      <i class="bi bi-box-arrow-in-right"></i> Mulai Sewa
    </a>
    <a href="register.php" class="btn btn-outline-light btn-lg mt-3">Daftar Member</a>
  </div>

  <div class="row g-4 mt-4">
    <div class="col-md-4">
      <div class="card h-100 shadow-sm"><div class="card-body">
        <i class="bi bi-camera fs-2 text-primary"></i>
        <h5 class="mt-3">Katalog Unit</h5>
        <p class="text-muted small">Lihat kamera & lensa yang tersedia sesuai tanggal sewa Anda.</p>
      </div></div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm"><div class="card-body">
        <i class="bi bi-calculator fs-2 text-success"></i>
        <h5 class="mt-3">Hitung Otomatis</h5>
        <p class="text-muted small">Total biaya dihitung otomatis dari lama sewa × harga per hari.</p>
      </div></div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm"><div class="card-body">
        <i class="bi bi-calendar-x fs-2 text-warning"></i>
        <h5 class="mt-3">Anti Bentrok</h5>
        <p class="text-muted small">Jadwal sewa dan maintenance dicek otomatis agar tidak tabrakan.</p>
      </div></div>
    </div>
  </div>
</div>

<section class="container py-4">
  <h2 class="mb-3">Unit yang Tersedia</h2>
  <div class="row g-3">
    <?php foreach ($publik as $p): ?>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="assets/img/unit/<?= $p['foto'] ?>"
             class="card-img-top" style="height:160px;object-fit:cover;"
             alt="<?= $p['nama_unit'] ?>">
        <div class="card-body">
          <h5 class="card-title"><?= $p['nama_unit'] ?></h5>
          <p class="text-primary mb-0">
            Rp <?= number_format($p['harga_per_hari']) ?>/hari
          </p>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <a href="login.php" class="btn btn-primary mt-3">
    Login untuk menyewa
  </a>
</section>

<footer class="bg-white border-top py-4 text-center text-secondary small">
  SIRENKA &copy; 2026 — Tugas Akhir Pemrograman Web
</footer>
</body>
</html>