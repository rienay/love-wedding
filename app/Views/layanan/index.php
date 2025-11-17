<?= $this->include('templates/header') ?>

<h2 class="mb-4 text-center">Layanan</h2>
<p class="text-center mb-5">Explore wedding service categories</p>

<div class="row row-cols-1 row-cols-md-4 g-4">
  <?php foreach($layanans as $layanan): ?>
    <div class="col">
      <div class="card card-shadow rounded p-3 text-center">
        <div class="fs-1 text-pink mb-3">
          <i class="bi bi-<?= esc($layanan['icon']) ?>"></i>
        </div>
        <h5><?= esc($layanan['nama']) ?></h5>
        <p><?= esc($layanan['deskripsi']) ?></p>
        <a href="/layanan/edit/<?= esc($layanan['id']) ?>" class="btn btn-outline-pink">Edit</a>
        <form action="/layanan/delete/<?= esc($layanan['id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus layanan ini?');">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-outline-danger">Hapus</button>
        </form>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="text-center mt-5">
  <a href="/layanan/create" class="btn btn-pink">Tambah Layanan</a>
</div>

<?= $this->include('templates/footer') ?>