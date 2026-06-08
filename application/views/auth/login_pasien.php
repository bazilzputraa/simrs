<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login Pasien — <?= $nama_rs ?></title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
	<style>
		* { box-sizing: border-box; }
		body {
			font-family: 'Inter', -apple-system, sans-serif;
			background: #dcfce7;
			min-height: 100vh; display: flex; align-items: center;
			color: #0f172a; padding: 1rem;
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
		.form-control {
			font-size: .875rem; padding: .5rem .75rem;
			border: 1px solid #e2e8f0; border-radius: .5rem;
		}
		.form-control:focus { border-color: #16a34a; box-shadow: 0 0 0 2px rgba(22,163,74,.15); }
		.input-group-text {
			background: #f8fafc; border: 1px solid #e2e8f0;
			color: #94a3b8; font-size: .875rem; border-radius: .5rem 0 0 .5rem;
		}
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
		.alert-success { background: #f0fdf4; color: #166534; }
		a { color: #15803d; text-decoration: none; font-weight: 500; }
		a:hover { text-decoration: underline; }
		.footer-link { text-align: center; margin-top: 1.5rem; font-size: .8125rem; color: #64748b; }
	</style>
</head>
<body>
<div class="container">
	<div class="row justify-content-center">
		<div class="col-md-5 col-lg-4">
			<div class="card">
				<div class="card-header">
					<div class="logo"><i class="fas fa-user-plus"></i></div>
					<h4>Portal Pasien</h4>
					<p>Masuk untuk mengakses layanan</p>
				</div>
				<div class="card-body">
					<?php if ($this->session->flashdata('success_pasien')): ?>
					<div class="alert alert-success"><?= $this->session->flashdata('success_pasien') ?></div>
					<?php endif; ?>
					<?php if ($this->session->flashdata('error_pasien')): ?>
					<div class="alert alert-danger"><?= $this->session->flashdata('error_pasien') ?></div>
					<?php endif; ?>

					<?= form_open('auth/login_pasien') ?>
					<div class="mb-3">
						<label class="form-label">NIK</label>
						<div class="input-group">
							<span class="input-group-text"><i class="fas fa-id-card"></i></span>
							<input type="text" name="nik" class="form-control" placeholder="Masukkan NIK" required autofocus>
						</div>
					</div>
					<div class="mb-4">
						<label class="form-label">Password</label>
						<div class="input-group">
							<span class="input-group-text"><i class="fas fa-lock"></i></span>
							<input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
							<button class="btn btn-outline-secondary" type="button" onclick="togglePassword(this)"><i class="fas fa-eye"></i></button>
						</div>
					</div>
					<button type="submit" class="btn btn-primary w-100">
						<i class="fas fa-sign-in-alt me-2"></i>Masuk
					</button>
					<?= form_close() ?>

					<div class="footer-link">
						Belum punya akun? <a href="<?= site_url('auth/register_pasien') ?>">Daftar di sini</a>
					</div>
					<div class="footer-link">
						<a href="<?= site_url('beranda') ?>"><i class="fas fa-arrow-left me-1"></i>Kembali ke Beranda</a>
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