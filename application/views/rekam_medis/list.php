<div class="card">
	<div class="card-header">
		<h6 class="mb-0">Rekam Medis</h6>
	</div>
	<div class="card-body p-0">
		<div class="p-2 pb-0">
			<input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Cari rekam medis..." data-target="#rmTable tbody tr">
		</div>
		<div class="table-responsive">
			<table class="table table-hover mb-0" id="rmTable">
				<thead>
					<tr><th>Tanggal</th><th>Pasien</th><th>Dokter</th><th>Diagnosa</th><th>Aksi</th></tr>
				</thead>
				<tbody>
					<?php if (isset($rm)): foreach ($rm as $r): ?>
					<tr>
						<td><?= format_tanggal_singkat($r->tgl_periksa) ?></td>
						<td><?= $r->pasien_nama ?> <span class="text-muted">(<?= $r->no_rm ?>)</span></td>
						<td><?= $r->dokter_nama ?></td>
						<td><?= $r->diagnosa_utama_id ?? '-' ?></td>
						<td>
							<a href="<?= site_url('rekam_medis/view/'.$r->id) ?>" class="btn btn-info btn-sm btn-icon" title="Detail"><i class="fas fa-eye"></i></a>
							<a href="<?= site_url('rekam_medis/pdf/'.$r->id) ?>" class="btn btn-danger btn-sm btn-icon" target="_blank" title="Cetak PDF"><i class="fas fa-file-pdf"></i></a>
							<a href="<?= site_url('resep/create/'.$r->id) ?>" class="btn btn-success btn-sm btn-icon" title="Buat Resep"><i class="fas fa-prescription"></i></a>
						</td>
					</tr>
					<?php endforeach; endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
