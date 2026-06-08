<div class="row g-3">
	<div class="col-md-4">
		<div class="card">
			<div class="card-header"><h6 class="mb-0">Data Pasien</h6></div>
			<div class="card-body">
				<table class="table table-sm mb-0">
					<tr><td class="text-muted">No. RM</td><td><strong><?= $rm->no_rm ?></strong></td></tr>
					<tr><td class="text-muted">Nama</td><td><strong><?= $rm->pasien_nama ?></strong></td></tr>
					<tr><td class="text-muted">Tgl Periksa</td><td><?= $rm->tgl_periksa ?></td></tr>
					<tr><td class="text-muted">Dokter</td><td><?= $rm->dokter_nama ?? '-' ?></td></tr>
				</table>
			</div>
		</div>
	</div>
	<div class="col-md-8">
		<div class="card">
			<div class="card-header d-flex justify-content-between align-items-center">
				<h6 class="mb-0">Input Hasil Lab</h6>
			</div>
			<div class="card-body">
				<form method="post" class="row g-2 mb-4">
					<div class="col-md-4">
						<select name="laboratorium_id" class="form-select" required>
							<option value="">-- Pemeriksaan --</option>
							<?php foreach ($pemeriksaan as $p): ?>
							<option value="<?= $p->id ?>"><?= $p->nama ?> (<?= $p->nilai_normal ?? '-' ?>)</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="col-md-3">
						<input type="text" name="hasil" class="form-control" placeholder="Hasil" required>
					</div>
					<div class="col-md-3">
						<input type="text" name="catatan" class="form-control" placeholder="Catatan (opsional)">
					</div>
					<div class="col-md-2">
						<button type="submit" class="btn btn-primary w-100"><i class="fas fa-plus"></i></button>
					</div>
				</form>

				<h6 class="fw-semibold mb-2">Hasil Tersimpan</h6>
				<div class="table-responsive">
					<table class="table table-sm">
						<thead>
							<tr><th>Pemeriksaan</th><th>Hasil</th><th>Nilai Normal</th><th>Status</th></tr>
						</thead>
						<tbody>
							<?php if ($hasil): ?>
							<?php foreach ($hasil as $h): ?>
							<tr>
								<td><?= $h->lab_nama ?></td>
								<td><?= $h->hasil ?></td>
								<td><?= $h->nilai_normal ?? '-' ?></td>
								<td><?= status_badge($h->status) ?></td>
							</tr>
							<?php endforeach; ?>
							<?php else: ?>
							<tr><td colspan="4" class="text-muted">Belum ada hasil</td></tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
