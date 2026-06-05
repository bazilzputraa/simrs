<div class="row g-3 mb-3">
	<div class="col-lg-4">
		<div class="card h-100">
			<div class="card-body text-center">
				<div class="mb-3">
					<div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 72px; height: 72px; font-size: 1.75rem; font-weight: 600;">
						<?= strtoupper(substr($pasien->nama, 0, 1)) ?>
					</div>
				</div>
				<h5 class="mb-1"><?= $pasien->nama ?></h5>
				<p class="text-muted small mb-2"><?= $pasien->no_rm ?></p>
				<div class="d-flex justify-content-center gap-3 small text-start mb-3">
					<div>
						<div class="text-muted">NIK</div>
						<div class="fw-medium"><?= $pasien->nik ?? '-' ?></div>
					</div>
					<div>
						<div class="text-muted">JK / Umur</div>
						<div class="fw-medium"><?= $pasien->jenis_kelamin ?? '-' ?> / <?= $pasien->tanggal_lahir ? date_diff(date_create($pasien->tanggal_lahir), date_create('today'))->y . ' thn' : '-' ?></div>
					</div>
				</div>
				<hr class="my-2">
				<div class="small text-start">
					<div class="mb-1"><span class="text-muted">Tempat Lahir:</span> <?= $pasien->tempat_lahir ?? '-' ?>, <?= $pasien->tanggal_lahir ? format_tanggal_singkat($pasien->tanggal_lahir) : '-' ?></div>
					<div class="mb-1"><span class="text-muted">Alamat:</span> <?= $pasien->alamat ?? '-' ?></div>
					<div class="mb-1"><span class="text-muted">Telp:</span> <?= $pasien->no_telp ?? '-' ?></div>
					<div class="mb-1"><span class="text-muted">Email:</span> <?= $pasien->email ?? '-' ?></div>
					<div class="mb-1"><span class="text-muted">Gol. Darah:</span> <?= $pasien->golongan_darah ?? '-' ?></div>
					<div class="mb-1"><span class="text-muted">Asuransi:</span> <?= $pasien->asuransi ?? '-' ?></div>
					<div class="mb-1"><span class="text-muted">Pekerjaan:</span> <?= $pasien->pekerjaan ?? '-' ?></div>
					<div class="mb-1"><span class="text-muted">Nama Ibu:</span> <?= $pasien->nama_ibu ?? '-' ?></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-lg-8">
		<div class="row g-3">
			<div class="col-sm-3 col-6">
				<div class="card text-bg-primary border-0 overflow-hidden">
					<div class="card-body position-relative">
						<h6 class="card-title small">Kunjungan</h6>
						<h3 class="mb-0"><?= $total_kunjungan ?></h3>
						<i class="fas fa-clipboard-list stat-icon"></i>
					</div>
				</div>
			</div>
			<div class="col-sm-3 col-6">
				<div class="card text-bg-success border-0 overflow-hidden">
					<div class="card-body position-relative">
						<h6 class="card-title small">Rekam Medis</h6>
						<h3 class="mb-0"><?= $total_rm ?></h3>
						<i class="fas fa-notes-medical stat-icon"></i>
					</div>
				</div>
			</div>
			<div class="col-sm-3 col-6">
				<div class="card text-bg-warning border-0 overflow-hidden">
					<div class="card-body position-relative">
						<h6 class="card-title small">Resep</h6>
						<h3 class="mb-0"><?= $total_resep ?></h3>
						<i class="fas fa-prescription stat-icon"></i>
					</div>
				</div>
			</div>
			<div class="col-sm-3 col-6">
				<div class="card text-bg-info border-0 overflow-hidden">
					<div class="card-body position-relative">
						<h6 class="card-title small">Total Bayar</h6>
						<h3 class="mb-0"><?= format_rupiah($total_tagihan) ?></h3>
						<i class="fas fa-money-bill-wave stat-icon"></i>
					</div>
				</div>
			</div>
		</div>
		<div class="row g-3 mt-1">
			<div class="col-12">
				<div class="card">
					<div class="card-header d-flex justify-content-between align-items-center">
						<h6 class="mb-0"><i class="fas fa-clock me-2"></i>Riwayat Kunjungan</h6>
						<a href="<?= site_url('pendaftaran/create?pasien_id='.$pasien->id) ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Daftar Baru</a>
					</div>
					<div class="card-body p-0">
						<div class="table-responsive">
							<table class="table table-hover mb-0">
								<thead>
									<tr><th>No. Registrasi</th><th>Tanggal</th><th>Poli</th><th>Dokter</th><th>Status</th></tr>
								</thead>
								<tbody>
									<?php if ($pendaftaran): ?>
									<?php foreach ($pendaftaran as $d): ?>
									<tr>
										<td><span class="badge bg-secondary"><?= $d->no_registrasi ?></span></td>
										<td><?= format_tanggal_singkat($d->tgl_daftar) ?></td>
										<td><?= $d->poli_nama ?? '-' ?></td>
										<td><?= $d->dokter_nama ?? '-' ?></td>
										<td><?= status_badge($d->status) ?></td>
									</tr>
									<?php endforeach; ?>
									<?php else: ?>
									<tr><td colspan="5" class="text-center text-muted">Belum ada kunjungan</td></tr>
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

<div class="row g-3">
	<div class="col-md-6">
		<div class="card">
			<div class="card-header d-flex justify-content-between align-items-center">
				<h6 class="mb-0"><i class="fas fa-notes-medical me-2"></i>Rekam Medis</h6>
				<a href="<?= site_url('rekam_medis') ?>" class="btn btn-sm btn-secondary">Lihat Semua</a>
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover mb-0">
						<thead>
							<tr><th>Tgl</th><th>Dokter</th><th>Diagnosa</th><th>Aksi</th></tr>
						</thead>
						<tbody>
							<?php if ($rekam_medis): ?>
							<?php foreach ($rekam_medis as $rm): ?>
							<tr>
								<td><?= format_tanggal_singkat($rm->tgl_periksa) ?></td>
								<td><?= $rm->dokter_nama ?></td>
								<td><?= $rm->diagnosa_nama ?? '-' ?></td>
								<td>
									<a href="<?= site_url('rekam_medis/view/'.$rm->id) ?>" class="btn btn-sm btn-icon btn-info" title="Detail"><i class="fas fa-eye"></i></a>
								</td>
							</tr>
							<?php endforeach; ?>
							<?php else: ?>
							<tr><td colspan="4" class="text-center text-muted">Belum ada rekam medis</td></tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	<div class="col-md-6">
		<div class="card">
			<div class="card-header d-flex justify-content-between align-items-center">
				<h6 class="mb-0"><i class="fas fa-prescription me-2"></i>Resep Obat</h6>
				<a href="<?= site_url('resep') ?>" class="btn btn-sm btn-secondary">Lihat Semua</a>
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover mb-0">
						<thead>
							<tr><th>Kode</th><th>Tgl</th><th>Dokter</th><th>Status</th><th>Total</th></tr>
						</thead>
						<tbody>
							<?php if ($resep): ?>
							<?php foreach ($resep as $r): ?>
							<tr>
								<td><span class="badge bg-secondary"><?= $r->kode ?></span></td>
								<td><?= format_tanggal_singkat($r->tgl_resep) ?></td>
								<td><?= $r->dokter_nama ?></td>
								<td><?= status_badge($r->status) ?></td>
								<td><?= format_rupiah($r->total_harga) ?></td>
							</tr>
							<?php endforeach; ?>
							<?php else: ?>
							<tr><td colspan="5" class="text-center text-muted">Belum ada resep</td></tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="row g-3 mt-1">
	<div class="col-md-6">
		<div class="card">
			<div class="card-header d-flex justify-content-between align-items-center">
				<h6 class="mb-0"><i class="fas fa-money-bill-wave me-2"></i>Riwayat Pembayaran</h6>
				<a href="<?= site_url('pembayaran') ?>" class="btn btn-sm btn-secondary">Lihat Semua</a>
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover mb-0">
						<thead>
							<tr><th>Invoice</th><th>Tgl</th><th>Total</th><th>Status</th></tr>
						</thead>
						<tbody>
							<?php if ($pembayaran): ?>
							<?php foreach ($pembayaran as $b): ?>
							<tr>
								<td><span class="badge bg-secondary"><?= $b->no_invoice ?></span></td>
								<td><?= format_tanggal_singkat($b->tgl_bayar) ?></td>
								<td><?= format_rupiah($b->grand_total) ?></td>
								<td><?= status_badge($b->status) ?></td>
							</tr>
							<?php endforeach; ?>
							<?php else: ?>
							<tr><td colspan="4" class="text-center text-muted">Belum ada pembayaran</td></tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	<div class="col-md-6">
		<div class="card">
			<div class="card-header"><h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Aksi Cepat</h6></div>
			<div class="card-body">
				<div class="d-grid gap-2">
					<a href="<?= site_url('pendaftaran/create?pasien_id='.$pasien->id) ?>" class="btn btn-primary">
						<i class="fas fa-clipboard-list me-2"></i>Pendaftaran Baru
					</a>
					<a href="<?= site_url('pasien/edit/'.$pasien->id) ?>" class="btn btn-warning text-white">
						<i class="fas fa-edit me-2"></i>Edit Data Pasien
					</a>
					<a href="<?= site_url('pembayaran/create?pasien_id='.$pasien->id) ?>" class="btn btn-info text-white">
						<i class="fas fa-cash-register me-2"></i>Pembayaran
					</a>
					<a href="<?= site_url('laporan') ?>" class="btn btn-secondary">
						<i class="fas fa-chart-bar me-2"></i>Laporan
					</a>
				</div>
			</div>
		</div>
	</div>
</div>