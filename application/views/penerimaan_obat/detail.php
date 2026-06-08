<div class="card mb-3">
	<div class="card-header d-flex justify-content-between align-items-center">
		<span>Detail Penerimaan Obat</span>
		<div>
			<a href="<?= site_url('penerimaan_obat/pdf/'.$penerimaan->id) ?>" class="btn btn-danger btn-sm" target="_blank"><i class="fas fa-file-pdf me-1"></i>Cetak PDF</a>
			<a href="<?= site_url('penerimaan_obat') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
		</div>
	</div>
	<div class="card-body">
		<div class="row mb-2">
			<div class="col-md-3 text-muted small">Kode</div>
			<div class="col-md-9"><strong><?= $penerimaan->kode ?></strong></div>
		</div>
		<div class="row mb-2">
			<div class="col-md-3 text-muted small">Tanggal Terima</div>
			<div class="col-md-9"><?= format_tanggal($penerimaan->tgl_terima) ?></div>
		</div>
		<div class="row mb-2">
			<div class="col-md-3 text-muted small">Supplier</div>
			<div class="col-md-9"><?= $penerimaan->supplier_nama ?? '-' ?></div>
		</div>
		<div class="row mb-2">
			<div class="col-md-3 text-muted small">Catatan</div>
			<div class="col-md-9"><?= $penerimaan->catatan ?? '-' ?></div>
		</div>
	</div>
</div>

<div class="card">
	<div class="card-header"><h6 class="mb-0">Item Obat</h6></div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0">
				<thead>
					<tr><th>Kode</th><th>Nama Obat</th><th>Satuan</th><th>Qty</th><th>Harga Beli</th></tr>
				</thead>
				<tbody>
					<?php foreach ($detail as $d): ?>
					<tr>
						<td><span class="badge bg-secondary"><?= $d->obat_kode ?></span></td>
						<td><?= $d->obat_nama ?></td>
						<td><?= $d->satuan ?></td>
						<td><?= number_format($d->qty, 2, ',', '.') ?></td>
						<td><?= format_rupiah($d->harga_beli) ?></td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
