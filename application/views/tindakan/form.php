<div class="card">
	<div class="card-body">
		<?= form_open() ?>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Nama Tindakan <span class="text-danger">*</span></label>
				<input type="text" name="nama" class="form-control" value="<?= set_value('nama', $row->nama ?? '') ?>" required>
			</div>
			<div class="col-md-3 mb-3">
				<label class="form-label">Kategori</label>
				<select name="kategori_id" class="form-select">
					<option value="">-- Pilih --</option>
					<?php foreach ($kategori as $k): ?>
					<option value="<?= $k->id ?>" <?= set_select('kategori_id', $k->id, isset($row) && $row->kategori_id == $k->id) ?>><?= $k->nama ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-3 mb-3">
				<label class="form-label">Tarif</label>
				<input type="text" name="tarif" class="form-control" value="<?= set_value('tarif', isset($row) ? number_format($row->tarif, 0, ',', '.') : '0') ?>">
			</div>
		</div>
		<div class="mb-3">
			<label class="form-label">Keterangan</label>
			<textarea name="keterangan" class="form-control" rows="2"><?= set_value('keterangan', $row->keterangan ?? '') ?></textarea>
		</div>
		<?php if (isset($row)): ?>
		<div class="mb-3 form-check">
			<input type="checkbox" name="status" class="form-check-input" id="status" value="1" <?= ($row->status ?? TRUE) ? 'checked' : '' ?>>
			<label class="form-check-label" for="status">Aktif</label>
		</div>
		<?php endif; ?>
		<button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
		<a href="<?= site_url('tindakan') ?>" class="btn btn-secondary">Batal</a>
		<?= form_close() ?>
	</div>
</div>
