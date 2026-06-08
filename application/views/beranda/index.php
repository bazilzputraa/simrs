<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= $nama_rs ?></title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
	<style>
		* { box-sizing: border-box; }
		body { font-family: 'Inter', -apple-system, sans-serif; color: #0f172a; }
		.hero {
			background: #14532d;
			color: #fff; padding: 4rem 0; position: relative; overflow: hidden;
		}
		.hero::before {
			content: ''; position: absolute; inset: 0;
			background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
		}
		.navbar { background: rgba(255,255,255,.95); backdrop-filter: blur(10px); box-shadow: 0 1px 3px rgba(0,0,0,.05); }
		.navbar-brand { font-weight: 700; font-size: 1.1rem; color: #16a34a; }
		.nav-link { font-weight: 500; font-size: .875rem; color: #475569; }
		.nav-link:hover, .nav-link.active { color: #16a34a; }
		.btn-primary {
			background: #16a34a;
			border: none; border-radius: .5rem; font-weight: 600;
		}
		.btn-primary:hover { background: #15803d; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(22,163,74,.3); }
		.btn-outline-primary { border-color: #16a34a; color: #16a34a; border-radius: .5rem; font-weight: 600; }
		.btn-outline-primary:hover { background: #16a34a; border-color: #16a34a; color: #fff; }
		.btn-outline-light { border-radius: .5rem; font-weight: 600; }
		.section { padding: 4rem 0; }
		.section-title { font-weight: 700; font-size: 1.75rem; margin-bottom: .5rem; }
		.section-subtitle { color: #64748b; font-size: .95rem; margin-bottom: 2.5rem; }
		.feature-card {
			border: 1px solid #e2e8f0; border-radius: 1rem; padding: 2rem;
			transition: all .2s; text-align: center; height: 100%;
		}
		.feature-card:hover { border-color: #16a34a; transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,.06); }
		.feature-icon {
			width: 56px; height: 56px; border-radius: 14px;
			display: inline-flex; align-items: center; justify-content: center;
			font-size: 1.5rem; margin-bottom: 1rem;
		}
		.feature-card h6 { font-weight: 600; margin-bottom: .5rem; }
		.feature-card p { font-size: .8125rem; color: #64748b; margin-bottom: 0; }
		.doctor-card {
			border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1.5rem;
			text-align: center; height: 100%; transition: all .2s;
		}
		.doctor-card:hover { border-color: #16a34a; transform: translateY(-2px); }
		.doctor-avatar {
			width: 64px; height: 64px; border-radius: 50%;
			display: inline-flex; align-items: center; justify-content: center;
			font-size: 1.5rem; font-weight: 600; color: #fff; margin-bottom: .75rem;
		}
		.footer { background: #0f172a; color: #94a3b8; padding: 3rem 0 2rem; }
		.footer h6 { color: #fff; font-weight: 600; font-size: .8125rem; text-transform: uppercase; letter-spacing: .05em; }
		.stat-card {
			border-radius: 1rem; padding: 1.5rem; text-align: center; border: 1px solid #e2e8f0;
		}
		.stat-number { font-size: 2rem; font-weight: 700; color: #16a34a; }
		.stat-label { font-size: .8125rem; color: #64748b; }
		@media (max-width: 768px) {
			.hero { padding: 3rem 0; text-align: center; }
			.hero h1 { font-size: 1.5rem; }
			.hero .lead { font-size: .9rem; }
			.section { padding: 2.5rem 0; }
			.section-title { font-size: 1.25rem; }
			.feature-card, .doctor-card { padding: 1.25rem; }
		}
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
				<li class="nav-item"><a class="nav-link active" href="<?= site_url('beranda') ?>">Beranda</a></li>
				<li class="nav-item"><a class="nav-link" href="<?= site_url('beranda/fasilitas') ?>">Fasilitas</a></li>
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

<section class="hero" style="margin-top: 56px;">
	<div class="container position-relative">
		<div class="row align-items-center">
			<div class="col-lg-6">
				<h1 class="display-4 fw-bold mb-3">Selamat Datang di <?= $nama_rs ?></h1>
				<p class="lead mb-4 opacity-90">Sistem Informasi Manajemen Rumah Sakit yang terintegrasi untuk pelayanan kesehatan yang lebih baik.</p>
				<div class="d-flex gap-3 flex-wrap">
					<a href="<?= site_url('antrean') ?>" class="btn btn-light btn-lg px-4 fw-semibold"><i class="fas fa-clock me-2"></i>Ambil Antrean</a>
					<a href="<?= site_url('auth/register_pasien') ?>" class="btn btn-outline-light btn-lg px-4"><i class="fas fa-user-plus me-2"></i>Daftar Pasien</a>
				</div>
			</div>
			<div class="col-lg-6 text-center d-none d-lg-block">
				<i class="fas fa-hospital" style="font-size: 12rem; opacity: .15;"></i>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="text-center">
			<h2 class="section-title">Mengapa Memilih Kami?</h2>
			<p class="section-subtitle">Pelayanan kesehatan profesional dengan fasilitas modern</p>
		</div>
		<div class="row g-4">
			<div class="col-md-3 col-6">
				<div class="feature-card">
					<div class="feature-icon" style="background: #f0fdf4; color: #16a34a;"><i class="fas fa-user-md"></i></div>
					<h6>Dokter Profesional</h6>
					<p>Tenaga medis berpengalaman di bidangnya</p>
				</div>
			</div>
			<div class="col-md-3 col-6">
				<div class="feature-card">
					<div class="feature-icon" style="background: #f0fdf4; color: #16a34a;"><i class="fas fa-flask"></i></div>
					<h6>Laboratorium</h6>
					<p>Pemeriksaan lab dengan alat modern</p>
				</div>
			</div>
			<div class="col-md-3 col-6">
				<div class="feature-card">
					<div class="feature-icon" style="background: #fef2f2; color: #dc2626;"><i class="fas fa-ambulance"></i></div>
					<h6>UGD 24 Jam</h6>
					<p>Pelayanan gawat darurat 24 jam</p>
				</div>
			</div>
			<div class="col-md-3 col-6">
				<div class="feature-card">
					<div class="feature-icon" style="background: #faf5ff; color: #9333ea;"><i class="fas fa-pills"></i></div>
					<h6>Apotek</h6>
					<p>Obat lengkap dan tebus resep mudah</p>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section bg-light">
	<div class="container">
		<div class="text-center">
			<h2 class="section-title">Poli Kami</h2>
			<p class="section-subtitle">Berbagai layanan poli untuk kebutuhan kesehatan Anda</p>
		</div>
		<div class="row g-3">
			<?php foreach ($poli as $p): ?>
			<div class="col-lg-3 col-md-4 col-6">
				<div class="card border h-100">
					<div class="card-body text-center">
						<i class="fas fa-building" style="font-size: 2rem; color: #16a34a; margin-bottom: .5rem;"></i>
						<h6 class="fw-semibold mb-1"><?= $p->nama ?></h6>
						<small class="text-muted"><?= $p->kode ?></small>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="text-center">
			<h2 class="section-title">Dokter Kami</h2>
			<p class="section-subtitle">Tenaga medis profesional siap melayani Anda</p>
		</div>
		<div class="row g-3">
			<?php foreach ($dokter as $d): ?>
			<div class="col-lg-4 col-md-6">
				<div class="doctor-card">
					<div class="doctor-avatar" style="background: #16a34a;">
						<?= strtoupper(substr($d->nama, 0, 1)) ?>
					</div>
					<h6 class="fw-semibold"><?= $d->nama ?></h6>
					<small class="text-muted"><?= $d->spesialisasi ?? 'Dokter Umum' ?></small>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
		<div class="text-center mt-4">
			<a href="<?= site_url('beranda/dokter') ?>" class="btn btn-outline-primary">Lihat Semua Dokter</a>
		</div>
	</div>
</section>

<footer class="footer">
	<div class="container">
		<div class="row g-4">
			<div class="col-md-4">
				<h6 class="mb-3"><i class="fas fa-hospital me-2"></i><?= $nama_rs ?></h6>
				<p class="small">Sistem Informasi Manajemen Rumah Sakit — memberikan pelayanan kesehatan terbaik untuk masyarakat.</p>
			</div>
			<div class="col-md-4">
				<h6 class="mb-3">Layanan</h6>
				<ul class="list-unstyled small">
					<li class="mb-1"><a href="<?= site_url('beranda/fasilitas') ?>" class="text-decoration-none text-secondary">Fasilitas</a></li>
					<li class="mb-1"><a href="<?= site_url('beranda/dokter') ?>" class="text-decoration-none text-secondary">Dokter</a></li>
					<li class="mb-1"><a href="<?= site_url('beranda/poli') ?>" class="text-decoration-none text-secondary">Poli</a></li>
					<li class="mb-1"><a href="<?= site_url('antrean') ?>" class="text-decoration-none text-secondary">Antrean</a></li>
				</ul>
			</div>
			<div class="col-md-4">
				<h6 class="mb-3">Kontak</h6>
				<ul class="list-unstyled small">
					<li class="mb-1"><i class="fas fa-map-marker-alt me-2"></i><?= $alamat_rs ? ($alamat_rs . ', ' . $kota_rs) : 'Jl. Kesehatan No. 1' ?></li>
					<li class="mb-1"><i class="fas fa-phone me-2"></i><?= $telp_rs ?: '(021) 1234-5678' ?></li>
					<li class="mb-1"><i class="fas fa-envelope me-2"></i><?= $email_rs ?: 'info@simrs.com' ?></li>
				</ul>
			</div>
		</div>
		<hr class="border-secondary my-3">
		<p class="text-center small mb-0">&copy; <?= date('Y') ?> <?= $nama_rs ?>. All rights reserved.</p>
	</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>