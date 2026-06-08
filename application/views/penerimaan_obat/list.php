<div class="d-flex justify-content-between align-items-center mb-3">
	<h6 class="mb-0">Daftar Penerimaan Obat</h6>
	<a href="<?= site_url('penerimaan_obat/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Penerimaan Baru</a>
</div>
<div class="card">
	<div class="card-body p-0">
		<div class="p-2 pb-0">
			<input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Cari penerimaan..." data-target="#poTable tbody tr">
		</div>
		<div class="table-responsive">
			<table class="table table-hover mb-0" id="poTable">
				<thead>
					<tr><th>Kode</th><th>Tanggal</th><th>Supplier</th><th>Catatan</th><th>Aksi</th></tr>
				</thead>
				<tbody>
					<?php foreach ($penerimaan as $p): ?>
					<tr>
						<td><span class="badge bg-secondary"><?= $p->kode ?></span></td>
						<td><?= format_tanggal_singkat($p->tgl_terima) ?></td>
						<td><?= $p->supplier_nama ?? '-' ?></td>
						<td><?= $p->catatan ?? '-' ?></td>
						<td>
							<a href="<?= site_url('penerimaan_obat/view/'.$p->id) ?>" class="btn btn-info btn-sm btn-icon" title="Detail"><i class="fas fa-eye"></i></a>
							<a href="<?= site_url('penerimaan_obat/pdf/'.$p->id) ?>" class="btn btn-danger btn-sm btn-icon" target="_blank" title="Cetak PDF"><i class="fas fa-file-pdf"></i></a>
							<a href="<?= site_url('penerimaan_obat/delete/'.$p->id) ?>" class="btn btn-danger btn-sm btn-icon" data-confirm="Hapus penerimaan ini?" title="Hapus"><i class="fas fa-trash"></i></a>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
