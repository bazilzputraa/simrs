<div class="card">
	<div class="card-body">
		<?= form_open() ?>
		<div class="mb-3">
			<label class="form-label">Pemeriksaan</label>
			<input type="text" class="form-control" value="<?= $row->rad_nama ?>" readonly>
		</div>
		<div class="mb-3">
			<label class="form-label">Hasil</label>
			<textarea name="hasil" class="form-control" rows="3" required><?= $row->hasil ?></textarea>
		</div>
		<div class="mb-3">
			<label class="form-label">Kesimpulan</label>
			<textarea name="kesimpulan" class="form-control" rows="2"><?= $row->kesimpulan ?></textarea>
		</div>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Status</label>
				<select name="status" class="form-select">
					<option value="menunggu" <?= $row->status == 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
					<option value="selesai" <?= $row->status == 'selesai' ? 'selected' : '' ?>>Selesai</option>
					<option value="ditolak" <?= $row->status == 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
				</select>
			</div>
		</div>
		<button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
		<a href="<?= site_url('radiologi') ?>" class="btn btn-secondary">Batal</a>
		<?= form_close() ?>
	</div>
</div>
