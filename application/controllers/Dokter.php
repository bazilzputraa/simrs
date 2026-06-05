<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dokter extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin', 'pendaftaran', 'manajemen']);
		$this->load->model('Dokter_model');
		$this->load->model('Poli_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Data Dokter';
		$this->data['dokter'] = $this->Dokter_model->get_all();
		$this->render('dokter/list');
	}

	public function create()
	{
		$this->data['judul'] = 'Tambah Dokter';
		$this->data['poli'] = $this->Poli_model->get_all();

		if ($this->input->post())
		{
			$this->form_validation->set_rules('nama', 'Nama Dokter', 'required|trim');
			$this->form_validation->set_rules('poli_id', 'Poli', 'required');

			if ($this->form_validation->run())
			{
				$last = $this->Dokter_model->get_last_kode();
				$num = $last ? (int)substr($last, 4) + 1 : 1;

				$data = [
					'kode'          => 'DOC-' . str_pad($num, 4, '0', STR_PAD_LEFT),
					'nama'          => $this->input->post('nama'),
					'poli_id'       => $this->input->post('poli_id'),
					'sip'           => $this->input->post('sip'),
					'spesialisasi'  => $this->input->post('spesialisasi'),
					'tarif'         => str_replace(',', '', $this->input->post('tarif'))
				];

				$this->Dokter_model->insert($data);
				$this->flash_success('Dokter berhasil ditambahkan');
				redirect('dokter');
			}
		}

		$this->render('dokter/form');
	}

	public function edit($id)
	{
		$this->data['judul'] = 'Edit Dokter';
		$this->data['row'] = $this->Dokter_model->get_by_id($id);
		$this->data['poli'] = $this->Poli_model->get_all();

		if ( ! $this->data['row'])
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('dokter');
		}

		if ($this->input->post())
		{
			$this->form_validation->set_rules('nama', 'Nama Dokter', 'required|trim');

			if ($this->form_validation->run())
			{
				$data = [
					'nama'          => $this->input->post('nama'),
					'poli_id'       => $this->input->post('poli_id'),
					'sip'           => $this->input->post('sip'),
					'spesialisasi'  => $this->input->post('spesialisasi'),
					'tarif'         => str_replace(',', '', $this->input->post('tarif')),
					'status'        => $this->input->post('status') ? TRUE : FALSE
				];

				$this->Dokter_model->update($id, $data);
				$this->flash_success('Dokter berhasil diupdate');
				redirect('dokter');
			}
		}

		$this->render('dokter/form');
	}

	public function delete($id)
	{
		$this->Dokter_model->delete($id);
		$this->flash_success('Dokter berhasil dihapus');
		redirect('dokter');
	}
}
