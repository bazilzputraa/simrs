<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Invoice — <?= $row->no_invoice ?></title>
	<style>
		body { font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; color: #1e293b; }
		.header { text-align: center; border-bottom: 2px solid #16a34a; padding-bottom: 10px; margin-bottom: 20px; }
		.header h2 { margin: 0; font-size: 14pt; }
		.header p { margin: 2px 0; color: #64748b; font-size: 8pt; }
		.doc-title { text-align: center; font-size: 14pt; font-weight: bold; color: #16a34a; margin-bottom: 18px; letter-spacing: 2px; }
		.info-table { width: 100%; font-size: 9pt; }
		.info-table td { padding: 2px 5px; }
		.info-table td:first-child { color: #64748b; width: 110px; }
		.info-right { text-align: right; }
		.info-right .info-table td:first-child { width: auto; padding-right: 8px; }
		table.items { width: 100%; border-collapse: collapse; margin: 15px 0; }
		table.items th { background: #16a34a; color: #fff; padding: 5px 8px; font-size: 9pt; text-align: left; }
		table.items td { padding: 4px 8px; font-size: 9pt; border-bottom: 1px solid #e2e8f0; }
		table.items tr:nth-child(even) { background: #f8fafc; }
		.total-table { width: 280px; margin-left: auto; font-size: 9pt; border-collapse: collapse; margin-top: 10px; }
		.total-table td { padding: 4px 8px; border-bottom: 1px solid #e2e8f0; }
		.total-table .total-label { color: #64748b; }
		.total-table .grand-total td { font-size: 11pt; font-weight: bold; background: #16a34a; color: #fff; padding: 6px 8px; border: none; }
		.status-badge { display: inline-block; padding: 2px 10px; font-size: 8pt; font-weight: bold; }
		.status-lunas { background: #16a34a; color: #fff; }
		.status-pending { background: #f59e0b; color: #fff; }
		.footer { text-align: center; margin-top: 30px; font-size: 8pt; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
	</style>
</head>
<body>
	<div class="header">
		<h2><?= $nama_rs ?></h2>
		<p><?= $alamat_rs ?><?= $kota_rs ? ', ' . $kota_rs : '' ?> &mdash; Telp: <?= $telp_rs ?: '-' ?><?= $email_rs ? ' &mdash; ' . $email_rs : '' ?></p>
	</div>

	<div class="doc-title">INVOICE</div>

	<table style="width:100%"><tr>
		<td style="width:50%">
			<table class="info-table">
				<tr><td>No. Invoice</td><td>: <?= $row->no_invoice ?></td></tr>
				<tr><td>Tanggal</td><td>: <?= format_tanggal($row->tgl_bayar) ?></td></tr>
				<tr><td>Status</td><td>: <span class="status-badge status-<?= $row->status ?>"><?= strtoupper($row->status) ?></span></td></tr>
			</table>
		</td>
		<td style="width:50%" class="info-right">
			<table class="info-table">
				<tr><td>Pasien</td><td>: <?= $row->pasien_nama ?></td></tr>
				<tr><td>No. RM</td><td>: <?= $row->no_rm ?></td></tr>
				<tr><td>Registrasi</td><td>: <?= $row->no_registrasi ?? '-' ?></td></tr>
			</table>
		</td>
	</tr></table>

	<table class="items">
		<thead>
			<tr><th style="width:30px">No</th><th>Kategori</th><th>Keterangan</th><th style="text-align:right;width:80px">Jumlah</th><th style="text-align:right;width:110px">Subtotal</th></tr>
		</thead>
		<tbody>
			<?php $no = 1; foreach ($detail as $d): ?>
			<tr>
				<td><?= $no++ ?></td>
				<td><?= ucfirst($d->kategori) ?></td>
				<td><?= $d->keterangan ?></td>
				<td style="text-align:right"><?= number_format((int)$d->jumlah, 0, ',', '.') ?></td>
				<td style="text-align:right">Rp <?= number_format((int)$d->subtotal, 0, ',', '.') ?></td>
			</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<table class="total-table">
		<tr><td class="total-label">Total</td><td style="text-align:right">Rp <?= number_format((int)$row->total, 0, ',', '.') ?></td></tr>
		<tr><td class="total-label">Diskon</td><td style="text-align:right">Rp <?= number_format((int)$row->diskon, 0, ',', '.') ?></td></tr>
		<tr><td class="total-label">Metode Bayar</td><td style="text-align:right"><?= ucfirst($row->metode_bayar) ?></td></tr>
		<tr class="grand-total"><td>GRAND TOTAL</td><td style="text-align:right">Rp <?= number_format((int)$row->grand_total, 0, ',', '.') ?></td></tr>
	</table>

	<div class="footer">
		<p>Terima kasih telah menggunakan layanan <?= $nama_rs ?></p>
		<p>Dicetak pada: <?= date('d/m/Y H:i') ?></p>
	</div>
</body>
</html>