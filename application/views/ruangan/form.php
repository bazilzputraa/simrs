<div class="card">
	<div class="card-body">
		<?= form_open() ?>
		<div class="row">
			<div class="col-md-4 mb-3">
				<label class="form-label">Kode <span class="text-danger">*</span></label>
				<input type="text" name="kode" class="form-control" value="<?= set_value('kode', $row->kode ?? '') ?>" required>
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">Nama Ruangan <span class="text-danger">*</span></label>
				<input type="text" name="nama" class="form-control" value="<?= set_value('nama', $row->nama ?? '') ?>" required>
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">Tipe <span class="text-danger">*</span></label>
				<select name="tipe" class="form-select" required>
					<option value="">-- Pilih --</option>
					<option value="rawat_inap" <?= set_select('tipe', 'rawat_inap', isset($row) && $row->tipe == 'rawat_inap') ?>>Rawat Inap</option>
					<option value="ugd" <?= set_select('tipe', 'ugd', isset($row) && $row->tipe == 'ugd') ?>>UGD</option>
					<option value="klinik" <?= set_select('tipe', 'klinik', isset($row) && $row->tipe == 'klinik') ?>>Klinik</option>
					<option value="operasi" <?= set_select('tipe', 'operasi', isset($row) && $row->tipe == 'operasi') ?>>Operasi</option>
				</select>
			</div>
		</div>
		<div class="row">
			<div class="col-md-4 mb-3">
				<label class="form-label">Kelas</label>
				<input type="text" name="kelas" class="form-control" value="<?= set_value('kelas', $row->kelas ?? '') ?>">
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">Tarif</label>
				<input type="text" name="tarif" class="form-control" value="<?= set_value('tarif', isset($row) ? number_format($row->tarif, 0, ',', '.') : '0') ?>">
			</div>
			<?php if (isset($row)): ?>
			<div class="col-md-4 mb-3 form-check pt-4">
				<input type="checkbox" name="status" class="form-check-input" id="status" value="1" <?= ($row->status ?? TRUE) ? 'checked' : '' ?>>
				<label class="form-check-label" for="status">Aktif</label>
			</div>
			<?php endif; ?>
		</div>
		<div class="mb-3">
			<label class="form-label">Keterangan</label>
			<textarea name="keterangan" class="form-control" rows="2"><?= set_value('keterangan', $row->keterangan ?? '') ?></textarea>
		</div>
		<button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
		<a href="<?= site_url('ruangan') ?>" class="btn btn-secondary">Batal</a>
		<?= form_close() ?>
	</div>
</div>
