<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Antrean — <?= $nama_rs ?></title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
	<style>
		* { box-sizing: border-box; }
		body { font-family: 'Inter', sans-serif; color: #0f172a; }
		.navbar { background: rgba(255,255,255,.95); backdrop-filter: blur(10px); box-shadow: 0 1px 3px rgba(0,0,0,.05); }
		.navbar-brand { font-weight: 700; font-size: 1.1rem; color: #16a34a; }
		.nav-link { font-weight: 500; font-size: .875rem; color: #475569; }
		.nav-link:hover, .nav-link.active { color: #16a34a; }
		.btn-primary { background: #16a34a; border: none; border-radius: .5rem; font-weight: 600; }
		.btn-primary:hover { background: #15803d; }
		.btn-outline-primary { border-radius: .5rem; font-weight: 600; border-color: #16a34a; color: #16a34a; }
		.btn-outline-primary:hover { background: #16a34a; border-color: #16a34a; color: #fff; }
		.page-header { background: #14532d; color: #fff; padding: 6rem 0 3rem; }
		.feature-card { border: 1px solid #e2e8f0; border-radius: 1rem; padding: 2rem; text-align: center; height: 100%; transition: all .2s; }
		.feature-card:hover { border-color: #16a34a; transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,.06); }
		.feature-icon { width: 64px; height: 64px; border-radius: 16px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.75rem; margin-bottom: 1rem; }
		.footer { background: #0f172a; color: #94a3b8; padding: 3rem 0 2rem; }
		.footer h6 { color: #fff; }
		a { text-decoration: none; }
	</style>
</head>
<body>
<nav class="navbar navbar-expand-lg fixed-top">
	<div class="container">
		<a class="navbar-brand" href="<?= site_url('beranda') ?>"><i class="fas fa-hospital me-2"></i><?= $nama_rs ?></a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="navMenu">
			<ul class="navbar-nav me-auto">
				<li class="nav-item"><a class="nav-link" href="<?= site_url('beranda') ?>">Beranda</a></li>
				<li class="nav-item"><a class="nav-link" href="<?= site_url('beranda/fasilitas') ?>">Fasilitas</a></li>
				<li class="nav-item"><a class="nav-link" href="<?= site_url('beranda/dokter') ?>">Dokter</a></li>
				<li class="nav-item"><a class="nav-link" href="<?= site_url('beranda/poli') ?>">Poli</a></li>
				<li class="nav-item"><a class="nav-link active" href="<?= site_url('antrean') ?>">Antrean</a></li>
			</ul>
			<div class="d-flex gap-2">
				<a href="<?= site_url('auth/login_pasien') ?>" class="btn btn-outline-primary btn-sm"><i class="fas fa-sign-in-alt me-1"></i>Masuk</a>
				<a href="<?= site_url('auth/register_pasien') ?>" class="btn btn-primary btn-sm"><i class="fas fa-user-plus me-1"></i>Daftar</a>
			</div>
		</div>
	</div>
</nav>
<section class="page-header">
	<div class="container">
		<h1 class="fw-bold">Antrean Online</h1>
		<p class="lead opacity-75 mb-0">Ambil antrean dengan mudah tanpa harus datang langsung</p>
	</div>
</section>
<section class="py-5">
	<div class="container">
		<div class="row g-4 justify-content-center">
			<div class="col-md-5">
				<div class="feature-card">
					<div class="feature-icon" style="background: #f0fdf4; color: #16a34a;"><i class="fas fa-plus-circle"></i></div>
					<h5 class="fw-bold">Ambil Antrean</h5>
					<p class="text-muted small">Daftar antrean online untuk berobat di poli tujuan</p>
					<a href="<?= site_url('antrean/ambil') ?>" class="btn btn-primary w-100"><i class="fas fa-clock me-2"></i>Ambil Antrean</a>
				</div>
			</div>
			<div class="col-md-5">
				<div class="feature-card">
					<div class="feature-icon" style="background: #fef2f2; color: #dc2626;"><i class="fas fa-search"></i></div>
					<h5 class="fw-bold">Cek Antrean</h5>
					<p class="text-muted small">Cek status antrean dengan nomor registrasi</p>
					<a href="<?= site_url('antrean/cek') ?>" class="btn btn-outline-primary w-100"><i class="fas fa-search me-2"></i>Cek Status</a>
				</div>
			</div>
		</div>
	</div>
</section>
<footer class="footer">
	<div class="container">
		<div class="row">
			<div class="col-md-6">
				<h6 class="mb-3"><i class="fas fa-hospital me-2"></i><?= $nama_rs ?></h6>
				<p class="small">Memberikan pelayanan kesehatan terbaik untuk masyarakat.</p>
			</div>
			<div class="col-md-3">
				<h6 class="mb-3">Link</h6>
				<ul class="list-unstyled small">
					<li class="mb-1"><a href="<?= site_url('beranda') ?>" class="text-secondary">Beranda</a></li>
					<li class="mb-1"><a href="<?= site_url('beranda/fasilitas') ?>" class="text-secondary">Fasilitas</a></li>
				</ul>
			</div>
			<div class="col-md-3">
				<h6 class="mb-3">Kontak</h6>
				<ul class="list-unstyled small">
					<li><i class="fas fa-phone me-2"></i><?= $telp_rs ?: '(021) 1234-5678' ?></li>
				</ul>
			</div>
		</div>
		<hr class="border-secondary">
		<p class="text-center small mb-0">&copy; <?= date('Y') ?> <?= $nama_rs ?></p>
	</div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>