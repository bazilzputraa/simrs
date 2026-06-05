<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Profil — SIMRS</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
	<style>
		* { box-sizing: border-box; }
		body { font-family: 'Inter', sans-serif; color: #0f172a; background: #f8fafc; }
		.navbar { background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,.05); }
		.navbar-brand { font-weight: 700; color: #16a34a; }
		.sidebar { background: #fff; border-right: 1px solid #e2e8f0; min-height: calc(100vh - 56px); }
		.sidebar .nav-link { color: #475569; font-weight: 500; font-size: .875rem; padding: .625rem 1rem; border-radius: .375rem; }
		.sidebar .nav-link:hover, .sidebar .nav-link.active { background: #f0fdf4; color: #16a34a; }
		.sidebar .nav-link i { width: 1.25rem; }
		.content { padding: 1.5rem; }
		.card { border: 1px solid #e2e8f0; border-radius: .75rem; }
		.card-header { background: transparent; border-bottom: 1px solid #e2e8f0; font-weight: 600; }
		.form-label { font-size: .8125rem; font-weight: 500; }
		.form-control, .form-select { font-size: .875rem; border: 1px solid #e2e8f0; border-radius: .5rem; }
		.form-control:focus { border-color: #16a34a; box-shadow: 0 0 0 2px rgba(22,163,74,.15); }
		.btn-primary { background: #16a34a; border: none; border-radius: .5rem; font-weight: 600; }
		.btn-primary:hover { background: #15803d; }
	</style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
	<div class="container-fluid px-4">
		<a class="navbar-brand" href="<?= site_url('pasien_portal') ?>"><i class="fas fa-hospital me-2"></i>SIMRS — Portal Pasien</a>
		<div class="d-flex align-items-center gap-3">
			<span class="small text-muted"><i class="fas fa-user me-1"></i><?= $this->session->userdata('pasien_nama') ?></span>
			<a href="<?= site_url('pasien_portal/keluar') ?>" class="btn btn-outline-danger btn-sm"><i class="fas fa-sign-out-alt me-1"></i>Keluar</a>
		</div>
	</div>
</nav>
<div class="container-fluid">
	<div class="row">
		<div class="col-md-3 col-lg-2 sidebar p-3 d-none d-md-block">
			<a href="<?= site_url('pasien_portal') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
			<a href="<?= site_url('pasien_portal/profil') ?>" class="nav-link d-flex align-items-center gap-2 active"><i class="fas fa-user"></i>Profil</a>
			<a href="<?= site_url('antrean/ambil') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-clock"></i>Ambil Antrean</a>
			<a href="<?= site_url('beranda') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-home"></i>Beranda</a>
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
							<input type="password" name="password" class="form-control" minlength="6" placeholder="Kosongkan jika tidak ingin ganti">
						</div>
						<div class="col-md-6 mb-3">
							<label class="form-label">Konfirmasi Password</label>
							<input type="password" name="password_confirm" class="form-control" placeholder="Konfirmasi password baru">
						</div>
					</div>
					<button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Simpan Perubahan</button>
					<?= form_close() ?>
				</div>
			</div>
		</div>
	</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>