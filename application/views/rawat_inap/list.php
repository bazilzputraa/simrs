<div class="mb-3">
	<a href="<?= site_url('rawat_inap/admisi') ?>" class="btn btn-primary"><i class="fas fa-plus-circle me-1"></i>Admisi Baru</a>
</div>

<ul class="nav nav-tabs mb-3" role="tablist">
	<li class="nav-item">
		<button class="nav-link active" data-bs-toggle="tab" data-bs-target="#aktif" type="button">
			<i class="fas fa-bed me-1"></i>Rawat Inap Aktif <span class="badge badge-accent ms-1"><?= count($aktif) ?></span>
		</button>
	</li>
	<li class="nav-item">
		<button class="nav-link" data-bs-toggle="tab" data-bs-target="#riwayat" type="button">
			<i class="fas fa-history me-1"></i>Riwayat
		</button>
	</li>
</ul>

<div class="tab-content">
	<div class="tab-pane fade show active" id="aktif">
		<div class="card">
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover mb-0">
						<thead>
							<tr>
								<th>No. RM</th><th>Pasien</th><th>Ruangan</th><th>TT</th><th>Masuk</th><th>Lama</th><th>Dokter</th><th>Aksi</th>
							</tr>
						</thead>
						<tbody>
							<?php if ($aktif): ?>
							<?php foreach ($aktif as $r): ?>
							<tr>
								<td><?= $r->no_rm ?></td>
								<td><strong><?= $r->pasien_nama ?></strong></td>
								<td><?= $r->ruangan_nama ?></td>
								<td><?= $r->tt_kode ?></td>
								<td><?= date('d/m/y H:i', strtotime($r->tgl_masuk)) ?></td>
								<td><?= substr($r->lama_rawat, 0, 8) ?></td>
								<td><?= $r->dokter_nama ?? '-' ?></td>
								<td>
									<a href="<?= site_url('rawat_inap/detail/'.$r->id) ?>" class="btn btn-info btn-sm btn-icon" title="Detail"><i class="fas fa-eye"></i></a>
									<a href="<?= site_url('rawat_inap/discharge/'.$r->id) ?>" class="btn btn-secondary btn-sm btn-icon" title="Discharge"><i class="fas fa-door-open"></i></a>
								</td>
							</tr>
							<?php endforeach; ?>
							<?php else: ?>
							<tr><td colspan="8" class="text-center text-muted">Tidak ada pasien rawat inap</td></tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<div class="tab-pane fade" id="riwayat">
		<div class="card">
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover mb-0">
						<thead>
							<tr>
								<th>No. RM</th><th>Pasien</th><th>Ruangan</th><th>TT</th><th>Masuk</th><th>Keluar</th><th>Status</th>
							</tr>
						</thead>
						<tbody>
							<?php if ($riwayat): ?>
							<?php foreach ($riwayat as $r): ?>
							<tr>
								<td><?= $r->no_rm ?></td>
								<td><?= $r->pasien_nama ?></td>
								<td><?= $r->ruangan_nama ?></td>
								<td><?= $r->tt_kode ?></td>
								<td><?= date('d/m/y H:i', strtotime($r->tgl_masuk)) ?></td>
								<td><?= $r->tgl_keluar ? date('d/m/y H:i', strtotime($r->tgl_keluar)) : '-' ?></td>
								<td><?= status_badge($r->status) ?></td>
							</tr>
							<?php endforeach; ?>
							<?php else: ?>
							<tr><td colspan="7" class="text-center text-muted">Belum ada riwayat rawat inap</td></tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
