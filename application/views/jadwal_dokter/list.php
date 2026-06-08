<div class="card">
	<div class="card-header d-flex justify-content-between align-items-center">
		<h6 class="mb-0">Jadwal Praktek Dokter</h6>
		<a href="<?= site_url('jadwal_dokter/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah Jadwal</a>
	</div>
	<div class="card-body p-0">
		<div class="p-2 pb-0">
			<input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Cari jadwal..." data-target="#jadwalTable tbody tr">
		</div>
		<div class="table-responsive">
			<table class="table table-hover mb-0" id="jadwalTable">
				<thead>
					<tr>
						<th>Dokter</th><th>Hari</th><th>Jam Mulai</th><th>Jam Selesai</th><th>Poli</th><th>Kuota</th><th>Status</th><th>Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if ($jadwal): ?>
					<?php foreach ($jadwal as $j): ?>
					<tr>
						<td><strong><?= $j->dokter_nama ?></strong><br><small class="text-muted"><?= $j->dokter_kode ?></small></td>
						<td><?= $j->hari ?></td>
						<td><?= substr($j->jam_mulai, 0, 5) ?></td>
						<td><?= substr($j->jam_selesai, 0, 5) ?></td>
						<td><?= $j->poli_nama ?? '-' ?></td>
						<td><?= $j->kuota ?: '-' ?></td>
						<td><?= $j->status ? status_badge('aktif') : status_badge('tidak_aktif') ?></td>
						<td>
							<a href="<?= site_url('jadwal_dokter/edit/'.$j->id) ?>" class="btn btn-warning btn-sm btn-icon" title="Edit"><i class="fas fa-edit"></i></a>
							<a href="<?= site_url('jadwal_dokter/delete/'.$j->id) ?>" class="btn btn-danger btn-sm btn-icon" data-confirm="Hapus jadwal ini?" title="Hapus"><i class="fas fa-trash"></i></a>
						</td>
					</tr>
					<?php endforeach; ?>
					<?php else: ?>
					<tr><td colspan="8" class="text-center text-muted">Belum ada jadwal</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
