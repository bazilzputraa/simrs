<div class="card">
	<div class="card-body">
		<?= form_open() ?>
		<div class="row mb-3">
			<div class="col-md-4">
				<label class="form-label">Tanggal Terima <span class="text-danger">*</span></label>
				<input type="date" name="tgl_terima" class="form-control" value="<?= set_value('tgl_terima', date('Y-m-d')) ?>" required>
			</div>
			<div class="col-md-5">
				<label class="form-label">Supplier <span class="text-danger">*</span></label>
				<div class="input-group">
					<select name="supplier_id" class="form-select" required>
						<option value="">-- Pilih Supplier --</option>
						<?php foreach ($supplier as $s): ?>
						<option value="<?= $s->id ?>" <?= set_select('supplier_id', $s->id) ?>><?= $s->nama ?></option>
						<?php endforeach; ?>
					</select>
					<a href="<?= site_url('penerimaan_obat/supplier_create') ?>" class="btn btn-outline-primary" target="_blank"><i class="fas fa-plus"></i></a>
				</div>
			</div>
			<div class="col-md-3">
				<label class="form-label">Catatan</label>
				<input type="text" name="catatan" class="form-control" value="<?= set_value('catatan') ?>">
			</div>
		</div>

		<hr>
		<div class="d-flex justify-content-between align-items-center mb-2">
			<label class="form-label mb-0 fw-bold">Item Obat</label>
			<button type="button" class="btn btn-success btn-sm" id="addRow"><i class="fas fa-plus me-1"></i>Tambah Item</button>
		</div>
		<div class="table-responsive">
			<table class="table table-bordered" id="itemTable">
				<thead>
					<tr><th style="width:40%">Obat <span class="text-danger">*</span></th><th style="width:15%">Qty</th><th style="width:25%">Harga Beli</th><th style="width:20%">Aksi</th></tr>
				</thead>
				<tbody>
					<tr class="item-row">
						<td>
							<select name="obat_id[]" class="form-select obat-select" required>
								<option value="">-- Pilih Obat --</option>
								<?php foreach ($obat as $o): ?>
								<option value="<?= $o->id ?>" data-supplier-id="<?= $o->supplier_id ?>"><?= $o->kode ?> — <?= $o->nama ?> (stok: <?= number_format($o->stok, 2, ',', '.') ?>)</option>
								<?php endforeach; ?>
							</select>
						</td>
						<td><input type="number" step="0.01" name="qty[]" class="form-control" min="1" value="1" required></td>
						<td><input type="text" name="harga_beli[]" class="form-control input-rupiah" value="0"></td>
						<td><button type="button" class="btn btn-danger btn-sm btn-icon removeRow"><i class="fas fa-times"></i></button></td>
					</tr>
				</tbody>
			</table>
		</div>

		<button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
		<a href="<?= site_url('penerimaan_obat') ?>" class="btn btn-secondary">Batal</a>
		<?= form_close() ?>
	</div>
</div>
<script>
function filterObatBySupplier(supplierId) {
	$('.obat-select').each(function() {
		var $select = $(this);
		var selectedVal = $select.val();
		$select.find('option').each(function() {
			var $opt = $(this);
			if ($opt.val() === '') return;
			if (supplierId === '' || $opt.data('supplier-id') == supplierId) {
				$opt.show();
			} else {
				$opt.hide();
			}
		});
		if ($select.find('option:selected').is(':hidden')) {
			$select.val('');
		}
	});
}

$(function() {
	$('select[name="supplier_id"]').on('change', function() {
		filterObatBySupplier($(this).val());
	});

	$('#addRow').on('click', function() {
		var $row = $('#itemTable .item-row:first').clone();
		$row.find('input').val('');
		$row.find('select').val('');
		$row.find('.input-rupiah').val('0');
		$('#itemTable tbody').append($row);
		var supplierId = $('select[name="supplier_id"]').val();
		if (supplierId) {
			filterObatBySupplier(supplierId);
		}
	});

	$(document).on('click', '.removeRow', function() {
		if ($('#itemTable .item-row').length > 1) {
			$(this).closest('.item-row').remove();
		}
	});

	var initialSupplier = $('select[name="supplier_id"]').val();
	if (initialSupplier) {
		filterObatBySupplier(initialSupplier);
	}
});
</script>
