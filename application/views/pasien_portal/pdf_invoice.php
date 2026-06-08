<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Invoice — <?= $bayar->no_invoice ?></title>
	<style>
		body { font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; color: #1e293b; }
		.header { text-align: center; border-bottom: 2px solid #16a34a; padding-bottom: 10px; margin-bottom: 20px; }
		.header h2 { margin: 0; font-size: 14pt; }
		.header p { margin: 2px 0; color: #64748b; font-size: 8pt; }
		.invoice-title { text-align: right; font-size: 16pt; font-weight: bold; color: #16a34a; margin-bottom: 15px; }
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
		<p><?= $alamat_rs ?: 'Jl. Kesehatan No. 1' ?> &mdash; Telp: <?= $telp_rs ?: '(021) 1234-5678' ?> &mdash; <?= $email_rs ?: 'info@simrs.com' ?></p>
	</div>

	<div class="invoice-title">INVOICE</div>

	<table class="info">
		<tr><td>No. Invoice</td><td>: <?= $bayar->no_invoice ?></td></tr>
		<tr><td>Pasien</td><td>: <?= $bayar->pasien_nama ?> (<?= $bayar->no_rm ?>)</td></tr>
		<tr><td>No. Registrasi</td><td>: <?= $bayar->no_registrasi ?? '-' ?></td></tr>
		<tr><td>Tanggal</td><td>: <?= format_tanggal($bayar->tgl_bayar) ?></td></tr>
		<tr><td>Status</td><td>: <?= ucfirst($bayar->status) ?></td></tr>
	</table>

	<table class="items">
		<thead><tr><th>Keterangan</th><th style="width:80px">Jumlah</th><th style="width:120px">Subtotal</th></tr></thead>
		<tbody>
			<?php foreach ($detail as $d): ?>
			<tr>
				<td><?= $d->keterangan ?></td>
				<td><?= (int)$d->jumlah ?></td>
				<td>Rp <?= number_format((int)$d->subtotal, 0, ',', '.') ?></td>
			</tr>
			<?php endforeach; ?>
			<tr class="total">
				<td colspan="2">Grand Total</td>
				<td>Rp <?= number_format((int)$bayar->grand_total, 0, ',', '.') ?></td>
			</tr>
		</tbody>
	</table>

	<div class="footer">
		<p>Terima kasih telah mempercayakan kesehatan Anda kepada <?= $nama_rs ?></p>
	</div>
</body>
</html>
