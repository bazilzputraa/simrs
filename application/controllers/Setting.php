<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin']);
		$this->load->model('Setting_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Setting Sistem';
		$this->data['setting'] = $this->Setting_model->get_all();

		if ($this->input->post())
		{
			$data = [
				'nama_rs'   => $this->input->post('nama_rs'),
				'alamat_rs' => $this->input->post('alamat_rs'),
				'kota_rs'   => $this->input->post('kota_rs'),
				'telp_rs'   => $this->input->post('telp_rs'),
				'email_rs'  => $this->input->post('email_rs'),
				'website_rs' => $this->input->post('website_rs'),
			];
			$this->Setting_model->update_batch($data);
			$this->flash_success('Setting berhasil disimpan');
			redirect('setting');
		}

		$this->render('setting/index');
	}
}
