<div class="card">
	<div class="card-body">
		<?= form_open() ?>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Nama Supplier <span class="text-danger">*</span></label>
				<input type="text" name="nama" class="form-control" value="<?= set_value('nama', $row->nama ?? '') ?>" required>
			</div>
			<div class="col-md-6 mb-3">
				<label class="form-label">NPWP</label>
				<input type="text" name="npwp" class="form-control" value="<?= set_value('npwp', $row->npwp ?? '') ?>">
			</div>
		</div>
		<div class="mb-3">
			<label class="form-label">Alamat</label>
			<textarea name="alamat" class="form-control" rows="2"><?= set_value('alamat', $row->alamat ?? '') ?></textarea>
		</div>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">No. Telepon</label>
				<input type="text" name="no_telp" class="form-control" value="<?= set_value('no_telp', $row->no_telp ?? '') ?>">
			</div>
			<div class="col-md-6 mb-3">
				<label class="form-label">Email</label>
				<input type="email" name="email" class="form-control" value="<?= set_value('email', $row->email ?? '') ?>">
			</div>
		</div>
		<button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
		<a href="<?= site_url('penerimaan_obat/supplier') ?>" class="btn btn-secondary">Batal</a>
		<?= form_close() ?>
	</div>
</div>
