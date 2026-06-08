<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Portal Pasien — <?= $nama_rs ?></title>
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
		.stat-card { border: 1px solid #e2e8f0; border-radius: .65rem; padding: .75rem; background: #fff; }
		@media (min-width: 768px) { .stat-card { padding: 1.25rem; border-radius: .75rem; } }
		.stat-number { font-size: 1.2rem; font-weight: 700; }
		@media (min-width: 768px) { .stat-number { font-size: 1.75rem; } }
		.card { border: 1px solid #e2e8f0; border-radius: .65rem; box-shadow: none; }
		@media (min-width: 768px) { .card { border-radius: .75rem; } }
		.card-header { background: transparent; border-bottom: 1px solid #e2e8f0; font-weight: 600; padding: .6rem .75rem; font-size: .8rem; }
		@media (min-width: 768px) { .card-header { padding: .75rem 1rem; font-size: .875rem; } }
		.live-status { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: .65rem; padding: .75rem; }
		@media (min-width: 768px) { .live-status { border-radius: .75rem; padding: 1rem 1.25rem; } }
		.live-status .nomor { font-size: 1.4rem; font-weight: 800; color: #16a34a; }
		@media (min-width: 768px) { .live-status .nomor { font-size: 2rem; } }
		.live-status .poli { font-size: .75rem; color: #475569; }
		@media (min-width: 768px) { .live-status .poli { font-size: .875rem; } }
		.live-pulse { display: inline-block; width: 8px; height: 8px; background: #16a34a; border-radius: 50%; animation: pulse 1.5s infinite; }
		@media (min-width: 768px) { .live-pulse { width: 10px; height: 10px; } }
		@keyframes pulse { 0%,100% { opacity: 1; } 50% { opacity: .3; } }
		.table > :not(caption) > * > * { vertical-align: middle; font-size: .75rem; padding: .4rem .5rem; }
		@media (min-width: 768px) { .table > :not(caption) > * > * { font-size: .875rem; padding: .5rem .75rem; } }
		.modal-detail { font-size: .875rem; }
		@media (max-width: 575.98px) { .modal-detail .modal-content { border-radius: 1rem 1rem 0 0; margin-top: auto; } .modal-detail .modal-dialog { align-items: flex-end; margin: 0; min-height: 100%; } }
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
		<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"><span class="navbar-toggler-icon"></span></button>
		<div class="collapse navbar-collapse" id="navMenu">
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
			<a href="<?= site_url('pasien_portal') ?>" class="nav-link d-flex align-items-center gap-2 active"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
			<a href="<?= site_url('pasien_portal/profil') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-user"></i>Profil</a>
			<a href="<?= site_url('pasien_portal/konsultasi') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-comments"></i>Konsultasi</a>
			<a href="<?= site_url('pasien_portal/antrean') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-clock"></i>Antrean</a>
			<a href="<?= site_url('pasien_portal/jadwal_dokter') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-calendar-alt"></i>Jadwal Dokter</a>
		</div>

		<div class="col-md-9 col-lg-10 ms-auto content">
			<?php if ($this->session->flashdata('success')): ?>
			<div class="alert alert-success alert-dismissible"><?= $this->session->flashdata('success') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
			<?php endif; ?>
			<?php if ($this->session->flashdata('error')): ?>
			<div class="alert alert-danger alert-dismissible"><?= $this->session->flashdata('error') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
			<?php endif; ?>
			<?php if ($this->session->flashdata('success_profil')): ?>
			<div class="alert alert-success alert-dismissible"><?= $this->session->flashdata('success_profil') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
			<?php endif; ?>

			<div class="row g-3 mb-4">
				<div class="col-lg-3 col-6">
					<div class="stat-card">
						<div class="text-muted small">Total Kunjungan</div>
						<div class="stat-number text-primary"><?= $total_kunjungan ?></div>
					</div>
				</div>
				<div class="col-lg-3 col-6">
					<div class="stat-card">
						<div class="text-muted small">Rekam Medis</div>
						<div class="stat-number text-success"><?= $total_rm ?></div>
					</div>
				</div>
				<div class="col-lg-3 col-6">
					<div class="stat-card">
						<div class="text-muted small">Resep</div>
						<div class="stat-number text-warning"><?= $total_resep ?></div>
					</div>
				</div>
				<div class="col-lg-3 col-6">
					<div class="stat-card">
						<div class="text-muted small">No. RM</div>
						<div class="stat-number text-info fs-5"><?= $pasien->no_rm ?></div>
					</div>
				</div>
			</div>

			<?php if ($antrean_aktif): ?>
			<div class="live-status mb-4" id="liveStatus">
				<div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
					<div>
						<div class="d-flex align-items-center gap-2 mb-1">
							<span class="live-pulse"></span>
							<small class="fw-semibold text-success">Antrean Aktif</small>
						</div>
						<div class="nomor" id="liveNoAntrean"><?= $antrean_aktif->no_antrean ?></div>
						<div class="poli" id="livePoli"><?= $antrean_aktif->poli_nama ?></div>
					</div>
					<div class="text-end">
						<div class="mb-1"><span id="liveStatusBadge"><?= status_badge($antrean_aktif->status) ?></span></div>
						<?php if ($antrean_aktif->status == 'menunggu'): ?>
						<a href="<?= site_url('pasien_portal/batal_antrean/' . $antrean_aktif->id) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin batalkan antrean?')"><i class="fas fa-times me-1"></i>Batalkan</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
			<?php endif; ?>

			<?php if ($jadwal_hari_ini): ?>
			<div class="card mb-4">
				<div class="card-header"><i class="fas fa-calendar-day me-2"></i>Jadwal Dokter Hari Ini</div>
				<div class="card-body p-0">
					<div class="table-responsive">
						<table class="table table-hover mb-0 small">
							<thead><tr><th>Dokter</th><th>Poli</th><th>Jam</th><th>Kuota</th></tr></thead>
							<tbody>
								<?php foreach ($jadwal_hari_ini as $j): ?>
								<tr>
									<td><?= $j->dokter_nama ?></td>
									<td><?= $j->poli_nama ?? '-' ?></td>
									<td><?= substr($j->jam_mulai, 0, 5) ?> — <?= substr($j->jam_selesai, 0, 5) ?></td>
									<td><?= $j->kuota ?></td>
								</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
			<?php endif; ?>

			<div class="row g-3 mb-4">
				<div class="col-md-6">
					<div class="card">
						<div class="card-header"><i class="fas fa-clock me-2"></i>Riwayat Kunjungan</div>
						<div class="card-body p-0">
							<div class="table-responsive">
								<table class="table table-hover mb-0 small">
									<thead><tr><th>No. Registrasi</th><th>Tgl</th><th>Poli</th><th>Status</th></tr></thead>
									<tbody>
										<?php if ($pendaftaran): ?>
										<?php foreach ($pendaftaran as $d): ?>
										<tr>
											<td><?= $d->no_registrasi ?></td>
											<td><?= format_tanggal_singkat($d->tgl_daftar) ?></td>
											<td><?= $d->poli_nama ?? '-' ?></td>
											<td><?= status_badge($d->status) ?></td>
										</tr>
										<?php endforeach; ?>
										<?php else: ?>
										<tr><td colspan="4" class="text-center text-muted py-3">Belum ada kunjungan</td></tr>
										<?php endif; ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="card">
						<div class="card-header"><i class="fas fa-notes-medical me-2"></i>Rekam Medis</div>
						<div class="card-body p-0">
							<div class="table-responsive">
								<table class="table table-hover mb-0 small">
									<thead><tr><th>Tgl</th><th>Dokter</th><th>Diagnosa</th><th></th></tr></thead>
									<tbody>
										<?php if ($rekam_medis): ?>
										<?php foreach ($rekam_medis as $rm): ?>
										<tr>
											<td><?= format_tanggal_singkat($rm->tgl_periksa) ?></td>
											<td><?= $rm->dokter_nama ?></td>
											<td><?= $rm->diagnosa_nama ?? '-' ?></td>
											<td><button class="btn btn-sm btn-outline-primary" onclick="detailRM(<?= $rm->id ?>)"><i class="fas fa-eye"></i></button></td>
										</tr>
										<?php endforeach; ?>
										<?php else: ?>
										<tr><td colspan="4" class="text-center text-muted py-3">Belum ada rekam medis</td></tr>
										<?php endif; ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="row g-3 mb-4">
				<div class="col-md-6">
					<div class="card">
						<div class="card-header"><i class="fas fa-prescription me-2"></i>Resep Obat</div>
						<div class="card-body p-0">
							<div class="table-responsive">
								<table class="table table-hover mb-0 small">
									<thead><tr><th>Kode</th><th>Tgl</th><th>Status</th><th>Total</th><th></th></tr></thead>
									<tbody>
										<?php if ($resep): ?>
										<?php foreach ($resep as $r): ?>
										<tr>
											<td><?= $r->kode ?></td>
											<td><?= format_tanggal_singkat($r->tgl_resep) ?></td>
											<td><?= status_badge($r->status) ?></td>
											<td><?= format_rupiah($r->total_harga) ?></td>
											<td class="text-nowrap">
												<button class="btn btn-sm btn-outline-primary" onclick="detailResep(<?= $r->id ?>)"><i class="fas fa-eye"></i></button>
												<a href="<?= site_url('pasien_portal/pdf_resep/' . $r->id) ?>" class="btn btn-sm btn-outline-success" title="Download PDF"><i class="fas fa-download"></i></a>
											</td>
										</tr>
										<?php endforeach; ?>
										<?php else: ?>
										<tr><td colspan="5" class="text-center text-muted py-3">Belum ada resep</td></tr>
										<?php endif; ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="card">
						<div class="card-header"><i class="fas fa-money-bill-wave me-2"></i>Pembayaran</div>
						<div class="card-body p-0">
							<div class="table-responsive">
								<table class="table table-hover mb-0 small">
									<thead><tr><th>Invoice</th><th>Tgl</th><th>Total</th><th>Status</th><th></th></tr></thead>
									<tbody>
										<?php if ($pembayaran): ?>
										<?php foreach ($pembayaran as $b): ?>
										<tr>
											<td><?= $b->no_invoice ?></td>
											<td><?= format_tanggal_singkat($b->tgl_bayar) ?></td>
											<td><?= format_rupiah($b->grand_total) ?></td>
											<td><?= status_badge($b->status) ?></td>
											<td class="text-nowrap">
												<button class="btn btn-sm btn-outline-primary" onclick="detailBayar(<?= $b->id ?>)"><i class="fas fa-eye"></i></button>
												<a href="<?= site_url('pasien_portal/pdf_invoice/' . $b->id) ?>" class="btn btn-sm btn-outline-success" title="Download PDF"><i class="fas fa-download"></i></a>
											</td>
										</tr>
										<?php endforeach; ?>
										<?php else: ?>
										<tr><td colspan="5" class="text-center text-muted py-3">Belum ada pembayaran</td></tr>
										<?php endif; ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>

			<?php if ($rawat_inap): ?>
			<div class="card mb-4">
				<div class="card-header"><i class="fas fa-bed me-2"></i>Riwayat Rawat Inap</div>
				<div class="card-body p-0">
					<div class="table-responsive">
						<table class="table table-hover mb-0 small">
							<thead><tr><th>Ruangan</th><th>TT</th><th>Masuk</th><th>Keluar</th><th>Lama</th><th>Status</th></tr></thead>
							<tbody>
								<?php foreach ($rawat_inap as $ri): ?>
								<tr>
									<td><?= $ri->ruangan_nama ?></td>
									<td><?= $ri->tt_kode ?></td>
									<td><?= format_tanggal_singkat($ri->tgl_masuk) ?></td>
									<td><?= $ri->tgl_keluar ? format_tanggal_singkat($ri->tgl_keluar) : '-' ?></td>
									<td><?= $ri->lama_rawat ?></td>
									<td><?= status_badge($ri->status) ?></td>
								</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
			<?php endif; ?>

			<?php if ($hasil_lab): ?>
			<div class="card mb-4">
				<div class="card-header"><i class="fas fa-flask me-2"></i>Hasil Laboratorium</div>
				<div class="card-body p-0">
					<div class="table-responsive">
						<table class="table table-hover mb-0 small">
							<thead><tr><th>Tgl</th><th>Pemeriksaan</th><th>Hasil</th><th>Normal</th><th>Status</th></tr></thead>
							<tbody>
								<?php foreach ($hasil_lab as $hl): ?>
								<tr>
									<td><?= format_tanggal_singkat($hl->tgl_periksa) ?></td>
									<td><?= $hl->lab_nama ?></td>
									<td><?= $hl->hasil . ' ' . ($hl->satuan ?? '') ?></td>
									<td><?= $hl->nilai_normal ?? '-' ?></td>
									<td><?= status_badge($hl->status) ?></td>
								</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
			<?php endif; ?>

			<?php if ($hasil_rad): ?>
			<div class="card mb-4">
				<div class="card-header"><i class="fas fa-x-ray me-2"></i>Hasil Radiologi</div>
				<div class="card-body p-0">
					<div class="table-responsive">
						<table class="table table-hover mb-0 small">
							<thead><tr><th>Tgl</th><th>Pemeriksaan</th><th>Hasil</th><th>Status</th></tr></thead>
							<tbody>
								<?php foreach ($hasil_rad as $hr): ?>
								<tr>
									<td><?= format_tanggal_singkat($hr->tgl_periksa) ?></td>
									<td><?= $hr->rad_nama ?></td>
									<td><?= $hr->hasil ?? '-' ?></td>
									<td><?= status_badge($hr->status) ?></td>
								</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
			<?php endif; ?>
		</div>
	</div>
</div>

<nav class="bottom-nav">
	<a href="<?= site_url('pasien_portal') ?>" class="active"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
	<a href="<?= site_url('pasien_portal/profil') ?>"><i class="fas fa-user"></i>Profil</a>
	<a href="<?= site_url('pasien_portal/antrean') ?>" class="antrean-nav"><i class="fas fa-clock"></i><span>Antrean</span></a>
	<a href="<?= site_url('pasien_portal/konsultasi') ?>"><i class="fas fa-comments"></i>Konsultasi</a>
	<a href="<?= site_url('pasien_portal/jadwal_dokter') ?>"><i class="fas fa-calendar-alt"></i>Jadwal</a>
</nav>

<!-- Detail Modal -->
<div class="modal fade modal-detail" id="detailModal" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title" id="detailModalTitle">Detail</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body" id="detailModalBody">
				<div class="text-center py-4"><i class="fas fa-spinner fa-spin me-2"></i>Memuat...</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
var detailModal = new bootstrap.Modal(document.getElementById('detailModal'));

function loadDetail(url, title) {
	document.getElementById('detailModalTitle').textContent = title;
	document.getElementById('detailModalBody').innerHTML = '<div class="text-center py-4"><i class="fas fa-spinner fa-spin me-2"></i>Memuat...</div>';
	detailModal.show();
	fetch(url)
		.then(function(r){ return r.json(); })
		.then(function(d){
			if (d.error) {
				document.getElementById('detailModalBody').innerHTML = '<div class="alert alert-danger">' + d.error + '</div>';
			} else {
				document.getElementById('detailModalBody').innerHTML = d.html;
			}
		})
		.catch(function(){
			document.getElementById('detailModalBody').innerHTML = '<div class="alert alert-danger">Gagal memuat data</div>';
		});
}

function detailRM(id) { loadDetail('<?= site_url('pasien_portal/detail_rm/') ?>' + id, 'Detail Rekam Medis'); }
function detailResep(id) { loadDetail('<?= site_url('pasien_portal/detail_resep/') ?>' + id, 'Detail Resep'); }
function detailBayar(id) { loadDetail('<?= site_url('pasien_portal/detail_pembayaran/') ?>' + id, 'Detail Pembayaran'); }

// ── Live antrean polling ──
<?php if ($antrean_aktif): ?>
(function(){
	var prevStatus = '<?= $antrean_aktif->status ?>';
	setInterval(function(){
		fetch('<?= site_url('pasien_portal/live_status') ?>')
			.then(function(r){ return r.json(); })
			.then(function(d){
				if (d.status && d.status != prevStatus) {
					prevStatus = d.status;
					// Browser notification
					if (d.status == 'dipanggil' && Notification.permission === 'granted') {
						new Notification('Antrean Dipanggil!', {
							body: 'Nomor ' + d.no_antrean + ' — ' + d.poli_nama,
							icon: 'data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><text y=".9em" font-size="90">🏥</text></svg>'
						});
					}
				}
				var badge = document.getElementById('liveStatusBadge');
				if (badge && d.status) {
					var labels = { menunggu:'Menunggu', dipanggil:'Dipanggil', diperiksa:'Diperiksa' };
					var cls = { menunggu:'bg-warning text-dark', dipanggil:'bg-primary', diperiksa:'bg-info text-dark' };
					badge.innerHTML = '<span class="badge ' + (cls[d.status]||'bg-secondary') + '">' + (labels[d.status]||d.status) + '</span>';
				}
			});
	}, 5000);

	// Request notification permission
	if ('Notification' in window && Notification.permission === 'default') {
		Notification.requestPermission();
	}
})();
<?php endif; ?>
</script>
</body>
</html>
