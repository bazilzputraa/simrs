<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal_dokter extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin', 'pendaftaran']);
		$this->load->model('Jadwal_dokter_model');
		$this->load->model('Dokter_model');
		$this->load->model('Poli_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Jadwal Dokter';
		$this->data['jadwal'] = $this->Jadwal_dokter_model->get_all();
		$this->render('jadwal_dokter/list');
	}

	public function create()
	{
		$this->data['judul'] = 'Tambah Jadwal';
		$this->data['dokter'] = $this->Dokter_model->get_all();
		$this->data['poli'] = $this->Poli_model->get_all();
		$this->data['selected_dokter'] = $this->input->get('dokter_id');

		if ($this->input->post())
		{
			$this->form_validation->set_rules('dokter_id', 'Dokter', 'required');
			$this->form_validation->set_rules('hari', 'Hari', 'required');
			$this->form_validation->set_rules('jam_mulai', 'Jam Mulai', 'required');
			$this->form_validation->set_rules('jam_selesai', 'Jam Selesai', 'required');

			if ($this->form_validation->run())
			{
				$data = [
					'dokter_id'   => $this->input->post('dokter_id'),
					'hari'        => $this->input->post('hari'),
					'jam_mulai'   => $this->input->post('jam_mulai'),
					'jam_selesai' => $this->input->post('jam_selesai'),
					'poli_id'     => $this->input->post('poli_id') ?: NULL,
					'kuota'       => (int)$this->input->post('kuota'),
				];
				$this->Jadwal_dokter_model->insert($data);
				$this->flash_success('Jadwal berhasil ditambahkan');
				redirect('jadwal_dokter');
			}
		}

		$this->render('jadwal_dokter/form');
	}

	public function edit($id)
	{
		$this->data['judul'] = 'Edit Jadwal';
		$this->data['row'] = $this->Jadwal_dokter_model->get_by_id($id);
		$this->data['dokter'] = $this->Dokter_model->get_all();
		$this->data['poli'] = $this->Poli_model->get_all();

		if ( ! $this->data['row'])
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('jadwal_dokter');
		}

		if ($this->input->post())
		{
			$this->form_validation->set_rules('hari', 'Hari', 'required');
			$this->form_validation->set_rules('jam_mulai', 'Jam Mulai', 'required');
			$this->form_validation->set_rules('jam_selesai', 'Jam Selesai', 'required');

			if ($this->form_validation->run())
			{
				$data = [
					'hari'        => $this->input->post('hari'),
					'jam_mulai'   => $this->input->post('jam_mulai'),
					'jam_selesai' => $this->input->post('jam_selesai'),
					'poli_id'     => $this->input->post('poli_id') ?: NULL,
					'kuota'       => (int)$this->input->post('kuota'),
					'status'      => $this->input->post('status') ? TRUE : FALSE,
				];
				$this->Jadwal_dokter_model->update($id, $data);
				$this->flash_success('Jadwal berhasil diupdate');
				redirect('jadwal_dokter');
			}
		}

		$this->render('jadwal_dokter/form');
	}

	public function delete($id)
	{
		$this->Jadwal_dokter_model->delete($id);
		$this->flash_success('Jadwal berhasil dihapus');
		redirect('jadwal_dokter');
	}

	public function get_by_hari()
	{
		$hari = $this->input->get('hari');
		$poli_id = $this->input->get('poli_id');
		if ( ! $hari) $hari = $this->Jadwal_dokter_model->get_hari_today();

		$jadwal = $this->Jadwal_dokter_model->get_by_hari($hari, $poli_id);
		header('Content-Type: application/json');
		echo json_encode($jadwal);
	}
}
