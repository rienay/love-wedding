<?= $this->include('templates/header') ?>

<h2 class="mb-4 text-center">Edit Layanan</h2>

<form action="/layanan/update/<?= esc($layanan['id']) ?>" method="post" class="mx-auto" style="max-width:500px;">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label>Nama Layanan</label>
    <input type="text" name="nama" class="form-control" value="<?= set_value('nama', $layanan['nama']) ?>" required>
  </div>
  <div class="mb-3">
    <label>Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="3" required><?= set_value('deskripsi', $layanan['deskripsi']) ?></textarea>
  </div>
  <div class="mb-3">
    <label>Icon</label>
    <input type="text" name="icon" class="form-control" value="<?= set_value('icon', $layanan['icon']) ?>" required>
  </div>
  <button type="submit" class="btn btn-pink w-100">Update</button>
</form>

<?= $this->include('templates/footer') ?>