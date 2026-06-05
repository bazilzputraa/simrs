<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Poli extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin', 'pendaftaran', 'manajemen']);
		$this->load->model('Poli_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Data Poli';
		$this->data['poli'] = $this->Poli_model->get_all();
		$this->render('poli/list');
	}

	public function create()
	{
		$this->data['judul'] = 'Tambah Poli';

		if ($this->input->post())
		{
			$this->form_validation->set_rules('nama', 'Nama Poli', 'required|trim');
			$this->form_validation->set_rules('lokasi', 'Lokasi', 'trim');

			if ($this->form_validation->run())
			{
				$last = $this->Poli_model->get_last_kode();
				$num = $last ? (int)substr($last, 4) + 1 : 1;

				$data = [
					'kode'       => 'POL-' . str_pad($num, 3, '0', STR_PAD_LEFT),
					'nama'       => $this->input->post('nama'),
					'lokasi'     => $this->input->post('lokasi'),
					'keterangan' => $this->input->post('keterangan')
				];

				$this->Poli_model->insert($data);
				$this->flash_success('Poli berhasil ditambahkan');
				redirect('poli');
			}
		}

		$this->render('poli/form');
	}

	public function edit($id)
	{
		$this->data['judul'] = 'Edit Poli';
		$this->data['row'] = $this->Poli_model->get_by_id($id);

		if ( ! $this->data['row'])
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('poli');
		}

		if ($this->input->post())
		{
			$this->form_validation->set_rules('nama', 'Nama Poli', 'required|trim');

			if ($this->form_validation->run())
			{
				$data = [
					'nama'       => $this->input->post('nama'),
					'lokasi'     => $this->input->post('lokasi'),
					'keterangan' => $this->input->post('keterangan'),
					'status'     => $this->input->post('status') ? TRUE : FALSE
				];

				$this->Poli_model->update($id, $data);
				$this->flash_success('Poli berhasil diupdate');
				redirect('poli');
			}
		}

		$this->render('poli/form');
	}

	public function delete($id)
	{
		$this->Poli_model->delete($id);
		$this->flash_success('Poli berhasil dihapus');
		redirect('poli');
	}
}
