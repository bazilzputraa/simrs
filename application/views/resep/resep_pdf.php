<html>
<head>
	<meta charset="UTF-8">
	<style>
		@page { margin: 2cm; }
		body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1e293b; line-height: 1.5; }
		.header { border-bottom: 3px solid #1e293b; padding-bottom: 12px; margin-bottom: 20px; }
		.header h1 { margin: 0; font-size: 18px; color: #1e293b; letter-spacing: 1px; }
		.header .sub { font-size: 8px; color: #64748b; margin-top: 3px; }
		.doc-title { text-align: center; font-size: 14px; font-weight: bold; color: #1e293b; margin-bottom: 18px; letter-spacing: 2px; text-transform: uppercase; }
		.info-table { width: 100%; font-size: 9px; margin-bottom: 18px; }
		.info-table td { padding: 2px 0; }
		.info-table td:first-child { color: #64748b; width: 100px; }
		table.obat { width: 100%; border-collapse: collapse; margin: 12px 0; }
		table.obat th { background: #1e293b; color: #fff; padding: 7px 6px; text-align: left; font-size: 9px; text-transform: uppercase; letter-spacing: 0.5px; }
		table.obat td { padding: 5px 6px; border-bottom: 1px solid #e2e8f0; font-size: 9px; }
		table.obat tr:nth-child(even) { background: #f8fafc; }
		table.obat tfoot td { font-weight: bold; background: #f1f5f9; padding: 6px; font-size: 9px; }
		.catatan { border: 1px solid #e2e8f0; padding: 10px 12px; margin-top: 15px; font-size: 9px; color: #475569; }
		.catatan strong { color: #1e293b; }
		.footer { text-align: center; margin-top: 35px; font-size: 8px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
		.signature { display: flex; justify-content: space-between; margin-top: 45px; font-size: 9px; }
		.signature div { text-align: center; width: 45%; }
		.signature .line { margin-top: 45px; border-top: 1px solid #1e293b; padding-top: 5px; font-size: 10px; color: #1e293b; }
		.signature .label { color: #64748b; font-size: 8px; margin-bottom: 5px; }
	</style>
</head>
<body>
	<div class="header">
		<h1>RUMAH SAKIT TECHNO MEDIC</h1>
		<div class="sub">Kabupaten Bantul, Daerah Istimewa Yogyakarta &nbsp;|&nbsp; Telp: (0274) 555-1234</div>
	</div>

	<div class="doc-title">Resep Obat</div>

	<table class="info-table">
		<tr><td>Kode Resep</td><td>: <?= $row->kode ?></td></tr>
		<tr><td>Tanggal</td><td>: <?= format_tanggal($row->tgl_resep) ?></td></tr>
		<tr><td>Pasien</td><td>: <?= $row->pasien_nama ?> (<?= $row->no_rm ?>)</td></tr>
		<tr><td>Dokter</td><td>: <?= $row->dokter_nama ?></td></tr>
	</table>

	<table class="obat">
		<thead>
			<tr><th style="width:30px">No</th><th>Obat</th><th style="text-align:center;width:60px">Jumlah</th><th>Aturan Pakai</th><th style="text-align:right;width:90px">Harga</th><th style="text-align:right;width:110px">Subtotal</th></tr>
		</thead>
		<tbody>
			<?php $no = 1; $total = 0; foreach ($detail as $d): $sub = $d->harga_jual * $d->jumlah; $total += $sub; ?>
			<tr>
				<td><?= $no++ ?></td>
				<td><?= $d->obat_nama ?></td>
				<td style="text-align:center"><?= $d->jumlah ?></td>
				<td><?= $d->aturan_pakai ?? '-' ?></td>
				<td style="text-align:right"><?= 'Rp ' . number_format($d->harga_jual, 0, ',', '.') ?></td>
				<td style="text-align:right"><?= 'Rp ' . number_format($sub, 0, ',', '.') ?></td>
			</tr>
			<?php endforeach; ?>
		</tbody>
		<tfoot>
			<tr><td colspan="5" style="text-align:right">Total</td><td style="text-align:right"><?= 'Rp ' . number_format($total, 0, ',', '.') ?></td></tr>
		</tfoot>
	</table>

	<?php if ($row->catatan): ?>
	<div class="catatan"><strong>Catatan:</strong><br><?= nl2br($row->catatan) ?></div>
	<?php endif; ?>

	<div class="signature">
		<div>
			<div class="label">Dokter</div>
			<div class="line"><?= $row->dokter_nama ?></div>
		</div>
		<div>
			<div class="label">Pasien</div>
			<div class="line"><?= $row->pasien_nama ?></div>
		</div>
	</div>

	<div class="footer">
		<p>Dicetak pada: <?= date('d/m/Y H:i') ?></p>
	</div>
</body>
</html>
