<div class="card">
	<div class="card-header"><h6 class="mb-0">Data Resep</h6></div>
	<div class="card-body p-0">
		<div class="p-2 pb-0">
			<input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Cari resep..." data-target="#resepTable tbody tr">
		</div>
		<div class="table-responsive">
			<table class="table table-hover mb-0" id="resepTable">
				<thead>
					<tr><th>Kode</th><th>Tanggal</th><th>Pasien</th><th>Dokter</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
				</thead>
				<tbody>
					<?php if (isset($resep)): foreach ($resep as $r): ?>
					<tr>
						<td><span class="badge bg-secondary"><?= $r->kode ?></span></td>
						<td><?= format_tanggal_singkat($r->tgl_resep) ?></td>
						<td><?= $r->pasien_nama ?></td>
						<td><?= $r->dokter_nama ?></td>
						<td><?= format_rupiah($r->total_harga) ?></td>
						<td><?= status_badge($r->status) ?></td>
						<td>
							<a href="<?= site_url('resep/view/'.$r->id) ?>" class="btn btn-info btn-sm btn-icon" title="Detail"><i class="fas fa-eye"></i></a>
							<a href="<?= site_url('resep/pdf/'.$r->id) ?>" class="btn btn-danger btn-sm btn-icon" target="_blank" title="Cetak PDF"><i class="fas fa-file-pdf"></i></a>
							<?php if ($r->status == 'menunggu'): ?>
							<a href="<?= site_url('resep/tebus/'.$r->id) ?>" class="btn btn-primary btn-sm btn-icon" title="Tebus"><i class="fas fa-cart-plus"></i></a>
							<?php endif; ?>
							<?php if ($r->status == 'ditebus'): ?>
							<a href="<?= site_url('resep/selesai/'.$r->id) ?>" class="btn btn-success btn-sm btn-icon" title="Selesai"><i class="fas fa-check"></i></a>
							<?php endif; ?>
						</td>
					</tr>
					<?php endforeach; endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
