<div class="card">
	<div class="card-body">
		<?= form_open() ?>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Dokter <span class="text-danger">*</span></label>
				<select name="dokter_id" class="form-select" <?= isset($row) ? 'disabled' : 'required' ?>>
					<option value="">-- Pilih Dokter --</option>
					<?php foreach ($dokter as $d): ?>
					<option value="<?= $d->id ?>" <?= set_select('dokter_id', $d->id, (isset($row) && $row->dokter_id == $d->id) || (!isset($row) && isset($selected_dokter) && $selected_dokter == $d->id)) ?>><?= $d->kode ?> — <?= $d->nama ?> (<?= $d->poli_nama ?? '-' ?>)</option>
					<?php endforeach; ?>
				</select>
				<?php if (isset($row)): ?>
				<input type="hidden" name="dokter_id" value="<?= $row->dokter_id ?>">
				<small class="text-muted">Dokter tidak bisa diganti, hapus dan buat baru jika perlu</small>
				<?php endif; ?>
			</div>
			<div class="col-md-6 mb-3">
				<label class="form-label">Hari <span class="text-danger">*</span></label>
				<select name="hari" class="form-select" required>
					<option value="">-- Pilih Hari --</option>
					<?php
					$hari_list = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
					foreach ($hari_list as $h):
					?>
					<option value="<?= $h ?>" <?= set_select('hari', $h, isset($row) && $row->hari == $h) ?>><?= $h ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>
		<div class="row">
			<div class="col-md-4 mb-3">
				<label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
				<input type="time" name="jam_mulai" class="form-control" value="<?= set_value('jam_mulai', $row->jam_mulai ?? '') ?>" required>
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
				<input type="time" name="jam_selesai" class="form-control" value="<?= set_value('jam_selesai', $row->jam_selesai ?? '') ?>" required>
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">Kuota</label>
				<input type="number" name="kuota" class="form-control" value="<?= set_value('kuota', $row->kuota ?? '') ?>" min="0">
			</div>
		</div>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Poli</label>
				<select name="poli_id" class="form-select">
					<option value="">-- Ikut Poli Dokter --</option>
					<?php foreach ($poli ?? [] as $p): ?>
					<option value="<?= $p->id ?>" <?= set_select('poli_id', $p->id, isset($row) && $row->poli_id == $p->id) ?>><?= $p->nama ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<?php if (isset($row)): ?>
			<div class="col-md-6 mb-3 form-check pt-4">
				<input type="checkbox" name="status" class="form-check-input" id="status" value="1" <?= ($row->status ?? TRUE) ? 'checked' : '' ?>>
				<label class="form-check-label" for="status">Aktif</label>
			</div>
			<?php endif; ?>
		</div>
		<button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
		<a href="<?= site_url('jadwal_dokter') ?>" class="btn btn-secondary">Batal</a>
		<?= form_close() ?>
	</div>
</div>
