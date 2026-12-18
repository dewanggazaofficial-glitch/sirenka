<?php
$transaksi = $db->tampil_data("SELECT t.*, u.nama AS pelanggan, un.nama_unit
  FROM transaksi t
  JOIN users u ON t.id_user = u.id_user
  JOIN unit un ON t.id_unit = un.id_unit
  ORDER BY t.created_at DESC");
?>

<div class="card">
  <div class="card-header"><h3 class="card-title">Data Transaksi</h3></div>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>Kode Booking</th><th>Pelanggan</th><th>Unit</th>
          <th>Mulai</th><th>Selesai</th><th>Hari</th><th>Total</th>
          <th>Status</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($transaksi as $t): ?>
        <tr>
          <td><?= $t['kode_booking'] ?></td>
          <td><?= $t['pelanggan'] ?></td>
          <td><?= $t['nama_unit'] ?></td>
          <td><?= $t['tgl_mulai'] ?></td>
          <td><?= $t['tgl_selesai'] ?></td>
          <td><?= $t['total_hari'] ?></td>
          <td>Rp <?= number_format($t['total_biaya']) ?></td>
          <td><?= $t['status_sewa'] ?></td>
          <td>
            <a href="index.php?p=detail-transaksi&id=<?= $t['id_transaksi'] ?>"
               class="btn btn-sm btn-info">Detail</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>