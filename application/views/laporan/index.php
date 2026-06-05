<div class="card mb-3">
	<div class="card-header"><h6 class="mb-0">Filter Laporan</h6></div>
	<div class="card-body">
		<form method="GET" class="row g-2">
			<div class="col-md-4">
				<label class="form-label">Tanggal Mulai</label>
				<input type="date" name="start_date" class="form-control" value="<?= $start_date ?>">
			</div>
			<div class="col-md-4">
				<label class="form-label">Tanggal Akhir</label>
				<input type="date" name="end_date" class="form-control" value="<?= $end_date ?>">
			</div>
			<div class="col-md-4 d-flex align-items-end gap-1">
				<button type="submit" name="filter" value="1" class="btn btn-primary">
					<i class="fas fa-search me-1"></i>Tampilkan
				</button>
				<a href="<?= site_url('laporan/pdf?start_date='.$start_date.'&end_date='.$end_date) ?>" class="btn btn-danger" target="_blank">
					<i class="fas fa-file-pdf me-1"></i>PDF
				</a>
			</div>
		</form>
	</div>
</div>

<?php if (isset($pendapatan)): ?>
<div class="row">
	<div class="col-md-6">
		<div class="card mb-3">
			<div class="card-header"><h6 class="mb-0">Pendapatan</h6></div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-sm mb-0">
						<thead><tr><th>Tanggal</th><th>Transaksi</th><th>Total</th></tr></thead>
						<tbody>
							<?php $grand = 0; foreach ($pendapatan as $p): $grand += $p->total; ?>
							<tr>
								<td><?= format_tanggal_singkat($p->tgl) ?></td>
								<td><?= $p->jumlah_transaksi ?></td>
								<td><?= format_rupiah($p->total) ?></td>
							</tr>
							<?php endforeach; ?>
						</tbody>
						<tfoot>
							<tr class="table-active">
								<td colspan="2" class="text-end fw-bold">Total:</td>
								<td class="fw-bold"><?= format_rupiah($grand) ?></td>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
		</div>
	</div>
	<div class="col-md-6">
		<div class="card mb-3">
			<div class="card-header"><h6 class="mb-0">Kunjungan per Poli</h6></div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-sm mb-0">
						<thead><tr><th>Poli</th><th>Jumlah</th></tr></thead>
						<tbody>
							<?php foreach ($kunjungan as $k): ?>
							<tr><td><?= $k->nama ?></td><td><?= $k->jumlah ?></td></tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
		<div class="card mb-3">
			<div class="card-header"><h6 class="mb-0">10 Diagnosa Terbanyak</h6></div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-sm mb-0">
						<thead><tr><th>ICD-10</th><th>Diagnosa</th><th>Jumlah</th></tr></thead>
						<tbody>
							<?php foreach ($diagnosis as $d): ?>
							<tr><td><?= $d->kode_icd ?></td><td><?= $d->nama ?></td><td><?= $d->jumlah ?></td></tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
<?php endif; ?>

<div class="card">
	<div class="card-header"><h6 class="mb-0">Stok Obat Menipis</h6></div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-sm mb-0">
				<thead><tr><th>Kode</th><th>Obat</th><th>Stok</th><th>Stok Minimal</th></tr></thead>
				<tbody>
					<?php if ($stok_menipis): foreach ($stok_menipis as $s): ?>
					<tr>
						<td><?= $s->kode ?></td>
						<td><?= $s->nama ?></td>
						<td class="text-danger fw-bold"><?= $s->stok ?></td>
						<td><?= $s->stok_minimal ?></td>
					</tr>
					<?php endforeach; else: ?>
					<tr><td colspan="4" class="text-center text-muted">Semua stok aman</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
