<div class="row g-3">
	<div class="col-md-4">
		<div class="card">
			<div class="card-header"><h6 class="mb-0"><i class="fas fa-user me-2"></i>Data Pasien</h6></div>
			<div class="card-body">
				<table class="table table-sm mb-0">
					<tr><td class="text-muted" style="width:100px">No. RM</td><td><strong><?= $row->no_rm ?></strong></td></tr>
					<tr><td class="text-muted">Nama</td><td><strong><?= $row->pasien_nama ?></strong></td></tr>
					<tr><td class="text-muted">NIK</td><td><?= $row->nik ?? '-' ?></td></tr>
					<tr><td class="text-muted">Tgl Lahir</td><td><?= $row->tanggal_lahir ? date('d/m/Y', strtotime($row->tanggal_lahir)) : '-' ?></td></tr>
					<tr><td class="text-muted">JK</td><td><?= $row->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' ?></td></tr>
					<tr><td class="text-muted">Alamat</td><td><?= $row->alamat ?? '-' ?></td></tr>
				</table>
			</div>
		</div>

		<div class="card mt-3">
			<div class="card-header"><h6 class="mb-0"><i class="fas fa-hospital me-2"></i>Info Rawat</h6></div>
			<div class="card-body">
				<table class="table table-sm mb-0">
					<tr><td class="text-muted" style="width:100px">Ruangan</td><td><strong><?= $row->ruangan_nama ?></strong> (<?= $row->kelas ?? '-' ?>)</td></tr>
					<tr><td class="text-muted">TT</td><td><?= $row->tt_kode ?></td></tr>
					<tr><td class="text-muted">Masuk</td><td><?= date('d/m/Y H:i', strtotime($row->tgl_masuk)) ?></td></tr>
					<tr><td class="text-muted">Dokter</td><td><?= $row->dokter_nama ?? '-' ?></td></tr>
					<tr><td class="text-muted">Diagnosa</td><td><?= $row->diagnosa_masuk ?? '-' ?></td></tr>
					<tr><td class="text-muted">Status</td><td><?= status_badge($row->status) ?></td></tr>
				</table>
			</div>
		</div>

		<?php if ($row->status == 'rawat'): ?>
		<div class="d-grid mt-3">
			<a href="<?= site_url('rawat_inap/discharge/'.$row->id) ?>" class="btn btn-secondary"><i class="fas fa-door-open me-1"></i>Discharge</a>
		</div>
		<?php endif; ?>
	</div>

	<div class="col-md-8">
		<div class="card">
			<div class="card-header d-flex justify-content-between align-items-center">
				<h6 class="mb-0"><i class="fas fa-notes-medical me-2"></i>Catatan Perawat</h6>
				<button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#formCatatan">
					<i class="fas fa-plus me-1"></i>Tambah Catatan
				</button>
			</div>
			<div class="card-body">
				<div class="collapse mb-3" id="formCatatan">
					<form method="post">
						<input type="hidden" name="tambah_catatan" value="1">
						<div class="mb-2">
							<textarea name="catatan" class="form-control" rows="3" placeholder="Isi catatan..." required></textarea>
						</div>
						<div class="mb-2">
							<input type="text" name="tindakan" class="form-control" placeholder="Tindakan (opsional)">
						</div>
						<button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save me-1"></i>Simpan</button>
					</form>
				</div>

				<?php if ($catatan): ?>
				<?php foreach ($catatan as $c): ?>
				<div class="border-bottom pb-2 mb-2">
					<div class="d-flex justify-content-between">
						<small class="text-muted"><?= date('d/m/Y H:i', strtotime($c->created_at)) ?> — <?= $c->petugas_nama ?? '-' ?></small>
						<?php if ($c->tindakan): ?>
						<span class="badge badge-accent"><?= $c->tindakan ?></span>
						<?php endif; ?>
					</div>
					<p class="mb-0 mt-1"><?= nl2br($c->catatan) ?></p>
				</div>
				<?php endforeach; ?>
				<?php else: ?>
				<p class="text-muted mb-0">Belum ada catatan</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
