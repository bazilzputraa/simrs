<html>
<head>
	<meta charset="UTF-8">
	<style>
		@page { margin: 1.5cm; }
		body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1e293b; line-height: 1.5; }
		.header { border-bottom: 3px solid #1e293b; padding-bottom: 12px; margin-bottom: 18px; }
		.header h1 { margin: 0; font-size: 18px; color: #1e293b; letter-spacing: 1px; }
		.header .sub { font-size: 8px; color: #64748b; margin-top: 3px; }
		.doc-title { text-align: center; font-size: 13px; font-weight: bold; color: #1e293b; margin-bottom: 16px; letter-spacing: 2px; text-transform: uppercase; }
		.section-title { border-bottom: 1.5px solid #1e293b; padding-bottom: 3px; font-size: 10px; font-weight: bold; color: #1e293b; margin: 14px 0 6px 0; letter-spacing: 0.5px; }
		.info-table { width: 100%; font-size: 9px; margin-bottom: 2px; }
		.info-table td { padding: 2px 0; }
		.info-table td:first-child { color: #64748b; width: 140px; }
		.status-box { display: inline-block; padding: 2px 10px; font-size: 8px; font-weight: bold; letter-spacing: 0.5px; border: 1.5px solid #1e293b; }
		.footer { text-align: center; margin-top: 35px; font-size: 8px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
		.note-box { margin-top: 20px; padding: 10px; border: 1px dashed #cbd5e1; font-size: 8px; color: #64748b; text-align: center; line-height: 1.8; }
	</style>
</head>
<body>
	<div class="header">
		<h1>RUMAH SAKIT TECHNO MEDIC</h1>
		<div class="sub">Kabupaten Bantul, Daerah Istimewa Yogyakarta &nbsp;|&nbsp; Telp: (0274) 555-1234</div>
	</div>

	<div class="doc-title">Kartu Pendaftaran</div>

	<table class="info-table">
		<tr><td>No. Registrasi</td><td>: <?= $row->no_registrasi ?></td></tr>
		<tr><td>Tanggal Daftar</td><td>: <?= format_tanggal($row->tgl_daftar) ?></td></tr>
		<tr><td>Cara Masuk</td><td>: <?= ucfirst($row->cara_masuk ?? '-') ?></td></tr>
		<tr><td>Cara Bayar</td><td>: <?= ucfirst($row->cara_bayar ?? '-') ?></td></tr>
		<tr><td>Status</td><td>: <span class="status-box"><?= strtoupper($row->status) ?></span></td></tr>
	</table>

	<div class="section-title">Data Pasien</div>

	<table class="info-table">
		<tr><td>Nama</td><td>: <?= $row->pasien_nama ?></td></tr>
		<tr><td>NIK</td><td>: <?= $row->nik ?? '-' ?></td></tr>
		<tr><td>No. RM</td><td>: <?= $row->no_rm ?></td></tr>
		<tr><td>Jenis Kelamin</td><td>: <?= $row->jenis_kelamin ?? '-' ?></td></tr>
		<tr><td>Tanggal Lahir</td><td>: <?= isset($row->tanggal_lahir) ? format_tanggal_singkat($row->tanggal_lahir) : '-' ?></td></tr>
		<tr><td>Alamat</td><td>: <?= $row->alamat ?? '-' ?></td></tr>
		<tr><td>No. Telepon</td><td>: <?= $row->no_telp ?? '-' ?></td></tr>
		<tr><td>Asuransi</td><td>: <?= $row->asuransi ?? '-' ?></td></tr>
	</table>

	<div class="section-title">Tujuan Poliklinik</div>

	<table class="info-table">
		<tr><td>Poli</td><td>: <?= $row->poli_nama ?? '-' ?></td></tr>
		<tr><td>Dokter</td><td>: <?= $row->dokter_nama ?? '-' ?></td></tr>
		<tr><td>Keluhan</td><td>: <?= $row->keluhan ?? '-' ?></td></tr>
	</table>

	<div class="note-box">
		Harap membawa kartu ini saat berobat<br>
		Rumah Sakit Techno Medic — Kabupaten Bantul, Yogyakarta
	</div>

	<div class="footer">
		<p>Dicetak pada: <?= date('d/m/Y H:i') ?></p>
	</div>
</body>
</html>
