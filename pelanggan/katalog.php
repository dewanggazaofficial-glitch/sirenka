<?php
$mulai   = $_GET['mulai'] ?? date('Y-m-d');
$selesai = $_GET['selesai'] ?? date('Y-m-d', strtotime('+1 day'));
$units   = $db->tampil_data("SELECT * FROM unit WHERE status='Tersedia' ORDER BY id_unit ASC");
?>

<div class="p-4 p-md-5 mb-4 rounded-4 text-white shadow"
     style="background: linear-gradient(135deg,#0f172a,#1e293b,#064e3b);">
  <span class="badge rounded-pill text-bg-success mb-3">
    ● Real-Time Inventory Locking
  </span>
  <h2 class="fw-bold">Cek Ketersediaan Unit SIRENKA</h2>
  <p class="text-white-50 mb-4">
    Pilih tanggal sewa, lalu lihat unit yang benar-benar tersedia.
  </p>

  <form method="get" action="" class="row g-3 align-items-end p-3 rounded-3"
        style="background: rgba(255,255,255,.10);">
    <input type="hidden" name="p" value="katalog">

    <div class="col-md-4">
      <label class="small text-white-50">Tanggal Mulai Sewa</label>
      <input type="date" name="mulai" class="form-control"
             min="<?= date('Y-m-d') ?>" value="<?= $mulai ?>" required>
    </div>
    <div class="col-md-4">
      <label class="small text-white-50">Tanggal Selesai</label>
      <input type="date" name="selesai" class="form-control"
             min="<?= $mulai ?>" value="<?= $selesai ?>" required>
    </div>
    <div class="col-md-4">
      <button class="btn btn-success w-100">
        <i class="bi bi-search"></i> Cek Ketersediaan
      </button>
    </div>
  </form>

  <p class="text-white-50 small mt-3 mb-0">
    Ketersediaan dicek untuk <?= $mulai ?> s/d <?= $selesai ?>.
  </p>
</div>

<div class="card mb-4">
  <div class="card-body py-2 d-flex flex-wrap gap-4 small">
    <strong>Keterangan :</strong>
    <span><span class="badge text-bg-success">●</span> Tersedia</span>
    <span><span class="badge text-bg-danger">●</span> Sedang Dibooking</span>
  </div>
</div>

<div class="row g-3">
  <?php foreach ($units as $u):
    $bentrok = $db->cek_bentrok($u['id_unit'], $mulai, $selesai);
  ?>
  <div class="col-md-4">
    <div class="card h-100 shadow-sm">
      <div class="card-body">
        <?php if ($bentrok): ?>
          <span class="badge text-bg-danger mb-2">Tidak Tersedia</span>
        <?php else: ?>
          <span class="badge text-bg-success mb-2">Tersedia</span>
        <?php endif; ?>
        <span class="badge text-bg-light float-end"><?= $u['kode_unit'] ?></span>
        <h5 class="card-title"><?= $u['nama_unit'] ?></h5>
        <p class="text-muted small mb-1"><?= $u['kategori'] ?></p>
        <p class="small"><?= $u['spesifikasi'] ?></p>
        <h6 class="text-primary">
          Rp <?= number_format($u['harga_per_hari']) ?><small> / hari</small>
        </h6>
      </div>
      <div class="card-footer bg-transparent border-0">
        <?php if ($bentrok): ?>
          <button class="btn btn-secondary w-100" disabled>Tanggal ini penuh</button>
        <?php else: ?>
          <a href="index.php?p=form-booking&id=<?= $u['id_unit'] ?>&mulai=<?= $mulai ?>&selesai=<?= $selesai ?>"
             class="btn btn-success w-100">
            <i class="bi bi-calendar-plus"></i> Pilih & Booking
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>