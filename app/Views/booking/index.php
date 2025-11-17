<?= $this->include('templates/header') ?>

<h2 class="mb-4 text-center">Booking Konsultasi</h2>
<p class="text-center mb-5">Isi formulir di bawah ini untuk menjadwalkan konsultasi gratis dengan tim wedding planner kami</p>

<?php if(session()->getFlashdata('success')): ?>
  <div class="alert alert-success text-center"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<?php if(isset($validation)): ?>
  <div class="alert alert-danger">
    <?= $validation->listErrors() ?>
  </div>
<?php endif; ?>

<div class="card p-4 shadow-sm mx-auto" style="max-width:600px; background:#fff0f6;">
  <form action="/booking/create" method="post">
    <?= csrf_field() ?>
    <div class="mb-3">
      <label>Nama Lengkap *</label>
      <input type="text" name="nama_lengkap" class="form-control" value="<?= set_value('nama_lengkap') ?>" required>
    </div>
    <div class="mb-3 row">
      <div class="col-md-6">
        <label>Email *</label>
        <input type="email" name="email" class="form-control" value="<?= set_value('email') ?>" required>
      </div>
      <div class="col-md-6">
        <label>Nomor Telepon *</label>
        <input type="text" name="no_telepon" class="form-control" value="<?= set_value('no_telepon') ?>" required>
      </div>
    </div>
    
    <div class="mb-3 row">
      <div class="col-md-6">
        <label>Tanggal Pernikahan *</label>
        <input type="date" name="tanggal_pernikahan" class="form-control" value="<?= set_value('tanggal_pernikahan') ?>" required>
      </div>
      <div class="col-md-6">
        <label>Waktu Konsultasi *</label>
        <input type="time" name="waktu_konsultasi" class="form-control" value="<?= set_value('waktu_konsultasi') ?>" required>
      </div>
    </div>

    <div class="mb-3 row">
      <div class="col-md-6">
        <label>Perkiraan Jumlah Tamu *</label>
        <input type="number" name="jumlah_tamu" class="form-control" min="1" value="<?= set_value('jumlah_tamu') ?>" required>
      </div>

      <div class="col-md-6">
        <label>Layanan yang Diinginkan *</label>
        <select name="layanan_id" class="form-select" required>
          <option value="">Pilih layanan</option>
          <option value="1">One</option>
          <option value="1">One</option>
          <option value="2">Two</option>
          <option value="3">Three</option>
        </select>
          <?php foreach($layanans as $layanan): ?>
            <option value="<?= esc($layanan['id']) ?>" <?= set_select('layanan_id', $layanan['id']) ?>><?= esc($layanan['nama']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="mb-3">
      <label>Pesan Tambahan</label>
      <textarea name="pesan" class="form-control" rows="3" placeholder="Ceritakan tentang pernikahan impian Anda..."><?= set_value('pesan') ?></textarea>
    </div>

    <button type="submit" class="btn btn-pink w-100">Submit Booking</button>
  </form>
</div>

<div class="row text-center mt-5 mx-auto" style="max-width: 800px;">
  <div class="col-md-4 p-3">
    <div class="card card-shadow p-4 rounded">
      <i class="bi bi-calendar2-check-fill text-pink fs-1 mb-3"></i>
      <h5>Gratis Konsultasi</h5>
      <p>Sesi konsultasi pertama gratis tanpa biaya apapun</p>
    </div>
  </div>
  <div class="col-md-4 p-3">
    <div class="card card-shadow p-4 rounded">
      <i class="bi bi-clock-history text-pink fs-1 mb-3"></i>
      <h5>Respon Cepat</h5>
      <p>Tim kami akan menghubungi Anda dalam 1x24 jam</p>
    </div>
  </div>
  <div class="col-md-4 p-3">
    <div class="card card-shadow p-4 rounded">
      <i class="bi bi-people-fill text-pink fs-1 mb-3"></i>
      <h5>Tim Profesional</h5>
      <p>Dampingi oleh wedding planner berpengalaman</p>
    </div>
  </div>
</div>

<?= $this->include('templates/footer') ?>