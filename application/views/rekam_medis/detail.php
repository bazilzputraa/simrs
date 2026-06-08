<div class="card">
	<div class="card-header d-flex justify-content-between">
		<h6 class="mb-0">Detail Rekam Medis</h6>
		<div>
			<a href="<?= site_url('rekam_medis/pdf/'.$row->id) ?>" class="btn btn-danger btn-sm" target="_blank"><i class="fas fa-file-pdf me-1"></i>Cetak PDF</a>
			<a href="<?= site_url('resep/create/'.$row->id) ?>" class="btn btn-success btn-sm"><i class="fas fa-prescription me-1"></i>Buat Resep</a>
			<a href="<?= site_url('rekam_medis') ?>" class="btn btn-secondary btn-sm">Kembali</a>
		</div>
	</div>
	<div class="card-body">
		<div class="row mb-4">
			<div class="col-md-3"><strong>Tanggal Periksa:</strong> <?= format_tanggal($row->tgl_periksa) ?></div>
			<div class="col-md-3"><strong>No. Registrasi:</strong> <?= $row->no_registrasi ?></div>
			<div class="col-md-3"><strong>Poli:</strong> <?= $row->poli_nama ?? '-' ?></div>
			<div class="col-md-3"><strong>Dokter:</strong> <?= $row->dokter_nama ?></div>
		</div>
		<div class="row mb-4">
			<div class="col-md-4"><strong>Pasien:</strong> <?= $row->pasien_nama ?></div>
			<div class="col-md-2"><strong>No. RM:</strong> <?= $row->no_rm ?></div>
			<div class="col-md-2"><strong>JK:</strong> <?= $row->jenis_kelamin ?></div>
			<div class="col-md-2"><strong>Tgl Lahir:</strong> <?= format_tanggal_singkat($row->tanggal_lahir) ?></div>
			<div class="col-md-2"><strong>Asuransi:</strong> <?= $row->asuransi ?? '-' ?></div>
		</div>

		<h6 class="border-bottom pb-2">Anamnesa</h6>
		<p><?= nl2br($row->anamnesa ?? '-') ?></p>

		<div class="row">
			<div class="col-md-6">
				<h6 class="border-bottom pb-2">Diagnosa Utama</h6>
				<?php if ($row->diagnosa_nama): ?>
				<p><span class="badge bg-info"><?= $row->kode_icd ?></span> <?= $row->diagnosa_nama ?></p>
				<?php else: ?>
				<p class="text-muted">-</p>
				<?php endif; ?>
			</div>
			<div class="col-md-6">
				<h6 class="border-bottom pb-2">Diagnosa Sekunder</h6>
				<p><?= $row->diagnosa_sekunder ?? '-' ?></p>
			</div>
		</div>

		<h6 class="border-bottom pb-2">Terapi</h6>
		<p><?= nl2br($row->terapi ?? '-') ?></p>

		<?php if (isset($tindakan) && $tindakan): ?>
		<h6 class="border-bottom pb-2">Tindakan</h6>
		<div class="table-responsive">
		<table class="table table-sm">
			<thead><tr><th>Tindakan</th><th>Jumlah</th><th>Tarif</th></tr></thead>
			<tbody>
				<?php foreach ($tindakan as $t): ?>
				<tr>
					<td><?= $t->tindakan_nama ?></td>
					<td><?= $t->jumlah ?></td>
					<td><?= format_rupiah($t->tarif * $t->jumlah) ?></td>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		</div>
		<?php endif; ?>
	</div>
</div>
