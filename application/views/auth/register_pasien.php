<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Daftar Pasien — <?= $nama_rs ?></title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
	<style>
		* { box-sizing: border-box; }
		body {
			font-family: 'Inter', -apple-system, sans-serif;
			background: #dcfce7;
			min-height: 100vh;
			color: #0f172a; padding: 2rem 1rem;
		}
		.card {
			border: none; border-radius: 1rem;
			box-shadow: 0 20px 60px rgba(0,0,0,.15);
		}
		.card-header {
			background: transparent; border-bottom: 1px solid #e2e8f0;
			padding: 2rem 2rem 1rem; text-align: center;
		}
		.card-header .logo {
			width: 64px; height: 64px;
			background: #16a34a;
			border-radius: 16px;
			display: inline-flex; align-items: center; justify-content: center;
			margin-bottom: .75rem;
		}
		.card-header .logo i { font-size: 1.75rem; color: #fff; }
		.card-header h4 { font-weight: 700; font-size: 1.25rem; letter-spacing: -.02em; }
		.card-header p { font-size: .8125rem; color: #64748b; margin-bottom: 0; }
		.card-body { padding: 1.5rem 2rem 2rem; }
		.form-label { font-size: .8125rem; font-weight: 500; color: #0f172a; margin-bottom: .25rem; }
		.form-control, .form-select {
			font-size: .875rem; padding: .5rem .75rem;
			border: 1px solid #e2e8f0; border-radius: .5rem;
		}
		.form-control:focus, .form-select:focus { border-color: #16a34a; box-shadow: 0 0 0 2px rgba(22,163,74,.15); }
		.btn {
			font-size: .875rem; font-weight: 600; padding: .625rem 1rem;
			border-radius: .5rem; transition: all .15s;
		}
		.btn-primary {
			background: #16a34a;
			border: none;
		}
		.btn-primary:hover { background: #15803d; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(22,163,74,.3); }
		.alert { border: none; border-radius: .5rem; font-size: .8125rem; padding: .75rem 1rem; }
		.alert-danger { background: #fef2f2; color: #991b1b; }
		a { color: #15803d; text-decoration: none; font-weight: 500; }
		a:hover { text-decoration: underline; }
		.text-muted-small { font-size: .75rem; color: #94a3b8; }
	</style>
</head>
<body>
<div class="container">
	<div class="row justify-content-center">
		<div class="col-md-8 col-lg-6">
			<div class="card">
				<div class="card-header">
					<div class="logo"><i class="fas fa-user-plus"></i></div>
					<h4>Daftar sebagai Pasien</h4>
					<p>Isi data diri untuk membuat akun</p>
				</div>
				<div class="card-body">
					<?php if ($this->session->flashdata('error')): ?>
					<div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
					<?php endif; ?>

					<?= form_open('auth/register_pasien') ?>
					<div class="row">
						<div class="col-md-6 mb-3">
							<label class="form-label">NIK <span class="text-danger">*</span></label>
							<input type="text" name="nik" class="form-control" maxlength="16" placeholder="16 digit" required>
							<div class="text-muted-small"><?= form_error('nik') ?></div>
						</div>
						<div class="col-md-6 mb-3">
							<label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
							<input type="text" name="nama" class="form-control" required>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4 mb-3">
							<label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
							<input type="text" name="tempat_lahir" class="form-control" required>
						</div>
						<div class="col-md-4 mb-3">
							<label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
							<input type="date" name="tanggal_lahir" class="form-control" required>
						</div>
						<div class="col-md-4 mb-3">
							<label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
							<select name="jenis_kelamin" class="form-select" required>
								<option value="">-- Pilih --</option>
								<option value="L">Laki-laki</option>
								<option value="P">Perempuan</option>
							</select>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6 mb-3">
							<label class="form-label">No. Telepon <span class="text-danger">*</span></label>
							<input type="tel" name="no_telp" class="form-control" required>
						</div>
						<div class="col-md-6 mb-3">
							<label class="form-label">Email</label>
							<input type="email" name="email" class="form-control">
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label">Alamat <span class="text-danger">*</span></label>
						<textarea name="alamat" class="form-control" rows="2" required></textarea>
					</div>
					<div class="row">
						<div class="col-md-4 mb-3">
							<label class="form-label">Golongan Darah</label>
							<select name="golongan_darah" class="form-select">
								<option value="">-- Pilih --</option>
								<option value="A">A</option>
								<option value="B">B</option>
								<option value="AB">AB</option>
								<option value="O">O</option>
							</select>
						</div>
						<div class="col-md-4 mb-3">
							<label class="form-label">Pekerjaan</label>
							<input type="text" name="pekerjaan" class="form-control">
						</div>
						<div class="col-md-4 mb-3">
							<label class="form-label">Status Pernikahan</label>
							<select name="status_pernikahan" class="form-select">
								<option value="">-- Pilih --</option>
								<option value="Belum Menikah">Belum Menikah</option>
								<option value="Menikah">Menikah</option>
								<option value="Cerai">Cerai</option>
							</select>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6 mb-3">
							<label class="form-label">Nama Ibu Kandung</label>
							<input type="text" name="nama_ibu" class="form-control">
						</div>
						<div class="col-md-6 mb-3">
							<label class="form-label">Asuransi</label>
							<input type="text" name="asuransi" class="form-control" placeholder="BPJS / swasta">
						</div>
					</div>
					<hr>
					<div class="row">
						<div class="col-md-6 mb-3">
							<label class="form-label">Password <span class="text-danger">*</span></label>
							<div class="input-group">
								<input type="password" name="password" class="form-control" minlength="6" required>
								<button class="btn btn-outline-secondary" type="button" onclick="togglePassword(this)"><i class="fas fa-eye"></i></button>
							</div>
							<div class="text-muted-small">Minimal 6 karakter</div>
						</div>
						<div class="col-md-6 mb-3">
							<label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
							<div class="input-group">
								<input type="password" name="password_confirm" class="form-control" required>
								<button class="btn btn-outline-secondary" type="button" onclick="togglePassword(this)"><i class="fas fa-eye"></i></button>
							</div>
						</div>
					</div>
					<button type="submit" class="btn btn-primary w-100">
						<i class="fas fa-user-plus me-2"></i>Daftar
					</button>
					<?= form_close() ?>

					<div class="text-center mt-3">
						<small class="text-muted">Sudah punya akun? <a href="<?= site_url('auth/login_pasien') ?>">Masuk di sini</a></small>
					</div>
					<div class="text-center mt-1">
						<small><a href="<?= site_url('beranda') ?>"><i class="fas fa-arrow-left me-1"></i>Kembali ke Beranda</a></small>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
function togglePassword(btn) {
	var input = btn.parentElement.querySelector('.form-control');
	if (input.type === 'password') { input.type = 'text'; btn.innerHTML = '<i class="fas fa-eye-slash"></i>'; }
	else { input.type = 'password'; btn.innerHTML = '<i class="fas fa-eye"></i>'; }
}
</script>
</body>
</html>