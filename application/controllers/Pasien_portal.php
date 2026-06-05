<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pasien_portal extends CI_Controller
{
	public $data = array();

	public function __construct()
	{
		parent::__construct();
		if ( ! $this->session->userdata('pasien_logged_in'))
		{
			redirect('auth/login_pasien');
		}
		$this->load->model('Pasien_model');
		$this->load->model('Pendaftaran_model');
		$this->load->model('RekamMedis_model');
		$this->load->model('Resep_model');
		$this->load->model('Pembayaran_model');
	}

	public function index()
	{
		$id = $this->session->userdata('pasien_id');
		$this->data['pasien'] = $this->Pasien_model->get_by_id($id);
		$this->data['pendaftaran'] = $this->Pendaftaran_model->get_by_pasien($id);
		$this->data['rekam_medis'] = $this->RekamMedis_model->get_by_pasien($id);
		$this->data['resep'] = $this->Resep_model->get_by_pasien($id);
		$this->data['pembayaran'] = $this->Pembayaran_model->get_by_pasien($id);
		$this->data['total_kunjungan'] = $this->Pendaftaran_model->count_by_pasien($id);
		$this->data['total_rm'] = $this->RekamMedis_model->count_by_pasien($id);
		$this->data['total_resep'] = $this->Resep_model->count_by_pasien($id);

		$this->load->view('pasien_portal/index', $this->data);
	}

	public function profil()
	{
		$id = $this->session->userdata('pasien_id');
		$this->data['pasien'] = $this->Pasien_model->get_by_id($id);

		if ($this->input->post())
		{
			$update = [
				'no_telp'  => $this->input->post('no_telp'),
				'email'    => $this->input->post('email'),
				'alamat'   => $this->input->post('alamat'),
				'pekerjaan' => $this->input->post('pekerjaan'),
			];

			if ($this->input->post('password'))
			{
				$update['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
			}

			$this->Pasien_model->update($id, $update);
			$this->session->set_flashdata('success_profil', 'Profil berhasil diperbarui');
			redirect('pasien_portal/profil');
		}

		$this->load->view('pasien_portal/profil', $this->data);
	}

	public function keluar()
	{
		$this->session->unset_userdata(['pasien_logged_in', 'pasien_id', 'pasien_nama', 'pasien_no_rm', 'pasien_nik']);
		redirect('beranda');
	}
}