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
	}

	public function index()
	{
		$this->data['judul'] = 'Dashboard';
		$this->data['total_pasien'] = $this->Pasien_model->count_all();
		$this->data['total_dokter'] = $this->Laporan_model->total_dokter();
		$this->data['pendaftaran_hari_ini'] = $this->Pendaftaran_model->count_today();
		$this->data['pendapatan_hari_ini'] = $this->Pembayaran_model->total_hari_ini();
		$this->data['antrian'] = $this->Pendaftaran_model->get_by_status('menunggu');

		$this->render('dashboard/index');
	}
}
