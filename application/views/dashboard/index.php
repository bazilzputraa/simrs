<div class="row g-3">
	<div class="col-lg-3 col-6">
		<div class="card text-bg-primary border-0 overflow-hidden">
			<div class="card-body position-relative">
				<div class="stat-body">
					<h6 class="card-title">Pasien Terdaftar</h6>
					<h2 class="mb-0 counter-anim"><?= $total_pasien ?></h2>
				</div>
				<i class="fas fa-users stat-icon"></i>
			</div>
		</div>
	</div>
	<div class="col-lg-3 col-6">
		<div class="card text-bg-success border-0 overflow-hidden">
			<div class="card-body position-relative">
				<div class="stat-body">
					<h6 class="card-title">Dokter Aktif</h6>
					<h2 class="mb-0 counter-anim"><?= $total_dokter ?></h2>
				</div>
				<i class="fas fa-user-md stat-icon"></i>
			</div>
		</div>
	</div>
	<div class="col-lg-3 col-6">
		<div class="card text-bg-warning border-0 overflow-hidden">
			<div class="card-body position-relative">
				<div class="stat-body">
					<h6 class="card-title">Kunjungan Hari Ini</h6>
					<h2 class="mb-0 counter-anim"><?= $pendaftaran_hari_ini ?></h2>
				</div>
				<i class="fas fa-clipboard-list stat-icon"></i>
			</div>
		</div>
	</div>
	<div class="col-lg-3 col-6">
		<div class="card text-bg-info border-0 overflow-hidden">
			<div class="card-body position-relative">
				<div class="stat-body">
					<h6 class="card-title">Pendapatan Hari Ini</h6>
					<h2 class="mb-0"><?= format_rupiah($pendapatan_hari_ini) ?></h2>
				</div>
				<i class="fas fa-money-bill-wave stat-icon"></i>
			</div>
		</div>
	</div>
</div>

<div class="row">
	<div class="col-md-6">
		<div class="card">
			<div class="card-header"><h6 class="mb-0"><i class="fas fa-clock me-2"></i>Antrian Menunggu</h6></div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-striped mb-0">
						<thead>
							<tr><th>No. Reg</th><th>Pasien</th><th>Poli</th><th>Aksi</th></tr>
						</thead>
						<tbody>
							<?php if ($antrian): ?>
							<?php foreach ($antrian as $a): ?>
							<tr>
								<td><?= $a->no_registrasi ?></td>
								<td><?= $a->pasien_nama ?></td>
								<td><?= $a->poli_nama ?? '-' ?></td>
								<td>
									<a href="<?= site_url('rekam_medis/create/'.$a->id) ?>" class="btn btn-sm btn-primary">
										<i class="fas fa-stethoscope"></i> Periksa
									</a>
								</td>
							</tr>
							<?php endforeach; ?>
							<?php else: ?>
							<tr><td colspan="4" class="text-center text-muted">Tidak ada antrian</td></tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	<div class="col-md-6">
		<div class="card">
			<div class="card-header"><h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Akses Cepat</h6></div>
			<div class="card-body">
				<div class="d-grid gap-2">
					<a href="<?= site_url('pendaftaran/create') ?>" class="btn btn-primary">
						<i class="fas fa-plus-circle me-2"></i>Pendaftaran Baru
					</a>
					<a href="<?= site_url('pasien/create') ?>" class="btn btn-success">
						<i class="fas fa-user-plus me-2"></i>Registrasi Pasien Baru
					</a>
					<a href="<?= site_url('pembayaran/create') ?>" class="btn btn-info">
						<i class="fas fa-cash-register me-2"></i>Pembayaran
					</a>
					<a href="<?= site_url('laporan') ?>" class="btn btn-secondary">
						<i class="fas fa-chart-bar me-2"></i>Lihat Laporan
					</a>
				</div>
			</div>
		</div>
	</div>
</div>
