<div class="card">
	<div class="card-header d-flex justify-content-between align-items-center">
		<h6 class="mb-0">Daftar Pendaftaran</h6>
		<a href="<?= site_url('pendaftaran/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Daftar Baru</a>
	</div>
	<div class="card-body p-0">
		<div class="p-2 pb-0">
			<input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Cari pendaftaran..." data-target="#pendaftaranTable tbody tr">
		</div>
		<div class="table-responsive">
			<table class="table table-hover mb-0" id="pendaftaranTable">
				<thead>
					<tr><th>No. Antrean</th><th>No. Registrasi</th><th>Tanggal</th><th>Pasien</th><th>Poli</th><th>Dokter</th><th>Status</th><th>Cara Bayar</th><th>Aksi</th></tr>
				</thead>
				<tbody>
					<?php if (isset($daftar)): foreach ($daftar as $d): ?>
					<tr>
						<td><span class="badge bg-dark"><?= $d->no_antrean ?? '-' ?></span></td>
						<td><span class="badge bg-secondary"><?= $d->no_registrasi ?></span></td>
						<td><?= format_tanggal_singkat($d->tgl_daftar) ?></td>
						<td><?= $d->pasien_nama ?></td>
						<td><?= $d->poli_nama ?? '-' ?></td>
						<td><?= $d->dokter_nama ?? '-' ?></td>
						<td><?= status_badge($d->status) ?></td>
						<td><?= ucfirst($d->cara_bayar ?? '-') ?></td>
						<td>
							<a href="<?= site_url('pendaftaran/pdf/'.$d->id) ?>" class="btn btn-danger btn-sm btn-icon" target="_blank" title="Cetak PDF"><i class="fas fa-file-pdf"></i></a>
							<a href="<?= site_url('pendaftaran/edit/'.$d->id) ?>" class="btn btn-warning btn-sm btn-icon" title="Edit"><i class="fas fa-edit"></i></a>
							<?php if (in_array($d->status, ['menunggu', 'dipanggil'])): ?>
							<a href="<?= site_url('rekam_medis/create/'.$d->id) ?>" class="btn btn-primary btn-sm btn-icon" title="Periksa"><i class="fas fa-stethoscope"></i></a>
							<?php endif; ?>
						</td>
					</tr>
					<?php endforeach; endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
