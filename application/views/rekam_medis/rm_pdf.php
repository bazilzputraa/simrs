<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Rekam Medis — <?= $row->no_rm ?></title>
	<style>
		body { font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; color: #1e293b; }
		.header { text-align: center; border-bottom: 2px solid #16a34a; padding-bottom: 10px; margin-bottom: 20px; }
		.header h2 { margin: 0; font-size: 14pt; }
		.header p { margin: 2px 0; color: #64748b; font-size: 8pt; }
		.doc-title { text-align: center; font-size: 12pt; font-weight: bold; color: #16a34a; margin-bottom: 18px; }
		.section-title { border-bottom: 1.5px solid #16a34a; padding-bottom: 3px; font-size: 10pt; font-weight: bold; color: #1e293b; margin: 16px 0 8px; }
		.info-table { width: 100%; font-size: 9pt; margin-bottom: 4px; }
		.info-table td { padding: 2px 5px; }
		.info-table td:first-child { color: #64748b; width: 140px; }
		.content-box { padding: 8px 10px; background: #f8fafc; border: 1px solid #e2e8f0; margin-bottom: 8px; font-size: 9pt; line-height: 1.6; }
		table.items { width: 100%; border-collapse: collapse; margin: 8px 0; }
		table.items th { background: #16a34a; color: #fff; padding: 5px 8px; font-size: 9pt; text-align: left; }
		table.items td { padding: 4px 8px; font-size: 9pt; border-bottom: 1px solid #e2e8f0; }
		table.items tr:nth-child(even) { background: #f8fafc; }
		.footer { text-align: center; margin-top: 30px; font-size: 8pt; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
	</style>
</head>
<body>
	<div class="header">
		<h2><?= $nama_rs ?></h2>
		<p><?= $alamat_rs ?><?= $kota_rs ? ', ' . $kota_rs : '' ?> &mdash; Telp: <?= $telp_rs ?: '-' ?></p>
	</div>

	<div class="doc-title">REKAM MEDIS</div>

	<div class="section-title">Info Kunjungan</div>
	<table class="info-table">
		<tr><td>No. Registrasi</td><td>: <?= $row->no_registrasi ?? '-' ?></td></tr>
		<tr><td>Tanggal Periksa</td><td>: <?= format_tanggal($row->tgl_periksa) ?></td></tr>
		<tr><td>Poli</td><td>: <?= $row->poli_nama ?? '-' ?></td></tr>
		<tr><td>Dokter</td><td>: <?= $row->dokter_nama ?></td></tr>
	</table>

	<div class="section-title">Data Pasien</div>
	<table class="info-table">
		<tr><td>Nama</td><td>: <?= $row->pasien_nama ?></td></tr>
		<tr><td>No. RM</td><td>: <?= $row->no_rm ?></td></tr>
		<tr><td>Jenis Kelamin</td><td>: <?= $row->jenis_kelamin ?></td></tr>
		<tr><td>Tanggal Lahir</td><td>: <?= format_tanggal_singkat($row->tanggal_lahir) ?></td></tr>
		<tr><td>Alamat</td><td>: <?= $row->alamat ?? '-' ?></td></tr>
		<tr><td>No. Telepon</td><td>: <?= $row->no_telp ?? '-' ?></td></tr>
		<tr><td>Asuransi</td><td>: <?= $row->asuransi ?? '-' ?></td></tr>
	</table>

	<div class="section-title">Anamnesa</div>
	<div class="content-box"><?= nl2br($row->anamnesa ?? '-') ?></div>

	<div class="section-title">Diagnosa</div>
	<table class="info-table">
		<tr><td>Diagnosa Utama</td><td>: <?= $row->diagnosa_nama ? $row->kode_icd . ' — ' . $row->diagnosa_nama : '-' ?></td></tr>
		<tr><td>Diagnosa Sekunder</td><td>: <?= $row->diagnosa_sekunder ?? '-' ?></td></tr>
	</table>

	<div class="section-title">Terapi</div>
	<div class="content-box"><?= nl2br($row->terapi ?? '-') ?></div>

	<?php if (isset($tindakan) && $tindakan): ?>
	<div class="section-title">Tindakan</div>
	<table class="items">
		<thead><tr><th style="width:30px">No</th><th>Tindakan</th><th style="text-align:center;width:60px">Jumlah</th><th style="text-align:right;width:110px">Tarif</th></tr></thead>
		<tbody>
			<?php $no = 1; foreach ($tindakan as $t): ?>
			<tr>
				<td><?= $no++ ?></td>
				<td><?= $t->tindakan_nama ?></td>
				<td style="text-align:center"><?= $t->jumlah ?></td>
				<td style="text-align:right">Rp <?= number_format((int)$t->tarif * (int)$t->jumlah, 0, ',', '.') ?></td>
			</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php endif; ?>

	<?php if ($row->catatan): ?>
	<div class="section-title">Catatan Dokter</div>
	<div class="content-box"><?= nl2br($row->catatan) ?></div>
	<?php endif; ?>

	<div class="footer">
		<p>Dicetak dari <?= $nama_rs ?> &mdash; Dokumen ini bersifat rahasia dan hanya untuk kepentingan medis</p>
		<p>Dicetak pada: <?= date('d/m/Y H:i') ?></p>
	</div>
</body>
</html>