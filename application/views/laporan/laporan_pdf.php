<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Laporan — <?= $nama_rs ?></title>
	<style>
		body { font-family: 'DejaVu Sans', sans-serif; font-size: 9pt; color: #1e293b; }
		.header { text-align: center; border-bottom: 2px solid #16a34a; padding-bottom: 10px; margin-bottom: 15px; }
		.header h2 { margin: 0; font-size: 14pt; }
		.header p { margin: 2px 0; color: #64748b; font-size: 8pt; }
		.period { text-align: center; font-size: 10pt; color: #16a34a; margin-bottom: 20px; font-weight: bold; }
		.section-title { border-bottom: 1.5px solid #16a34a; padding-bottom: 3px; font-size: 10pt; font-weight: bold; color: #1e293b; margin: 18px 0 8px; }
		table { width: 100%; border-collapse: collapse; margin: 6px 0; font-size: 8pt; }
		th { background: #16a34a; color: #fff; padding: 5px 8px; text-align: left; }
		td { padding: 4px 8px; border-bottom: 1px solid #e2e8f0; }
		tr:nth-child(even) { background: #f8fafc; }
		tfoot td { font-weight: bold; background: #f1f5f9; padding: 5px 8px; }
		.text-right { text-align: right; }
		.text-center { text-align: center; }
		.stok-menipis { color: #dc2626; font-weight: bold; }
		.footer { text-align: center; margin-top: 30px; font-size: 7pt; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
	</style>
</head>
<body>
	<div class="header">
		<h2><?= $nama_rs ?></h2>
		<p><?= $alamat_rs ?><?= $kota_rs ? ', ' . $kota_rs : '' ?> &mdash; Telp: <?= $telp_rs ?: '-' ?></p>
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
				<td class="text-right">Rp <?= number_format((int)$p->total, 0, ',', '.') ?></td>
			</tr>
			<?php endforeach; ?>
		</tbody>
		<tfoot>
			<tr><td colspan="2" class="text-right">Total Pendapatan</td><td class="text-right">Rp <?= number_format((int)$grand, 0, ',', '.') ?></td></tr>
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
				<td class="text-center stok-menipis"><?= (int)$s->stok ?></td>
				<td class="text-center"><?= (int)$s->stok_minimal ?></td>
			</tr>
			<?php endforeach; else: ?>
			<tr><td colspan="4" class="text-center" style="color:#94a3b8">Semua stok dalam kondisi aman</td></tr>
			<?php endif; ?>
		</tbody>
	</table>
	<?php endif; ?>

	<div class="footer">
		<p>Dicetak dari <?= $nama_rs ?> &mdash; Dicetak pada: <?= date('d/m/Y H:i') ?></p>
	</div>
</body>
</html>