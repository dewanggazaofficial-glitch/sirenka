<?php
$id_unit = isset($_GET['id']) ? $_GET['id'] : 0;
$mulai   = $_GET['mulai'] ?? date('Y-m-d');
$selesai = $_GET['selesai'] ?? date('Y-m-d', strtotime('+1 day'));
$u = $db->detail_data("SELECT * FROM unit WHERE id_unit=$id_unit");
if (!$u) {
    echo '<div class="alert alert-warning m-3">
            Silakan <a href="index.php?p=katalog">pilih unit</a> terlebih dahulu sebelum booking.
          </div>';
    return;
}
$error = '';

if (isset($_POST['booking'])) {
    $mulai   = $_POST['tgl_mulai'];
    $selesai = $_POST['tgl_selesai'];
    $catatan = $db->escape($_POST['catatan']);

    $hari = (strtotime($selesai) - strtotime($mulai)) / 86400 + 1;
    $total = $hari * $u['harga_per_hari'];

    if ($mulai < date('Y-m-d')) {
    $error = 'Tanggal mulai tidak boleh kemarin.';
    } elseif ($hari < 1) {
        $error = 'Tanggal selesai harus setelah tanggal mulai.';
    } elseif ($db->cek_bentrok($id_unit, $mulai, $selesai)) {
        $error = 'Maaf, unit ini sudah dibooking/diblokir pada tanggal tersebut.';
    } else {
        $kode = 'SRN-' . date('ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 5));
        $db->query("INSERT INTO transaksi
            (kode_booking, id_user, id_unit, tgl_mulai, tgl_selesai, total_hari, total_biaya, status_sewa, catatan)
            VALUES ('$kode', {$_SESSION['id_user']}, $id_unit, '$mulai', '$selesai', $hari, $total, 'Menunggu Konfirmasi', '$catatan')");
        header("Location: index.php?p=riwayat");
        exit;
    }
}
?>

<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-header">
        <h3 class="card-title">Booking <?= $u['nama_unit'] ?></h3>
      </div>
      <div class="card-body">
        <?php if ($error): ?>
          <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="post" action="">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label>Tanggal Mulai</label>
              <input type="date" id="mulai" name="tgl_mulai" class="form-control" min="<?= date('Y-m-d') ?>" value="<?= $mulai ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label>Tanggal Selesai</label>
              <input type="date" id="selesai" name="tgl_selesai" class="form-control" min="<?= $mulai ?>" value="<?= $selesai ?>" required>
            </div>
          </div>
          <div class="mb-3">
            <label>Catatan</label>
            <textarea name="catatan" class="form-control" rows="2"></textarea>
          </div>

          <div class="alert alert-info" id="ringkasan">
            Pilih tanggal untuk melihat total biaya.
          </div>

          <button type="submit" name="booking" class="btn btn-success">
            <i class="bi bi-calendar-check"></i> Kirim Booking
          </button>
          <a href="index.php?p=katalog" class="btn btn-secondary">Batal</a>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  const harga = <?= $u['harga_per_hari'] ?>;
  function hitung() {
    const a = document.getElementById('mulai').value;
    const b = document.getElementById('selesai').value;
    if (!a || !b) return;
    const hari = Math.round((new Date(b) - new Date(a)) / 86400000) + 1;
    const total = hari * harga;
    document.getElementById('ringkasan').innerHTML =
      hari + ' hari × Rp ' + harga.toLocaleString('id-ID') +
      ' = <strong>Rp ' + total.toLocaleString('id-ID') + '</strong>';
  }
  document.getElementById('mulai').addEventListener('change', hitung);
  document.getElementById('selesai').addEventListener('change', hitung);
</script>