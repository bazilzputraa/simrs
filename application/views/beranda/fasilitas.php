<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Fasilitas — <?= $nama_rs ?></title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
	<style>
		* { box-sizing: border-box; }
		body { font-family: 'Inter', -apple-system, sans-serif; color: #0f172a; }
		.navbar { background: rgba(255,255,255,.95); backdrop-filter: blur(10px); box-shadow: 0 1px 3px rgba(0,0,0,.05); }
		.navbar-brand { font-weight: 700; font-size: 1.1rem; color: #16a34a; }
		.nav-link { font-weight: 500; font-size: .875rem; color: #475569; }
		.nav-link:hover, .nav-link.active { color: #16a34a; }
		.btn-primary { background: #16a34a; border: none; border-radius: .5rem; font-weight: 600; }
		.btn-primary:hover { background: #15803d; }
		.btn-outline-primary { border-radius: .5rem; font-weight: 600; border-color: #16a34a; color: #16a34a; }
		.btn-outline-primary:hover { background: #16a34a; border-color: #16a34a; color: #fff; }
		.page-header { background: #14532d; color: #fff; padding: 6rem 0 3rem; }
		.section { padding: 3rem 0; }
		.fasilitas-card { border: 1px solid #e2e8f0; border-radius: 1rem; padding: 2rem; height: 100%; transition: all .2s; }
		.fasilitas-card:hover { border-color: #16a34a; transform: translateY(-2px); box-shadow: 0 8px 16px rgba(0,0,0,.05); }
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
				<li class="nav-item"><a class="nav-link active" href="<?= site_url('beranda/fasilitas') ?>">Fasilitas</a></li>
				<li class="nav-item"><a class="nav-link" href="<?= site_url('beranda/dokter') ?>">Dokter</a></li>
				<li class="nav-item"><a class="nav-link" href="<?= site_url('beranda/poli') ?>">Poli</a></li>
				<li class="nav-item"><a class="nav-link" href="<?= site_url('antrean') ?>">Antrean</a></li>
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
		<h1 class="fw-bold">Fasilitas</h1>
		<p class="lead opacity-75 mb-0">Berbagai fasilitas yang tersedia untuk menunjang pelayanan kesehatan</p>
	</div>
</section>

<section class="section">
	<div class="container">
		<h5 class="fw-bold mb-4"><i class="fas fa-building me-2"></i>Poli Klinik</h5>
		<div class="row g-3">
			<?php foreach ($poli as $p): ?>
			<div class="col-lg-3 col-md-4 col-6">
				<div class="fasilitas-card text-center">
					<i class="fas fa-stethoscope" style="font-size: 2rem; color: #16a34a; margin-bottom: .75rem;"></i>
					<h6 class="fw-semibold"><?= $p->nama ?></h6>
					<small class="text-muted"><?= $p->lokasi ?? '-' ?></small>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section bg-light">
	<div class="container">
		<h5 class="fw-bold mb-4"><i class="fas fa-door-open me-2"></i>Ruangan</h5>
		<div class="row g-3">
			<?php if ($ruangan): ?>
			<?php foreach ($ruangan as $r): ?>
			<div class="col-lg-3 col-md-4 col-6">
				<div class="fasilitas-card">
					<div class="d-flex align-items-center gap-2 mb-2">
						<i class="fas fa-bed" style="color: #16a34a;"></i>
						<h6 class="fw-semibold mb-0"><?= $r->nama ?></h6>
					</div>
					<small class="text-muted"><?= ucfirst($r->tipe) ?> — Kelas <?= $r->kelas ?? '-' ?></small>
				</div>
			</div>
			<?php endforeach; ?>
			<?php else: ?>
			<div class="col-12 text-center text-muted">Belum ada data ruangan</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="row g-3">
			<div class="col-md-4">
				<div class="fasilitas-card text-center">
					<i class="fas fa-flask" style="font-size: 2rem; color: #16a34a; margin-bottom: .75rem;"></i>
					<h6 class="fw-semibold">Laboratorium</h6>
					<p class="small text-muted mb-0">Pemeriksaan laboratorium lengkap dengan hasil cepat dan akurat.</p>
				</div>
			</div>
			<div class="col-md-4">
				<div class="fasilitas-card text-center">
					<i class="fas fa-x-ray" style="font-size: 2rem; color: #9333ea; margin-bottom: .75rem;"></i>
					<h6 class="fw-semibold">Radiologi</h6>
					<p class="small text-muted mb-0">Pelayanan radiologi dengan teknologi mutakhir.</p>
				</div>
			</div>
			<div class="col-md-4">
				<div class="fasilitas-card text-center">
					<i class="fas fa-ambulance" style="font-size: 2rem; color: #dc2626; margin-bottom: .75rem;"></i>
					<h6 class="fw-semibold">UGD 24 Jam</h6>
					<p class="small text-muted mb-0">Pelayanan gawat darurat 24 jam non-stop.</p>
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
					<li class="mb-1"><a href="<?= site_url('antrean') ?>" class="text-secondary">Antrean</a></li>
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