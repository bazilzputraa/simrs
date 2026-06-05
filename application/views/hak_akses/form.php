<div class="card">
	<div class="card-header d-flex justify-content-between align-items-center">
		<h6 class="mb-0">Atur Hak Akses — <strong><?= ucfirst($role->nama) ?></strong></h6>
		<a href="<?= site_url('hak_akses') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
	</div>
	<div class="card-body">
		<?= form_open(site_url('hak_akses/save/'.$role->id)) ?>
		<div class="row">
			<?php foreach ($permissions as $grup => $items): ?>
			<div class="col-md-6 mb-4">
				<div class="card h-100">
					<div class="card-header py-2 text-uppercase small">
						<strong><?= ucfirst($grup) ?></strong>
						<a href="#" class="float-end text-decoration-none select-all" data-grup="<?= $grup ?>">Pilih Semua</a>
					</div>
					<div class="card-body py-2">
						<?php foreach ($items as $p): ?>
						<div class="form-check mb-1">
							<input type="checkbox" name="permissions[]" class="form-check-input perm-<?= $grup ?>" id="perm_<?= $p->kode ?>" value="<?= $p->kode ?>" <?= in_array($p->kode, $role_perms) ? 'checked' : '' ?>>
							<label class="form-check-label" for="perm_<?= $p->kode ?>"><?= $p->nama ?></label>
						</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
		<button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
		<a href="<?= site_url('hak_akses') ?>" class="btn btn-secondary">Batal</a>
		<?= form_close() ?>
	</div>
</div>
<script>
$(document).on('click', '.select-all', function(e) {
	e.preventDefault();
	var grup = $(this).data('grup');
	var checks = $('.perm-' + grup);
	var allChecked = checks.filter(':checked').length === checks.length;
	checks.prop('checked', !allChecked);
});
</script>
