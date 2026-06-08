<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Profil — <?= $nama_rs ?></title>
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
		.navbar .btn { font-size: .75rem; padding: .3rem .5rem; }
		.sidebar { background: #fff; border-right: 1px solid #e2e8f0; min-height: calc(100vh - 56px); }
		.sidebar .nav-link { color: #475569; font-weight: 500; font-size: .875rem; padding: .625rem 1rem; border-radius: .375rem; }
		.sidebar .nav-link:hover, .sidebar .nav-link.active { background: #f0fdf4; color: #16a34a; }
		.sidebar .nav-link i { width: 1.25rem; }
		.content { padding: .75rem; }
		@media (min-width: 768px) { .content { padding: 1.5rem; } }
		.card { border: 1px solid #e2e8f0; border-radius: .65rem; }
		@media (min-width: 768px) { .card { border-radius: .75rem; } }
		.card-header { background: transparent; border-bottom: 1px solid #e2e8f0; font-weight: 600; padding: .6rem .75rem; font-size: .8rem; }
		@media (min-width: 768px) { .card-header { padding: .75rem 1rem; font-size: .875rem; } }
		.form-label { font-size: .75rem; font-weight: 500; margin-bottom: .15rem; }
		@media (min-width: 768px) { .form-label { font-size: .8125rem; } }
		.form-control, .form-select { font-size: .8125rem; border: 1px solid #e2e8f0; border-radius: .5rem; }
		.form-control:focus { border-color: #16a34a; box-shadow: 0 0 0 2px rgba(22,163,74,.15); }
		.btn-primary { background: #16a34a; border: none; border-radius: .5rem; font-weight: 600; }
		.btn-primary:hover { background: #15803d; }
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
		<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navProfil"><span class="navbar-toggler-icon"></span></button>
		<div class="collapse navbar-collapse" id="navProfil">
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
			<a href="<?= site_url('pasien_portal/profil') ?>" class="nav-link d-flex align-items-center gap-2 active"><i class="fas fa-user"></i>Profil</a>
			<a href="<?= site_url('pasien_portal/konsultasi') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-comments"></i>Konsultasi</a>
			<a href="<?= site_url('pasien_portal/antrean') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-clock"></i>Antrean</a>
			<a href="<?= site_url('pasien_portal/jadwal_dokter') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-calendar-alt"></i>Jadwal Dokter</a>
		</div>
		<div class="col-md-9 col-lg-10 ms-auto content">
			<?php if ($this->session->flashdata('success_profil')): ?>
			<div class="alert alert-success"><?= $this->session->flashdata('success_profil') ?></div>
			<?php endif; ?>

			<div class="card">
				<div class="card-header"><i class="fas fa-user me-2"></i>Data Diri</div>
				<div class="card-body">
					<?= form_open('pasien_portal/profil') ?>
					<div class="row">
						<div class="col-md-6 mb-3">
							<label class="form-label">No. RM</label>
							<input type="text" class="form-control" value="<?= $pasien->no_rm ?>" readonly>
						</div>
						<div class="col-md-6 mb-3">
							<label class="form-label">NIK</label>
							<input type="text" class="form-control" value="<?= $pasien->nik ?>" readonly>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6 mb-3">
							<label class="form-label">Nama Lengkap</label>
							<input type="text" class="form-control" value="<?= $pasien->nama ?>" readonly>
						</div>
						<div class="col-md-3 mb-3">
							<label class="form-label">Tempat Lahir</label>
							<input type="text" class="form-control" value="<?= $pasien->tempat_lahir ?? '-' ?>" readonly>
						</div>
						<div class="col-md-3 mb-3">
							<label class="form-label">Tanggal Lahir</label>
							<input type="text" class="form-control" value="<?= format_tanggal_singkat($pasien->tanggal_lahir) ?>" readonly>
						</div>
					</div>
					<div class="row">
						<div class="col-md-3 mb-3">
							<label class="form-label">Jenis Kelamin</label>
							<input type="text" class="form-control" value="<?= $pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' ?>" readonly>
						</div>
						<div class="col-md-3 mb-3">
							<label class="form-label">Gol. Darah</label>
							<input type="text" class="form-control" value="<?= $pasien->golongan_darah ?? '-' ?>" readonly>
						</div>
						<div class="col-md-3 mb-3">
							<label class="form-label">Status Nikah</label>
							<input type="text" class="form-control" value="<?= $pasien->status_pernikahan ?? '-' ?>" readonly>
						</div>
						<div class="col-md-3 mb-3">
							<label class="form-label">Nama Ibu</label>
							<input type="text" class="form-control" value="<?= $pasien->nama_ibu ?? '-' ?>" readonly>
						</div>
					</div>
					<hr>
					<h6 class="fw-semibold mb-3">Data yang bisa diubah</h6>
					<div class="row">
						<div class="col-md-6 mb-3">
							<label class="form-label">No. Telepon</label>
							<input type="tel" name="no_telp" class="form-control" value="<?= $pasien->no_telp ?>">
						</div>
						<div class="col-md-6 mb-3">
							<label class="form-label">Email</label>
							<input type="email" name="email" class="form-control" value="<?= $pasien->email ?>">
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label">Alamat</label>
						<textarea name="alamat" class="form-control" rows="2"><?= $pasien->alamat ?></textarea>
					</div>
					<div class="row">
						<div class="col-md-6 mb-3">
							<label class="form-label">Pekerjaan</label>
							<input type="text" name="pekerjaan" class="form-control" value="<?= $pasien->pekerjaan ?>">
						</div>
						<div class="col-md-6 mb-3">
							<label class="form-label">Asuransi</label>
							<input type="text" class="form-control" value="<?= $pasien->asuransi ?? '-' ?>" readonly>
						</div>
					</div>
					<hr>
					<h6 class="fw-semibold mb-3">Ganti Password (opsional)</h6>
					<div class="row">
						<div class="col-md-6 mb-3">
							<label class="form-label">Password Baru</label>
							<div class="input-group">
								<input type="password" name="password" class="form-control" minlength="6" placeholder="Kosongkan jika tidak ingin ganti">
								<button class="btn btn-outline-secondary" type="button" onclick="togglePassword(this)"><i class="fas fa-eye"></i></button>
							</div>
						</div>
						<div class="col-md-6 mb-3">
							<label class="form-label">Konfirmasi Password</label>
							<div class="input-group">
								<input type="password" name="password_confirm" class="form-control" placeholder="Konfirmasi password baru">
								<button class="btn btn-outline-secondary" type="button" onclick="togglePassword(this)"><i class="fas fa-eye"></i></button>
							</div>
						</div>
					</div>
					<button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Simpan Perubahan</button>
					<?= form_close() ?>
				</div>
			</div>
		</div>
	</div>
</div>
<nav class="bottom-nav">
	<a href="<?= site_url('pasien_portal') ?>"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
	<a href="<?= site_url('pasien_portal/profil') ?>" class="active"><i class="fas fa-user"></i>Profil</a>
	<a href="<?= site_url('pasien_portal/antrean') ?>" class="antrean-nav"><i class="fas fa-clock"></i><span>Antrean</span></a>
	<a href="<?= site_url('pasien_portal/konsultasi') ?>"><i class="fas fa-comments"></i>Konsultasi</a>
	<a href="<?= site_url('pasien_portal/jadwal_dokter') ?>"><i class="fas fa-calendar-alt"></i>Jadwal</a>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePassword(btn) {
	var input = btn.parentElement.querySelector('.form-control');
	if (input.type === 'password') { input.type = 'text'; btn.innerHTML = '<i class="fas fa-eye-slash"></i>'; }
	else { input.type = 'password'; btn.innerHTML = '<i class="fas fa-eye"></i>'; }
}
</script>
</body>
</html>