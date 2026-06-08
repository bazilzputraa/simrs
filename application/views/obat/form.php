<div class="card">
	<div class="card-body">
		<?= form_open() ?>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Nama Obat <span class="text-danger">*</span></label>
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
				<label class="form-label">Satuan <span class="text-danger">*</span></label>
				<input type="text" name="satuan" class="form-control" value="<?= set_value('satuan', $row->satuan ?? '') ?>" required>
			</div>
		</div>
		<div class="row">
			<div class="col-md-4 mb-3">
				<label class="form-label">Harga Beli</label>
				<input type="text" name="harga_beli" class="form-control" value="<?= set_value('harga_beli', isset($row) ? number_format($row->harga_beli, 0, ',', '.') : '0') ?>">
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">Harga Jual</label>
				<input type="text" name="harga_jual" class="form-control" value="<?= set_value('harga_jual', isset($row) ? number_format($row->harga_jual, 0, ',', '.') : '0') ?>">
			</div>
			<div class="col-md-2 mb-3">
				<label class="form-label">Stok</label>
				<input type="number" step="0.01" name="stok" class="form-control" value="<?= set_value('stok', $row->stok ?? '0') ?>">
			</div>
			<div class="col-md-2 mb-3">
				<label class="form-label">Stok Minimal</label>
				<input type="number" step="0.01" name="stok_minimal" class="form-control" value="<?= set_value('stok_minimal', $row->stok_minimal ?? '0') ?>">
			</div>
		</div>
		<div class="row">
			<div class="col-md-4 mb-3">
				<label class="form-label">Expired Date</label>
				<input type="date" name="expired_date" class="form-control" value="<?= set_value('expired_date', $row->expired_date ?? '') ?>">
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">Supplier</label>
				<div class="input-group">
					<select name="supplier_id" class="form-select">
						<option value="">-- Pilih Supplier --</option>
						<?php foreach ($supplier as $s): ?>
						<option value="<?= $s->id ?>" <?= set_select('supplier_id', $s->id, isset($row) && $row->supplier_id == $s->id) ?>><?= $s->nama ?></option>
						<?php endforeach; ?>
					</select>
					<a href="<?= site_url('penerimaan_obat/supplier_create') ?>" class="btn btn-outline-primary" target="_blank"><i class="fas fa-plus"></i></a>
				</div>
			</div>
			<?php if (isset($row)): ?>
			<div class="col-md-4 mb-3 form-check pt-4">
				<input type="checkbox" name="status" class="form-check-input" id="status" value="1" <?= ($row->status ?? TRUE) ? 'checked' : '' ?>>
				<label class="form-check-label" for="status">Aktif</label>
			</div>
			<?php endif; ?>
		</div>
		<button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
		<a href="<?= site_url('obat') ?>" class="btn btn-secondary">Batal</a>
		<?= form_close() ?>
	</div>
</div>
