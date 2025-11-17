<?= $this->include('templates/header') ?>

<h2 class="mb-4 text-center">Vendor</h2>
<p class="text-center mb-5">Temukan vendor terbaik untuk pernikahan Anda</p>

<div class="row g-4">
  <?php foreach($vendors as $vendor): ?>
    <div class="col-md-4">
      <div class="card card-shadow rounded">
        <img src="/uploads/<?= esc($vendor['foto']) ?>" class="card-img-top" alt="<?= esc($vendor['nama']) ?>" />
        <div class="card-body">
          <h5><?= esc($vendor['nama']) ?></h5>
          <small class="text-muted"><?= esc($vendor['kategori']) ?></small>
          <p>
            <span class="text-warning">★<?= esc($vendor['rating']) ?></span> (<?= esc($vendor['jumlah_review']) ?> reviews)<br/>
            <i class="bi bi-geo-alt"></i> <?= esc($vendor['lokasi']) ?><br/>
            <i class="bi bi-telephone"></i> <?= esc($vendor['no_telepon']) ?>
          </p>
          <a href="/vendor/edit/<?= esc($vendor['id']) ?>" class="btn btn-outline-pink btn-sm">Edit</a>
          <form action="/vendor/delete/<?= esc($vendor['id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus vendor ini?');">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="text-center mt-5">
  <a href="/vendor/create" class="btn btn-pink">Tambah Vendor</a>
</div>

<?= $this->include('templates/footer') ?>