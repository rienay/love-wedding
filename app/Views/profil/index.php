<?= $this->include('templates/header') ?>

<?php if(session()->getFlashdata('success')): ?>
  <div class="alert alert-success text-center"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<div class="gradient-bg rounded p-4 text-white d-flex align-items-center gap-3 mb-4">
  <img src="/uploads/<?= esc($user->foto ?: 'default.jpg') ?>" alt="Foto Profil" class="rounded-circle" width="100" height="100" />
  <div>
    <h3><?= esc($user->nama_lengkap) ?></h3>
    <p>Menikah dengan <?= esc($user->nama_pasangan) ?> • <?= date('d F Y', strtotime($user->tanggal_pernikahan)) ?></p>
    <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#editModal">Edit Profile</button>
  </div>
</div>

<ul class="nav nav-tabs mb-3" id="tabProfil" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#informasi" type="button" role="tab">Informasi</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="booking-tab" data-bs-toggle="tab" data-bs-target="#booking" type="button" role="tab">Booking</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="favorit-tab" data-bs-toggle="tab" data-bs-target="#favorit" type="button" role="tab">Favorit</button>
  </li>
</ul>

<div class="tab-content p-4 bg-white rounded shadow-sm" id="tabProfilContent">
  <div class="tab-pane fade show active" id="informasi" role="tabpanel" aria-labelledby="info-tab">
    <h5>Informasi Pribadi</h5>
    <div class="row g-3">
      <div class="col-md-6">
        <label>Nama Lengkap</label>
        <input type="text" value="<?= esc($user->nama_lengkap) ?>" class="form-control" readonly />
      </div>
      <div class="col-md-6">
        <label>Nama Pasangan</label>
        <input type="text" value="<?= esc($user->nama_pasangan) ?>" class="form-control" readonly />
      </div>
      <div class="col-md-6">
        <label>Email</label>
        <input type="email" value="<?= esc($user->email) ?>" class="form-control" readonly />
      </div>
      <div class="col-md-6">
        <label>Nomor Telepon</label>
        <input type="text" value="<?= esc($user->no_telepon) ?>" class="form-control" readonly />
      </div>
      <div class="col-md-6">
        <label>Lokasi</label>
        <input type="text" value="<?= esc($user->lokasi) ?>" class="form-control" readonly />
      </div>
      <div class="col-md-6">
        <label>Tanggal Pernikahan</label>
        <input type="date" value="<?= esc($user->tanggal_pernikahan) ?>" class="form-control" readonly />
      </div>
    </div>
  </div>
  
  <div class="tab-pane fade" id="booking" role="tabpanel" aria-labelledby="booking-tab">
    <h5>Riwayat Booking</h5>
    <?php if(empty($bookings)): ?>
      <p>Belum ada riwayat booking</p>
    <?php else: ?>
      <?php foreach($bookings as $booking): ?>
        <div class="p-3 mb-3 rounded border" style="background:#fff0f6;">
          <strong><?= esc($booking['pesan'] ?: 'Booking Layanan') ?></strong><br/>
          Tanggal Pernikahan: <?= date('d F Y', strtotime($booking['tanggal_pernikahan'])) ?><br/>
          Status: <?= ucfirst($booking['status']) ?>
          <div class="mt-2">
            <form action="/booking/delete/<?= esc($booking['id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus booking ini?');">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
  
  <div class="tab-pane fade" id="favorit" role="tabpanel" aria-labelledby="favorit-tab">
    <h5>Vendor Favorit</h5>
    <div class="row g-3">
      <?php foreach($favorits as $fav): ?>
        <div class="col-md-4">
          <div class="card card-shadow rounded p-3 position-relative" style="background:#fff0f6;">
            <img src="/uploads/<?= esc($fav['foto']) ?>" class="rounded mb-3" alt="<?= esc($fav['nama']) ?>" />
            <h6><?= esc($fav['nama']) ?></h6>
            <small class="text-muted"><?= esc($fav['kategori']) ?></small>
            <br/>
            <form action="/favorit/toggle" method="POST" class="d-inline">
              <?= csrf_field() ?>
              <input type="hidden" name="vendor_id" value="<?= esc($fav['id']) ?>">
              <button type="submit" class="btn btn-sm btn-outline-pink">Hapus Favorit</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if(empty($favorits)): ?>
        <p>Tidak ada vendor favorit</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Modal Edit Profil -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Profil</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="/profil/update" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control" value="<?= esc($user->nama_lengkap) ?>" required>
          </div>
          <div class="mb-3">
            <label>Nama Pasangan</label>
            <input type="text" name="nama_pasangan" class="form-control" value="<?= esc($user->nama_pasangan) ?>" required>
          </div>
          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= esc($user->email) ?>" required>
          </div>
          <div class="mb-3">
            <label>Nomor Telepon</label>
            <input type="text" name="no_telepon" class="form-control" value="<?= esc($user->no_telepon) ?>" required>
          </div>
          <div class="mb-3">
            <label>Lokasi</label>
            <input type="text" name="lokasi" class="form-control" value="<?= esc($user->lokasi) ?>" required>
          </div>
          <div class="mb-3">
            <label>Tanggal Pernikahan</label>
            <input type="date" name="tanggal_pernikahan" class="form-control" value="<?= esc($user->tanggal_pernikahan) ?>" required>
          </div>
          <div class="mb-3">
            <label>Foto (Opsional)</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-pink">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->include('templates/footer') ?>