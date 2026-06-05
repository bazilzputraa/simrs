<div class="card">
	<div class="card-header d-flex justify-content-between align-items-center">
		<h6 class="mb-0">Daftar Tindakan</h6>
		<a href="<?= site_url('tindakan/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah</a>
	</div>
	<div class="card-body p-0">
		<div class="p-2 pb-0">
			<input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Cari tindakan..." data-target="#tindakanTable tbody tr">
		</div>
		<div class="table-responsive">
			<table class="table table-hover mb-0" id="tindakanTable">
				<thead>
					<tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Tarif</th><th>Status</th><th>Aksi</th></tr>
				</thead>
				<tbody>
					<?php foreach ($tindakan as $t): ?>
					<tr>
						<td><?= $t->kode ?></td>
						<td><?= $t->nama ?></td>
						<td><?= $t->kategori_nama ?? '-' ?></td>
						<td><?= format_rupiah($t->tarif) ?></td>
						<td><?= $t->status ? status_badge('aktif') : status_badge('tidak_aktif') ?></td>
						<td>
							<a href="<?= site_url('tindakan/edit/'.$t->id) ?>" class="btn btn-warning btn-sm btn-icon" title="Edit"><i class="fas fa-edit"></i></a>
							<a href="<?= site_url('tindakan/delete/'.$t->id) ?>" class="btn btn-danger btn-sm btn-icon" data-confirm="Hapus?" title="Hapus"><i class="fas fa-trash"></i></a>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
