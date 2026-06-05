<div class="card">
	<div class="card-body">
		<?= form_open() ?>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Pasien <span class="text-danger">*</span></label>
				<input type="text" id="pasien_search" class="form-control mb-1" placeholder="Ketik nama atau No. RM..." autocomplete="off">
				<select name="pasien_id" id="pasien_id" class="form-select" required>
					<option value="">-- Pilih Pasien --</option>
					<?php if (isset($row) && $row->pasien_id): ?>
					<option value="<?= $row->pasien_id ?>" selected><?= $row->pasien_nama ?> (<?= $row->no_rm ?>)</option>
					<?php endif; ?>
				</select>
				<small class="text-muted">Ketik di atas untuk mencari pasien</small>
			</div>
			<div class="col-md-3 mb-3">
				<label class="form-label">Cara Masuk</label>
				<select name="cara_masuk" class="form-select">
					<option value="rawat_jalan" <?= set_select('cara_masuk', 'rawat_jalan', TRUE) ?>>Rawat Jalan</option>
					<option value="ugd" <?= set_select('cara_masuk', 'ugd') ?>>UGD</option>
					<option value="rujukan" <?= set_select('cara_masuk', 'rujukan') ?>>Rujukan</option>
				</select>
			</div>
			<div class="col-md-3 mb-3">
				<label class="form-label">Cara Bayar</label>
				<select name="cara_bayar" class="form-select">
					<option value="tunai" <?= set_select('cara_bayar', 'tunai', TRUE) ?>>Tunai</option>
					<option value="bpjs" <?= set_select('cara_bayar', 'bpjs') ?>>BPJS</option>
					<option value="asuransi" <?= set_select('cara_bayar', 'asuransi') ?>>Asuransi</option>
					<option value="umum" <?= set_select('cara_bayar', 'umum') ?>>Umum</option>
				</select>
			</div>
		</div>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Poli <span class="text-danger">*</span></label>
				<select name="poli_id" id="poli_id" class="form-select" required>
					<option value="">-- Pilih Poli --</option>
					<?php foreach ($poli as $p): ?>
					<option value="<?= $p->id ?>" <?= set_select('poli_id', $p->id, isset($row) && $row->poli_id == $p->id) ?>><?= $p->nama ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-6 mb-3">
				<label class="form-label">Dokter</label>
				<select name="dokter_id" id="dokter_id" class="form-select">
					<option value="">-- Pilih Dokter --</option>
				</select>
			</div>
		</div>
		<div class="mb-3">
			<label class="form-label">Keluhan</label>
			<textarea name="keluhan" class="form-control" rows="3"><?= set_value('keluhan', $row->keluhan ?? '') ?></textarea>
		</div>
		<?php if (isset($row)): ?>
		<div class="mb-3">
			<label class="form-label">Status</label>
			<select name="status" class="form-select">
				<option value="menunggu" <?= $row->status == 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
				<option value="diperiksa" <?= $row->status == 'diperiksa' ? 'selected' : '' ?>>Diperiksa</option>
				<option value="selesai" <?= $row->status == 'selesai' ? 'selected' : '' ?>>Selesai</option>
				<option value="batal" <?= $row->status == 'batal' ? 'selected' : '' ?>>Batal</option>
			</select>
		</div>
		<?php endif; ?>
		<button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
		<a href="<?= site_url('pendaftaran') ?>" class="btn btn-secondary">Batal</a>
		<?= form_close() ?>
	</div>
</div>

<script>
var pasienData = [];

$('#poli_id').change(function() {
	var poli_id = $(this).val();
	$.getJSON('<?= site_url('pendaftaran/get_dokter') ?>', {poli_id: poli_id}, function(data) {
		var sel = $('#dokter_id');
		sel.empty().append('<option value="">-- Pilih Dokter --</option>');
		$.each(data, function(i, d) {
			sel.append('<option value="'+d.id+'">'+d.nama+'</option>');
		});
	});
});

$.getJSON('<?= site_url('pasien/search') ?>', {q: ''}, function(data) {
	pasienData = data;
	var sel = $('#pasien_id');
	sel.empty().append('<option value="">-- Pilih Pasien --</option>');
	$.each(data, function(i, p) {
		sel.append('<option value="'+p.id+'">'+p.nama+' ('+p.no_rm+')</option>');
	});
});

$('#pasien_search').on('input', function() {
	var q = $(this).val().toLowerCase();
	var sel = $('#pasien_id');
	sel.empty().append('<option value="">-- Pilih Pasien --</option>');
	$.each(pasienData, function(i, p) {
		if (p.nama.toLowerCase().includes(q) || p.no_rm.toLowerCase().includes(q)) {
			sel.append('<option value="'+p.id+'">'+p.nama+' ('+p.no_rm+')</option>');
		}
	});
});
</script>
