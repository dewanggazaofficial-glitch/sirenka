<?php 
$units = $db->tampil_data("SELECT * FROM unit ORDER BY id_unit ASC");
?>

<div class= "card">
    <div class="card-header">
        <h3 class ="card-title">Data unit kamera </h3>
        <a href="index.php?p=form-unit" class="btn btn-sm btn-primary float-end">
  <i class="bi bi-plus-lg"></i> Tambah Unit
</a>
    </div>
    <div class="card-body table-responsive p-0">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Nama Unit</th>
          <th>Kategori</th>
          <th>Harga/Hari</th>
          <th>Status</th>
          <th>aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($units as $u): ?>
        <tr>
          <td><?= $u['kode_unit'] ?></td>
          <td><?= $u['nama_unit'] ?></td>
          <td><?= $u['kategori'] ?></td>
          <td>Rp <?= number_format($u['harga_per_hari']) ?></td>
          <td><?= $u['status'] ?></td>
          <td>
  <a href="index.php?p=form-unit&id=<?= $u['id_unit'] ?>" class="btn btn-sm btn-warning">Edit</a>
  <a href="index.php?p=hapus-unit&id=<?= $u['id_unit'] ?>" class="btn btn-sm btn-danger"
     onclick="return confirm('Yakin hapus unit ini?')">Hapus</a>
</td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div> 
</div>