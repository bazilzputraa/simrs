<div class="card">
	<div class="card-body">
		<?= form_open() ?>
		<div class="mb-3">
			<label class="form-label">Nama Poli <span class="text-danger">*</span></label>
			<input type="text" name="nama" class="form-control" value="<?= set_value('nama', $row->nama ?? '') ?>" required>
			<?= form_error('nama', '<small class="text-danger">', '</small>') ?>
		</div>
		<div class="mb-3">
			<label class="form-label">Lokasi</label>
			<input type="text" name="lokasi" class="form-control" value="<?= set_value('lokasi', $row->lokasi ?? '') ?>">
		</div>
		<div class="mb-3">
			<label class="form-label">Keterangan</label>
			<textarea name="keterangan" class="form-control" rows="3"><?= set_value('keterangan', $row->keterangan ?? '') ?></textarea>
		</div>
		<?php if (isset($row)): ?>
		<div class="mb-3 form-check">
			<input type="checkbox" name="status" class="form-check-input" id="status" value="1" <?= ($row->status ?? TRUE) ? 'checked' : '' ?>>
			<label class="form-check-label" for="status">Aktif</label>
		</div>
		<?php endif; ?>
		<button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
		<a href="<?= site_url('poli') ?>" class="btn btn-secondary">Batal</a>
		<?= form_close() ?>
	</div>
</div>
