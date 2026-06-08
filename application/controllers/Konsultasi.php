<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Konsultasi extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin', 'dokter']);
		$this->load->model('Konsultasi_model');
		$this->load->model('Dokter_model');
	}

	public function index()
	{
		$dokter = $this->Dokter_model->get_by_user($this->session->userdata('user_id'));
		$this->data['dokter_id'] = $dokter ? $dokter->id : 0;
		$this->data['konsultasi'] = $dokter
			? $this->Konsultasi_model->get_by_dokter($dokter->id)
			: $this->_get_all_konsultasi();
		$this->data['judul'] = 'e-Konsultasi';
		$this->render('konsultasi/index');
	}

	public function balas($id)
	{
		$k = $this->Konsultasi_model->get_by_id($id);
		if ( ! $k) {
			$this->flash_error('Data tidak ditemukan');
			redirect('konsultasi');
		}

		$dokter = $this->Dokter_model->get_by_user($this->session->userdata('user_id'));
		if ($this->session->userdata('role') != 'admin' && ($dokter && $k->dokter_id != $dokter->id)) {
			$this->flash_error('Akses ditolak');
			redirect('konsultasi');
		}

		if ($this->input->post())
		{
			$this->form_validation->set_rules('balasan', 'Balasan', 'required|trim');
			if ($this->form_validation->run())
			{
				$this->Konsultasi_model->balas($id, $this->input->post('balasan'));
				$this->flash_success('Balasan berhasil dikirim');
			}
		}
		redirect('konsultasi');
	}

	private function _get_all_konsultasi()
	{
		$this->db->select('konsultasi.*, p.nama as pasien_nama, p.no_rm, d.nama as dokter_nama');
		$this->db->from('konsultasi');
		$this->db->join('pasien p', 'konsultasi.pasien_id = p.id');
		$this->db->join('dokter d', 'konsultasi.dokter_id = d.id');
		$this->db->order_by('konsultasi.tgl_kirim DESC');
		return $this->db->get()->result();
	}
}
