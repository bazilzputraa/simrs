<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Pendaftaran — <?= $row->no_registrasi ?></title>
	<style>
		body { font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; color: #1e293b; }
		.header { text-align: center; border-bottom: 2px solid #16a34a; padding-bottom: 10px; margin-bottom: 18px; }
		.header h2 { margin: 0; font-size: 14pt; }
		.header p { margin: 2px 0; color: #64748b; font-size: 8pt; }
		.doc-title { text-align: center; font-size: 12pt; font-weight: bold; color: #16a34a; margin-bottom: 16px; }
		.section-title { border-bottom: 1.5px solid #16a34a; padding-bottom: 3px; font-size: 10pt; font-weight: bold; color: #1e293b; margin: 14px 0 6px; }
		.info-table { width: 100%; font-size: 9pt; margin-bottom: 2px; }
		.info-table td { padding: 2px 5px; }
		.info-table td:first-child { color: #64748b; width: 140px; }
		.note-box { margin-top: 20px; padding: 10px; border: 1px dashed #cbd5e1; font-size: 8pt; color: #64748b; text-align: center; line-height: 1.8; }
		.footer { text-align: center; margin-top: 30px; font-size: 8pt; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
	</style>
</head>
<body>
	<div class="header">
		<h2><?= $nama_rs ?></h2>
		<p><?= $alamat_rs ?><?= $kota_rs ? ', ' . $kota_rs : '' ?> &mdash; Telp: <?= $telp_rs ?: '-' ?></p>
	</div>

	<div class="doc-title">KARTU PENDAFTARAN</div>

	<div class="section-title">Info Pendaftaran</div>
	<table class="info-table">
		<tr><td>No. Registrasi</td><td>: <?= $row->no_registrasi ?></td></tr>
		<tr><td>No. Antrean</td><td>: <?= $row->no_antrean ?? '-' ?></td></tr>
		<tr><td>Tanggal Daftar</td><td>: <?= format_tanggal($row->tgl_daftar) ?></td></tr>
		<tr><td>Cara Masuk</td><td>: <?= ucfirst($row->cara_masuk ?? '-') ?></td></tr>
		<tr><td>Cara Bayar</td><td>: <?= ucfirst($row->cara_bayar ?? '-') ?></td></tr>
		<tr><td>Status</td><td>: <?= status_badge($row->status) ?></td></tr>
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
	</table>

	<div class="section-title">Tujuan Poliklinik</div>
	<table class="info-table">
		<tr><td>Poli</td><td>: <?= $row->poli_nama ?? '-' ?></td></tr>
		<tr><td>Dokter</td><td>: <?= $row->dokter_nama ?? '-' ?></td></tr>
		<tr><td>Keluhan</td><td>: <?= $row->keluhan ?? '-' ?></td></tr>
	</table>

	<div class="note-box">
		Harap membawa kartu ini saat berobat<br>
		<?= $nama_rs ?> — <?= $kota_rs ?: 'Indonesia' ?>
	</div>

	<div class="footer">
		<p>Dicetak pada: <?= date('d/m/Y H:i') ?></p>
	</div>
</body>
</html>