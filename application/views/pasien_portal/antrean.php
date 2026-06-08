<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Antrean — <?= $nama_rs ?></title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
		.form-label { font-size: .75rem; font-weight: 500; }
		@media (min-width: 768px) { .form-label { font-size: .8125rem; } }
		.form-control, .form-select { font-size: .8125rem; border: 1px solid #e2e8f0; border-radius: .5rem; }
		.form-control:focus, .form-select:focus { border-color: #16a34a; box-shadow: 0 0 0 2px rgba(22,163,74,.15); }
		.btn-primary { background: #16a34a; border: none; border-radius: .5rem; font-weight: 600; }
		.btn-primary:hover { background: #15803d; }
		.btn-outline-primary { border-radius: .5rem; font-weight: 600; border-color: #16a34a; color: #16a34a; }
		.btn-outline-primary:hover { background: #16a34a; border-color: #16a34a; color: #fff; }
		.table > :not(caption) > * > * { vertical-align: middle; font-size: .75rem; padding: .4rem .5rem; }
		@media (min-width: 768px) { .table > :not(caption) > * > * { font-size: .8125rem; padding: .5rem .75rem; } }
		.antrean-hero { background: linear-gradient(135deg,#14532d,#16a34a); color: #fff; border-radius: .75rem; padding: 1.5rem; text-align: center; }
		@media (min-width: 768px) { .antrean-hero { border-radius: 1rem; padding: 2rem; } }
		.antrean-hero .nomor { font-size: 2.5rem; font-weight: 800; letter-spacing: -.02em; }
		@media (min-width: 768px) { .antrean-hero .nomor { font-size: 3rem; } }
		.antrean-hero .status-label { background: rgba(255,255,255,.2); border-radius: 999px; padding: .25rem 1rem; display: inline-block; font-size: .75rem; font-weight: 600; }
		.antrean-hero .detail { font-size: .8125rem; opacity: .85; }
		.form-card { max-width: 480px; margin: 0 auto; }
		/* ── Bottom nav ── */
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
		<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navAntrean"><span class="navbar-toggler-icon"></span></button>
		<div class="collapse navbar-collapse" id="navAntrean">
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
			<a href="<?= site_url('pasien_portal/konsultasi') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-comments"></i>Konsultasi</a>
			<a href="<?= site_url('pasien_portal/antrean') ?>" class="nav-link d-flex align-items-center gap-2 active"><i class="fas fa-clock"></i>Antrean</a>
			<a href="<?= site_url('pasien_portal/jadwal_dokter') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-calendar-alt"></i>Jadwal Dokter</a>
		</div>

		<div class="col-md-9 col-lg-10 ms-auto content">
			<?php if ($this->session->flashdata('success')): ?>
			<div class="alert alert-success alert-dismissible"><?= $this->session->flashdata('success') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
			<?php endif; ?>
			<?php if ($this->session->flashdata('error')): ?>
			<div class="alert alert-danger alert-dismissible"><?= $this->session->flashdata('error') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
			<?php endif; ?>

			<?php if (isset($antrean_aktif) && $antrean_aktif): ?>
			<div class="antrean-hero mb-4">
				<div class="status-label mb-2">Antrean Aktif</div>
				<div class="nomor"><?= $antrean_aktif->no_antrean ?></div>
				<p class="detail mt-2 mb-1"><?= $antrean_aktif->poli_nama ?> · <?= format_tanggal_singkat($antrean_aktif->tgl_daftar) ?></p>
				<div class="detail">Status: <?= status_badge($antrean_aktif->status) ?></div>
				<?php if ($antrean_aktif->status == 'menunggu'): ?>
				<a href="<?= site_url('pasien_portal/batal_antrean/' . $antrean_aktif->id) ?>" class="btn btn-sm btn-outline-light mt-3" onclick="return confirm('Yakin ingin membatalkan antrean?')"><i class="fas fa-times me-1"></i>Batalkan</a>
				<?php endif; ?>
			</div>
			<?php endif; ?>

			<div class="form-card">
				<div class="card">
					<div class="card-header text-center">
						<i class="fas fa-clock d-block mb-1" style="font-size: 1.5rem; color: #16a34a;"></i>
						<span>Ambil Antrean Baru</span>
					</div>
					<div class="card-body">
						<?= form_open('pasien_portal/antrean_ambil') ?>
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
							<div class="small text-muted mt-1">Pilih poli terlebih dahulu</div>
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
						<div class="mb-3">
							<label class="form-label">Keluhan <span class="text-danger">*</span></label>
							<textarea name="keluhan" class="form-control" rows="3" placeholder="Jelaskan keluhan Anda" required></textarea>
							<?= form_error('keluhan', '<div class="small text-danger mt-1">', '</div>') ?>
						</div>
						<button type="submit" class="btn btn-primary w-100"><i class="fas fa-paper-plane me-2"></i>Ambil Antrean</button>
						<?= form_close() ?>
					</div>
				</div>
			</div>

			<?php if (isset($riwayat_antrean) && $riwayat_antrean): ?>
			<hr class="my-4">
			<h6 class="fw-semibold mb-3"><i class="fas fa-history me-2"></i>Riwayat Antrean</h6>
			<div class="table-responsive">
				<table class="table table-bordered">
					<thead class="table-light">
						<tr><th>No.</th><th>Poli</th><th>Tanggal</th><th>Status</th></tr>
					</thead>
					<tbody>
						<?php $no = 1; foreach ($riwayat_antrean as $r): ?>
						<tr>
							<td><?= $r->no_antrean ?: $no++ ?></td>
							<td><?= $r->poli_nama ?? '-' ?></td>
							<td><?= format_tanggal_singkat($r->tgl_daftar) ?></td>
							<td><?= status_badge($r->status) ?></td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
			<?php endif; ?>
		</div>
	</div>
</div>

<nav class="bottom-nav">
	<a href="<?= site_url('pasien_portal') ?>"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
	<a href="<?= site_url('pasien_portal/profil') ?>"><i class="fas fa-user"></i>Profil</a>
	<a href="<?= site_url('pasien_portal/antrean') ?>" class="antrean-nav active"><i class="fas fa-clock"></i><span>Antrean</span></a>
	<a href="<?= site_url('pasien_portal/konsultasi') ?>"><i class="fas fa-comments"></i>Konsultasi</a>
	<a href="<?= site_url('pasien_portal/jadwal_dokter') ?>"><i class="fas fa-calendar-alt"></i>Jadwal</a>
</nav>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(function() {
	$('select[name="poli_id"]').on('change', function() {
		var poli_id = $(this).val();
		var $dokter = $('select[name="dokter_id"]');
		$dokter.html('<option value="">-- Pilih Dokter --</option>');
		if (poli_id) {
			$.getJSON('<?= site_url('pasien_portal/dokter_by_poli') ?>', { poli_id: poli_id }, function(data) {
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