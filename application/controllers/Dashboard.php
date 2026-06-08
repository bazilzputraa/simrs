<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Pendaftaran_model');
		$this->load->model('Pasien_model');
		$this->load->model('Pembayaran_model');
		$this->load->model('Laporan_model');
		$this->load->model('Poli_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Dashboard';
		$this->data['total_pasien'] = $this->Pasien_model->count_all();
		$this->data['total_dokter'] = $this->Laporan_model->total_dokter();
		$this->data['pendaftaran_hari_ini'] = $this->Pendaftaran_model->count_today();
		$this->data['pendapatan_hari_ini'] = $this->Pembayaran_model->total_hari_ini();
		$this->data['antrian'] = $this->Pendaftaran_model->get_by_status('menunggu');

		// ── Chart data ──
		$tgl_akhir = date('Y-m-d');
		$tgl_awal  = date('Y-m-d', strtotime('-6 days'));

		$this->data['chart_poli'] = $this->Pendaftaran_model->count_by_poli_today();
		$this->data['chart_status'] = $this->Pendaftaran_model->count_by_status_all();

		// Pad 7-day arrays so empty days still show
		$raw_kunjungan = $this->Pendaftaran_model->count_by_periode($tgl_awal, $tgl_akhir);
		$raw_pendapatan = $this->Laporan_model->pendapatan($tgl_awal, $tgl_akhir);

		$map_kunjungan = [];
		foreach ($raw_kunjungan as $r) $map_kunjungan[$r->tgl] = $r->jumlah;
		$map_pendapatan = [];
		foreach ($raw_pendapatan as $r) $map_pendapatan[$r->tgl] = $r->total;

		$this->data['chart_kunjungan'] = [];
		$this->data['chart_pendapatan'] = [];
		for ($i = 6; $i >= 0; $i--)
		{
			$tgl = date('Y-m-d', strtotime("-$i days"));
			$this->data['chart_kunjungan'][] = (object)[
				'tgl' => $tgl,
				'jumlah' => (int)($map_kunjungan[$tgl] ?? 0)
			];
			$this->data['chart_pendapatan'][] = (object)[
				'tgl' => $tgl,
				'total' => (int)($map_pendapatan[$tgl] ?? 0)
			];
		}

		$this->render('dashboard/index');
	}
}
