<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Konsultasi — <?= $nama_rs ?></title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
	<style>
		* { box-sizing: border-box; }
		body { font-family: Inter, sans-serif; color: #0f172a; background: #f8fafc; padding-bottom: 68px; }
		@media (min-width: 768px) { body { padding-bottom: 0; } }
		.navbar { background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,.05); }
		.navbar-brand { font-weight: 700; color: #16a34a; font-size: .95rem; }
		@media (min-width: 768px) { .navbar-brand { font-size: 1.1rem; } }
		.sidebar { background: #fff; border-right: 1px solid #e2e8f0; min-height: calc(100vh - 56px); }
		.sidebar .nav-link { color: #475569; font-weight: 500; font-size: .875rem; padding: .625rem 1rem; border-radius: .375rem; }
		.sidebar .nav-link:hover, .sidebar .nav-link.active { background: #f0fdf4; color: #16a34a; }
		.sidebar .nav-link i { width: 1.25rem; }
		.content { padding: .75rem; }
		@media (min-width: 768px) { .content { padding: 1.5rem; } }
		.card { border: 1px solid #e2e8f0; border-radius: .65rem; box-shadow: none; }
		@media (min-width: 768px) { .card { border-radius: .75rem; } }
		.card-header { background: transparent; border-bottom: 1px solid #e2e8f0; font-weight: 600; padding: .6rem .75rem; font-size: .8rem; }
		@media (min-width: 768px) { .card-header { padding: .75rem 1rem; font-size: .875rem; } }
		.pesan-card { border-left: 3px solid #16a34a; }
		.pesan-card.dibalas { border-left-color: #0ea5e9; }
		.pesan-meta { font-size: .7rem; color: #94a3b8; }
		@media (min-width: 768px) { .pesan-meta { font-size: .75rem; } }
		.balasan-box { background: #f0fdf4; border-radius: .5rem; padding: .65rem; margin-top: .5rem; }
		@media (min-width: 768px) { .balasan-box { padding: .75rem; } }
		.balasan-box .label { font-size: .7rem; font-weight: 600; color: #16a34a; }
		@media (min-width: 768px) { .balasan-box .label { font-size: .75rem; } }
		.form-label { font-size: .75rem; font-weight: 500; }
		.form-control, .form-select { font-size: .8125rem; }
		/* ── Bottom nav (mobile) ── */
		.bottom-nav { position: fixed; bottom: 0; left: 0; right: 0; z-index: 1050; background: #fff; border-top: 1px solid #e2e8f0; display: flex; padding: .375rem 0; padding-bottom: max(.375rem,env(safe-area-inset-bottom)); }
		@media (min-width: 768px) { .bottom-nav { display: none; } }
		.bottom-nav a { flex: 1; text-align: center; color: #94a3b8; font-size: .6rem; text-decoration: none; padding: .2rem 0; transition: color .15s; position: relative; }
		.bottom-nav a i { display: block; font-size: 1.1rem; margin-bottom: 2px; }
		.bottom-nav a.active, .bottom-nav a:active { color: #16a34a; }
		.bottom-nav a.antrean-nav { color: #fff; position: relative; top: -12px; display: inline-flex; align-items: center; justify-content: center; flex-direction: column; width: 52px; height: 52px; background: #16a34a; border-radius: 50%; box-shadow: 0 4px 14px rgba(22,163,74,.5); flex: none; margin: 0 auto; }
		.bottom-nav a.antrean-nav i { font-size: 1.3rem; margin-bottom: 0; line-height: 1; }
		.bottom-nav a.antrean-nav span { font-weight: 700; font-size: .55rem; color: #fff; line-height: 1; margin-top: 1px; }
		.bottom-nav a.antrean-nav:active { transform: scale(.95); }
	</style>
</head>
<body>
<nav class="navbar navbar-expand-md">
	<div class="container-fluid px-3 px-md-4">
		<a class="navbar-brand" href="<?= site_url('pasien_portal') ?>"><i class="fas fa-hospital me-2"></i><?= $nama_rs ?></a>
		<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navKonsul"><span class="navbar-toggler-icon"></span></button>
		<div class="collapse navbar-collapse" id="navKonsul">
			<ul class="navbar-nav ms-auto align-items-md-center gap-2">
				<li class="nav-item"><span class="nav-link small text-muted"><i class="fas fa-user me-1"></i><?= $this->session->userdata('pasien_nama') ?></span></li>
				<li class="nav-item"><a href="<?= site_url('pasien_portal/keluar') ?>" class="btn btn-outline-danger btn-sm w-100 w-md-auto"><i class="fas fa-sign-out-alt me-1"></i>Keluar</a></li>
			</ul>
		</div>
	</div>
</nav>
<div class="container-fluid">
	<div class="row">
		<div class="col-md-3 col-lg-2 sidebar p-3 d-none d-md-block">
			<a href="<?= site_url('pasien_portal') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
			<a href="<?= site_url('pasien_portal/profil') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-user"></i>Profil</a>
			<a href="<?= site_url('pasien_portal/konsultasi') ?>" class="nav-link d-flex align-items-center gap-2 active"><i class="fas fa-comments"></i>Konsultasi</a>
			<a href="<?= site_url('pasien_portal/antrean') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-clock"></i>Antrean</a>
			<a href="<?= site_url('pasien_portal/jadwal_dokter') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-calendar-alt"></i>Jadwal Dokter</a>
		</div>

		<div class="col-md-9 col-lg-10 ms-auto content">
			<?php if ($this->session->flashdata('success')): ?>
			<div class="alert alert-success alert-dismissible"><?= $this->session->flashdata('success') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
			<?php endif; ?>

			<div class="d-flex align-items-center justify-content-between mb-4">
				<h5 class="fw-bold mb-0"><i class="fas fa-comments me-2"></i>e-Konsultasi</h5>
				<button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#formKirim"><i class="fas fa-plus me-1"></i>Pesan Baru</button>
			</div>

			<div class="collapse mb-4" id="formKirim">
				<div class="card">
					<div class="card-header"><i class="fas fa-pen me-2"></i>Kirim Pesan ke Dokter</div>
					<div class="card-body">
						<form method="post" action="<?= site_url('pasien_portal/konsultasi_kirim') ?>">
							<div class="mb-3">
								<label class="form-label">Pilih Dokter</label>
								<select name="dokter_id" class="form-select" required>
									<option value="">— Pilih Dokter —</option>
									<?php foreach ($dokter as $d): ?>
									<option value="<?= $d->id ?>"><?= $d->nama ?> (<?= $d->spesialisasi ?? 'Dokter Umum' ?>)</option>
									<?php endforeach; ?>
								</select>
							</div>
							<div class="mb-3">
								<label class="form-label">Pesan</label>
								<textarea name="pesan" class="form-control" rows="4" minlength="10" placeholder="Tulis keluhan atau pertanyaan Anda..." required></textarea>
							</div>
							<button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane me-1"></i>Kirim</button>
						</form>
					</div>
				</div>
			</div>

			<?php if ($konsultasi): ?>
			<div class="row g-3">
				<?php foreach ($konsultasi as $k): ?>
				<div class="col-12">
					<div class="card pesan-card <?= $k->status == 'dibalas' ? 'dibalas' : '' ?>">
						<div class="card-body">
							<div class="d-flex justify-content-between align-items-start">
								<div>
									<h6 class="fw-semibold mb-1"><?= $k->dokter_nama ?></h6>
									<small class="text-muted"><?= $k->spesialisasi ?? '' ?></small>
								</div>
								<div class="text-end">
									<?php if ($k->status == 'dibalas'): ?>
									<span class="badge bg-success">Dibalas</span>
									<?php elseif ($k->balasan_pasien): ?>
									<span class="badge bg-info text-dark">Menunggu</span>
									<?php else: ?>
									<span class="badge bg-warning text-dark">Menunggu</span>
									<?php endif; ?>
									<div class="pesan-meta mt-1"><?= format_tanggal($k->tgl_kirim) ?></div>
								</div>
							</div>
							<p class="mb-0 mt-2 small"><?= nl2br($k->pesan) ?></p>

							<?php if ($k->balasan_pasien): ?>
							<div class="balasan-box" style="background:#e0f2fe;border-left:3px solid #0ea5e9;">
								<div class="label" style="color:#0ea5e9;"><i class="fas fa-reply me-1"></i>Balasan Anda</div>
								<p class="mb-0 small mt-1"><?= nl2br($k->balasan_pasien) ?></p>
								<div class="pesan-meta mt-1"><?= format_tanggal($k->tgl_balas_pasien) ?></div>
							</div>
							<?php endif; ?>

							<?php if ($k->balasan): ?>
							<div class="balasan-box">
								<div class="label"><i class="fas fa-reply me-1"></i>Balasan Dokter</div>
								<p class="mb-0 small mt-1"><?= nl2br($k->balasan) ?></p>
								<div class="pesan-meta mt-1"><?= format_tanggal($k->tgl_balas) ?></div>
							</div>
							<form method="post" action="<?= site_url('pasien_portal/konsultasi_balas') ?>" class="mt-2">
								<input type="hidden" name="id" value="<?= $k->id ?>">
								<div class="input-group input-group-sm">
									<input type="text" name="pesan" class="form-control" placeholder="Ketik balasan Anda..." minlength="5" required>
									<button class="btn btn-primary" type="submit"><i class="fas fa-paper-plane"></i></button>
								</div>
								<?= form_error('pesan', '<div class="small text-danger mt-1">', '</div>') ?>
							</form>
							<?php elseif ($k->status == 'menunggu' && !$k->balasan_pasien): ?>
							<div class="small text-muted mt-2"><i class="fas fa-clock me-1"></i>Menunggu balasan dokter...</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
			<?php else: ?>
			<div class="text-center py-5 text-muted">
				<i class="fas fa-comments" style="font-size: 3rem; opacity: .3; margin-bottom: 1rem; display: block;"></i>
				<p>Belum ada konsultasi. Kirim pesan baru untuk berkonsultasi dengan dokter.</p>
			</div>
			<?php endif; ?>
		</div>
	</div>
</div>

<nav class="bottom-nav">
	<a href="<?= site_url('pasien_portal') ?>"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
	<a href="<?= site_url('pasien_portal/profil') ?>"><i class="fas fa-user"></i>Profil</a>
	<a href="<?= site_url('pasien_portal/antrean') ?>" class="antrean-nav"><i class="fas fa-clock"></i><span>Antrean</span></a>
	<a href="<?= site_url('pasien_portal/konsultasi') ?>" class="active"><i class="fas fa-comments"></i>Konsultasi</a>
	<a href="<?= site_url('pasien_portal/jadwal_dokter') ?>"><i class="fas fa-calendar-alt"></i>Jadwal</a>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
