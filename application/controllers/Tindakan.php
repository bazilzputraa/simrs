<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tindakan extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin', 'dokter', 'manajemen']);
		$this->load->model('Tindakan_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Data Tindakan';
		$this->data['tindakan'] = $this->Tindakan_model->get_all();
		$this->render('tindakan/list');
	}

	public function create()
	{
		$this->data['judul'] = 'Tambah Tindakan';
		$this->data['kategori'] = $this->Tindakan_model->get_kategori();

		if ($this->input->post())
		{
			$this->form_validation->set_rules('nama', 'Nama Tindakan', 'required|trim');

			if ($this->form_validation->run())
			{
				$last = $this->Tindakan_model->get_last_kode();
				$num = $last ? (int)substr($last, 4) + 1 : 1;

				$data = [
					'kode'        => 'TIN-' . str_pad($num, 4, '0', STR_PAD_LEFT),
					'nama'        => $this->input->post('nama'),
					'kategori_id' => $this->input->post('kategori_id') ?: NULL,
					'tarif'       => str_replace(',', '', $this->input->post('tarif')),
					'keterangan'  => $this->input->post('keterangan')
				];

				$this->Tindakan_model->insert($data);
				$this->flash_success('Tindakan berhasil ditambahkan');
				redirect('tindakan');
			}
		}

		$this->render('tindakan/form');
	}

	public function edit($id)
	{
		$this->data['judul'] = 'Edit Tindakan';
		$this->data['row'] = $this->Tindakan_model->get_by_id($id);
		$this->data['kategori'] = $this->Tindakan_model->get_kategori();

		if ( ! $this->data['row'])
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('tindakan');
		}

		if ($this->input->post())
		{
			if ($this->form_validation->run())
			{
				$data = [
					'nama'        => $this->input->post('nama'),
					'kategori_id' => $this->input->post('kategori_id') ?: NULL,
					'tarif'       => str_replace(',', '', $this->input->post('tarif')),
					'keterangan'  => $this->input->post('keterangan'),
					'status'      => $this->input->post('status') ? TRUE : FALSE
				];

				$this->Tindakan_model->update($id, $data);
				$this->flash_success('Tindakan berhasil diupdate');
				redirect('tindakan');
			}
		}

		$this->render('tindakan/form');
	}

	public function delete($id)
	{
		$this->Tindakan_model->delete($id);
		$this->flash_success('Tindakan berhasil dihapus');
		redirect('tindakan');
	}
}
