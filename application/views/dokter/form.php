<div class="card">
	<div class="card-body">
		<?= form_open() ?>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Nama Dokter <span class="text-danger">*</span></label>
				<input type="text" name="nama" class="form-control" value="<?= set_value('nama', $row->nama ?? '') ?>" required>
			</div>
			<div class="col-md-6 mb-3">
				<label class="form-label">Poli <span class="text-danger">*</span></label>
				<select name="poli_id" class="form-select" required>
					<option value="">-- Pilih Poli --</option>
					<?php foreach ($poli as $p): ?>
					<option value="<?= $p->id ?>" <?= set_select('poli_id', $p->id, isset($row) && $row->poli_id == $p->id) ?>><?= $p->nama ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">SIP</label>
				<input type="text" name="sip" class="form-control" value="<?= set_value('sip', $row->sip ?? '') ?>">
			</div>
			<div class="col-md-6 mb-3">
				<label class="form-label">Spesialisasi</label>
				<input type="text" name="spesialisasi" class="form-control" value="<?= set_value('spesialisasi', $row->spesialisasi ?? '') ?>">
			</div>
		</div>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Tarif</label>
				<input type="text" name="tarif" class="form-control" value="<?= set_value('tarif', isset($row) ? number_format($row->tarif, 0, ',', '.') : '') ?>">
			</div>
			<?php if (isset($row)): ?>
			<div class="col-md-6 mb-3 form-check pt-4">
				<input type="checkbox" name="status" class="form-check-input" id="status" value="1" <?= ($row->status ?? TRUE) ? 'checked' : '' ?>>
				<label class="form-check-label" for="status">Aktif</label>
			</div>
			<?php endif; ?>
		</div>
		<button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
		<a href="<?= site_url('dokter') ?>" class="btn btn-secondary">Batal</a>
		<?= form_close() ?>
	</div>
</div>
