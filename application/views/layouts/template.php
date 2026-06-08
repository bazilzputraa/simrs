<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= $judul ?> — <?= $nama_rs ?></title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.14.5/sweetalert2.min.css" rel="stylesheet">
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.14.5/sweetalert2.all.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
	<style>
		:root {
			--bg: #f8fafc;
			--sidebar-bg: #0f172a;
			--sidebar-hover: #1e293b;
			--sidebar-active: #16a34a;
			--border: #e2e8f0;
			--muted: #94a3b8;
			--card-bg: #ffffff;
			--text: #0f172a;
			--text-muted: #64748b;
			--accent: #16a34a;
			--accent-hover: #15803d;
			--sidebar-w: 240px;
		}
		* { box-sizing: border-box; }
		body {
			font-family: 'Inter', -apple-system, sans-serif;
			background: var(--bg);
			color: var(--text);
			font-size: .875rem;
			line-height: 1.5;
		}
		.sidebar {
			width: var(--sidebar-w); height: 100vh;
			background: var(--sidebar-bg);
			position: fixed; top: 0; left: 0; z-index: 100;
			overflow-y: auto;
			display: flex; flex-direction: column;
			transition: transform .2s ease;
		}
		.sidebar .brand {
			padding: 1.25rem 1.25rem .75rem;
			font-size: 1.05rem; font-weight: 700;
			color: #fff; letter-spacing: -.02em;
			border-bottom: 1px solid rgba(255,255,255,.06);
		}
		.sidebar .brand i { margin-right: .5rem; color: var(--accent); }
		.sidebar nav { padding: .5rem .75rem; flex: 1; }
		.sidebar .nav-link {
			color: #94a3b8; padding: .5rem .75rem;
			border-radius: .375rem;
			display: flex; align-items: center; gap: .625rem;
			font-size: .8125rem; font-weight: 500;
			transition: all .15s;
			text-decoration: none; margin-bottom: 1px;
		}
		.sidebar .nav-link:hover { color: #fff; background: var(--sidebar-hover); }
		.sidebar .nav-link.active { color: #fff; background: var(--accent); }
		.sidebar .nav-link i { width: 1rem; text-align: center; font-size: .875rem; }
		.sidebar .nav-header {
			padding: 1rem .75rem .375rem;
			font-size: .65rem; font-weight: 600;
			text-transform: uppercase; letter-spacing: .06em;
			color: #475569;
		}
		.sidebar.collapsed { transform: translateX(calc(var(--sidebar-w) * -1)); }
		.content {
			margin-left: var(--sidebar-w);
			padding: 1.5rem 2rem;
			transition: margin-left .2s ease;
		}
		.content.expand { margin-left: 0; }
		.sidebar-overlay {
			display: none; position: fixed; inset: 0; z-index: 99;
			background: rgba(0,0,0,.3);
		}
		.navbar-top {
			display: flex; justify-content: space-between; align-items: center;
			margin-bottom: 1.5rem; gap: .75rem;
		}
		.navbar-top .left { display: flex; align-items: center; gap: .75rem; }
		.navbar-top h5 {
			font-size: 1.125rem; font-weight: 600;
			color: var(--text); letter-spacing: -.01em; margin: 0;
		}
		.navbar-top .user-info {
			display: flex; align-items: center; gap: .75rem;
		}
		.navbar-top .user-name {
			font-size: .8125rem; font-weight: 500;
			color: var(--text-muted);
		}
		.btn-toggle {
			background: none; border: 1px solid var(--border);
			border-radius: .375rem; color: var(--text-muted);
			padding: .375rem .5rem; cursor: pointer;
			display: flex; align-items: center; justify-content: center;
			transition: all .15s;
		}
		.btn-toggle:hover { background: #f1f5f9; color: var(--text); }
		.card {
			background: var(--card-bg);
			border: 1px solid var(--border);
			border-radius: .5rem;
			box-shadow: 0 1px 2px rgba(0,0,0,.02);
		}
		.card-header {
			background: transparent;
			border-bottom: 1px solid var(--border);
			padding: .75rem 1rem;
			font-weight: 600; font-size: .875rem;
		}
		.card-body { padding: 1rem; }
		.table { margin-bottom: 0; }
		.table th {
			background: transparent;
			border-bottom: 1px solid var(--border);
			border-top: none;
			font-weight: 600; font-size: .75rem;
			text-transform: uppercase; letter-spacing: .04em;
			color: var(--text-muted); padding: .625rem .75rem;
		}
		.table td {
			padding: .625rem .75rem;
			border-bottom: 1px solid var(--border);
			vertical-align: middle;
		}
		.table tr:last-child td { border-bottom: none; }
		.table-hover tbody tr:hover { background: #f8fafc; }
		.btn {
			font-size: .8125rem; font-weight: 500;
			padding: .375rem .75rem;
			border-radius: .375rem;
			transition: all .15s;
		}
		.btn-primary {
			background: var(--accent); border-color: var(--accent);
		}
		.btn-primary:hover {
			background: var(--accent-hover); border-color: var(--accent-hover);
		}
		.btn-primary:focus, .btn-primary:active {
			background: var(--accent-hover); border-color: var(--accent-hover);
			box-shadow: 0 0 0 2px rgba(22,163,74,.35);
		}
		.btn-warning { background: #f59e0b; border-color: #f59e0b; color: #fff; }
		.btn-warning:hover { background: #d97706; border-color: #d97706; color: #fff; }
		.btn-danger { background: #ef4444; border-color: #ef4444; }
		.btn-danger:hover { background: #dc2626; border-color: #dc2626; }
		.btn-info { background: #22c55e; border-color: #22c55e; color: #fff; }
		.btn-info:hover { background: #16a34a; border-color: #16a34a; color: #fff; }
		.btn-secondary { background: #f1f5f9; border-color: var(--border); color: var(--text); }
		.btn-secondary:hover { background: #e2e8f0; border-color: #cbd5e1; color: var(--text); }
		.btn-outline-primary { border-color: var(--accent); color: var(--accent); }
		.btn-outline-primary:hover { background: var(--accent); border-color: var(--accent); color: #fff; }
		.btn-outline-accent { border-color: var(--accent); color: var(--accent); }
		.btn-outline-accent:hover { background: var(--accent); border-color: var(--accent); color: #fff; }
		.btn-outline-success { border-color: var(--accent); color: var(--accent); }
		.btn-outline-success:hover { background: var(--accent); border-color: var(--accent); color: #fff; }
		.btn-outline-warning { border-color: #f59e0b; color: #d97706; }
		.btn-outline-warning:hover { background: #f59e0b; border-color: #f59e0b; color: #fff; }
		.btn-outline-danger { border-color: var(--border); color: var(--text-muted); }
		.btn-outline-danger:hover { background: #fef2f2; border-color: #fecaca; color: #dc2626; }
		.btn-icon { padding: .25rem .5rem; font-size: .8125rem; }
		.badge { font-weight: 500; font-size: .6875rem; padding: .125rem .5rem; border-radius: 9999px; color: #fff; }
		.badge-primary { background: var(--accent); }
		.badge-accent { background: var(--accent); }
		.badge-warning { background: #f59e0b; color: #000; }
		.badge-info { background: #0ea5e9; color: #fff; }
		.badge-success { background: var(--accent); }
		.badge-secondary { background: #64748b; }
		.form-label { font-size: .8125rem; font-weight: 500; color: var(--text); margin-bottom: .25rem; }
		.form-control, .form-select {
			font-size: .875rem; padding: .375rem .75rem;
			border: 1px solid var(--border); border-radius: .375rem;
			background: var(--card-bg);
		}
		.form-control:focus, .form-select:focus {
			border-color: var(--accent); box-shadow: 0 0 0 2px rgba(22,163,74,.15);
		}
		.alert {
			border: none; border-radius: .5rem;
			font-size: .8125rem; padding: .75rem 1rem;
		}
		.alert-success { background: #f0fdf4; color: #166534; }
		.alert-danger { background: #fef2f2; color: #991b1b; }
		.pagination { margin-bottom: 0; gap: .125rem; }
		.page-link {
			border: 1px solid var(--border); border-radius: .375rem !important;
			font-size: .8125rem; padding: .25rem .625rem; color: var(--text);
			margin: 0;
		}
		.page-link:hover { background: #f1f5f9; border-color: var(--border); color: var(--text); }
		.page-item.active .page-link { background: var(--accent); border-color: var(--accent); }
		.form-check-input:checked { background-color: var(--accent); border-color: var(--accent); }
		code { font-size: .8125rem; color: var(--text); background: #f1f5f9; padding: .125rem .375rem; border-radius: .25rem; }
		.opacity-50 { opacity: .5; }
		.stat-icon { position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); font-size: 2.5rem; opacity: .2; }
		.chart-card .card-header { border-bottom: 0; padding-bottom: 0; }
.chart-card canvas { height: 220px; max-width: 100%; }

		@media (max-width: 768px) {
			.sidebar { transform: translateX(-100%); }
			.sidebar.mobile-open { transform: translateX(0); }
			#sidebarOverlay.active { display: block; }
			.content { margin-left: 0; padding: 1rem; }
			.chart-card canvas { height: 180px; }
			.navbar-top { flex-wrap: wrap; gap: .5rem; }
			.navbar-top h5 { font-size: .95rem; }
			.card-body { padding: .75rem; }
			.card-header { flex-wrap: wrap; gap: .5rem; }
			.user-info .user-name { display: none; }
			.table { font-size: .8125rem; }
			.table td, .table th { white-space: nowrap; }
			.btn-group { flex-wrap: nowrap; }
			.btn-group .btn { padding: .25rem .4rem; font-size: .75rem; }
		}
	</style>
</head>
<body>
<div class="wrapper">
	<div class="sidebar-overlay" id="sidebarOverlay"></div>

	<aside class="sidebar" id="sidebar">
		<div class="brand"><i class="fas fa-hospital"></i> <?= $nama_rs ?></div>
		<nav>
			<a href="<?= site_url('dashboard') ?>" class="nav-link <?= uri_string() == 'dashboard' ? 'active' : '' ?>">
				<i class="fas fa-tachometer-alt"></i> Dashboard
			</a>

			<?php if ($has_permission('pasien') || $has_permission('dokter') || $has_permission('jadwal_dokter') || $has_permission('poli') || $has_permission('obat') || $has_permission('tindakan') || $has_permission('ruangan')): ?>
			<div class="nav-header">Master Data</div>
			<?php endif; ?>
			<?php if ($has_permission('pasien')): ?>
			<a href="<?= site_url('pasien') ?>" class="nav-link <?= uri_string() == 'pasien' ? 'active' : '' ?>"><i class="fas fa-users"></i> Pasien</a>
			<?php endif; ?>
			<?php if ($has_permission('dokter')): ?>
			<a href="<?= site_url('dokter') ?>" class="nav-link <?= uri_string() == 'dokter' ? 'active' : '' ?>"><i class="fas fa-user-md"></i> Dokter</a>
			<?php endif; ?>
			<?php if ($has_permission('jadwal_dokter')): ?>
			<a href="<?= site_url('jadwal_dokter') ?>" class="nav-link <?= uri_string() == 'jadwal_dokter' ? 'active' : '' ?>"><i class="fas fa-calendar-alt"></i> Jadwal Dokter</a>
			<?php endif; ?>
			<?php if ($has_permission('poli')): ?>
			<a href="<?= site_url('poli') ?>" class="nav-link <?= uri_string() == 'poli' ? 'active' : '' ?>"><i class="fas fa-building"></i> Poli</a>
			<?php endif; ?>
			<?php if ($has_permission('obat')): ?>
			<a href="<?= site_url('obat') ?>" class="nav-link <?= uri_string() == 'obat' ? 'active' : '' ?>"><i class="fas fa-tablets"></i> Obat</a>
			<a href="<?= site_url('penerimaan_obat/supplier') ?>" class="nav-link <?= uri_string() == 'penerimaan_obat/supplier' ? 'active' : '' ?>"><i class="fas fa-truck"></i> Supplier</a>
			<a href="<?= site_url('penerimaan_obat') ?>" class="nav-link <?= uri_string() == 'penerimaan_obat' ? 'active' : '' ?>"><i class="fas fa-arrow-down"></i> Penerimaan Obat</a>
			<?php endif; ?>
			<?php if ($has_permission('tindakan')): ?>
			<a href="<?= site_url('tindakan') ?>" class="nav-link <?= uri_string() == 'tindakan' ? 'active' : '' ?>"><i class="fas fa-syringe"></i> Tindakan</a>
			<?php endif; ?>
			<?php if ($has_permission('ruangan')): ?>
			<a href="<?= site_url('ruangan') ?>" class="nav-link <?= uri_string() == 'ruangan' ? 'active' : '' ?>"><i class="fas fa-door-open"></i> Ruangan</a>
			<?php endif; ?>

			<?php if ($has_permission('pendaftaran') || $has_permission('antrean') || $has_permission('rawat_inap') || $has_permission('laborat') || $has_permission('radiologi') || $has_permission('rekam_medis') || $has_permission('resep') || $has_permission('pembayaran') || $has_permission('konsultasi')): ?>
			<div class="nav-header">Pelayanan</div>
			<?php endif; ?>
			<?php if ($has_permission('pendaftaran')): ?>
			<a href="<?= site_url('pendaftaran') ?>" class="nav-link <?= uri_string() == 'pendaftaran' ? 'active' : '' ?>"><i class="fas fa-clipboard-list"></i> Pendaftaran</a>
			<?php endif; ?>
			<?php if ($has_permission('antrean')): ?>
			<a href="<?= site_url('antrean_admin') ?>" class="nav-link <?= uri_string() == 'antrean_admin' ? 'active' : '' ?>"><i class="fas fa-users"></i> Antrean</a>
			<?php endif; ?>
			<?php if ($has_permission('konsultasi')): ?>
			<a href="<?= site_url('konsultasi') ?>" class="nav-link <?= uri_string() == 'konsultasi' ? 'active' : '' ?>"><i class="fas fa-comments"></i> e-Konsultasi</a>
			<?php endif; ?>
			<?php if ($has_permission('rawat_inap')): ?>
			<a href="<?= site_url('rawat_inap') ?>" class="nav-link <?= uri_string() == 'rawat_inap' ? 'active' : '' ?>"><i class="fas fa-bed"></i> Rawat Inap</a>
			<?php endif; ?>
			<?php if ($has_permission('laborat')): ?>
			<a href="<?= site_url('laborat') ?>" class="nav-link <?= uri_string() == 'laborat' ? 'active' : '' ?>"><i class="fas fa-flask"></i> Laboratorium</a>
			<?php endif; ?>
			<?php if ($has_permission('radiologi')): ?>
			<a href="<?= site_url('radiologi') ?>" class="nav-link <?= uri_string() == 'radiologi' ? 'active' : '' ?>"><i class="fas fa-x-ray"></i> Radiologi</a>
			<?php endif; ?>
			<?php if ($has_permission('rekam_medis')): ?>
			<a href="<?= site_url('rekam_medis') ?>" class="nav-link <?= uri_string() == 'rekam_medis' ? 'active' : '' ?>"><i class="fas fa-notes-medical"></i> Rekam Medis</a>
			<?php endif; ?>
			<?php if ($has_permission('resep')): ?>
			<a href="<?= site_url('resep') ?>" class="nav-link <?= uri_string() == 'resep' ? 'active' : '' ?>"><i class="fas fa-prescription"></i> Resep</a>
			<?php endif; ?>
			<?php if ($has_permission('pembayaran')): ?>
			<a href="<?= site_url('pembayaran') ?>" class="nav-link <?= uri_string() == 'pembayaran' ? 'active' : '' ?>"><i class="fas fa-money-bill-wave"></i> Pembayaran</a>
			<?php endif; ?>

			<?php if ($has_permission('laporan')): ?>
			<div class="nav-header">Laporan</div>
			<a href="<?= site_url('laporan') ?>" class="nav-link <?= uri_string() == 'laporan' ? 'active' : '' ?>"><i class="fas fa-chart-bar"></i> Laporan</a>
			<?php endif; ?>

			<?php if ($has_permission('user') || $has_permission('hak_akses') || $has_permission('setting')): ?>
			<div class="nav-header">Sistem</div>
			<?php endif; ?>
			<?php if ($has_permission('user')): ?>
			<a href="<?= site_url('user') ?>" class="nav-link <?= uri_string() == 'user' ? 'active' : '' ?>"><i class="fas fa-user-cog"></i> Pengguna</a>
			<?php endif; ?>
			<?php if ($has_permission('hak_akses')): ?>
			<a href="<?= site_url('hak_akses') ?>" class="nav-link <?= uri_string() == 'hak_akses' ? 'active' : '' ?>"><i class="fas fa-shield-alt"></i> Hak Akses</a>
			<?php endif; ?>
			<?php if ($has_permission('setting')): ?>
			<a href="<?= site_url('setting') ?>" class="nav-link <?= uri_string() == 'setting' ? 'active' : '' ?>"><i class="fas fa-cog"></i> Setting</a>
			<?php endif; ?>
		</nav>
	</aside>

	<main class="content" id="mainContent">
		<div class="navbar-top">
			<div class="left">
				<button class="btn-toggle" id="sidebarToggle" title="Toggle sidebar">
					<i class="fas fa-bars"></i>
				</button>
				<h5><?= $judul ?></h5>
			</div>
			<div class="user-info">
				<span class="user-name"><i class="fas fa-user me-1"></i><?= $user_nama ?></span>
				<a href="<?= site_url('auth/logout') ?>" class="btn btn-outline-danger btn-sm"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
			</div>
		</div>

		<?php if ($this->session->flashdata('success')): ?>
		<div class="flash-toast d-none" data-type="success"><?= $this->session->flashdata('success') ?></div>
		<?php endif; ?>

		<?php if ($this->session->flashdata('error')): ?>
		<div class="flash-toast d-none" data-type="error"><?= $this->session->flashdata('error') ?></div>
		<?php endif; ?>

		<?= $content ?>
	</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(function() {
	/* ─── Sidebar Toggle ─── */
	var $sidebar = $('#sidebar');
	var $content = $('#mainContent');
	var $overlay = $('#sidebarOverlay');
	var $toggle  = $('#sidebarToggle');
	var isMobile = function() { return window.innerWidth <= 768; };

	function toggleSidebar() {
		if (isMobile()) {
			$sidebar.toggleClass('mobile-open');
			$overlay.toggleClass('active');
		} else {
			$sidebar.toggleClass('collapsed');
			$content.toggleClass('expand');
		}
	}

	function setSidebar(state) {
		if (isMobile()) {
			$sidebar.toggleClass('mobile-open', state);
			$overlay.toggleClass('active', state);
		} else {
			$sidebar.toggleClass('collapsed', !state);
			$content.toggleClass('expand', !state);
			localStorage.setItem('sidebar_collapsed', !state ? 'true' : 'false');
		}
	}

	$toggle.on('click', toggleSidebar);
	$overlay.on('click', function() { setSidebar(false); });

	var stored = localStorage.getItem('sidebar_collapsed');
	if (stored === 'true') setSidebar(false);

	$(window).on('resize', function() {
		if (isMobile()) {
			$sidebar.removeClass('collapsed');
			$content.removeClass('expand');
		} else {
			$sidebar.removeClass('mobile-open');
			$overlay.removeClass('active');
		}
	});

	$(document).on('click', function(e) {
		if (isMobile() && $sidebar.hasClass('mobile-open') &&
			!$(e.target).closest('#sidebar, #sidebarToggle').length) {
			setSidebar(false);
		}
	});

	/* ─── Live Table Search ─── */
	var $tableSearch = $('#tableSearch');
	if ($tableSearch.length) {
		$tableSearch.on('keyup', function() {
			var q = this.value.toLowerCase();
			$($tableSearch.data('target') || '.table-search tbody tr').each(function() {
				var match = $(this).text().toLowerCase().indexOf(q) > -1;
				$(this).toggle(match);
			});
		});
	}

	/* ─── SweetAlert2 Toast Flash ─── */
	$('.flash-toast').each(function() {
		var $el = $(this);
		var type = $el.data('type') || 'success';
		Swal.fire({
			icon: type,
			title: type === 'success' ? 'Berhasil' : 'Gagal',
			text: $el.text(),
			toast: true,
			position: 'top-end',
			showConfirmButton: false,
			timer: 4000,
			timerProgressBar: true
		});
	});

	/* ─── SweetAlert2 Confirmation ─── */
	$(document).on('click', '[data-confirm]', function(e) {
		e.preventDefault();
		var $btn = $(this);
		var msg  = $btn.data('confirm') || 'Yakin ingin melanjutkan?';
		var btnText = $btn.data('confirm-text') || 'Ya';
		var icon = $btn.data('confirm-icon') || 'warning';
		Swal.fire({
			title: 'Konfirmasi',
			text: msg,
			icon: icon,
			showCancelButton: true,
			confirmButtonText: btnText,
			cancelButtonText: 'Batal',
			confirmButtonColor: '#dc2626',
			cancelButtonColor: '#64748b',
			reverseButtons: true
		}).then(function(result) {
			if (result.isConfirmed) {
				window.location.href = $btn.attr('href');
			}
		});
	});

	/* ─── Scroll to Top ─── */
	var $scrollBtn = $('<button id="scrollTop" class="btn btn-primary btn-sm" style="position:fixed;bottom:1.5rem;right:1.5rem;z-index:102;display:none;border-radius:50%;width:38px;height:38px;padding:0"><i class="fas fa-arrow-up"></i></button>').appendTo('body');
	$(window).on('scroll', function() {
		$scrollBtn.toggle($(this).scrollTop() > 300);
	});
	$scrollBtn.on('click', function() {
		$('html, body').animate({ scrollTop: 0 }, 300);
	});

	/* ─── Dashboard Counter Animation ─── */
	$('.counter-anim').each(function() {
		var $el = $(this);
		var isRupiah = $el.hasClass('counter-rupiah');
		var raw = $el.text().replace(/[^0-9]/g, '');
		var target = parseInt(raw, 10) || 0;
		if (target === 0) return;
		var current = 0;
		var step = Math.max(1, Math.floor(target / 30));
		var timer = setInterval(function() {
			current += step;
			if (current >= target) { current = target; clearInterval(timer); }
			$el.text(isRupiah ? 'Rp ' + current.toLocaleString('id-ID') : current.toLocaleString('id-ID'));
		}, 30);
	});

	/* ─── Auto-focus first input on form pages ─── */
	$('form:not(.no-autofocus) input:visible:enabled:first, form:not(.no-autofocus) select:visible:enabled:first, form:not(.no-autofocus) textarea:visible:enabled:first').filter(function() {
		return this.name && this.name.indexOf('search') === -1;
	}).first().trigger('focus');

	/* ─── Rupiah input formatting ─── */
	$(document).on('input', '.input-rupiah', function() {
		var val = this.value.replace(/[^0-9]/g, '');
		if (val) {
			this.value = 'Rp ' + parseInt(val, 10).toLocaleString('id-ID');
		} else {
			this.value = '';
		}
	});

	/* ─── Auto-hide empty tables ─── */
	$('.table').each(function() {
		var $tbody = $(this).find('tbody');
		if ($tbody.length && $tbody.find('tr').length === 1 && $tbody.find('td[colspan]').length) {
			$(this).closest('.card').find('.card-header').addClass('border-bottom-0');
		}
	});
});
</script>
</body>
</html>
