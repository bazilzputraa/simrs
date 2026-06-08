<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Radiologi extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin', 'dokter', 'radiologi']);
		$this->load->model('Radiologi_model');
		$this->load->model('RekamMedis_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Hasil Radiologi';
		$this->data['hasil'] = $this->Radiologi_model->get_all_hasil();
		$this->render('radiologi/index');
	}

	public function input($rekam_medis_id)
	{
		$this->data['judul'] = 'Input Hasil Radiologi';
		$this->data['rm'] = $this->RekamMedis_model->get_by_id($rekam_medis_id);
		$this->data['pemeriksaan'] = $this->Radiologi_model->get_pemeriksaan();
		$this->data['hasil'] = $this->Radiologi_model->get_hasil_by_rm($rekam_medis_id);

		if ( ! $this->data['rm'])
		{
			$this->flash_error('Rekam medis tidak ditemukan');
			redirect('rekam_medis');
		}

		if ($this->input->post())
		{
			$radiologi_id = $this->input->post('radiologi_id');
			$hasil_ = $this->input->post('hasil');

			if ($radiologi_id && $hasil_)
			{
				$data = [
					'rekam_medis_id' => $rekam_medis_id,
					'radiologi_id'   => $radiologi_id,
					'hasil'          => $hasil_,
					'kesimpulan'     => $this->input->post('kesimpulan'),
					'status'         => 'selesai',
					'tgl_periksa'    => date('Y-m-d H:i:s'),
					'petugas_id'     => $this->session->userdata('user_id'),
				];
				$this->Radiologi_model->insert($data);
				$this->flash_success('Hasil radiologi ditambahkan');
			}

			redirect('radiologi/input/'.$rekam_medis_id);
		}

		$this->render('radiologi/input');
	}

	public function edit($id)
	{
		$row = $this->Radiologi_model->get_by_id($id);
		if ( ! $row)
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('radiologi');
		}

		if ($this->input->post())
		{
			$data = [
				'hasil'      => $this->input->post('hasil'),
				'kesimpulan'  => $this->input->post('kesimpulan'),
				'status'     => $this->input->post('status'),
			];
			if ($data['status'] == 'selesai' && $row->status != 'selesai')
			{
				$data['tgl_periksa'] = date('Y-m-d H:i:s');
				$data['petugas_id'] = $this->session->userdata('user_id');
			}
			$this->Radiologi_model->update($id, $data);
			$this->flash_success('Hasil radiologi diupdate');
			redirect('radiologi');
		}

		$this->data['judul'] = 'Edit Hasil Radiologi';
		$this->data['row'] = $row;
		$this->render('radiologi/edit');
	}
}
