<div class="card">
	<div class="card-body">
		<?= form_open() ?>
		<input type="hidden" name="rekam_medis_id" value="<?= $rekam_medis_id ?? '' ?>">

		<?php if (isset($rm)): ?>
		<div class="row mb-4 p-3 bg-light rounded">
			<div class="col-md-3"><strong>Pasien:</strong> <?= $rm->pasien_nama ?></div>
			<div class="col-md-2"><strong>No. RM:</strong> <?= $rm->no_rm ?></div>
			<div class="col-md-2"><strong>Dokter:</strong> <?= $rm->dokter_nama ?></div>
			<div class="col-md-3"><strong>Diagnosa:</strong> <?= $rm->diagnosa_nama ?? '-' ?></div>
		</div>
		<?php endif; ?>

		<h6 class="mb-3"><i class="fas fa-tablets me-1"></i>Daftar Obat</h6>
		<div id="obat-container">
			<div class="row g-2 mb-2 obat-row">
				<div class="col-md-5">
					<select name="obat_id[]" class="form-select" required>
						<option value="">-- Pilih Obat --</option>
						<?php foreach ($obat as $o): ?>
						<option value="<?= $o->id ?>" data-harga="<?= $o->harga_jual ?>" data-stok="<?= $o->stok ?>">
							<?= $o->nama ?> (stok: <?= number_format($o->stok, 2, ',', '.') ?>)
						</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-2">
					<input type="number" step="0.01" name="jumlah[]" class="form-control" value="1" min="1" required>
				</div>
				<div class="col-md-4">
					<input type="text" name="aturan_pakai[]" class="form-control" placeholder="Aturan pakai" value="3x1 sehari">
				</div>
				<div class="col-md-1">
					<button type="button" class="btn btn-danger btn-sm btn-icon remove-obat"><i class="fas fa-times"></i></button>
				</div>
			</div>
		</div>
		<button type="button" class="btn btn-outline-primary btn-sm mb-3" id="add-obat"><i class="fas fa-plus me-1"></i>Tambah Obat</button>

		<div class="mb-3">
			<label class="form-label">Catatan</label>
			<textarea name="catatan" class="form-control" rows="2"></textarea>
		</div>

		<button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan Resep</button>
		<a href="<?= site_url('resep') ?>" class="btn btn-secondary">Batal</a>
		<?= form_close() ?>
	</div>
</div>

<script>
$('#add-obat').click(function() {
	var row = $('.obat-row:first').clone();
	row.find('select, input').val('');
	row.find('input[name="jumlah[]"]').val(1);
	$('#obat-container').append(row);
});
$(document).on('click', '.remove-obat', function() {
	if ($('.obat-row').length > 1) $(this).closest('.obat-row').remove();
});
</script>
