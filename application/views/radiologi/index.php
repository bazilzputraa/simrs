<div class="card">
	<div class="card-header d-flex justify-content-between align-items-center">
		<h6 class="mb-0">Hasil Radiologi</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0">
				<thead>
					<tr><th>RM</th><th>Pasien</th><th>Pemeriksaan</th><th>Hasil</th><th>Status</th><th>Petugas</th><th>Tgl</th><th>Aksi</th></tr>
				</thead>
				<tbody>
					<?php if ($hasil): ?>
					<?php foreach ($hasil as $h): ?>
					<tr>
						<td><?= $h->no_rm ?></td>
						<td><?= $h->pasien_nama ?></td>
						<td><?= $h->rad_nama ?></td>
						<td><?= substr($h->hasil, 0, 50) ?><?= strlen($h->hasil) > 50 ? '...' : '' ?></td>
						<td><?= status_badge($h->status) ?></td>
						<td><?= $h->petugas_nama ?? '-' ?></td>
						<td><?= $h->tgl_periksa ? date('d/m/y', strtotime($h->tgl_periksa)) : '-' ?></td>
						<td>
							<a href="<?= site_url('radiologi/edit/'.$h->id) ?>" class="btn btn-warning btn-sm btn-icon" title="Edit"><i class="fas fa-edit"></i></a>
						</td>
					</tr>
					<?php endforeach; ?>
					<?php else: ?>
					<tr><td colspan="8" class="text-center text-muted">Belum ada hasil radiologi</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
