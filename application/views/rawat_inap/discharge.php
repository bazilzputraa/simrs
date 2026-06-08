<div class="card">
	<div class="card-header"><h6 class="mb-0">Discharge Pasien</h6></div>
	<div class="card-body">
		<div class="alert alert-info">Discharge pasien <strong><?= $row->pasien_nama ?></strong> dari <strong><?= $row->ruangan_nama ?></strong> (TT: <?= $row->tt_kode ?>)</div>

		<?= form_open() ?>
		<div class="mb-3">
			<label class="form-label">Diagnosa Keluar <span class="text-danger">*</span></label>
			<textarea name="diagnosa_keluar" class="form-control" rows="3" required></textarea>
		</div>
		<button type="submit" class="btn btn-primary"><i class="fas fa-door-open me-1"></i>Discharge</button>
		<a href="<?= site_url('rawat_inap/detail/'.$row->id) ?>" class="btn btn-secondary">Batal</a>
		<?= form_close() ?>
	</div>
</div>
