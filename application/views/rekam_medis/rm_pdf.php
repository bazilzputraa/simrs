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
		.section-title { border-bottom: 1.5px solid #1e293b; padding-bottom: 4px; font-size: 11px; font-weight: bold; color: #1e293b; margin: 18px 0 8px 0; letter-spacing: 0.5px; }
		.info-table { width: 100%; font-size: 9px; margin-bottom: 4px; }
		.info-table td { padding: 2px 0; }
		.info-table td:first-child { color: #64748b; width: 130px; }
		.content-box { padding: 8px 10px; background: #f8fafc; border: 1px solid #e2e8f0; margin-bottom: 8px; font-size: 9px; line-height: 1.6; color: #334155; }
		table.tindakan { width: 100%; border-collapse: collapse; margin: 8px 0; font-size: 9px; }
		table.tindakan th { background: #1e293b; color: #fff; padding: 6px; text-align: left; font-size: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
		table.tindakan td { padding: 5px 6px; border-bottom: 1px solid #e2e8f0; }
		table.tindakan tr:nth-child(even) { background: #f8fafc; }
		.footer { text-align: center; margin-top: 35px; font-size: 8px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
	</style>
</head>
<body>
	<div class="header">
		<h1>RUMAH SAKIT TECHNO MEDIC</h1>
		<div class="sub">Kabupaten Bantul, Daerah Istimewa Yogyakarta &nbsp;|&nbsp; Telp: (0274) 555-1234</div>
	</div>

	<div class="doc-title">Rekam Medis</div>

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
	<table class="tindakan">
		<thead><tr><th style="width:30px">No</th><th>Tindakan</th><th style="text-align:center;width:60px">Jumlah</th><th style="text-align:right;width:110px">Tarif</th></tr></thead>
		<tbody>
			<?php $no = 1; foreach ($tindakan as $t): ?>
			<tr>
				<td><?= $no++ ?></td>
				<td><?= $t->tindakan_nama ?></td>
				<td style="text-align:center"><?= $t->jumlah ?></td>
				<td style="text-align:right"><?= 'Rp ' . number_format($t->tarif * $t->jumlah, 0, ',', '.') ?></td>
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
		<p>Dokumen ini bersifat rahasia dan hanya untuk kepentingan medis</p>
		<p>Dicetak pada: <?= date('d/m/Y H:i') ?></p>
	</div>
</body>
</html>
