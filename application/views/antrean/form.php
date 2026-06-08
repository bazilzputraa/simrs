<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Ambil Antrean — <?= $nama_rs ?></title>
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
		.form-label { font-size: .8125rem; font-weight: 500; margin-bottom: .25rem; }
		.form-control, .form-select { font-size: .875rem; padding: .5rem .75rem; border: 1px solid #e2e8f0; border-radius: .5rem; }
		.form-control:focus, .form-select:focus { border-color: #16a34a; box-shadow: 0 0 0 2px rgba(22,163,74,.15); }
		.btn-primary { background: #16a34a; border: none; border-radius: .5rem; font-weight: 600; padding: .625rem 1rem; width: 100%; }
		.btn-primary:hover { background: #15803d; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(22,163,74,.3); }
		.text-muted-small { font-size: .75rem; color: #94a3b8; }
		a { color: #15803d; text-decoration: none; font-weight: 500; }
	</style>
</head>
<body>
<div class="container">
	<div class="row justify-content-center">
		<div class="col-md-6">
			<div class="card">
				<div class="card-header">
					<div class="icon"><i class="fas fa-clock"></i></div>
					<h4>Ambil Antrean</h4>
					<p class="text-muted small mb-0">Isi data untuk mengambil nomor antrean</p>
				</div>
				<div class="card-body">
					<?php if ($this->session->flashdata('error_antrean')): ?>
					<div class="alert alert-danger"><?= $this->session->flashdata('error_antrean') ?></div>
					<?php endif; ?>

					<?= form_open('antrean/ambil') ?>
					<div class="mb-3">
						<label class="form-label">NIK <span class="text-danger">*</span></label>
						<input type="text" name="nik" class="form-control" maxlength="16" placeholder="16 digit NIK" required>
						<div class="text-muted-small"><?= form_error('nik') ?></div>
					</div>
					<div class="mb-3">
						<label class="form-label">Poli Tujuan <span class="text-danger">*</span></label>
						<select name="poli_id" class="form-select" required>
							<option value="">-- Pilih Poli --</option>
							<?php foreach ($poli as $p): ?>
							<option value="<?= $p->id ?>"><?= $p->nama ?> (<?= $p->kode ?>)</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label">Dokter (opsional)</label>
						<select name="dokter_id" class="form-select">
							<option value="">-- Pilih Dokter --</option>
						</select>
						<div class="text-muted-small">Pilih poli terlebih dahulu untuk memfilter dokter</div>
					</div>
					<div class="mb-3">
						<label class="form-label">Cara Bayar</label>
						<select name="cara_bayar" class="form-select">
							<option value="umum">Umum</option>
							<option value="bpjs">BPJS</option>
							<option value="asuransi">Asuransi</option>
							<option value="tunai">Tunai</option>
						</select>
					</div>
					<div class="mb-4">
						<label class="form-label">Keluhan <span class="text-danger">*</span></label>
						<textarea name="keluhan" class="form-control" rows="3" placeholder="Jelaskan keluhan Anda" required></textarea>
					</div>
					<button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane me-2"></i>Ambil Antrean</button>
					<?= form_close() ?>
					<div class="text-center mt-3">
						<small><a href="<?= site_url('antrean') ?>"><i class="fas fa-arrow-left me-1"></i>Kembali</a></small>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
$(function() {
	$('select[name="poli_id"]').on('change', function() {
		var poli_id = $(this).val();
		var $dokter = $('select[name="dokter_id"]');
		$dokter.html('<option value="">-- Pilih Dokter --</option>');
		if (poli_id) {
			$.getJSON('<?= site_url('antrean/dokter_by_poli') ?>', { poli_id: poli_id }, function(data) {
				$.each(data, function(i, d) {
					$dokter.append('<option value="' + d.id + '">' + d.nama + '</option>');
				});
			});
		}
	});
});
</script>
</body>
</html>