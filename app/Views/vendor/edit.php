<?= $this->include('templates/header') ?>

<h2 class="mb-4 text-center">Edit Vendor</h2>

<form action="/vendor/update/<?= esc($vendor['id']) ?>" method="post" enctype="multipart/form-data" class="mx-auto" style="max-width:500px;">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label>Nama Vendor</label>
    <input type="text" name="nama" class="form-control" value="<?= set_value('nama', $vendor['nama']) ?>" required>
  </div>
  <div class="mb-3">
    <label>Kategori</label>
    <input type="text" name="kategori" class="form-control" value="<?= set_value('kategori', $vendor['kategori']) ?>" required>
  </div>
  <div class="mb-3">
    <label>Rating</label>
    <input type="number" step="0.1" min="0" max="5" name="rating" class="form-control" value="<?= set_value('rating', $vendor['rating']) ?>" required>
  </div>
  <div class="mb-3">
    <label>Jumlah Review</label>
    <input type="number" name="jumlah_review" class="form-control" value="<?= set_value('jumlah_review', $vendor['jumlah_review']) ?>" required>
  </div>
  <div class="mb-3">
    <label>Lokasi</label>
    <input type="text" name="lokasi" class="form-control" value="<?= set_value('lokasi', $vendor['lokasi']) ?>" required>
  </div>
  <div class="mb-3">
    <label>No Telepon</label>
    <input type="text" name="no_telepon" class="form-control" value="<?= set_value('no_telepon', $vendor['no_telepon']) ?>" required>
  </div>
  <div class="mb-3">
    <label>Foto (Opsional)</label>
    <input type="file" name="foto" class="form-control" accept="image/*">
  </div>
  <button type="submit" class="btn btn-pink w-100">Update</button>
</form>

<?= $this->include('templates/footer') ?>