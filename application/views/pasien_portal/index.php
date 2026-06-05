<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Portal Pasien — SIMRS</title>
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
		.stat-card { border: 1px solid #e2e8f0; border-radius: .75rem; padding: 1.25rem; background: #fff; }
		.stat-number { font-size: 1.75rem; font-weight: 700; }
		.card { border: 1px solid #e2e8f0; border-radius: .75rem; box-shadow: none; }
		.card-header { background: transparent; border-bottom: 1px solid #e2e8f0; font-weight: 600; padding: .75rem 1rem; }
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
			<a href="<?= site_url('pasien_portal') ?>" class="nav-link d-flex align-items-center gap-2 <?= uri_string() == 'pasien_portal' ? 'active' : '' ?>"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
			<a href="<?= site_url('pasien_portal/profil') ?>" class="nav-link d-flex align-items-center gap-2 <?= uri_string() == 'pasien_portal/profil' ? 'active' : '' ?>"><i class="fas fa-user"></i>Profil</a>
			<a href="<?= site_url('antrean/ambil') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-clock"></i>Ambil Antrean</a>
			<a href="<?= site_url('beranda') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-home"></i>Beranda</a>
		</div>
		<div class="col-md-9 col-lg-10 ms-auto content">
			<?php if ($this->session->flashdata('success_profil')): ?>
			<div class="alert alert-success"><?= $this->session->flashdata('success_profil') ?></div>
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
									<thead><tr><th>Tgl</th><th>Dokter</th><th>Diagnosa</th></tr></thead>
									<tbody>
										<?php if ($rekam_medis): ?>
										<?php foreach ($rekam_medis as $rm): ?>
										<tr>
											<td><?= format_tanggal_singkat($rm->tgl_periksa) ?></td>
											<td><?= $rm->dokter_nama ?></td>
											<td><?= $rm->diagnosa_nama ?? '-' ?></td>
										</tr>
										<?php endforeach; ?>
										<?php else: ?>
										<tr><td colspan="3" class="text-center text-muted py-3">Belum ada rekam medis</td></tr>
										<?php endif; ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="row g-3">
				<div class="col-md-6">
					<div class="card">
						<div class="card-header"><i class="fas fa-prescription me-2"></i>Resep Obat</div>
						<div class="card-body p-0">
							<div class="table-responsive">
								<table class="table table-hover mb-0 small">
									<thead><tr><th>Kode</th><th>Tgl</th><th>Status</th><th>Total</th></tr></thead>
									<tbody>
										<?php if ($resep): ?>
										<?php foreach ($resep as $r): ?>
										<tr>
											<td><?= $r->kode ?></td>
											<td><?= format_tanggal_singkat($r->tgl_resep) ?></td>
											<td><?= status_badge($r->status) ?></td>
											<td><?= format_rupiah($r->total_harga) ?></td>
										</tr>
										<?php endforeach; ?>
										<?php else: ?>
										<tr><td colspan="4" class="text-center text-muted py-3">Belum ada resep</td></tr>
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
									<thead><tr><th>Invoice</th><th>Tgl</th><th>Total</th><th>Status</th></tr></thead>
									<tbody>
										<?php if ($pembayaran): ?>
										<?php foreach ($pembayaran as $b): ?>
										<tr>
											<td><?= $b->no_invoice ?></td>
											<td><?= format_tanggal_singkat($b->tgl_bayar) ?></td>
											<td><?= format_rupiah($b->grand_total) ?></td>
											<td><?= status_badge($b->status) ?></td>
										</tr>
										<?php endforeach; ?>
										<?php else: ?>
										<tr><td colspan="4" class="text-center text-muted py-3">Belum ada pembayaran</td></tr>
										<?php endif; ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>