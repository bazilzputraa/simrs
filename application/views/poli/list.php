<div class="card">
	<div class="card-header d-flex justify-content-between align-items-center">
		<h6 class="mb-0">Daftar Poli</h6>
		<a href="<?= site_url('poli/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah</a>
	</div>
	<div class="card-body p-0">
		<div class="p-2 pb-0">
			<input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Cari poli..." data-target="#poliTable tbody tr">
		</div>
		<div class="table-responsive">
			<table class="table table-hover mb-0" id="poliTable">
				<thead>
					<tr><th>Kode</th><th>Nama Poli</th><th>Lokasi</th><th>Status</th><th>Aksi</th></tr>
				</thead>
				<tbody>
					<?php foreach ($poli as $p): ?>
					<tr>
						<td><?= $p->kode ?></td>
						<td><?= $p->nama ?></td>
						<td><?= $p->lokasi ?? '-' ?></td>
						<td><?= $p->status ? status_badge('aktif') : status_badge('tidak_aktif') ?></td>
						<td>
							<a href="<?= site_url('poli/edit/'.$p->id) ?>" class="btn btn-warning btn-sm btn-icon" title="Edit"><i class="fas fa-edit"></i></a>
							<a href="<?= site_url('poli/delete/'.$p->id) ?>" class="btn btn-danger btn-sm btn-icon" data-confirm="Hapus data ini?" title="Hapus"><i class="fas fa-trash"></i></a>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
