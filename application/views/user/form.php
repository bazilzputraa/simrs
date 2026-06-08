<div class="card">
	<div class="card-body">
		<?= form_open() ?>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Username <span class="text-danger">*</span></label>
				<input type="text" name="username" class="form-control" value="<?= set_value('username', $row->username ?? '') ?>" <?= isset($row) ? 'readonly' : 'required' ?>>
				<?= form_error('username', '<small class="text-danger">', '</small>') ?>
			</div>
			<div class="col-md-6 mb-3">
				<label class="form-label">Password <?= isset($row) ? '(kosongkan jika tidak diubah)' : '<span class="text-danger">*</span>' ?></label>
				<div class="input-group">
					<input type="password" name="password" class="form-control" <?= isset($row) ? '' : 'required minlength=6' ?>>
					<button class="btn btn-outline-secondary" type="button" id="togglePassword"><i class="fas fa-eye"></i></button>
				</div>
				<?= form_error('password', '<small class="text-danger">', '</small>') ?>
			</div>
		</div>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
				<input type="text" name="nama_lengkap" class="form-control" value="<?= set_value('nama_lengkap', $row->nama_lengkap ?? '') ?>" required>
			</div>
			<div class="col-md-3 mb-3">
				<label class="form-label">Email</label>
				<input type="email" name="email" class="form-control" value="<?= set_value('email', $row->email ?? '') ?>">
			</div>
			<div class="col-md-3 mb-3">
				<label class="form-label">Role <span class="text-danger">*</span></label>
				<select name="role_id" class="form-select" required>
					<option value="">-- Pilih --</option>
					<?php foreach ($roles as $r): ?>
					<option value="<?= $r->id ?>" <?= set_select('role_id', $r->id, isset($row) && $row->role_id == $r->id) ?>><?= ucfirst($r->nama) ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>
		<div class="row">
			<div class="col-md-4 mb-3">
				<label class="form-label">NIK</label>
				<input type="text" name="nik" class="form-control" value="<?= set_value('nik', $row->nik ?? '') ?>">
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">Tempat Lahir</label>
				<input type="text" name="tempat_lahir" class="form-control" value="<?= set_value('tempat_lahir', $row->tempat_lahir ?? '') ?>">
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">Tanggal Lahir</label>
				<input type="date" name="tanggal_lahir" class="form-control" value="<?= set_value('tanggal_lahir', $row->tanggal_lahir ?? '') ?>">
			</div>
		</div>
		<div class="row">
			<div class="col-md-3 mb-3">
				<label class="form-label">Jenis Kelamin</label>
				<select name="jenis_kelamin" class="form-select">
					<option value="">-- Pilih --</option>
					<option value="L" <?= set_select('jenis_kelamin', 'L', isset($row) && $row->jenis_kelamin == 'L') ?>>Laki-laki</option>
					<option value="P" <?= set_select('jenis_kelamin', 'P', isset($row) && $row->jenis_kelamin == 'P') ?>>Perempuan</option>
				</select>
			</div>
			<div class="col-md-3 mb-3">
				<label class="form-label">No. Telp</label>
				<input type="text" name="no_telp" class="form-control" value="<?= set_value('no_telp', $row->no_telp ?? '') ?>">
			</div>
			<?php if (isset($row)): ?>
			<div class="col-md-3 mb-3 form-check pt-4">
				<input type="checkbox" name="is_active" class="form-check-input" id="is_active" value="1" <?= ($row->is_active ?? TRUE) ? 'checked' : '' ?>>
				<label class="form-check-label" for="is_active">Aktif</label>
			</div>
			<?php endif; ?>
		</div>
		<div class="mb-3">
			<label class="form-label">Alamat</label>
			<textarea name="alamat" class="form-control" rows="2"><?= set_value('alamat', $row->alamat ?? '') ?></textarea>
		</div>
		<button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
	</div>
</div>
<script>
document.getElementById('togglePassword').addEventListener('click', function() {
	var input = this.parentElement.querySelector('.form-control');
	if (input.type === 'password') { input.type = 'text'; this.innerHTML = '<i class="fas fa-eye-slash"></i>'; }
	else { input.type = 'password'; this.innerHTML = '<i class="fas fa-eye"></i>'; }
});
</script>
</div>
