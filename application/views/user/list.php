<div class="card">
	<div class="card-header d-flex justify-content-between align-items-center">
		<h6 class="mb-0">Data Pengguna</h6>
		<a href="<?= site_url('user/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah</a>
	</div>
	<div class="card-body p-0">
		<div class="p-2 pb-0">
			<input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Cari pengguna..." data-target="#userTable tbody tr">
		</div>
		<div class="table-responsive">
			<table class="table table-hover mb-0" id="userTable">
				<thead>
					<tr><th>Username</th><th>Nama</th><th>Email</th><th>Role</th><th>Aktif</th><th>Terakhir Login</th><th>Aksi</th></tr>
				</thead>
				<tbody>
					<?php foreach ($users as $u): ?>
					<tr>
						<td><?= $u->username ?></td>
						<td><?= $u->nama_lengkap ?? '-' ?></td>
						<td><?= $u->email ?? '-' ?></td>
						<td><?= level_label($u->role_nama) ?></td>
						<td><?= $u->is_active ? status_badge('aktif') : status_badge('tidak_aktif') ?></td>
						<td><?= $u->last_login ? format_tanggal($u->last_login) : '-' ?></td>
						<td>
							<a href="<?= site_url('user/edit/'.$u->id) ?>" class="btn btn-warning btn-sm btn-icon" title="Edit"><i class="fas fa-edit"></i></a>
							<?php if ($u->id != $this->session->userdata('user_id')): ?>
							<a href="<?= site_url('user/delete/'.$u->id) ?>" class="btn btn-danger btn-sm btn-icon" data-confirm="Hapus pengguna ini?" title="Hapus"><i class="fas fa-trash"></i></a>
							<?php endif; ?>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
