<div class="card">
	<div class="card-body">
		<?= form_open() ?>
		<input type="hidden" name="pendaftaran_id" value="<?= $daftar->id ?? $this->input->get('pendaftaran_id') ?>">
		<input type="hidden" name="pasien_id" value="<?= $daftar->pasien_id ?? '' ?>">

		<div class="row mb-3">
			<div class="col-md-3"><strong>Pasien:</strong> <?= $daftar->pasien_nama ?? '-' ?></div>
			<div class="col-md-2"><strong>No. RM:</strong> <?= $daftar->no_rm ?? '-' ?></div>
			<div class="col-md-2"><strong>Poli:</strong> <?= $daftar->poli_nama ?? '-' ?></div>
			<div class="col-md-3"><strong>Keluhan:</strong> <?= $daftar->keluhan ?? '-' ?></div>
		</div>

		<div class="mb-3">
			<label class="form-label">Anamnesa <span class="text-danger">*</span></label>
			<textarea name="anamnesa" class="form-control" rows="4" required><?= set_value('anamnesa', $row->anamnesa ?? '') ?></textarea>
		</div>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Diagnosa Utama (ICD-10)</label>
				<select name="diagnosa_utama_id" class="form-select">
					<option value="">-- Pilih Diagnosa --</option>
					<?php foreach ($diagnosa as $d): ?>
					<option value="<?= $d->id ?>"><?= $d->kode_icd ?> — <?= $d->nama ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-6 mb-3">
				<label class="form-label">Diagnosa Sekunder</label>
				<input type="text" name="diagnosa_sekunder" class="form-control" value="<?= set_value('diagnosa_sekunder', $row->diagnosa_sekunder ?? '') ?>">
			</div>
		</div>
		<div class="mb-3">
			<label class="form-label">Terapi</label>
			<textarea name="terapi" class="form-control" rows="3"><?= set_value('terapi', $row->terapi ?? '') ?></textarea>
		</div>
		<div class="mb-3">
			<label class="form-label">Catatan</label>
			<textarea name="catatan" class="form-control" rows="2"><?= set_value('catatan', $row->catatan ?? '') ?></textarea>
		</div>

		<h6 class="mt-4"><i class="fas fa-syringe me-1"></i>Tindakan</h6>
		<div id="tindakan-container">
			<div class="row g-2 mb-2 tindakan-row">
				<div class="col-md-6">
					<select name="tindakan_id[]" class="form-select">
						<option value="">-- Pilih Tindakan --</option>
						<?php foreach ($tindakan_list as $t): ?>
						<option value="<?= $t->id ?>" data-tarif="<?= $t->tarif ?>"><?= $t->nama ?> (<?= format_rupiah($t->tarif) ?>)</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-2">
					<input type="number" name="jumlah[]" class="form-control" value="1" min="1">
				</div>
				<div class="col-md-3">
					<input type="text" name="catatan_tindakan[]" class="form-control" placeholder="Catatan">
				</div>
				<div class="col-md-1">
					<button type="button" class="btn btn-danger btn-sm btn-icon remove-tindakan"><i class="fas fa-times"></i></button>
				</div>
			</div>
		</div>
		<button type="button" class="btn btn-outline-primary btn-sm mb-3" id="add-tindakan"><i class="fas fa-plus me-1"></i>Tambah Tindakan</button>

		<hr>
		<button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan Rekam Medis</button>
		<a href="<?= site_url('rekam_medis') ?>" class="btn btn-secondary">Batal</a>
		<?= form_close() ?>
	</div>
</div>

<script>
$('#add-tindakan').click(function() {
	var row = $('.tindakan-row:first').clone();
	row.find('select, input').val('');
	row.find('input[name="jumlah[]"]').val(1);
	$('#tindakan-container').append(row);
});
$(document).on('click', '.remove-tindakan', function() {
	if ($('.tindakan-row').length > 1) $(this).closest('.tindakan-row').remove();
});
</script>
