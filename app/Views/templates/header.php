<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Love Wedding</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #fff0f6; }
.navbar-brand span { color: #ff489a; font-weight: bold; }
.btn-pink { background-color: #ff489a; color: white; border: none; }
.btn-pink:hover { background-color: #a22aff; color: white; }
.gradient-bg { background: linear-gradient(90deg, #ff489a, #a22aff); color: white; }
.card-shadow { box-shadow: 0 4px 20px rgb(255 72 154 / 0.2); border-radius: 12px; }
.nav-link.active { color: #ff489a !important; font-weight: 600; }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="/">
      <i class="bi bi-heart-fill text-pink me-2"></i>
      <span>Love Wedding</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto gap-3">
        <li class="nav-item"><a href="/" class="nav-link <?= uri_string() == '/' ? 'active' : '' ?>">Home</a></li>
        <li class="nav-item"><a href="/layanan" class="nav-link <?= uri_string() == 'layanan' ? 'active' : '' ?>">Layanan</a></li>
        <li class="nav-item"><a href="/vendor" class="nav-link <?= uri_string() == 'vendor' ? 'active' : '' ?>">Vendor</a></li>
        <li class="nav-item"><a href="/booking" class="nav-link <?= uri_string() == 'booking' ? 'active' : '' ?>">Booking</a></li>
        <li class="nav-item"><a href="/profil" class="nav-link <?= uri_string() == 'profil' ? 'active' : '' ?>">Profil</a></li>
        <?php if (logged_in()): ?>
          <li class="nav-item"><a href="/auth/logout" class="nav-link">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a href="/auth/login" class="nav-link">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container py-5">
