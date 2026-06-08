<div class="card">
	<div class="card-header"><h6 class="mb-0">Setting Sistem</h6></div>
	<div class="card-body">
		<?= form_open_multipart() ?>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Nama Rumah Sakit</label>
				<input type="text" name="nama_rs" class="form-control" value="<?= $setting['nama_rs'] ?? '' ?>">
			</div>
			<div class="col-md-6 mb-3">
				<label class="form-label">Kota</label>
				<input type="text" name="kota_rs" class="form-control" value="<?= $setting['kota_rs'] ?? '' ?>">
			</div>
		</div>
		<div class="mb-3">
			<label class="form-label">Alamat</label>
			<textarea name="alamat_rs" class="form-control" rows="2"><?= $setting['alamat_rs'] ?? '' ?></textarea>
		</div>
		<div class="row">
			<div class="col-md-4 mb-3">
				<label class="form-label">Telepon</label>
				<input type="text" name="telp_rs" class="form-control" value="<?= $setting['telp_rs'] ?? '' ?>">
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">Email</label>
				<input type="email" name="email_rs" class="form-control" value="<?= $setting['email_rs'] ?? '' ?>">
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">Website</label>
				<input type="url" name="website_rs" class="form-control" value="<?= $setting['website_rs'] ?? '' ?>">
			</div>
		</div>
		<button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
		<?= form_close() ?>
	</div>
</div>
