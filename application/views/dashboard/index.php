<div class="row g-3 mb-3">
	<div class="col-lg-3 col-6">
		<div class="card text-bg-primary border-0 overflow-hidden">
			<div class="card-body position-relative">
				<div class="stat-body">
					<h6 class="card-title">Pasien Terdaftar</h6>
					<h2 class="mb-0 counter-anim"><?= $total_pasien ?></h2>
				</div>
				<i class="fas fa-users stat-icon"></i>
			</div>
		</div>
	</div>
	<div class="col-lg-3 col-6">
		<div class="card text-bg-success border-0 overflow-hidden">
			<div class="card-body position-relative">
				<div class="stat-body">
					<h6 class="card-title">Dokter Aktif</h6>
					<h2 class="mb-0 counter-anim"><?= $total_dokter ?></h2>
				</div>
				<i class="fas fa-user-md stat-icon"></i>
			</div>
		</div>
	</div>
	<div class="col-lg-3 col-6">
		<div class="card text-bg-warning border-0 overflow-hidden">
			<div class="card-body position-relative">
				<div class="stat-body">
					<h6 class="card-title">Kunjungan Hari Ini</h6>
					<h2 class="mb-0 counter-anim"><?= $pendaftaran_hari_ini ?></h2>
				</div>
				<i class="fas fa-clipboard-list stat-icon"></i>
			</div>
		</div>
	</div>
	<div class="col-lg-3 col-6">
		<div class="card text-bg-info border-0 overflow-hidden">
			<div class="card-body position-relative">
				<div class="stat-body">
					<h6 class="card-title">Pendapatan Hari Ini</h6>
					<h2 class="mb-0"><?= format_rupiah($pendapatan_hari_ini) ?></h2>
				</div>
				<i class="fas fa-money-bill-wave stat-icon"></i>
			</div>
		</div>
	</div>
</div>

<div class="row g-3 mb-3">
	<div class="col-md-6">
		<div class="card chart-card">
			<div class="card-header"><h6 class="mb-0"><i class="fas fa-chart-line me-2"></i>Kunjungan 7 Hari Terakhir</h6></div>
			<div class="card-body">
				<canvas id="chartKunjungan"></canvas>
			</div>
		</div>
	</div>
	<div class="col-md-6">
		<div class="card chart-card">
			<div class="card-header"><h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Pendapatan 7 Hari Terakhir</h6></div>
			<div class="card-body">
				<canvas id="chartPendapatan"></canvas>
			</div>
		</div>
	</div>
</div>

<div class="row g-3 mb-3">
	<div class="col-md-6">
		<div class="card chart-card">
			<div class="card-header"><h6 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Kunjungan per Poli (Hari Ini)</h6></div>
			<div class="card-body">
				<canvas id="chartPoli"></canvas>
			</div>
		</div>
	</div>
	<div class="col-md-6">
		<div class="card chart-card">
			<div class="card-header"><h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Status Antrean Hari Ini</h6></div>
			<div class="card-body">
				<canvas id="chartStatus"></canvas>
			</div>
		</div>
	</div>
</div>

<div class="row g-3">
	<div class="col-md-6">
		<div class="card">
			<div class="card-header"><h6 class="mb-0"><i class="fas fa-clock me-2"></i>Antrian Menunggu</h6></div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-striped mb-0">
						<thead>
							<tr><th>No. Reg</th><th>Pasien</th><th>Poli</th><th>Aksi</th></tr>
						</thead>
						<tbody>
							<?php if ($antrian): ?>
							<?php foreach ($antrian as $a): ?>
							<tr>
								<td><?= $a->no_registrasi ?></td>
								<td><?= $a->pasien_nama ?></td>
								<td><?= $a->poli_nama ?? '-' ?></td>
								<td>
									<a href="<?= site_url('rekam_medis/create/'.$a->id) ?>" class="btn btn-sm btn-primary">
										<i class="fas fa-stethoscope"></i> Periksa
									</a>
								</td>
							</tr>
							<?php endforeach; ?>
							<?php else: ?>
							<tr><td colspan="4" class="text-center text-muted">Tidak ada antrian</td></tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	<div class="col-md-6">
		<div class="card">
			<div class="card-header"><h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Akses Cepat</h6></div>
			<div class="card-body">
				<div class="d-grid gap-2">
					<a href="<?= site_url('pendaftaran/create') ?>" class="btn btn-primary">
						<i class="fas fa-plus-circle me-2"></i>Pendaftaran Baru
					</a>
					<a href="<?= site_url('pasien/create') ?>" class="btn btn-success">
						<i class="fas fa-user-plus me-2"></i>Registrasi Pasien Baru
					</a>
					<a href="<?= site_url('pembayaran/create') ?>" class="btn btn-info">
						<i class="fas fa-cash-register me-2"></i>Pembayaran
					</a>
					<a href="<?= site_url('laporan') ?>" class="btn btn-secondary">
						<i class="fas fa-chart-bar me-2"></i>Lihat Laporan
					</a>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
$(function(){
var accent = '#16a34a';

// ── Kunjungan 7 Hari ──
(function(){
	var labels = [], data = [];
	<?php foreach ($chart_kunjungan as $r): ?>
	labels.push('<?= date('d/m', strtotime($r->tgl)) ?>');
	data.push(<?= (int)$r->jumlah ?>);
	<?php endforeach; ?>
	var ctx = document.getElementById('chartKunjungan');
	if (!ctx) return;
	var grad = ctx.getContext('2d').createLinearGradient(0,0,0,200);
	grad.addColorStop(0,'rgba(22,163,74,.35)');
	grad.addColorStop(1,'rgba(22,163,74,0)');
	new Chart(ctx, {
		type: 'line',
		data: {
			labels: labels,
			datasets: [{
				label: 'Kunjungan',
				data: data,
				borderColor: accent,
				backgroundColor: grad,
				fill: true,
				tension: .35,
				pointRadius: 4,
				pointBackgroundColor: accent,
				pointBorderColor: '#fff',
				pointBorderWidth: 2,
			}]
		},
		options: {
			responsive: true,
			maintainAspectRatio: false,
			plugins: { legend: { display: false } },
			scales: {
				y: { beginAtZero: true, ticks: { stepSize: 1 } }
			}
		}
	});
})();

// ── Pendapatan 7 Hari ──
(function(){
	var labels = [], data = [];
	<?php foreach ($chart_pendapatan as $r): ?>
	labels.push('<?= date('d/m', strtotime($r->tgl)) ?>');
	data.push(<?= (int)$r->total ?>);
	<?php endforeach; ?>
	var ctx = document.getElementById('chartPendapatan');
	if (!ctx) return;
	new Chart(ctx, {
		type: 'bar',
		data: {
			labels: labels,
			datasets: [{
				label: 'Pendapatan',
				data: data,
				backgroundColor: 'rgba(22,163,74,.15)',
				borderColor: accent,
				borderWidth: 2,
				borderRadius: 4,
			}]
		},
		options: {
			responsive: true,
			maintainAspectRatio: false,
			plugins: { legend: { display: false } },
			scales: {
				y: { beginAtZero: true, ticks: { callback: function(v){ return 'Rp' + v.toLocaleString('id'); } } }
			}
		}
	});
})();

// ── Kunjungan per Poli ──
(function(){
	var labels = [], data = [], colors = [];
	var palette = ['#16a34a','#0ea5e9','#f59e0b','#ef4444','#8b5cf6','#ec4899','#14b8a6','#f97316'];
	<?php foreach ($chart_poli as $i => $r): ?>
	labels.push('<?= $r->nama ?>');
	data.push(<?= (int)$r->jumlah ?>);
	colors.push(palette[<?= $i ?> % palette.length]);
	<?php endforeach; ?>
	var ctx = document.getElementById('chartPoli');
	if (!ctx) return;
	new Chart(ctx, {
		type: 'doughnut',
		data: {
			labels: labels,
			datasets: [{
				data: data,
				backgroundColor: colors,
				borderWidth: 2,
				borderColor: '#fff',
			}]
		},
		options: {
			responsive: true,
			maintainAspectRatio: false,
			plugins: {
				legend: { position: 'right', labels: { boxWidth: 12, padding: 12, font: { size: 11 } } }
			}
		}
	});
})();

// ── Status Antrean ──
(function(){
	var labels = [], data = [], colors = [];
	var statusMap = {
		'menunggu': ['Menunggu','#f59e0b'],
		'dipanggil': ['Dipanggil','#16a34a'],
		'diperiksa': ['Diperiksa','#0ea5e9'],
		'selesai': ['Selesai','#64748b'],
		'batal': ['Batal','#ef4444'],
	};
	<?php foreach ($chart_status as $r): ?>
	(function(){
		var m = statusMap['<?= $r->status ?>'] || ['<?= ucfirst($r->status) ?>','#94a3b8'];
		labels.push(m[0]);
		data.push(<?= (int)$r->jumlah ?>);
		colors.push(m[1]);
	})();
	<?php endforeach; ?>
	var ctx = document.getElementById('chartStatus');
	if (!ctx) return;
	new Chart(ctx, {
		type: 'bar',
		data: {
			labels: labels,
			datasets: [{
				data: data,
				backgroundColor: colors,
				borderRadius: 4,
			}]
		},
		options: {
			indexAxis: 'y',
			responsive: true,
			maintainAspectRatio: false,
			plugins: { legend: { display: false } },
			scales: {
				x: { beginAtZero: true, ticks: { stepSize: 1 } }
			}
		}
	});
})();
});
</script>
