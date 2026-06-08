<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Resep — <?= $row->kode ?></title>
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
		table.items tfoot td { font-weight: bold; background: #f1f5f9; padding: 5px 8px; font-size: 9pt; }
		.catatan { border: 1px solid #e2e8f0; padding: 10px 12px; margin-top: 15px; font-size: 9pt; border-radius: 4px; }
		.catatan strong { color: #1e293b; }
		.footer { text-align: center; margin-top: 30px; font-size: 8pt; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
		.signature { display: flex; justify-content: space-between; margin-top: 45px; font-size: 9pt; }
		.signature div { text-align: center; width: 45%; }
		.signature .line { margin-top: 40px; border-top: 1px solid #1e293b; padding-top: 5px; }
		.signature .label { color: #64748b; font-size: 8pt; margin-bottom: 5px; }
	</style>
</head>
<body>
	<div class="header">
		<h2><?= $nama_rs ?></h2>
		<p><?= $alamat_rs ?><?= $kota_rs ? ', ' . $kota_rs : '' ?> &mdash; Telp: <?= $telp_rs ?: '-' ?></p>
	</div>

	<div class="doc-title">RESEP OBAT</div>

	<table class="info-table">
		<tr><td>Kode Resep</td><td>: <?= $row->kode ?></td></tr>
		<tr><td>Tanggal</td><td>: <?= format_tanggal($row->tgl_resep) ?></td></tr>
		<tr><td>Pasien</td><td>: <?= $row->pasien_nama ?> (<?= $row->no_rm ?>)</td></tr>
		<tr><td>Dokter</td><td>: <?= $row->dokter_nama ?></td></tr>
	</table>

	<table class="items">
		<thead>
			<tr><th style="width:30px">No</th><th>Obat</th><th style="text-align:center;width:60px">Jumlah</th><th>Aturan Pakai</th><th style="text-align:right;width:90px">Harga</th><th style="text-align:right;width:110px">Subtotal</th></tr>
		</thead>
		<tbody>
			<?php $no = 1; $total = 0; foreach ($detail as $d): $sub = (float)$d->harga_jual * (float)$d->jumlah; $total += $sub; ?>
			<tr>
				<td><?= $no++ ?></td>
				<td><?= $d->obat_nama ?></td>
				<td style="text-align:center"><?= number_format((float)$d->jumlah, 2, ',', '.') ?></td>
				<td><?= $d->aturan_pakai ?? '-' ?></td>
				<td style="text-align:right">Rp <?= number_format((float)$d->harga_jual, 0, ',', '.') ?></td>
				<td style="text-align:right">Rp <?= number_format($sub, 2, ',', '.') ?></td>
			</tr>
			<?php endforeach; ?>
		</tbody>
		<tfoot>
			<tr><td colspan="5" style="text-align:right">Total</td><td style="text-align:right">Rp <?= number_format($total, 2, ',', '.') ?></td></tr>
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
		<p>Dicetak dari <?= $nama_rs ?> &mdash; Dokumen ini sah secara elektronik</p>
	</div>
</body>
</html>