<?php
$error = '';
if (isset($_POST['simpan'])) {
    $id_unit = $_POST['id_unit'];
    $mulai   = $_POST['tgl_mulai'];
    $selesai = $_POST['tgl_selesai'];
    $ket     = $db->escape($_POST['keterangan']);

    if ($mulai > $selesai) {
        $error = 'Tanggal selesai harus setelah tanggal mulai.';
    } elseif ($db->cek_bentrok($id_unit, $mulai, $selesai)) {
        $error = 'Jadwal bentrok dengan transaksi / blokir lain.';
    } else {
        $db->query("INSERT INTO blokir_jadwal (id_unit, tgl_mulai, tgl_selesai, keterangan)
                    VALUES ($id_unit, '$mulai', '$selesai', '$ket')");
        header("Location: index.php?p=blokir");
        exit;
    }
}
$units = $db->tampil_data("SELECT id_unit, nama_unit FROM unit ORDER BY nama_unit");
$blokir = $db->tampil_data("SELECT b.*, u.nama_unit
  FROM blokir_jadwal b
  JOIN unit u ON b.id_unit = u.id_unit
  ORDER BY b.id_blokir DESC");
?>

<?php if ($error): ?>
  <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<div class="card mb-3">
  <div class="card-header"><h3 class="card-title">Blokir Jadwal Baru</h3></div>
  <div class="card-body">
    <form method="post" action="">
      <div class="row">
        <div class="col-md-4 mb-3">
          <label>Unit</label>
          <select name="id_unit" class="form-select" required>
            <?php foreach ($units as $u): ?>
              <option value="<?= $u['id_unit'] ?>"><?= $u['nama_unit'] ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3 mb-3">
          <label>Tanggal Mulai</label>
          <input type="date" name="tgl_mulai" class="form-control" required>
        </div>
        <div class="col-md-3 mb-3">
          <label>Tanggal Selesai</label>
          <input type="date" name="tgl_selesai" class="form-control" required>
        </div>
      </div>
      <div class="mb-3">
        <label>Keterangan</label>
        <input name="keterangan" class="form-control" placeholder="Contoh: Servis sensor" required>
      </div>
      <button type="submit" name="simpan" class="btn btn-primary">
        <i class="bi bi-calendar-x"></i> Blokir Jadwal
      </button>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3 class="card-title">Jadwal Diblokir / Maintenance</h3></div>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover">
      <thead>
        <tr><th>Unit</th><th>Mulai</th><th>Selesai</th><th>Keterangan</th></tr>
      </thead>
      <tbody>
        <?php foreach ($blokir as $b): ?>
        <tr>
          <td><?= $b['nama_unit'] ?></td>
          <td><?= $b['tgl_mulai'] ?></td>
          <td><?= $b['tgl_selesai'] ?></td>
          <td><?= $b['keterangan'] ?></td>
          <td>
  <a href="index.php?p=hapus-blokir&id=<?= $b['id_blokir'] ?>"
     class="btn btn-sm btn-danger"
     onclick="return confirm('Yakin hapus blokir ini?')">Hapus</a>
</td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>