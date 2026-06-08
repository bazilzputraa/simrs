<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Penerimaan Obat — <?= $penerimaan->kode ?></title>
	<style>
		body { font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; color: #1e293b; }
		.header { text-align: center; border-bottom: 2px solid #16a34a; padding-bottom: 10px; margin-bottom: 20px; }
		.header h2 { margin: 0; font-size: 14pt; }
		.header p { margin: 2px 0; color: #64748b; font-size: 8pt; }
		.doc-title { text-align: center; font-size: 12pt; font-weight: bold; color: #16a34a; margin-bottom: 18px; }
		.info-table { width: 100%; font-size: 9pt; margin-bottom: 15px; }
		.info-table td { padding: 2px 5px; }
		.info-table td:first-child { color: #64748b; width: 110px; }
		table.items { width: 100%; border-collapse: collapse; margin: 12px 0; }
		table.items th { background: #16a34a; color: #fff; padding: 5px 8px; font-size: 9pt; text-align: left; }
		table.items td { padding: 4px 8px; font-size: 9pt; border-bottom: 1px solid #e2e8f0; }
		table.items tr:nth-child(even) { background: #f8fafc; }
		.catatan { border: 1px solid #e2e8f0; padding: 10px 12px; margin-top: 15px; font-size: 9pt; border-radius: 4px; }
		.catatan strong { color: #1e293b; }
		.footer { text-align: center; margin-top: 30px; font-size: 8pt; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
	</style>
</head>
<body>
	<div class="header">
		<h2><?= $nama_rs ?></h2>
		<p><?= $alamat_rs ?><?= $kota_rs ? ', ' . $kota_rs : '' ?> &mdash; Telp: <?= $telp_rs ?: '-' ?></p>
	</div>

	<div class="doc-title">PENERIMAAN OBAT</div>

	<table class="info-table">
		<tr><td>Kode</td><td>: <?= $penerimaan->kode ?></td></tr>
		<tr><td>Tanggal Terima</td><td>: <?= format_tanggal($penerimaan->tgl_terima) ?></td></tr>
		<tr><td>Supplier</td><td>: <?= $penerimaan->supplier_nama ?? '-' ?></td></tr>
	</table>

	<table class="items">
		<thead>
			<tr><th style="width:30px">No</th><th>Kode</th><th>Nama Obat</th><th>Satuan</th><th style="text-align:right;width:70px">Qty</th><th style="text-align:right;width:90px">Harga Beli</th><th style="text-align:right;width:110px">Subtotal</th></tr>
		</thead>
		<tbody>
			<?php $no = 1; $total = 0; foreach ($detail as $d): $sub = (float)$d->harga_beli * (float)$d->qty; $total += $sub; ?>
			<tr>
				<td><?= $no++ ?></td>
				<td><span><?= $d->obat_kode ?></span></td>
				<td><?= $d->obat_nama ?></td>
				<td><?= $d->satuan ?></td>
				<td style="text-align:right"><?= number_format((float)$d->qty, 2, ',', '.') ?></td>
				<td style="text-align:right">Rp <?= number_format((float)$d->harga_beli, 0, ',', '.') ?></td>
				<td style="text-align:right">Rp <?= number_format($sub, 2, ',', '.') ?></td>
			</tr>
			<?php endforeach; ?>
		</tbody>
		<tfoot>
			<tr><td colspan="6" style="text-align:right;font-weight:bold">Total</td><td style="text-align:right;font-weight:bold">Rp <?= number_format($total, 2, ',', '.') ?></td></tr>
		</tfoot>
	</table>

	<?php if ($penerimaan->catatan): ?>
	<div class="catatan"><strong>Catatan:</strong><br><?= nl2br($penerimaan->catatan) ?></div>
	<?php endif; ?>

	<div class="footer">
		<p>Dicetak dari <?= $nama_rs ?> &mdash; Dokumen ini sah secara elektronik</p>
	</div>
</body>
</html>
