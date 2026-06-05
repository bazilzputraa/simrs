<div class="card">
	<div class="card-body">
		<?= form_open() ?>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Pasien <span class="text-danger">*</span></label>
				<select name="pasien_id" class="form-select" required>
					<option value="">-- Pilih --</option>
					<?php
					$pasien_all = $this->db->order_by('nama')->get('pasien')->result();
					foreach ($pasien_all as $p): ?>
					<option value="<?= $p->id ?>"><?= $p->nama ?> (<?= $p->no_rm ?>)</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-3 mb-3">
				<label class="form-label">Metode Bayar</label>
				<select name="metode_bayar" class="form-select">
					<option value="tunai">Tunai</option>
					<option value="transfer">Transfer</option>
					<option value="kartu_kredit">Kartu Kredit</option>
					<option value="bpjs">BPJS</option>
					<option value="asuransi">Asuransi</option>
				</select>
			</div>
			<div class="col-md-3 mb-3">
				<label class="form-label">Status</label>
				<select name="status" class="form-select">
					<option value="pending">Pending</option>
					<option value="lunas">Lunas</option>
				</select>
			</div>
		</div>

		<h6 class="mb-3"><i class="fas fa-receipt me-1"></i>Detail Pembayaran</h6>
		<div id="detail-container">
			<div class="row g-2 mb-2 detail-row">
				<div class="col-md-3">
					<select name="kategori[]" class="form-select kategori-select">
						<option value="tindakan">Tindakan</option>
						<option value="obat">Obat</option>
						<option value="laboratorium">Laboratorium</option>
						<option value="radiologi">Radiologi</option>
						<option value="rawat_inap">Rawat Inap</option>
						<option value="lainnya">Lainnya</option>
					</select>
				</div>
				<div class="col-md-4">
					<input type="text" name="keterangan[]" class="form-control" placeholder="Keterangan" required>
				</div>
				<div class="col-md-2">
					<input type="number" name="jumlah_bayar[]" class="form-control jumlah-input" value="1" min="1">
				</div>
				<div class="col-md-2">
					<input type="text" name="subtotal[]" class="form-control subtotal-input" placeholder="Subtotal">
				</div>
				<div class="col-md-1">
					<button type="button" class="btn btn-danger btn-sm btn-icon remove-detail"><i class="fas fa-times"></i></button>
				</div>
			</div>
		</div>
		<button type="button" class="btn btn-outline-primary btn-sm mb-3" id="add-detail"><i class="fas fa-plus me-1"></i>Tambah Item</button>

		<div class="row mt-3">
			<div class="col-md-4 offset-md-6 mb-3">
				<label class="form-label">Total</label>
				<input type="text" name="total" id="total" class="form-control" readonly value="0">
			</div>
			<div class="col-md-2 mb-3">
				<label class="form-label">Diskon</label>
				<input type="text" name="diskon" id="diskon" class="form-control" value="0">
			</div>
		</div>
		<div class="row">
			<div class="col-md-4 offset-md-6 mb-3">
				<label class="form-label fw-bold">Grand Total</label>
				<input type="text" name="grand_total" id="grand_total" class="form-control form-control-lg fw-bold" readonly value="0">
			</div>
		</div>

		<button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan Pembayaran</button>
		<a href="<?= site_url('pembayaran') ?>" class="btn btn-secondary">Batal</a>
		<?= form_close() ?>
	</div>
</div>

<script>
function hitungTotal() {
	var total = 0;
	$('.subtotal-input').each(function() {
		var v = parseFloat($(this).val().replace(/\./g, '').replace(',', '.')) || 0;
		total += v;
	});
	$('#total').val(total.toLocaleString('id-ID'));
	var diskon = parseFloat($('#diskon').val().replace(/\./g, '').replace(',', '.')) || 0;
	$('#grand_total').val((total - diskon).toLocaleString('id-ID'));
}

$(document).on('input', '.subtotal-input, #diskon', hitungTotal);

$('#add-detail').click(function() {
	var row = $('.detail-row:first').clone();
	row.find('input, select').val('');
	row.find('.jumlah-input').val(1);
	$('#detail-container').append(row);
});
$(document).on('click', '.remove-detail', function() {
	if ($('.detail-row').length > 1) {
		$(this).closest('.detail-row').remove();
		hitungTotal();
	}
});
</script>
