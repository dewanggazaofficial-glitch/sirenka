<?php
$id   = isset($_GET['id']) ? $_GET['id'] : '';
$data = $id ? $db->detail_data("SELECT * FROM unit WHERE id_unit=$id") : null;
?>

<div class="card">
  <div class="card-header">
    <h3 class="card-title"><?= $data ? 'Edit Unit' : 'Tambah Unit Baru' ?></h3>
    <a href="index.php?p=unit" class="btn btn-sm btn-secondary float-end">Kembali</a>
  </div>
  <div class="card-body">
    <form method="post" action="">
      <div class="mb-3">
        <label>Kode Unit</label>
        <input name="kode_unit" class="form-control" value="<?= $data['kode_unit'] ?? '' ?>" required>
      </div>
      <div class="mb-3">
        <label>Nama Unit</label>
        <input name="nama_unit" class="form-control" value="<?= $data['nama_unit'] ?? '' ?>" required>
      </div>
      <div class="mb-3">
        <label>Kategori</label>
        <select name="kategori" class="form-select" required>
          <option value="">-- pilih --</option>
          <option value="Kamera"   <?= ($data['kategori']??'')=='Kamera'?'selected':'' ?>>Kamera</option>
          <option value="Lensa"    <?= ($data['kategori']??'')=='Lensa'?'selected':'' ?>>Lensa</option>
          <option value="Lighting" <?= ($data['kategori']??'')=='Lighting'?'selected':'' ?>>Lighting</option>
          <option value="Audio"    <?= ($data['kategori']??'')=='Audio'?'selected':'' ?>>Audio</option>
          <option value="Aksesoris"<?= ($data['kategori']??'')=='Aksesoris'?'selected':'' ?>>Aksesoris</option>
        </select>
      </div>
      <div class="mb-3">
        <label>Spesifikasi</label>
        <textarea name="spesifikasi" class="form-control" rows="3"><?= $data['spesifikasi'] ?? '' ?></textarea>
      </div>
      <div class="mb-3">
        <label>Harga per Hari</label>
        <input name="harga_per_hari" type="number" class="form-control" value="<?= $data['harga_per_hari'] ?? '' ?>" required>
      </div>
      <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-select">
          <option value="Tersedia" <?= ($data['status']??'')=='Tersedia'?'selected':'' ?>>Tersedia</option>
          <option value="Maintenance" <?= ($data['status']??'')=='Maintenance'?'selected':'' ?>>Maintenance</option>
        </select>
      </div>
      <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
    </form>
  </div>
</div>