<div class="card">
	<div class="card-header d-flex justify-content-between align-items-center">
		<h6 class="mb-0">Daftar Obat</h6>
		<a href="<?= site_url('obat/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah</a>
	</div>
	<div class="card-body p-0">
		<div class="p-2 pb-0">
			<input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Cari obat..." data-target="#obatTable tbody tr">
		</div>
		<div class="table-responsive">
			<table class="table table-hover mb-0" id="obatTable">
				<thead>
					<tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Supplier</th><th>Satuan</th><th>Harga Beli</th><th>Harga Jual</th><th>Stok</th><th>Stok Min</th><th>Aksi</th></tr>
				</thead>
				<tbody>
					<?php foreach ($obat as $o): ?>
					<tr>
						<td><?= $o->kode ?></td>
						<td><?= $o->nama ?></td>
						<td><?= $o->kategori_nama ?? '-' ?></td>
						<td><?= $o->supplier_nama ?? '-' ?></td>
						<td><?= $o->satuan ?></td>
						<td><?= format_rupiah($o->harga_beli) ?></td>
						<td><?= format_rupiah($o->harga_jual) ?></td>
						<td>
							<span class="<?= $o->stok <= $o->stok_minimal ? 'text-danger fw-bold' : '' ?>"><?= number_format($o->stok, 2, ',', '.') ?></span>
						</td>
						<td><?= number_format($o->stok_minimal, 2, ',', '.') ?></td>
						<td>
							<a href="<?= site_url('obat/edit/'.$o->id) ?>" class="btn btn-warning btn-sm btn-icon" title="Edit"><i class="fas fa-edit"></i></a>
							<a href="<?= site_url('obat/delete/'.$o->id) ?>" class="btn btn-danger btn-sm btn-icon" data-confirm="Nonaktifkan?" title="Nonaktifkan"><i class="fas fa-trash"></i></a>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
