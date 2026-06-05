<div class="card">
	<div class="card-body">
		<?= form_open() ?>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">NIK <span class="text-danger">*</span></label>
				<input type="text" name="nik" class="form-control" value="<?= set_value('nik', $row->nik ?? '') ?>" required minlength="16">
			</div>
			<div class="col-md-6 mb-3">
				<label class="form-label">Nama Pasien <span class="text-danger">*</span></label>
				<input type="text" name="nama" class="form-control" value="<?= set_value('nama', $row->nama ?? '') ?>" required>
			</div>
		</div>
		<div class="row">
			<div class="col-md-4 mb-3">
				<label class="form-label">Tempat Lahir</label>
				<input type="text" name="tempat_lahir" class="form-control" value="<?= set_value('tempat_lahir', $row->tempat_lahir ?? '') ?>">
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
				<input type="date" name="tanggal_lahir" class="form-control" value="<?= set_value('tanggal_lahir', $row->tanggal_lahir ?? '') ?>" required>
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
				<select name="jenis_kelamin" class="form-select" required>
					<option value="">-- Pilih --</option>
					<option value="L" <?= set_select('jenis_kelamin', 'L', isset($row) && $row->jenis_kelamin == 'L') ?>>Laki-laki</option>
					<option value="P" <?= set_select('jenis_kelamin', 'P', isset($row) && $row->jenis_kelamin == 'P') ?>>Perempuan</option>
				</select>
			</div>
		</div>
		<div class="row">
			<div class="col-md-4 mb-3">
				<label class="form-label">Golongan Darah</label>
				<select name="golongan_darah" class="form-select">
					<option value="">-- Pilih --</option>
					<?php foreach (['A','B','AB','O'] as $gd): ?>
					<option value="<?= $gd ?>" <?= set_select('golongan_darah', $gd, isset($row) && $row->golongan_darah == $gd) ?>><?= $gd ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">Pekerjaan</label>
				<input type="text" name="pekerjaan" class="form-control" value="<?= set_value('pekerjaan', $row->pekerjaan ?? '') ?>">
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">Status Pernikahan</label>
				<select name="status_pernikahan" class="form-select">
					<option value="">-- Pilih --</option>
					<option value="Belum Kawin" <?= set_select('status_pernikahan', 'Belum Kawin', isset($row) && $row->status_pernikahan == 'Belum Kawin') ?>>Belum Kawin</option>
					<option value="Kawin" <?= set_select('status_pernikahan', 'Kawin', isset($row) && $row->status_pernikahan == 'Kawin') ?>>Kawin</option>
					<option value="Cerai" <?= set_select('status_pernikahan', 'Cerai', isset($row) && $row->status_pernikahan == 'Cerai') ?>>Cerai</option>
				</select>
			</div>
		</div>
		<div class="mb-3">
			<label class="form-label">Alamat</label>
			<textarea name="alamat" class="form-control" rows="2"><?= set_value('alamat', $row->alamat ?? '') ?></textarea>
		</div>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">No. Telp</label>
				<input type="text" name="no_telp" class="form-control" value="<?= set_value('no_telp', $row->no_telp ?? '') ?>">
			</div>
			<div class="col-md-6 mb-3">
				<label class="form-label">Email</label>
				<input type="email" name="email" class="form-control" value="<?= set_value('email', $row->email ?? '') ?>">
			</div>
		</div>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Nama Ibu</label>
				<input type="text" name="nama_ibu" class="form-control" value="<?= set_value('nama_ibu', $row->nama_ibu ?? '') ?>">
			</div>
			<div class="col-md-3 mb-3">
				<label class="form-label">Asuransi</label>
				<select name="asuransi" class="form-select">
					<option value="">-- Pilih --</option>
					<option value="BPJS" <?= set_select('asuransi', 'BPJS', isset($row) && $row->asuransi == 'BPJS') ?>>BPJS</option>
					<option value="Umum" <?= set_select('asuransi', 'Umum', isset($row) && $row->asuransi == 'Umum') ?>>Umum</option>
					<option value="Asuransi Swasta" <?= set_select('asuransi', 'Asuransi Swasta', isset($row) && $row->asuransi == 'Asuransi Swasta') ?>>Asuransi Swasta</option>
				</select>
			</div>
			<div class="col-md-3 mb-3">
				<label class="form-label">No. Asuransi</label>
				<input type="text" name="no_asuransi" class="form-control" value="<?= set_value('no_asuransi', $row->no_asuransi ?? '') ?>">
			</div>
		</div>
		<button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
		<a href="<?= site_url('pasien') ?>" class="btn btn-secondary">Batal</a>
		<?= form_close() ?>
	</div>
</div>
