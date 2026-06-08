<div class="d-flex align-items-center justify-content-between mb-3">
	<h5 class="fw-bold mb-0"><i class="fas fa-comments me-2"></i>e-Konsultasi</h5>
</div>

<div class="card">
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0">
				<thead>
					<tr>
						<th>Pasien</th>
						<th>No. RM</th>
						<th>Dokter</th>
						<th>Pesan</th>
						<th>Tanggal</th>
						<th>Status</th>
						<th></th>
					</tr>
				</thead>
				<tbody>
					<?php if ($konsultasi): ?>
					<?php foreach ($konsultasi as $k): ?>
					<tr>
						<td><?= $k->pasien_nama ?></td>
						<td><?= $k->no_rm ?></td>
						<td><?= $k->dokter_nama ?></td>
						<td style="max-width:250px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"><?= $k->pesan ?></td>
						<td><?= format_tanggal_singkat($k->tgl_kirim) ?></td>
						<td><?= status_badge($k->status) ?></td>
						<td>
							<button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalKonsultasi"
								data-id="<?= $k->id ?>"
								data-pasien="<?= $k->pasien_nama ?>"
								data-dokter="<?= $k->dokter_nama ?>"
								data-pesan="<?= htmlspecialchars($k->pesan, ENT_QUOTES) ?>"
								data-balasan="<?= htmlspecialchars($k->balasan ?? '', ENT_QUOTES) ?>"
								data-balasan_pasien="<?= htmlspecialchars($k->balasan_pasien ?? '', ENT_QUOTES) ?>"
								data-status="<?= $k->status ?>">
								<i class="fas fa-reply"></i>
							</button>
						</td>
					</tr>
					<?php endforeach; ?>
					<?php else: ?>
					<tr><td colspan="7" class="text-center text-muted py-4">Belum ada konsultasi</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Modal Balas -->
<div class="modal fade" id="modalKonsultasi" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<form method="post" id="formBalas">
				<div class="modal-header">
					<h6 class="modal-title">Balas Konsultasi</h6>
					<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
				</div>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label">Pasien</label>
						<p class="fw-semibold mb-0" id="mPasien"></p>
					</div>
					<div class="mb-3">
						<label class="form-label">Dokter</label>
						<p class="mb-0" id="mDokter"></p>
					</div>
					<div class="mb-3">
						<label class="form-label">Pesan Pasien</label>
						<p class="small text-muted mb-0 p-2 bg-light rounded" id="mPesan"></p>
					</div>
					<div class="mb-3" id="mBalasanPasienBox" style="display:none;">
						<label class="form-label">Balasan Pasien (menunggu respon Anda)</label>
						<p class="small mb-0 p-2 rounded" style="background:#e0f2fe;" id="mBalasanPasien"></p>
					</div>
					<div class="mb-3" id="mBalasanBox" style="display:none;">
						<label class="form-label">Balasan Sebelumnya</label>
						<p class="small text-muted mb-0 p-2 bg-light rounded" id="mBalasan"></p>
					</div>
					<div class="mb-0">
						<label class="form-label">Balas</label>
						<textarea name="balasan" class="form-control" rows="4" placeholder="Tulis balasan..." required></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
					<button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane me-1"></i>Kirim Balasan</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
document.getElementById('modalKonsultasi').addEventListener('show.bs.modal', function(e){
	var btn = e.relatedTarget;
	document.getElementById('mPasien').textContent = btn.dataset.pasien;
	document.getElementById('mDokter').textContent = btn.dataset.dokter;
	document.getElementById('mPesan').textContent = btn.dataset.pesan;
	var b = document.getElementById('mBalasan');
	var box = document.getElementById('mBalasanBox');
	if (btn.dataset.balasan) {
		b.textContent = btn.dataset.balasan;
		box.style.display = '';
	} else {
		box.style.display = 'none';
	}
	var bp = document.getElementById('mBalasanPasien');
	var bpBox = document.getElementById('mBalasanPasienBox');
	if (btn.dataset.balasan_pasien) {
		bp.textContent = btn.dataset.balasan_pasien;
		bpBox.style.display = '';
	} else {
		bpBox.style.display = 'none';
	}
	document.getElementById('formBalas').action = '<?= site_url('konsultasi/balas/') ?>' + btn.dataset.id;
});
</script>
