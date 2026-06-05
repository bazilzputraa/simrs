<div class="card">
	<div class="card-header d-flex justify-content-between align-items-center">
		<h6 class="mb-0">Daftar Pasien</h6>
		<a href="<?= site_url('pasien/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah</a>
	</div>
	<div class="card-body p-0">
		<div class="p-2 pb-0">
			<input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Cari pasien..." data-target="#pasienTable tbody tr">
		</div>
		<div class="table-responsive">
			<table class="table table-hover mb-0" id="pasienTable">
				<thead>
					<tr><th>No. RM</th><th>NIK</th><th>Nama</th><th>Tgl Lahir</th><th>JK</th><th>Telp</th><th>Aksi</th></tr>
				</thead>
				<tbody>
					<?php foreach ($pasien as $p): ?>
					<tr>
						<td><span class="badge bg-secondary"><?= $p->no_rm ?></span></td>
						<td><?= $p->nik ?></td>
						<td><?= $p->nama ?></td>
						<td><?= format_tanggal_singkat($p->tanggal_lahir) ?></td>
						<td><?= $p->jenis_kelamin ?></td>
						<td><?= $p->no_telp ?? '-' ?></td>
						<td>
							<a href="<?= site_url('pasien/dashboard/'.$p->id) ?>" class="btn btn-primary btn-sm btn-icon" title="Dashboard"><i class="fas fa-tachometer-alt"></i></a>
							<a href="<?= site_url('pasien/edit/'.$p->id) ?>" class="btn btn-warning btn-sm btn-icon" title="Edit"><i class="fas fa-edit"></i></a>
							<a href="<?= site_url('pendaftaran/create?pasien_id='.$p->id) ?>" class="btn btn-success btn-sm btn-icon" title="Daftarkan"><i class="fas fa-clipboard-list"></i></a>
							<a href="<?= site_url('pasien/delete/'.$p->id) ?>" class="btn btn-danger btn-sm btn-icon" data-confirm="Hapus?" title="Hapus"><i class="fas fa-trash"></i></a>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
