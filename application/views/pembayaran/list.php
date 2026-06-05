<div class="card">
	<div class="card-header d-flex justify-content-between align-items-center">
		<h6 class="mb-0">Data Pembayaran</h6>
		<a href="<?= site_url('pembayaran/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Pembayaran Baru</a>
	</div>
	<div class="card-body p-0">
		<div class="p-2 pb-0">
			<input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Cari pembayaran..." data-target="#pembayaranTable tbody tr">
		</div>
		<div class="table-responsive">
			<table class="table table-hover mb-0" id="pembayaranTable">
				<thead>
					<tr><th>Invoice</th><th>Tanggal</th><th>Pasien</th><th>Total</th><th>Diskon</th><th>Grand Total</th><th>Status</th><th>Aksi</th></tr>
				</thead>
				<tbody>
					<?php if (isset($bayar)): foreach ($bayar as $b): ?>
					<tr>
						<td><span class="badge bg-secondary"><?= $b->no_invoice ?></span></td>
						<td><?= format_tanggal_singkat($b->tgl_bayar) ?></td>
						<td><?= $b->pasien_nama ?></td>
						<td><?= format_rupiah($b->total) ?></td>
						<td><?= format_rupiah($b->diskon) ?></td>
						<td><strong><?= format_rupiah($b->grand_total) ?></strong></td>
						<td><?= status_badge($b->status) ?></td>
						<td>
							<a href="<?= site_url('pembayaran/view/'.$b->id) ?>" class="btn btn-info btn-sm btn-icon" title="Detail"><i class="fas fa-eye"></i></a>
							<a href="<?= site_url('pembayaran/pdf/'.$b->id) ?>" class="btn btn-danger btn-sm btn-icon" target="_blank" title="Cetak PDF"><i class="fas fa-file-pdf"></i></a>
							<?php if ($b->status == 'pending'): ?>
							<a href="<?= site_url('pembayaran/lunas/'.$b->id) ?>" class="btn btn-success btn-sm btn-icon" title="Lunas"><i class="fas fa-check"></i></a>
							<a href="<?= site_url('pembayaran/batal/'.$b->id) ?>" class="btn btn-danger btn-sm btn-icon" data-confirm="Batalkan?" title="Batal"><i class="fas fa-times"></i></a>
							<?php endif; ?>
						</td>
					</tr>
					<?php endforeach; endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
