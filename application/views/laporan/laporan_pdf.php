<html>
<head>
	<meta charset="UTF-8">
	<style>
		@page { margin: 2cm; }
		body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1e293b; line-height: 1.5; }
		.header { border-bottom: 3px solid #1e293b; padding-bottom: 12px; margin-bottom: 15px; }
		.header h1 { margin: 0; font-size: 18px; color: #1e293b; letter-spacing: 1px; }
		.header .sub { font-size: 8px; color: #64748b; margin-top: 3px; }
		.period { text-align: center; font-size: 11px; color: #475569; margin-bottom: 20px; font-weight: bold; letter-spacing: 0.5px; }
		.section-title { border-bottom: 1.5px solid #1e293b; padding-bottom: 4px; font-size: 11px; font-weight: bold; color: #1e293b; margin: 20px 0 8px 0; letter-spacing: 0.5px; }
		table { width: 100%; border-collapse: collapse; margin: 6px 0; font-size: 9px; }
		th { background: #1e293b; color: #fff; padding: 6px; text-align: left; font-size: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
		td { padding: 5px 6px; border-bottom: 1px solid #e2e8f0; }
		tr:nth-child(even) { background: #f8fafc; }
		tfoot td { font-weight: bold; background: #f1f5f9; padding: 6px; }
		.text-right { text-align: right; }
		.text-center { text-align: center; }
		.stok-habis { font-weight: bold; }
		.stok-normal { color: #22c55e; }
		.stok-menipis { color: #dc2626; }
		.footer { text-align: center; margin-top: 35px; font-size: 8px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
	</style>
</head>
<body>
	<div class="header">
		<h1>RUMAH SAKIT TECHNO MEDIC</h1>
		<div class="sub">Kabupaten Bantul, Daerah Istimewa Yogyakarta &nbsp;|&nbsp; Telp: (0274) 555-1234</div>
	</div>

	<div class="period">LAPORAN PERIODE <?= format_tanggal_singkat($start_date) ?> — <?= format_tanggal_singkat($end_date) ?></div>

	<?php if (isset($pendapatan)): ?>
	<div class="section-title">Pendapatan</div>
	<table>
		<thead><tr><th>Tanggal</th><th class="text-center">Jumlah Transaksi</th><th class="text-right">Total</th></tr></thead>
		<tbody>
			<?php $grand = 0; foreach ($pendapatan as $p): $grand += $p->total; ?>
			<tr>
				<td><?= format_tanggal_singkat($p->tgl) ?></td>
				<td class="text-center"><?= $p->jumlah_transaksi ?></td>
				<td class="text-right"><?= 'Rp ' . number_format($p->total, 0, ',', '.') ?></td>
			</tr>
			<?php endforeach; ?>
		</tbody>
		<tfoot>
			<tr><td colspan="2" class="text-right">Total Pendapatan</td><td class="text-right"><?= 'Rp ' . number_format($grand, 0, ',', '.') ?></td></tr>
		</tfoot>
	</table>
	<?php endif; ?>

	<?php if (isset($kunjungan)): ?>
	<div class="section-title">Kunjungan per Poli</div>
	<table>
		<thead><tr><th>Poli</th><th class="text-center" style="width:120px">Jumlah Kunjungan</th></tr></thead>
		<tbody>
			<?php foreach ($kunjungan as $k): ?>
			<tr><td><?= $k->nama ?></td><td class="text-center"><?= $k->jumlah ?></td></tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php endif; ?>

	<?php if (isset($diagnosis)): ?>
	<div class="section-title">10 Diagnosa Terbanyak</div>
	<table>
		<thead><tr><th style="width:80px">ICD-10</th><th>Diagnosa</th><th class="text-center" style="width:80px">Jumlah</th></tr></thead>
		<tbody>
			<?php foreach ($diagnosis as $d): ?>
			<tr><td><?= $d->kode_icd ?></td><td><?= $d->nama ?></td><td class="text-center"><?= $d->jumlah ?></td></tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php endif; ?>

	<?php if (isset($stok_menipis)): ?>
	<div class="section-title">Stok Obat Menipis</div>
	<table>
		<thead><tr><th style="width:80px">Kode</th><th>Obat</th><th class="text-center" style="width:60px">Stok</th><th class="text-center" style="width:80px">Stok Minimal</th></tr></thead>
		<tbody>
			<?php if ($stok_menipis): foreach ($stok_menipis as $s): ?>
			<tr>
				<td><?= $s->kode ?></td>
				<td><?= $s->nama ?></td>
				<td class="text-center stok-menipis"><?= $s->stok ?></td>
				<td class="text-center"><?= $s->stok_minimal ?></td>
			</tr>
			<?php endforeach; else: ?>
			<tr><td colspan="4" class="text-center" style="color:#94a3b8">Semua stok dalam kondisi aman</td></tr>
			<?php endif; ?>
		</tbody>
	</table>
	<?php endif; ?>

	<div class="footer">
		<p>Dicetak pada: <?= date('d/m/Y H:i') ?></p>
	</div>
</body>
</html>
