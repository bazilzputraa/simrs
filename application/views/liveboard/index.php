<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Liveboard Antrean — <?= $nama_rs ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
	<style>
		* { box-sizing: border-box; margin: 0; padding: 0; }
		body {
			font-family: 'Inter', -apple-system, sans-serif;
			background: #0f172a;
			color: #fff;
			min-height: 100vh;
			overflow: hidden;
		}
		.header {
			background: #16a34a;
			padding: 1rem 2rem;
			display: flex;
			align-items: center;
			justify-content: space-between;
		}
		.header h1 { font-weight: 800; font-size: 1.5rem; margin: 0; letter-spacing: -.02em; }
		.header h1 i { margin-right: .5rem; }
		.header .clock { font-size: 1.75rem; font-weight: 700; font-variant-numeric: tabular-nums; }
		.header .sound-toggle { background: rgba(255,255,255,.15); border: none; color: #fff; padding: .35rem .75rem; border-radius: 999px; font-size: .85rem; cursor: pointer; transition: all .2s; }
		.header .sound-toggle:hover { background: rgba(255,255,255,.25); }
		.header .sound-toggle.muted { opacity: .5; }
		.selamat-datang {
			text-align: center;
			padding: 1.5rem 2rem .5rem;
			font-size: 1.1rem;
			font-weight: 600;
			color: #e2e8f0;
		}
		.selamat-datang small { font-weight: 400; color: #94a3b8; font-size: .85rem; display: block; margin-top: .25rem; }
		.board {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
			gap: 1.25rem;
			padding: 1rem 2rem 2rem;
			height: calc(100vh - 80px);
			overflow-y: auto;
		}
		.poli-section {
			background: #1e293b;
			border-radius: 1rem;
			overflow: hidden;
			box-shadow: 0 8px 32px rgba(0,0,0,.3);
		}
		.poli-header {
			background: #14532d;
			padding: .75rem 1rem;
			font-weight: 700;
			font-size: 1rem;
			color: #fff;
			display: flex;
			justify-content: space-between;
			align-items: center;
		}
		.poli-header .count { background: rgba(255,255,255,.15); padding: .15rem .6rem; border-radius: 999px; font-size: .8rem; }
		.poli-body { padding: .5rem; }
		.antrean-item {
			display: flex;
			align-items: center;
			padding: .5rem .75rem;
			border-radius: .5rem;
			gap: .75rem;
			transition: all .3s;
		}
		.antrean-item.dipanggil {
			background: #16a34a;
			box-shadow: 0 0 20px rgba(22,163,74,.4);
			animation: pulse-green 1.5s infinite;
			margin: .25rem 0;
		}
		@keyframes pulse-green {
			0%, 100% { box-shadow: 0 0 15px rgba(22,163,74,.3); }
			50% { box-shadow: 0 0 30px rgba(22,163,74,.6); }
		}
		.antrean-item.menunggu { opacity: .85; }
		.antrean-item .nomor {
			font-size: 1.35rem;
			font-weight: 900;
			color: #fff;
			background: rgba(255,255,255,.1);
			border-radius: .5rem;
			padding: .2rem .65rem;
			min-width: 80px;
			text-align: center;
			font-variant-numeric: tabular-nums;
		}
		.antrean-item.dipanggil .nomor {
			background: rgba(255,255,255,.2);
			font-size: 1.75rem;
		}
		.antrean-item .nama {
			font-size: 1.1rem;
			font-weight: 600;
			flex: 1;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}
		.antrean-item.dipanggil .nama { font-size: 1.35rem; }
		.antrean-item .label-panggil {
			font-size: .7rem;
			background: rgba(255,255,255,.2);
			padding: .1rem .5rem;
			border-radius: 999px;
			font-weight: 600;
		}
		.kosong {
			padding: 1rem;
			text-align: center;
			color: #64748b;
			font-size: .9rem;
		}
		.footer-bar {
			position: fixed;
			bottom: 0;
			left: 0;
			right: 0;
			background: #0f172a;
			border-top: 1px solid #1e293b;
			padding: .5rem 2rem;
			text-align: center;
			font-size: .8rem;
			color: #64748b;
		}
	</style>
</head>
<body>
	<div class="header">
		<h1><i class="fas fa-hospital"></i><?= $nama_rs ?> — Liveboard Antrean</h1>
		<div class="d-flex align-items-center gap-3">
			<button class="sound-toggle" id="soundToggle" title="Suara panggilan"><i class="fas fa-volume-up me-1"></i> Suara</button>
			<div class="clock" id="clock">--:--:--</div>
		</div>
	</div>

	<div class="selamat-datang">
		<i class="fas fa-info-circle me-2"></i>Selamat datang di <?= $nama_rs ?>. Silakan menunggu nomor antrean Anda dipanggil.
		<small>Nomor yang sedang dipanggil akan ditandai dengan latar hijau menyala</small>
	</div>

	<div class="board" id="board"></div>
	<div class="footer-bar"><?= $nama_rs ?> &mdash; Data diperbarui otomatis setiap 5 detik</div>

	<script>
	var audioCtx = null;
	var prevCalled = {};
	var soundEnabled = true;

	function getAudioCtx() {
		if (!audioCtx) {
			audioCtx = new (window.AudioContext || window.webkitAudioContext)();
		}
		return audioCtx;
	}

	function resumeAudio() {
		var ctx = getAudioCtx();
		if (ctx.state === 'suspended') {
			ctx.resume();
		}
	}

	document.addEventListener('click', resumeAudio, { once: true });
	document.addEventListener('touchstart', resumeAudio, { once: true });

	document.getElementById('soundToggle').onclick = function() {
		soundEnabled = !soundEnabled;
		this.innerHTML = soundEnabled ? '<i class="fas fa-volume-up me-1"></i> Suara' : '<i class="fas fa-volume-mute me-1"></i> Diam';
		this.classList.toggle('muted');
		resumeAudio();
	};

	function updateClock() {
		var d = new Date();
		document.getElementById('clock').textContent =
			String(d.getHours()).padStart(2,'0') + ':' +
			String(d.getMinutes()).padStart(2,'0') + ':' +
			String(d.getSeconds()).padStart(2,'0');
	}
	setInterval(updateClock, 1000);
	updateClock();

	function beep() {
		try {
			var ctx = getAudioCtx();
			if (ctx.state !== 'running') return;
			var osc = ctx.createOscillator();
			var gain = ctx.createGain();
			osc.type = 'sine';
			osc.frequency.value = 880;
			gain.gain.value = 0.15;
			osc.connect(gain);
			gain.connect(ctx.destination);
			osc.start();
			osc.stop(ctx.currentTime + 0.15);
		} catch(e) {}
	}

	function speak(text) {
		if (!window.speechSynthesis) return;
		window.speechSynthesis.cancel();
		var utter = new SpeechSynthesisUtterance(text);
		utter.lang = 'id-ID';
		utter.rate = 0.85;
		utter.pitch = 1.1;
		utter.volume = 1;
		var voices = window.speechSynthesis.getVoices();
		var id = voices.find(function(v){ return v.lang.startsWith('id'); });
		if (id) utter.voice = id;
		window.speechSynthesis.speak(utter);
	}

	function announce(a, poliNama) {
		if (!soundEnabled) return;
		var no = a.no_antrean || '';
		var nama = a.pasien || '';
		var poli = poliNama || '';
		var teks = 'Perhatian. Nomor antrean ' + no + ', atas nama ' + nama + ', silakan menuju ' + poli + '.';
		beep();
		setTimeout(function(){ speak(teks); }, 300);
	}

	// Pre-load speech voices
	window.speechSynthesis && window.speechSynthesis.getVoices();

	function loadData() {
		var x = new XMLHttpRequest();
		x.onload = function() {
			if (x.status !== 200) return;
			var d = JSON.parse(x.responseText);
			var html = '';
			var nowCalled = {};

			for (var pid in d.per_poli) {
				var p = d.per_poli[pid];
				html += '<div class="poli-section"><div class="poli-header"><span>' +
					(p.nama || 'Poli #' + pid) + '</span><span class="count">' +
					p.antrean.length + ' antrean</span></div><div class="poli-body">';

				if (p.antrean.length === 0) {
					html += '<div class="kosong"><i class="fas fa-check-circle me-1"></i> Tidak ada antrean</div>';
				} else {
					for (var i = 0; i < p.antrean.length; i++) {
						var a = p.antrean[i];
						var cls = a.status === 'dipanggil' ? 'antrean-item dipanggil' : 'antrean-item menunggu';
						html += '<div class="' + cls + '">';
						html += '<div class="nomor">' + (a.no_antrean || '-') + '</div>';
						html += '<div class="nama">' + a.pasien + '</div>';
						if (a.status === 'dipanggil') {
							html += '<span class="label-panggil"><i class="fas fa-bell me-1"></i>Panggilan ke-' + a.panggilan_ke + '</span>';
							var key = a.id + '-' + a.panggilan_ke;
							nowCalled[key] = { data: a, poli: p.nama };
						}
						html += '</div>';
					}
				}
				html += '</div></div>';
			}

			document.getElementById('board').innerHTML = html || '<div class="kosong" style="grid-column:1/-1;padding:3rem;font-size:1.5rem"><i class="fas fa-check-circle fa-3x mb-3 d-block"></i>Semua antrean selesai</div>';

			for (var key in nowCalled) {
				if (!prevCalled[key]) {
					announce(nowCalled[key].data, nowCalled[key].poli);
				}
			}
			prevCalled = nowCalled;
		};
		x.open('GET', '<?= site_url('liveboard/data') ?>?' + Date.now(), true);
		x.send();
	}
	loadData();
	setInterval(loadData, 5000);
	</script>
</body>
</html>
