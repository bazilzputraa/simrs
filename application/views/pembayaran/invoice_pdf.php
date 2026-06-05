<html>
<head>
	<meta charset="UTF-8">
	<style>
		@page { margin: 2cm; }
		body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1e293b; line-height: 1.5; }
		.header { border-bottom: 3px solid #1e293b; padding-bottom: 15px; margin-bottom: 20px; }
		.header h1 { margin: 0; font-size: 20px; color: #1e293b; letter-spacing: 1px; }
		.header .sub { font-size: 9px; color: #64748b; margin-top: 3px; }
		.invoice-title { font-size: 16px; font-weight: bold; color: #1e293b; margin-bottom: 18px; letter-spacing: 0.5px; }
		.info-row { width: 100%; margin-bottom: 20px; }
		.info-left { float: left; width: 48%; }
		.info-right { float: right; width: 48%; text-align: right; }
		.info-table { width: 100%; font-size: 9px; }
		.info-table td { padding: 2px 0; }
		.info-table td:first-child { color: #64748b; width: 100px; }
		.info-right .info-table td:first-child { width: auto; padding-right: 8px; }
		.clearfix::after { content: ""; display: table; clear: both; }
		table.items { width: 100%; border-collapse: collapse; margin: 15px 0; }
		table.items th { background: #1e293b; color: #fff; padding: 7px 6px; text-align: left; font-size: 9px; text-transform: uppercase; letter-spacing: 0.5px; }
		table.items td { padding: 6px; border-bottom: 1px solid #e2e8f0; font-size: 9px; }
		table.items tr:nth-child(even) { background: #f8fafc; }
		.total-table { width: 280px; margin-left: auto; font-size: 9px; border-collapse: collapse; }
		.total-table td { padding: 4px 8px; border-bottom: 1px solid #e2e8f0; }
		.total-table tr:last-child td { border-bottom: none; }
		.total-table .total-label { color: #64748b; }
		.total-table .grand-total { font-size: 12px; font-weight: bold; background: #1e293b; color: #fff; }
		.total-table .grand-total td { padding: 6px 8px; }
		.footer { text-align: center; margin-top: 35px; font-size: 8px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
		.badge { display: inline-block; padding: 2px 10px; font-size: 8px; font-weight: bold; letter-spacing: 0.5px; }
		.badge-lunas { border: 1.5px solid #1e293b; color: #1e293b; }
		.badge-pending { border: 1.5px solid #94a3b8; color: #94a3b8; }
	</style>
</head>
<body>
	<div class="header">
		<h1>RUMAH SAKIT TECHNO MEDIC</h1>
		<div class="sub">Kabupaten Bantul, Daerah Istimewa Yogyakarta &nbsp;|&nbsp; Telp: (0274) 555-1234 &nbsp;|&nbsp; Email: admin@technomedic.co.id</div>
	</div>

	<div class="invoice-title">INVOICE</div>

	<div class="info-row clearfix">
		<div class="info-left">
			<table class="info-table">
				<tr><td>No. Invoice</td><td>: <?= $row->no_invoice ?></td></tr>
				<tr><td>Tanggal</td><td>: <?= format_tanggal($row->tgl_bayar) ?></td></tr>
				<tr><td>Status</td><td>: <span class="badge <?= $row->status === 'lunas' ? 'badge-lunas' : 'badge-pending' ?>"><?= strtoupper($row->status) ?></span></td></tr>
			</table>
		</div>
		<div class="info-right">
			<table class="info-table">
				<tr><td>Pasien</td><td>: <?= $row->pasien_nama ?></td></tr>
				<tr><td>No. RM</td><td>: <?= $row->no_rm ?></td></tr>
				<tr><td>Registrasi</td><td>: <?= $row->no_registrasi ?? '-' ?></td></tr>
			</table>
		</div>
	</div>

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
				<td style="text-align:right"><?= number_format($d->jumlah, 0, ',', '.') ?></td>
				<td style="text-align:right"><?= 'Rp ' . number_format($d->subtotal, 0, ',', '.') ?></td>
			</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<table class="total-table">
		<tr><td class="total-label">Total</td><td style="text-align:right"><?= 'Rp ' . number_format($row->total, 0, ',', '.') ?></td></tr>
		<tr><td class="total-label">Diskon</td><td style="text-align:right"><?= 'Rp ' . number_format($row->diskon, 0, ',', '.') ?></td></tr>
		<tr><td class="total-label">Metode Bayar</td><td style="text-align:right"><?= ucfirst($row->metode_bayar) ?></td></tr>
		<tr class="grand-total"><td>GRAND TOTAL</td><td style="text-align:right"><?= 'Rp ' . number_format($row->grand_total, 0, ',', '.') ?></td></tr>
	</table>

	<div class="footer">
		<p>Terima kasih telah menggunakan layanan Rumah Sakit Techno Medic</p>
		<p>Dicetak pada: <?= date('d/m/Y H:i') ?></p>
	</div>
</body>
</html>
