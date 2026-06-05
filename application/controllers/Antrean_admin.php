<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Antrean_admin extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin', 'pendaftaran', 'dokter', 'perawat']);
		$this->load->model('Pendaftaran_model');
		$this->load->model('Poli_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Manajemen Antrean';
		$this->data['poli'] = $this->Poli_model->get_all();
		$this->data['antrean'] = $this->Pendaftaran_model->get_all_antrean();
		$this->render('antrean_admin/index');
	}

	public function panggil($id)
	{
		$this->Pendaftaran_model->panggil($id);
		$this->flash_success('Pasien dipanggil');
		redirect('antrean_admin');
	}

	public function lewati($id)
	{
		$this->Pendaftaran_model->lewati($id);
		$this->flash_success('Pasien dilewati');
		redirect('antrean_admin');
	}

	public function batal($id)
	{
		$this->Pendaftaran_model->update($id, ['status' => 'batal']);
		$this->flash_success('Antrean dibatalkan');
		redirect('antrean_admin');
	}
}
