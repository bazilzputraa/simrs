<div class="card">
	<div class="card-header d-flex justify-content-between">
		<h6 class="mb-0">Detail Pembayaran: <?= $row->no_invoice ?></h6>
		<div>
			<a href="<?= site_url('pembayaran/pdf/'.$row->id) ?>" class="btn btn-danger btn-sm" target="_blank"><i class="fas fa-file-pdf me-1"></i>Cetak PDF</a>
			<a href="<?= site_url('pembayaran') ?>" class="btn btn-secondary btn-sm">Kembali</a>
		</div>
	</div>
	<div class="card-body">
		<div class="row mb-3">
			<div class="col-md-3"><strong>Pasien:</strong> <?= $row->pasien_nama ?></div>
			<div class="col-md-2"><strong>No. RM:</strong> <?= $row->no_rm ?></div>
			<div class="col-md-3"><strong>No. Registrasi:</strong> <?= $row->no_registrasi ?? '-' ?></div>
			<div class="col-md-2"><strong>Status:</strong> <?= status_badge($row->status) ?></div>
			<div class="col-md-2"><strong>Metode:</strong> <?= ucfirst($row->metode_bayar) ?></div>
		</div>

		<div class="table-responsive">
		<table class="table table-bordered">
			<thead>
				<tr><th>Kategori</th><th>Keterangan</th><th>Jumlah</th><th>Subtotal</th></tr>
			</thead>
			<tbody>
				<?php foreach ($detail as $d): ?>
				<tr>
					<td><?= ucfirst($d->kategori) ?></td>
					<td><?= $d->keterangan ?></td>
					<td><?= number_format($d->jumlah, 0, ',', '.') ?></td>
					<td><?= format_rupiah($d->subtotal) ?></td>
				</tr>
				<?php endforeach; ?>
			</tbody>
			<tfoot>
				<tr class="table-active">
					<td colspan="3" class="text-end fw-bold">Total:</td>
					<td class="fw-bold"><?= format_rupiah($row->total) ?></td>
				</tr>
				<tr>
					<td colspan="3" class="text-end">Diskon:</td>
					<td><?= format_rupiah($row->diskon) ?></td>
				</tr>
				<tr class="table-primary">
					<td colspan="3" class="text-end fw-bold">Grand Total:</td>
					<td class="fw-bold"><?= format_rupiah($row->grand_total) ?></td>
				</tr>
			</tfoot>
		</table>
		</div>

		<?php if ($row->status == 'pending'): ?>
		<a href="<?= site_url('pembayaran/lunas/'.$row->id) ?>" class="btn btn-success"><i class="fas fa-check me-1"></i>Tandai Lunas</a>
		<a href="<?= site_url('pembayaran/batal/'.$row->id) ?>" class="btn btn-danger" data-confirm="Batalkan?"><i class="fas fa-times me-1"></i>Batalkan</a>
		<?php endif; ?>
	</div>
</div>
