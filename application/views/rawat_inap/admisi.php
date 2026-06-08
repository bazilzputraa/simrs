<div class="card">
	<div class="card-header"><h6 class="mb-0">Admisi Rawat Inap</h6></div>
	<div class="card-body">
		<?= form_open() ?>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Pasien <span class="text-danger">*</span></label>
				<select name="pasien_id" class="form-select" required>
					<option value="">-- Cari & Pilih Pasien --</option>
					<?php if (isset($pendaftaran)): ?>
					<option value="<?= $pendaftaran->pasien_id ?>" selected><?= $pendaftaran->pasien_nama ?> (<?= $pendaftaran->no_rm ?>)</option>
					<?php endif; ?>
				</select>
				<?php if (isset($pendaftaran)): ?>
				<small class="text-muted">Dari pendaftaran: <?= $pendaftaran->no_registrasi ?> — <?= $pendaftaran->keluhan ?></small>
				<?php endif; ?>
			</div>
			<div class="col-md-6 mb-3">
				<label class="form-label">No. Pendaftaran</label>
				<input type="text" name="pendaftaran_id" class="form-control" value="<?= $pendaftaran->id ?? '' ?>" readonly>
				<small class="text-muted">Kosongkan jika belum terdaftar</small>
			</div>
		</div>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Ruangan <span class="text-danger">*</span></label>
				<select name="ruangan_id" id="ruangan_id" class="form-select" required>
					<option value="">-- Pilih Ruangan --</option>
					<?php foreach ($ruangan as $r): ?>
					<?php if ($r->tipe == 'rawat_inap'): ?>
					<option value="<?= $r->id ?>" data-tipe="<?= $r->tipe ?>"><?= $r->nama ?> (<?= $r->kelas ?? '-' ?>)</option>
					<?php endif; ?>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-6 mb-3">
				<label class="form-label">Tempat Tidur <span class="text-danger">*</span></label>
				<select name="tempat_tidur_id" id="tempat_tidur_id" class="form-select" required>
					<option value="">-- Pilih Ruangan dulu --</option>
				</select>
			</div>
		</div>
		<div class="mb-3">
			<label class="form-label">Diagnosa Masuk <span class="text-danger">*</span></label>
			<textarea name="diagnosa_masuk" class="form-control" rows="2" required></textarea>
		</div>
		<button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
		<a href="<?= site_url('rawat_inap') ?>" class="btn btn-secondary">Batal</a>
		<?= form_close() ?>
	</div>
</div>

<script>
$('#ruangan_id').on('change', function(){
	var id = $(this).val();
	var $tt = $('#tempat_tidur_id');
	$tt.html('<option value="">Loading...</option>');
	if (!id) { $tt.html('<option value="">-- Pilih Ruangan dulu --</option>'); return; }
	$.get('<?= site_url('rawat_inap/get_tt_tersedia') ?>', {ruangan_id: id}, function(data){
		$tt.html('<option value="">-- Pilih Tempat Tidur --</option>');
		$.each(data, function(i, t){
			$tt.append('<option value="' + t.id + '">' + t.kode + '</option>');
		});
	}, 'json');
});
</script>
