<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Resep — <?= $resep->kode ?></title>
	<style>
		body { font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; color: #1e293b; }
		.header { text-align: center; border-bottom: 2px solid #16a34a; padding-bottom: 10px; margin-bottom: 20px; }
		.header h2 { margin: 0; font-size: 14pt; }
		.header p { margin: 2px 0; color: #64748b; font-size: 8pt; }
		.info { width: 100%; margin-bottom: 15px; }
		.info td { padding: 2px 5px; font-size: 9pt; }
		.info td:first-child { width: 120px; color: #64748b; }
		table.items { width: 100%; border-collapse: collapse; }
		table.items th { background: #16a34a; color: #fff; padding: 5px 8px; font-size: 9pt; text-align: left; }
		table.items td { padding: 4px 8px; font-size: 9pt; border-bottom: 1px solid #e2e8f0; }
		table.items .total { font-weight: bold; background: #f8fafc; }
		.footer { margin-top: 30px; text-align: center; font-size: 8pt; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
	</style>
</head>
<body>
	<div class="header">
		<h2><?= $nama_rs ?></h2>
		<p><?= $alamat_rs ?: 'Jl. Kesehatan No. 1' ?> &mdash; Telp: <?= $telp_rs ?: '(021) 1234-5678' ?></p>
	</div>

	<table class="info">
		<tr><td>Kode Resep</td><td>: <?= $resep->kode ?></td></tr>
		<tr><td>Pasien</td><td>: <?= $resep->pasien_nama ?> (<?= $resep->no_rm ?>)</td></tr>
		<tr><td>Dokter</td><td>: <?= $resep->dokter_nama ?></td></tr>
		<tr><td>Tanggal</td><td>: <?= format_tanggal($resep->tgl_resep) ?></td></tr>
	</table>

	<table class="items">
		<thead><tr><th>Obat</th><th style="width:80px">Jumlah</th><th style="width:100px">Harga</th><th style="width:100px">Subtotal</th></tr></thead>
		<tbody>
			<?php $total = 0; ?>
			<?php foreach ($detail as $d): $sub = $d->jumlah * $d->harga_jual; $total += $sub; ?>
			<tr>
				<td><?= $d->obat_nama ?></td>
				<td><?= $d->jumlah ?></td>
				<td>Rp <?= number_format($d->harga_jual, 0, ',', '.') ?></td>
				<td>Rp <?= number_format($sub, 0, ',', '.') ?></td>
			</tr>
			<?php endforeach; ?>
			<tr class="total">
				<td colspan="3">Total</td>
				<td>Rp <?= number_format($total, 0, ',', '.') ?></td>
			</tr>
		</tbody>
	</table>

	<div class="footer">
		<p>Dicetak dari <?= $nama_rs ?> &mdash; Dokumen ini sah secara elektronik</p>
	</div>
</body>
</html>
