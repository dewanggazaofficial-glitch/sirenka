<?php
$id = isset($_GET['id']) ? $_GET['id'] : 0;
if (isset($_POST['status_baru'])) {
    $baru = $_POST['status_baru'];
    $boleh = ['Disetujui', 'Sedang Disewa', 'Selesai', 'Dibatalkan'];
    if (in_array($baru, $boleh)) {
        $db->query("UPDATE transaksi SET status_sewa='$baru' WHERE id_transaksi=$id");
        header("Location: index.php?p=detail-transaksi&id=$id");
        exit;
    }
}
$t = $db->detail_data("SELECT t.*, u.nama AS pelanggan, u.no_hp, un.nama_unit
  FROM transaksi t
  JOIN users u ON t.id_user = u.id_user
  JOIN unit un ON t.id_unit = un.id_unit
  WHERE t.id_transaksi = $id");

$urutan = ['Menunggu Konfirmasi', 'Disetujui', 'Sedang Disewa', 'Selesai'];
$pos = array_search($t['status_sewa'] ?? '', $urutan);
if ($pos === false) $pos = 0;
?>

<div class="card mb-3">
  <div class="card-header"><h3 class="card-title">Detail <?= $t['kode_booking'] ?></h3></div>
  <div class="card-body">
    <div class="row">
      <div class="col-md-6">
        <p><strong>Pelanggan:</strong> <?= $t['pelanggan'] ?> (<?= $t['no_hp'] ?>)</p>
        <p><strong>Unit:</strong> <?= $t['nama_unit'] ?></p>
        <p><strong>Tanggal:</strong> <?= $t['tgl_mulai'] ?> s/d <?= $t['tgl_selesai'] ?></p>
      </div>
      <div class="col-md-6">
        <p><strong>Total:</strong> <?= $t['total_hari'] ?> hari &mdash; Rp <?= number_format($t['total_biaya']) ?></p>
        <p><strong>Status:</strong> <span class="badge text-bg-primary"><?= $t['status_sewa'] ?></span></p>
        <p><strong>Catatan:</strong> <?= $t['catatan'] ?></p>
      </div>
    </div>
    <div class="mt-3 border-top pt-3">
  <form method="post" action="" class="d-flex gap-2 flex-wrap">
    <?php if ($t['status_sewa'] == 'Menunggu Konfirmasi'): ?>
      <button name="status_baru" value="Disetujui" class="btn btn-sm btn-success">
        <i class="bi bi-check-lg"></i> Setujui
      </button>
      <button name="status_baru" value="Dibatalkan" class="btn btn-sm btn-outline-danger"
              onclick="return confirm('Yakin batalkan booking ini?')">
        <i class="bi bi-x-lg"></i> Batalkan
      </button>

    <?php elseif ($t['status_sewa'] == 'Disetujui'): ?>
      <button name="status_baru" value="Sedang Disewa" class="btn btn-sm btn-primary">
        <i class="bi bi-camera-video"></i> Mulai Sewa
      </button>
      <button name="status_baru" value="Dibatalkan" class="btn btn-sm btn-outline-danger"
              onclick="return confirm('Yakin batalkan booking ini?')">
        Batalkan
      </button>

    <?php elseif ($t['status_sewa'] == 'Sedang Disewa'): ?>
      <button name="status_baru" value="Selesai" class="btn btn-sm btn-success">
        <i class="bi bi-check-circle"></i> Selesaikan Sewa
      </button>
    <?php endif; ?>
  </form>
</div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3 class="card-title">Timeline Sewa</h3></div>
  <div class="card-body">
    <div class="timeline">
      <?php foreach ($urutan as $i => $s): ?>
        <?php if ($i <= $pos): ?>
        <div>
          <i class="timeline-icon bi bi-check-circle text-bg-success"></i>
          <div class="timeline-item">
            <h3 class="timeline-header"><?= $s ?></h3>
            <div class="timeline-body">
              <?= $i == 0 ? 'Booking dibuat: ' . $t['created_at'] : 'Status berubah menjadi ' . $s ?>
            </div>
          </div>
        </div>
        <?php else: ?>
        <div>
          <i class="timeline-icon bi bi-circle text-bg-secondary"></i>
          <div class="timeline-item">
            <h3 class="timeline-header no-border text-secondary"><?= $s ?></h3>
          </div>
        </div>
        <?php endif; ?>
      <?php endforeach; ?>
      <div><i class="timeline-icon bi bi-clock text-bg-primary"></i></div>
    </div>
  </div>
</div>