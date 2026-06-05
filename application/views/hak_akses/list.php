<div class="card">
	<div class="card-header"><h6 class="mb-0">Atur Hak Akses Role</h6></div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0">
				<thead>
					<tr><th>#</th><th>Role</th><th>Kode</th><th>Keterangan</th><th>Aksi</th></tr>
				</thead>
				<tbody>
					<?php $n = 1; foreach ($roles as $r): ?>
					<tr>
						<td><?= $n++ ?></td>
						<td><strong><?= ucfirst($r->nama) ?></strong></td>
						<td><code><?= $r->kode ?></code></td>
						<td><?= $r->deskripsi ?? '-' ?></td>
						<td>
							<?php if ($r->kode === 'admin'): ?>
							<span class="text-muted"><i class="fas fa-lock"></i> Bawaan</span>
							<?php else: ?>
							<a href="<?= site_url('hak_akses/edit/'.$r->id) ?>" class="btn btn-warning btn-sm btn-icon" title="Atur Hak Akses"><i class="fas fa-shield-alt"></i></a>
							<?php endif; ?>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
