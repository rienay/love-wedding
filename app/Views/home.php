<?= $this->include('templates/header') ?>

<section class="position-relative text-white rounded p-5 mb-5" style="background: linear-gradient(90deg, #ff489a, #a22aff); background-blend-mode: multiply; background-image: url('/images/wedding-couple.jpg'); background-size: cover; background-position:center;">
  <div class="position-relative" style="z-index:1; max-width:700px;">
    <h1 class="fw-bold">Wujudkan Pernikahan Impian Anda</h1>
    <p>Bersama Love Wedding, kami siap membantu merencanakan hari spesial Anda dengan sempurna. Dari A hingga Z, kami akan memastikan setiap detail mencerminkan cinta Anda.</p>
    <a href="/booking" class="btn btn-pink me-3">Mulai Perencanaan</a>
    <a href="/layanan" class="btn btn-outline-light">Lihat Layanan</a>
  </div>
</section>

<section class="text-center mb-5">
  <h2>Mengapa Memilih Kami?</h2>
  <p>Kami berkomitmen memberikan pengalaman terbaik untuk hari istimewa Anda</p>
  <div class="row row-cols-1 row-cols-md-4 g-4 mt-4">
    <div class="col">
      <div class="card card-shadow p-4 text-center">
        <i class="bi bi-heart-fill fs-2 text-pink mb-3"></i>
        <h5>Perencanaan Sempurna</h5>
        <p>Kami membantu mewujudkan pernikahan impian Anda dengan detail yang sempurna</p>
      </div>
    </div>
    <div class="col">
      <div class="card card-shadow p-4 text-center">
        <i class="bi bi-calendar-check-fill fs-2 text-pink mb-3"></i>
        <h5>Booking Mudah</h5>
        <p>Sistem booking yang praktis untuk semua kebutuhan pernikahan Anda</p>
      </div>
    </div>
    <div class="col">
      <div class="card card-shadow p-4 text-center">
        <i class="bi bi-people-fill fs-2 text-pink mb-3"></i>
        <h5>Vendor Terpercaya</h5>
        <p>Kolaborasi dengan vendor terbaik dan berpengalaman di bidangnya</p>
      </div>
    </div>
    <div class="col">
      <div class="card card-shadow p-4 text-center">
        <i class="bi bi-stars fs-2 text-pink mb-3"></i>
        <h5>Moment Berkesan</h5>
        <p>Ciptakan kenangan indah yang akan diingat selamanya</p>
      </div>
    </div>
  </div>
</section>

<section>
  <h3>Galeri Inspirasi</h3>
  <p>Temukan inspirasi untuk pernikahan impian Anda</p>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card card-shadow rounded overflow-hidden">
        <img src="/images/dekorasi-bunga.jpg" alt="Dekorasi Bunga" class="card-img-top" />
        <div class="card-body">
          <h6>Dekorasi Bunga</h6>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card card-shadow rounded overflow-hidden">
        <img src="/images/fotografi.jpg" alt="Fotografi" class="card-img-top" />
        <div class="card-body">
          <h6>Fotografi</h6>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card card-shadow rounded overflow-hidden">
        <img src="/images/venue.jpg" alt="Venue" class="card-img-top" />
        <div class="card-body">
          <h6>Venue</h6>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="gradient-bg rounded p-5 mt-5 text-center">
  <h3>Siap Merencanakan Pernikahan Anda?</h3>
  <p>Konsultasikan kebutuhan pernikahan Anda dengan tim profesional kami</p>
  <a href="/booking" class="btn btn-light mt-3">Hubungi Kami Sekarang</a>
</section>

<?= $this->include('templates/footer') ?>