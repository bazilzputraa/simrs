<div class="card">
	<div class="card-header d-flex justify-content-between align-items-center">
		<h6 class="mb-0">Tempat Tidur</h6>
		<div>
			<a href="<?= site_url('ruangan') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
		</div>
	</div>
	<div class="card-body">
		<form method="post" action="<?= site_url('ruangan/add_tempat_tidur') ?>" class="row g-2 mb-3">
			<div class="col-md-5">
				<select name="ruangan_id" class="form-select" required>
					<option value="">Pilih Ruangan</option>
					<?php foreach ($ruangan as $r): ?>
					<option value="<?= $r->id ?>" <?= $selected_ruangan == $r->id ? 'selected' : '' ?>><?= $r->nama ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-3">
				<input type="text" name="kode" class="form-control" placeholder="Kode TT" required>
			</div>
			<div class="col-md-2">
				<button type="submit" class="btn btn-primary w-100"><i class="fas fa-plus"></i> Tambah</button>
			</div>
		</form>

		<div class="table-responsive">
			<table class="table table-hover mb-0">
				<thead>
					<tr><th>Ruangan</th><th>Kode TT</th><th>Status</th><th>Aksi</th></tr>
				</thead>
				<tbody>
					<?php foreach ($tt as $t): ?>
					<tr>
						<td><?= $t->ruangan_nama ?></td>
						<td><?= $t->kode ?></td>
						<td><?= status_badge($t->status) ?></td>
						<td>
							<a href="<?= site_url('ruangan/delete_tempat_tidur/'.$t->id) ?>" class="btn btn-danger btn-sm btn-icon" data-confirm="Hapus?"><i class="fas fa-trash"></i></a>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
