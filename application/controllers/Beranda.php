<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'core/Public_Controller.php';

class Beranda extends Public_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Poli_model');
		$this->load->model('Dokter_model');
	}

	public function index()
	{
		$this->data['poli'] = $this->Poli_model->get_all();
		$this->data['dokter'] = $this->db->where('status', TRUE)->order_by('nama')->limit(6)->get('dokter')->result();
		$this->load->view('beranda/index', $this->data);
	}

	public function fasilitas()
	{
		$this->data['judul'] = 'Fasilitas';
		$this->data['poli'] = $this->Poli_model->get_all();
		$this->data['ruangan'] = $this->db->order_by('nama')->get('ruangan')->result();
		$this->load->view('beranda/fasilitas', $this->data);
	}

	public function dokter()
	{
		$this->data['judul'] = 'Dokter';
		$this->data['dokter'] = $this->Dokter_model->get_all();
		$this->load->view('beranda/dokter', $this->data);
	}

	public function poli()
	{
		$this->data['judul'] = 'Poli';
		$this->data['poli'] = $this->Poli_model->get_all();
		$this->load->view('beranda/poli', $this->data);
	}
}