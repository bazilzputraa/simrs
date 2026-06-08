<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Antrean Berhasil — <?= $nama_rs ?></title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
	<style>
		* { box-sizing: border-box; }
		body { font-family: 'Inter', sans-serif; color: #0f172a; background: #f8fafc; min-height: 100vh; display: flex; align-items: center; padding: 2rem 1rem; }
		.card { border: none; border-radius: 1rem; box-shadow: 0 20px 60px rgba(0,0,0,.08); }
		.success-icon { width: 80px; height: 80px; background: #f0fdf4; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem; }
		.success-icon i { font-size: 2.5rem; color: #16a34a; }
		.no-antrean { font-size: 2.5rem; font-weight: 800; letter-spacing: -.02em; color: #16a34a; background: #f0fdf4; padding: .5rem 1.5rem; border-radius: .75rem; display: inline-block; margin: .5rem 0; }
		.detail-item { display: flex; justify-content: space-between; padding: .5rem 0; border-bottom: 1px solid #f1f5f9; font-size: .875rem; }
		.detail-item:last-child { border-bottom: none; }
		.detail-label { color: #64748b; }
		.detail-value { font-weight: 600; }
		.btn-primary { background: #16a34a; border: none; border-radius: .5rem; font-weight: 600; }
		.btn-primary:hover { background: #15803d; }
	</style>
</head>
<body>
<div class="container">
	<div class="row justify-content-center">
		<div class="col-md-5">
			<div class="card text-center">
				<div class="card-body p-4">
					<div class="success-icon"><i class="fas fa-check-circle"></i></div>
					<h4 class="fw-bold mb-1">Antrean Berhasil!</h4>
					<p class="text-muted small mb-3">Simpan nomor antrean Anda</p>
					<div class="no-antrean"><?= $no_antrean ?></div>
					<hr>
					<div class="text-start">
						<div class="detail-item"><span class="detail-label">Nama</span><span class="detail-value"><?= $pasien->nama ?></span></div>
						<div class="detail-item"><span class="detail-label">Poli</span><span class="detail-value"><?= $poli_nama ?></span></div>
						<div class="detail-item"><span class="detail-label">Tanggal</span><span class="detail-value"><?= date('d/m/Y H:i') ?></span></div>
						<div class="detail-item"><span class="detail-label">Status</span><span class="detail-value"><span class="badge bg-warning text-dark">Menunggu</span></span></div>
					</div>
					<hr>
					<p class="small text-muted">Silakan datang ke poli tujuan dan tunjukkan nomor antrean ini</p>
					<div class="d-grid gap-2">
						<a href="<?= site_url('antrean') ?>" class="btn btn-primary"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
						<a href="<?= site_url('beranda') ?>" class="btn btn-outline-secondary">Ke Beranda</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
window.onload = function() { window.print(); };
</script>
</body>
</html>