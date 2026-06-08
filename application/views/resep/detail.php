<div class="card">
	<div class="card-header d-flex justify-content-between">
		<h6 class="mb-0">Detail Resep: <?= $row->kode ?></h6>
		<div>
			<a href="<?= site_url('resep/pdf/'.$row->id) ?>" class="btn btn-danger btn-sm" target="_blank"><i class="fas fa-file-pdf me-1"></i>Cetak PDF</a>
			<a href="<?= site_url('resep') ?>" class="btn btn-secondary btn-sm">Kembali</a>
		</div>
	</div>
	<div class="card-body">
		<div class="row mb-3">
			<div class="col-md-4"><strong>Pasien:</strong> <?= $row->pasien_nama ?> (<?= $row->no_rm ?>)</div>
			<div class="col-md-4"><strong>Dokter:</strong> <?= $row->dokter_nama ?></div>
			<div class="col-md-4"><strong>Status:</strong> <?= status_badge($row->status) ?></div>
		</div>

		<div class="table-responsive">
		<table class="table table-bordered">
			<thead>
				<tr><th>Obat</th><th>Jumlah</th><th>Aturan Pakai</th><th>Harga</th><th>Subtotal</th></tr>
			</thead>
			<tbody>
				<?php $total = 0; foreach ($detail as $d): $sub = $d->harga_jual * $d->jumlah; $total += $sub; ?>
				<tr>
					<td><?= $d->obat_nama ?></td>
					<td><?= number_format($d->jumlah, 2, ',', '.') ?></td>
					<td><?= $d->aturan_pakai ?? '-' ?></td>
					<td><?= format_rupiah($d->harga_jual) ?></td>
					<td><?= format_rupiah($sub) ?></td>
				</tr>
				<?php endforeach; ?>
			</tbody>
			<tfoot>
				<tr class="table-active">
					<td colspan="4" class="text-end fw-bold">Total:</td>
					<td class="fw-bold"><?= format_rupiah($total) ?></td>
				</tr>
			</tfoot>
		</table>
		</div>
	</div>
</div>
