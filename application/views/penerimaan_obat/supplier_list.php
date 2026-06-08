<div class="d-flex justify-content-between align-items-center mb-3">
	<h6 class="mb-0">Data Supplier</h6>
	<a href="<?= site_url('penerimaan_obat/supplier_create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah Supplier</a>
</div>
<div class="card">
	<div class="card-body p-0">
		<div class="p-2 pb-0">
			<input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Cari supplier..." data-target="#supplierTable tbody tr">
		</div>
		<div class="table-responsive">
			<table class="table table-hover mb-0" id="supplierTable">
				<thead>
					<tr><th>Nama</th><th>Alamat</th><th>No. Telp</th><th>Email</th><th>NPWP</th><th>Status</th><th>Aksi</th></tr>
				</thead>
				<tbody>
					<?php foreach ($supplier as $s): ?>
					<tr>
						<td><?= $s->nama ?></td>
						<td><?= $s->alamat ?? '-' ?></td>
						<td><?= $s->no_telp ?? '-' ?></td>
						<td><?= $s->email ?? '-' ?></td>
						<td><?= $s->npwp ?? '-' ?></td>
						<td><?= $s->status ? status_badge('aktif') : status_badge('tidak_aktif') ?></td>
						<td>
							<a href="<?= site_url('penerimaan_obat/supplier_edit/'.$s->id) ?>" class="btn btn-warning btn-sm btn-icon" title="Edit"><i class="fas fa-edit"></i></a>
							<a href="<?= site_url('penerimaan_obat/supplier_delete/'.$s->id) ?>" class="btn btn-danger btn-sm btn-icon" data-confirm="Hapus supplier <?= $s->nama ?>?" title="Hapus"><i class="fas fa-trash"></i></a>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
