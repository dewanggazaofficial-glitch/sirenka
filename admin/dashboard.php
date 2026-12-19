<?php
$unit = $db->detail_data("SELECT COUNT(*) AS jml FROM unit")['jml'];
$menunggu = $db->detail_data("SELECT COUNT(*) AS jml FROM transaksi WHERE status_sewa='Menunggu Konfirmasi'")['jml'];
$disewa = $db->detail_data("SELECT COUNT(*) AS jml FROM transaksi WHERE status_sewa='Sedang Disewa'")['jml'];
$selesai = $db->detail_data("SELECT COUNT(*) AS jml FROM transaksi WHERE status_sewa='Selesai'")['jml'];
$riwayat = $db->tampil_data("SELECT t.kode_booking, u.nama, un.nama_unit, t.total_biaya, t.status_sewa
  FROM transaksi t
  JOIN users u ON t.id_user = u.id_user
  JOIN unit un ON t.id_unit = un.id_unit
  ORDER BY t.id_transaksi DESC LIMIT 5");
?>

<div class="row">
  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-primary">
      <div class="inner"><h3><?= $unit ?></h3><p>Total Unit</p></div>
      <i class="small-box-icon bi bi-camera"></i>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-warning">
      <div class="inner"><h3><?= $menunggu ?></h3><p>Menunggu Konfirmasi</p></div>
      <i class="small-box-icon bi bi-hourglass-split"></i>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-success">
      <div class="inner"><h3><?= $disewa ?></h3><p>Sedang Disewa</p></div>
      <i class="small-box-icon bi bi-camera-video"></i>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-info">
      <div class="inner"><h3><?= $selesai ?></h3><p>Selesai </p></div>
      <i class="small-box-icon bi bi-check-circle"></i>
    </div>
  </div>
</div>

<div class="row mt-3">
  <div class="col-12">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Booking Terbaru</h3></div>
      <div class="card-body table-responsive p-0">
        <table class="table table-hover table-sm small" style="min-width:680px;">
          <thead><tr><th>Kode</th><th>Pelanggan</th><th>Unit</th><th>Total</th><th>Status</th></tr></thead>
          <tbody>
          <?php foreach ($riwayat as $r): ?>
            <tr>
              <td style="max-width:130px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                  <?= $r['kode_booking'] ?>
              </td>
              <td><?= $r['nama'] ?></td>
              <td style="max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                  <?= $r['nama_unit'] ?>
              </td>
              <td>Rp <?= number_format($r['total_biaya']) ?></td>
              <td><?= $r['status_sewa'] ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>