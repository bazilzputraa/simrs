<div class="card">
	<div class="card-header d-flex justify-content-between align-items-center">
		<h6 class="mb-0">Daftar Dokter</h6>
		<a href="<?= site_url('dokter/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah</a>
	</div>
	<div class="card-body p-0">
		<div class="p-2 pb-0">
			<input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Cari dokter..." data-target="#dokterTable tbody tr">
		</div>
		<div class="table-responsive">
			<table class="table table-hover mb-0" id="dokterTable">
				<thead>
					<tr><th>Kode</th><th>Nama</th><th>Poli</th><th>Spesialisasi</th><th>Tarif</th><th>Status</th><th>Aksi</th></tr>
				</thead>
				<tbody>
					<?php foreach ($dokter as $d): ?>
					<tr>
						<td><?= $d->kode ?></td>
						<td><?= $d->nama ?></td>
						<td><?= $d->poli_nama ?? '-' ?></td>
						<td><?= $d->spesialisasi ?? '-' ?></td>
						<td><?= format_rupiah($d->tarif) ?></td>
						<td><?= $d->status ? status_badge('aktif') : status_badge('tidak_aktif') ?></td>
						<td>
							<a href="<?= site_url('jadwal_dokter/create?dokter_id='.$d->id) ?>" class="btn btn-outline-accent btn-sm btn-icon" title="Atur Jadwal"><i class="fas fa-calendar-alt"></i></a>
							<a href="<?= site_url('dokter/edit/'.$d->id) ?>" class="btn btn-warning btn-sm btn-icon" title="Edit"><i class="fas fa-edit"></i></a>
							<a href="<?= site_url('dokter/delete/'.$d->id) ?>" class="btn btn-danger btn-sm btn-icon" data-confirm="Hapus?" title="Hapus"><i class="fas fa-trash"></i></a>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
