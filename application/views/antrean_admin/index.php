<div class="d-flex justify-content-between align-items-center mb-3">
	<div>
		<h5 class="mb-0">Antrean Hari Ini</h5>
		<small class="text-muted"><?= date('d M Y') ?></small>
	</div>
	<a href="<?= site_url('liveboard') ?>" class="btn btn-outline-accent btn-sm" target="_blank">
		<i class="fas fa-tv me-1"></i>Liveboard
	</a>
</div>

<?php if (empty($antrean)): ?>
<div class="text-center py-5 text-muted">
	<i class="fas fa-check-circle fa-3x mb-3 d-block"></i>
	Semua antrean telah selesai hari ini.
</div>
<?php else: ?>

<?php
$per_poli = [];
foreach ($antrean as $a) {
	$pid = $a->poli_id;
	if (!isset($per_poli[$pid])) {
		$per_poli[$pid] = [
			'nama' => $a->poli_nama ?? 'Poli #'.$pid,
			'antrean' => [],
		];
	}
	$per_poli[$pid]['antrean'][] = $a;
}
?>

<div class="row g-3">
	<?php foreach ($per_poli as $pid => $poli): ?>
	<div class="col-lg-6">
		<div class="card">
			<div class="card-header d-flex justify-content-between align-items-center py-2">
				<span class="fw-semibold"><?= $poli['nama'] ?></span>
				<span class="badge badge-accent"><?= count($poli['antrean']) ?> antrean</span>
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
				<table class="table table-hover mb-0 align-middle">
					<thead class="table-light">
						<tr>
							<th style="width:90px">No.</th>
							<th>Pasien</th>
							<th style="width:50px">Status</th>
							<th style="width:160px">Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($poli['antrean'] as $a): ?>
						<tr class="<?= $a->status == 'dipanggil' ? 'table-success' : '' ?>">
							<td><span class="badge bg-dark fs-6 px-2"><?= $a->no_antrean ?? '-' ?></span></td>
							<td>
								<div class="fw-semibold"><?= $a->pasien_nama ?></div>
								<?php if ($a->status == 'dipanggil'): ?>
									<small class="text-success"><i class="fas fa-bell me-1"></i>Panggilan ke-<?= $a->panggilan_ke ?></small>
								<?php endif; ?>
							</td>
							<td>
								<?php if ($a->status == 'menunggu'): ?>
									<span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i></span>
								<?php elseif ($a->status == 'dipanggil'): ?>
									<span class="badge bg-success"><i class="fas fa-bell me-1"></i></span>
								<?php endif; ?>
							</td>
							<td>
								<div class="btn-group btn-group-sm">
									<?php if ($a->status == 'menunggu'): ?>
										<a href="<?= site_url('antrean_admin/panggil/'.$a->id) ?>" class="btn btn-outline-success" title="Panggil"><i class="fas fa-bell"></i></a>
										<a href="<?= site_url('antrean_admin/lewati/'.$a->id) ?>" class="btn btn-outline-warning" title="Lewati"><i class="fas fa-forward"></i></a>
									<?php elseif ($a->status == 'dipanggil'): ?>
										<a href="<?= site_url('rekam_medis/create/'.$a->id) ?>" class="btn btn-outline-accent" title="Periksa"><i class="fas fa-stethoscope"></i></a>
										<a href="<?= site_url('antrean_admin/lewati/'.$a->id) ?>" class="btn btn-outline-warning" title="Lewati"><i class="fas fa-forward"></i></a>
									<?php endif; ?>
									<a href="<?= site_url('antrean_admin/batal/'.$a->id) ?>" class="btn btn-outline-danger" title="Batal" data-confirm="Batalkan antrean ini?"><i class="fas fa-times"></i></a>
								</div>
							</td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				</div>
			</div>
		</div>
	</div>
	<?php endforeach; ?>
</div>

<?php endif; ?>

<script>
$(function(){
	$('[data-confirm]').on('click', function(e){
		if( ! confirm($(this).data('confirm'))) e.preventDefault();
	});
});
</script>
