<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ruangan extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin', 'manajemen']);
		$this->load->model('Ruangan_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Data Ruangan';
		$this->data['ruangan'] = $this->Ruangan_model->get_all_ruangan();
		$this->render('ruangan/list');
	}

	public function create()
	{
		$this->data['judul'] = 'Tambah Ruangan';

		if ($this->input->post())
		{
			$this->form_validation->set_rules('nama', 'Nama Ruangan', 'required|trim');
			$this->form_validation->set_rules('tipe', 'Tipe', 'required');

			if ($this->form_validation->run())
			{
				$data = [
					'kode'       => $this->input->post('kode'),
					'nama'       => $this->input->post('nama'),
					'tipe'       => $this->input->post('tipe'),
					'kelas'      => $this->input->post('kelas'),
					'tarif'      => str_replace(',', '', $this->input->post('tarif')),
					'keterangan' => $this->input->post('keterangan')
				];

				$this->Ruangan_model->insert_ruangan($data);
				$this->flash_success('Ruangan berhasil ditambahkan');
				redirect('ruangan');
			}
		}

		$this->render('ruangan/form');
	}

	public function edit($id)
	{
		$this->data['judul'] = 'Edit Ruangan';
		$this->data['row'] = $this->Ruangan_model->get_ruangan_by_id($id);

		if ( ! $this->data['row'])
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('ruangan');
		}

		if ($this->input->post())
		{
			$this->form_validation->set_rules('nama', 'Nama Ruangan', 'required|trim');

			if ($this->form_validation->run())
			{
				$data = [
					'nama'       => $this->input->post('nama'),
					'tipe'       => $this->input->post('tipe'),
					'kelas'      => $this->input->post('kelas'),
					'tarif'      => str_replace(',', '', $this->input->post('tarif')),
					'keterangan' => $this->input->post('keterangan'),
					'status'     => $this->input->post('status') ? TRUE : FALSE
				];

				$this->Ruangan_model->update_ruangan($id, $data);
				$this->flash_success('Ruangan berhasil diupdate');
				redirect('ruangan');
			}
		}

		$this->render('ruangan/form');
	}

	public function delete($id)
	{
		$this->Ruangan_model->delete_ruangan($id);
		$this->flash_success('Ruangan berhasil dihapus');
		redirect('ruangan');
	}

	public function tempat_tidur($ruangan_id = NULL)
	{
		$this->data['judul'] = 'Data Tempat Tidur';
		$this->data['tt'] = $this->Ruangan_model->get_tempat_tidur($ruangan_id);
		$this->data['ruangan'] = $this->Ruangan_model->get_all_ruangan();
		$this->data['selected_ruangan'] = $ruangan_id;
		$this->render('ruangan/tempat_tidur');
	}

	public function add_tempat_tidur()
	{
		$this->form_validation->set_rules('ruangan_id', 'Ruangan', 'required');
		$this->form_validation->set_rules('kode', 'Kode Tempat Tidur', 'required|trim');

		if ($this->form_validation->run())
		{
			$data = [
				'ruangan_id' => $this->input->post('ruangan_id'),
				'kode'       => $this->input->post('kode')
			];
			$this->Ruangan_model->insert_tempat_tidur($data);
			$this->flash_success('Tempat tidur berhasil ditambahkan');
		}

		redirect('ruangan/tempat_tidur/' . $this->input->post('ruangan_id'));
	}

	public function delete_tempat_tidur($id)
	{
		$tt = $this->Ruangan_model->get_tempat_tidur_by_id($id);
		$ruangan_id = $tt ? $tt->ruangan_id : 0;
		$this->Ruangan_model->delete_tempat_tidur($id);
		$this->flash_success('Tempat tidur berhasil dihapus');
		redirect('ruangan/tempat_tidur/' . $ruangan_id);
	}
}
