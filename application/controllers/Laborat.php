<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laborat extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin', 'dokter', 'laborat']);
		$this->load->model('Laborat_model');
		$this->load->model('RekamMedis_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Hasil Laboratorium';
		$this->data['hasil'] = $this->Laborat_model->get_all_hasil();
		$this->render('laborat/index');
	}

	public function input($rekam_medis_id)
	{
		$this->data['judul'] = 'Input Hasil Lab';
		$this->data['rm'] = $this->RekamMedis_model->get_by_id($rekam_medis_id);
		$this->data['pemeriksaan'] = $this->Laborat_model->get_pemeriksaan();
		$this->data['hasil'] = $this->Laborat_model->get_hasil_by_rm($rekam_medis_id);

		if ( ! $this->data['rm'])
		{
			$this->flash_error('Rekam medis tidak ditemukan');
			redirect('rekam_medis');
		}

		if ($this->input->post())
		{
			$laboratorium_id = $this->input->post('laboratorium_id');
			$hasil = $this->input->post('hasil');

			if ($laboratorium_id && $hasil)
			{
				$data = [
					'rekam_medis_id'  => $rekam_medis_id,
					'laboratorium_id' => $laboratorium_id,
					'hasil'           => $hasil,
					'status'          => 'selesai',
					'tgl_periksa'     => date('Y-m-d H:i:s'),
					'petugas_id'      => $this->session->userdata('user_id'),
					'catatan'         => $this->input->post('catatan'),
				];
				$this->Laborat_model->insert($data);
				$this->flash_success('Hasil lab ditambahkan');
			}

			redirect('laborat/input/'.$rekam_medis_id);
		}

		$this->render('laborat/input');
	}

	public function edit($id)
	{
		$row = $this->Laborat_model->get_by_id($id);
		if ( ! $row)
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('laborat');
		}

		if ($this->input->post())
		{
			$data = [
				'hasil'    => $this->input->post('hasil'),
				'catatan'  => $this->input->post('catatan'),
				'status'   => $this->input->post('status'),
			];
			if ($data['status'] == 'selesai' && $row->status != 'selesai')
			{
				$data['tgl_periksa'] = date('Y-m-d H:i:s');
				$data['petugas_id'] = $this->session->userdata('user_id');
			}
			$this->Laborat_model->update($id, $data);
			$this->flash_success('Hasil lab diupdate');
			redirect('laborat');
		}

		$this->data['judul'] = 'Edit Hasil Lab';
		$this->data['row'] = $row;
		$this->render('laborat/edit');
	}
}
