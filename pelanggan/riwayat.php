<?php
$data = $db->tampil_data("SELECT t.*, un.nama_unit
  FROM transaksi t
  JOIN unit un ON t.id_unit = un.id_unit
  WHERE t.id_user = {$_SESSION['id_user']}
  ORDER BY t.created_at DESC");

$warna = [
  'Menunggu Konfirmasi' => 'warning',
  'Disetujui'           => 'primary',
  'Sedang Disewa'       => 'info',
  'Selesai'             => 'success',
  'Dibatalkan'          => 'danger'
];
?>

<div class="card shadow-sm">
  <div class="card-header"><h3 class="card-title">Riwayat Sewa Saya</h3></div>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover">
      <thead>
        <tr><th>Kode Booking</th><th>Unit</th><th>Tanggal</th><th>Hari</th><th>Total</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php if (empty($data)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">
            Belum ada transaksi. <a href="index.php?p=katalog">Mulai sewa unit</a>.
          </td></tr>
        <?php endif; ?>

        <?php foreach ($data as $r): ?>
        <tr>
          <td><?= $r['kode_booking'] ?></td>
          <td><?= $r['nama_unit'] ?></td>
          <td><?= $r['tgl_mulai'] ?> s/d <?= $r['tgl_selesai'] ?></td>
          <td><?= $r['total_hari'] ?></td>
          <td>Rp <?= number_format($r['total_biaya']) ?></td>
          <td>
            <span class="badge text-bg-<?= $warna[$r['status_sewa']] ?? 'secondary' ?>">
              <?= $r['status_sewa'] ?>
            </span>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>