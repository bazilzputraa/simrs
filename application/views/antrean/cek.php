<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Cek Antrean — <?= $nama_rs ?></title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
	<style>
		* { box-sizing: border-box; }
		body { font-family: 'Inter', sans-serif; color: #0f172a; background: #f8fafc; min-height: 100vh; display: flex; align-items: center; padding: 2rem 1rem; }
		.card { border: none; border-radius: 1rem; box-shadow: 0 20px 60px rgba(0,0,0,.08); }
		.card-header { background: transparent; border-bottom: 1px solid #e2e8f0; padding: 2rem 2rem 1.25rem; text-align: center; }
		.card-header .icon { width: 56px; height: 56px; background: #16a34a; border-radius: 14px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: .75rem; }
		.card-header .icon i { font-size: 1.5rem; color: #fff; }
		.card-header h4 { font-weight: 700; }
		.card-body { padding: 1.5rem 2rem 2rem; }
		.form-label { font-size: .8125rem; font-weight: 500; }
		.form-control { font-size: .875rem; padding: .5rem .75rem; border: 1px solid #e2e8f0; border-radius: .5rem; }
		.form-control:focus { border-color: #16a34a; box-shadow: 0 0 0 2px rgba(22,163,74,.15); }
		.btn-primary { background: #16a34a; border: none; border-radius: .5rem; font-weight: 600; }
		.btn-primary:hover { background: #15803d; }
		.detail-item { display: flex; justify-content: space-between; padding: .5rem 0; border-bottom: 1px solid #f1f5f9; font-size: .875rem; }
		.detail-item:last-child { border-bottom: none; }
		.detail-label { color: #64748b; }
		.detail-value { font-weight: 600; }
		a { color: #15803d; text-decoration: none; font-weight: 500; }
	</style>
</head>
<body>
<div class="container">
	<div class="row justify-content-center">
		<div class="col-md-5">
			<div class="card">
				<div class="card-header">
					<div class="icon"><i class="fas fa-search"></i></div>
					<h4>Cek Status Antrean</h4>
					<p class="text-muted small mb-0">Masukkan nomor registrasi untuk mengecek status</p>
				</div>
				<div class="card-body">
					<?= form_open('antrean/cek', ['method' => 'GET']) ?>
					<div class="mb-3">
						<label class="form-label">No. Registrasi</label>
						<input type="text" name="no_registrasi" class="form-control" placeholder="Contoh: REG-20250101-0001" required>
					</div>
					<button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-2"></i>Cek Status</button>
					<?= form_close() ?>

					<?php if (isset($registrasi)): ?>
					<hr>
					<div class="text-start">
						<div class="detail-item"><span class="detail-label">No. Registrasi</span><span class="detail-value"><?= $registrasi->no_registrasi ?></span></div>
						<div class="detail-item"><span class="detail-label">Pasien</span><span class="detail-value"><?= $registrasi->pasien_nama ?></span></div>
						<div class="detail-item"><span class="detail-label">Poli</span><span class="detail-value"><?= $registrasi->poli_nama ?? '-' ?></span></div>
						<div class="detail-item"><span class="detail-label">Tanggal</span><span class="detail-value"><?= format_tanggal_singkat($registrasi->tgl_daftar) ?></span></div>
						<div class="detail-item">
							<span class="detail-label">Status</span>
							<span class="detail-value"><?= status_badge($registrasi->status) ?></span>
						</div>
					</div>
					<?php elseif (isset($not_found)): ?>
					<hr>
					<div class="alert alert-danger text-center mb-0">Nomor registrasi tidak ditemukan</div>
					<?php endif; ?>

					<div class="text-center mt-3">
						<small><a href="<?= site_url('antrean') ?>"><i class="fas fa-arrow-left me-1"></i>Kembali</a></small>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</body>
</html>