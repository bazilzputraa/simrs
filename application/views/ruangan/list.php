<div class="card">
	<div class="card-header d-flex justify-content-between align-items-center">
		<h6 class="mb-0">Daftar Ruangan</h6>
		<a href="<?= site_url('ruangan/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah</a>
	</div>
	<div class="card-body p-0">
		<div class="p-2 pb-0">
			<input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Cari ruangan..." data-target="#ruanganTable tbody tr">
		</div>
		<div class="table-responsive">
			<table class="table table-hover mb-0" id="ruanganTable">
				<thead>
					<tr><th>Kode</th><th>Nama</th><th>Tipe</th><th>Kelas</th><th>Tarif</th><th>Status</th><th>Aksi</th></tr>
				</thead>
				<tbody>
					<?php foreach ($ruangan as $r): ?>
					<tr>
						<td><?= $r->kode ?></td>
						<td><?= $r->nama ?></td>
						<td><?= ucfirst(str_replace('_', ' ', $r->tipe)) ?></td>
						<td><?= $r->kelas ?? '-' ?></td>
						<td><?= format_rupiah($r->tarif) ?></td>
						<td><?= $r->status ? status_badge('aktif') : status_badge('tidak_aktif') ?></td>
						<td>
							<a href="<?= site_url('ruangan/edit/'.$r->id) ?>" class="btn btn-warning btn-sm btn-icon" title="Edit"><i class="fas fa-edit"></i></a>
							<a href="<?= site_url('ruangan/tempat_tidur/'.$r->id) ?>" class="btn btn-info btn-sm btn-icon" title="Tempat Tidur"><i class="fas fa-bed"></i></a>
							<a href="<?= site_url('ruangan/delete/'.$r->id) ?>" class="btn btn-danger btn-sm btn-icon" data-confirm="Hapus?" title="Hapus"><i class="fas fa-trash"></i></a>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
