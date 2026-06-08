<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Jadwal Dokter — <?= $nama_rs ?></title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
	<style>
		* { box-sizing: border-box; }
		body { font-family: Inter, sans-serif; color: #0f172a; background: #f8fafc; padding-bottom: 68px; }
		@media (min-width: 768px) { body { padding-bottom: 0; } }
		.navbar { background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,.05); }
		.navbar-brand { font-weight: 700; color: #16a34a; font-size: .95rem; }
		@media (min-width: 768px) { .navbar-brand { font-size: 1.1rem; } }
		.sidebar { background: #fff; border-right: 1px solid #e2e8f0; min-height: calc(100vh - 56px); }
		.sidebar .nav-link { color: #475569; font-weight: 500; font-size: .875rem; padding: .625rem 1rem; border-radius: .375rem; }
		.sidebar .nav-link:hover, .sidebar .nav-link.active { background: #f0fdf4; color: #16a34a; }
		.sidebar .nav-link i { width: 1.25rem; }
		.content { padding: .75rem; }
		@media (min-width: 768px) { .content { padding: 1.5rem; } }
		.card { border: 1px solid #e2e8f0; border-radius: .65rem; box-shadow: none; }
		@media (min-width: 768px) { .card { border-radius: .75rem; } }
		.card-header { background: transparent; border-bottom: 1px solid #e2e8f0; font-weight: 600; padding: .6rem .75rem; font-size: .8rem; }
		@media (min-width: 768px) { .card-header { padding: .75rem 1rem; font-size: .875rem; } }
		.table > :not(caption) > * > * { vertical-align: middle; font-size: .75rem; padding: .4rem .5rem; }
		@media (min-width: 768px) { .table > :not(caption) > * > * { font-size: .8125rem; padding: .5rem .75rem; } }
		.day-tab { display: flex; gap: 4px; overflow-x: auto; padding-bottom: 4px; }
		.day-tab .btn { white-space: nowrap; font-size: .75rem; padding: .35rem .65rem; border-radius: 999px; font-weight: 500; border: 1px solid #e2e8f0; color: #475569; }
		.day-tab .btn:hover { border-color: #16a34a; color: #16a34a; }
		.day-tab .btn.active { background: #16a34a; border-color: #16a34a; color: #fff; }
		.day-tab .btn.today { background: #f0fdf4; border-color: #16a34a; color: #16a34a; font-weight: 600; }
		.day-tab .btn.today.active { background: #16a34a; color: #fff; }
		.doc-card { border-left: 3px solid #16a34a; }
		.doc-card .jam { font-size: .8rem; color: #16a34a; font-weight: 600; }
		.doc-card .poli-label { font-size: .7rem; color: #64748b; }
		.empty-day { text-align: center; padding: 3rem 1rem; color: #94a3b8; }
		.empty-day i { font-size: 2.5rem; opacity: .3; margin-bottom: .75rem; display: block; }
		/* ── Bottom nav ── */
		.bottom-nav { position: fixed; bottom: 0; left: 0; right: 0; z-index: 1050; background: #fff; border-top: 1px solid #e2e8f0; display: flex; padding: .375rem 0; padding-bottom: max(.375rem,env(safe-area-inset-bottom)); }
		@media (min-width: 768px) { .bottom-nav { display: none; } }
		.bottom-nav a { flex: 1; text-align: center; color: #94a3b8; font-size: .6rem; text-decoration: none; padding: .2rem 0; transition: color .15s; position: relative; }
		.bottom-nav a i { display: block; font-size: 1.1rem; margin-bottom: 2px; }
		.bottom-nav a.active, .bottom-nav a:active { color: #16a34a; }
		.bottom-nav a.antrean-nav { color: #fff; position: relative; top: -12px; display: inline-flex; align-items: center; justify-content: center; flex-direction: column; width: 52px; height: 52px; background: #16a34a; border-radius: 50%; box-shadow: 0 4px 14px rgba(22,163,74,.5); flex: none; margin: 0 auto; }
		.bottom-nav a.antrean-nav i { font-size: 1.3rem; margin-bottom: 0; line-height: 1; }
		.bottom-nav a.antrean-nav span { font-weight: 700; font-size: .55rem; color: #fff; line-height: 1; margin-top: 1px; }
		.bottom-nav a.antrean-nav:active { transform: scale(.95); }
	</style>
</head>
<body>
<nav class="navbar navbar-expand-md">
	<div class="container-fluid px-3 px-md-4">
		<a class="navbar-brand" href="<?= site_url('pasien_portal') ?>"><i class="fas fa-hospital me-2"></i><?= $nama_rs ?></a>
		<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navJadwal"><span class="navbar-toggler-icon"></span></button>
		<div class="collapse navbar-collapse" id="navJadwal">
			<ul class="navbar-nav ms-auto align-items-md-center gap-2">
				<li class="nav-item"><span class="nav-link small text-muted"><i class="fas fa-user me-1"></i><?= $this->session->userdata('pasien_nama') ?></span></li>
				<li class="nav-item"><a href="<?= site_url('pasien_portal/keluar') ?>" class="btn btn-outline-danger btn-sm w-100 w-md-auto"><i class="fas fa-sign-out-alt me-1"></i>Keluar</a></li>
			</ul>
		</div>
	</div>
</nav>
<div class="container-fluid">
	<div class="row">
		<div class="col-md-3 col-lg-2 sidebar p-3 d-none d-md-block">
			<a href="<?= site_url('pasien_portal') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
			<a href="<?= site_url('pasien_portal/profil') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-user"></i>Profil</a>
			<a href="<?= site_url('pasien_portal/konsultasi') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-comments"></i>Konsultasi</a>
			<a href="<?= site_url('pasien_portal/antrean') ?>" class="nav-link d-flex align-items-center gap-2"><i class="fas fa-clock"></i>Antrean</a>
			<a href="<?= site_url('pasien_portal/jadwal_dokter') ?>" class="nav-link d-flex align-items-center gap-2 active"><i class="fas fa-calendar-alt"></i>Jadwal Dokter</a>
		</div>

		<div class="col-md-9 col-lg-10 ms-auto content">
			<h5 class="fw-bold mb-3"><i class="fas fa-calendar-alt me-2"></i>Jadwal Praktek Dokter</h5>

			<div class="day-tab mb-3" id="dayTabs">
				<?php foreach ($hari_list as $h): $is_today = $h == $hari_ini; ?>
				<button class="btn <?= $is_today ? 'active today' : '' ?>" data-day="<?= $h ?>"><?= $h ?><?= $is_today ? ' <span class="badge bg-danger" style="font-size:.5rem">Hari Ini</span>' : '' ?></button>
				<?php endforeach; ?>
			</div>

			<?php foreach ($hari_list as $h): $is_today = $h == $hari_ini; $jadwal_hari = array_filter($jadwal, function($j) use ($h) { return $j->hari == $h; }); ?>
			<div class="day-content" data-day="<?= $h ?>" style="<?= $is_today ? '' : 'display:none' ?>">
				<?php if ($jadwal_hari): ?>
				<div class="row g-2">
					<?php foreach ($jadwal_hari as $j): ?>
					<div class="col-lg-4 col-md-6 col-12">
						<div class="card doc-card h-100">
							<div class="card-body p-3">
								<div class="d-flex justify-content-between align-items-start">
									<div>
										<h6 class="fw-semibold mb-0"><?= $j->dokter_nama ?></h6>
										<small class="text-muted"><?= $j->dokter_kode ?></small>
									</div>
									<span class="badge bg-primary" style="font-size:.65rem"><?= $j->poli_nama ?? 'Umum' ?></span>
								</div>
								<div class="mt-2 d-flex align-items-center gap-3">
									<span class="jam"><i class="fas fa-clock me-1"></i><?= substr($j->jam_mulai, 0, 5) ?> — <?= substr($j->jam_selesai, 0, 5) ?></span>
									<span class="poli-label"><i class="fas fa-users me-1"></i>Kuota: <?= (int)$j->kuota ?></span>
								</div>
							</div>
						</div>
					</div>
					<?php endforeach; ?>
				</div>
				<?php else: ?>
				<div class="empty-day"><i class="fas fa-calendar-times"></i><p class="mb-0">Tidak ada jadwal praktik hari <strong><?= $h ?></strong></p></div>
				<?php endif; ?>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<nav class="bottom-nav">
	<a href="<?= site_url('pasien_portal') ?>"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
	<a href="<?= site_url('pasien_portal/profil') ?>"><i class="fas fa-user"></i>Profil</a>
	<a href="<?= site_url('pasien_portal/antrean') ?>" class="antrean-nav"><i class="fas fa-clock"></i><span>Antrean</span></a>
	<a href="<?= site_url('pasien_portal/konsultasi') ?>"><i class="fas fa-comments"></i>Konsultasi</a>
	<a href="<?= site_url('pasien_portal/jadwal_dokter') ?>" class="active"><i class="fas fa-calendar-alt"></i>Jadwal</a>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('dayTabs')?.addEventListener('click', function(e) {
	var btn = e.target.closest('.btn');
	if (!btn) return;
	var day = btn.dataset.day;
	document.querySelectorAll('.day-tab .btn').forEach(function(b) { b.classList.remove('active'); });
	btn.classList.add('active');
	document.querySelectorAll('.day-content').forEach(function(c) { c.style.display = c.dataset.day === day ? '' : 'none'; });
});
</script>
</body>
</html>