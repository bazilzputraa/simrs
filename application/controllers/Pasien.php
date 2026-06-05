<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pasien extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin', 'pendaftaran', 'dokter', 'kasir', 'manajemen']);
		$this->load->model('Pasien_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Data Pasien';
		$this->data['pasien'] = $this->Pasien_model->get_all();
		$this->render('pasien/list');
	}

	public function create()
	{
		$this->data['judul'] = 'Tambah Pasien';

		if ($this->input->post())
		{
			$this->form_validation->set_rules('nik', 'NIK', 'required|trim|min_length[16]');
			$this->form_validation->set_rules('nama', 'Nama Pasien', 'required|trim');
			$this->form_validation->set_rules('tanggal_lahir', 'Tanggal Lahir', 'required');
			$this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required');

			if ($this->form_validation->run())
			{
				$bln = date('Ym');
				$last = $this->Pasien_model->get_last_rm($bln);
				$num = $last ? (int)substr($last, -4) + 1 : 1;

				$data = [
					'no_rm'            => no_rm($num - 1),
					'nik'              => $this->input->post('nik'),
					'nama'             => $this->input->post('nama'),
					'tempat_lahir'     => $this->input->post('tempat_lahir'),
					'tanggal_lahir'    => $this->input->post('tanggal_lahir'),
					'jenis_kelamin'    => $this->input->post('jenis_kelamin'),
					'golongan_darah'   => $this->input->post('golongan_darah'),
					'alamat'           => $this->input->post('alamat'),
					'no_telp'          => $this->input->post('no_telp'),
					'email'            => $this->input->post('email'),
					'pekerjaan'        => $this->input->post('pekerjaan'),
					'status_pernikahan' => $this->input->post('status_pernikahan'),
					'nama_ibu'         => $this->input->post('nama_ibu'),
					'asuransi'         => $this->input->post('asuransi'),
					'no_asuransi'      => $this->input->post('no_asuransi')
				];

				$this->Pasien_model->insert($data);
				$this->flash_success('Pasien berhasil ditambahkan');
				redirect('pasien');
			}
		}

		$this->render('pasien/form');
	}

	public function edit($id)
	{
		$this->data['judul'] = 'Edit Pasien';
		$this->data['row'] = $this->Pasien_model->get_by_id($id);

		if ( ! $this->data['row'])
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('pasien');
		}

		if ($this->input->post())
		{
			$this->form_validation->set_rules('nik', 'NIK', 'required|trim|min_length[16]');
			$this->form_validation->set_rules('nama', 'Nama Pasien', 'required|trim');

			if ($this->form_validation->run())
			{
				$data = [
					'nik'              => $this->input->post('nik'),
					'nama'             => $this->input->post('nama'),
					'tempat_lahir'     => $this->input->post('tempat_lahir'),
					'tanggal_lahir'    => $this->input->post('tanggal_lahir'),
					'jenis_kelamin'    => $this->input->post('jenis_kelamin'),
					'golongan_darah'   => $this->input->post('golongan_darah'),
					'alamat'           => $this->input->post('alamat'),
					'no_telp'          => $this->input->post('no_telp'),
					'email'            => $this->input->post('email'),
					'pekerjaan'        => $this->input->post('pekerjaan'),
					'status_pernikahan' => $this->input->post('status_pernikahan'),
					'nama_ibu'         => $this->input->post('nama_ibu'),
					'asuransi'         => $this->input->post('asuransi'),
					'no_asuransi'      => $this->input->post('no_asuransi')
				];

				$this->Pasien_model->update($id, $data);
				$this->flash_success('Pasien berhasil diupdate');
				redirect('pasien');
			}
		}

		$this->render('pasien/form');
	}

	public function delete($id)
	{
		$this->Pasien_model->delete($id);
		$this->flash_success('Pasien berhasil dihapus');
		redirect('pasien');
	}

	public function search()
	{
		$q = $this->input->get('q');
		$data = $this->Pasien_model->search($q);
		echo json_encode($data);
	}

	public function dashboard($id)
	{
		$pasien = $this->Pasien_model->get_by_id($id);
		if ( ! $pasien)
		{
			$this->flash_error('Data pasien tidak ditemukan');
			redirect('pasien');
		}

		$this->load->model('Pendaftaran_model');
		$this->load->model('RekamMedis_model');
		$this->load->model('Resep_model');
		$this->load->model('Pembayaran_model');

		$this->data['judul'] = 'Dashboard — ' . $pasien->nama;
		$this->data['pasien'] = $pasien;
		$this->data['total_kunjungan'] = $this->Pendaftaran_model->count_by_pasien($id);
		$this->data['total_rm'] = $this->RekamMedis_model->count_by_pasien($id);
		$this->data['total_resep'] = $this->Resep_model->count_by_pasien($id);
		$this->data['total_pembayaran'] = $this->Pembayaran_model->count_by_pasien($id);
		$this->data['total_tagihan'] = $this->Pembayaran_model->total_lunas_by_pasien($id);
		$this->data['pendaftaran'] = $this->Pendaftaran_model->get_by_pasien($id);
		$this->data['rekam_medis'] = $this->RekamMedis_model->get_by_pasien($id);
		$this->data['resep'] = $this->Resep_model->get_by_pasien($id);
		$this->data['pembayaran'] = $this->Pembayaran_model->get_by_pasien($id);

		$this->render('pasien/dashboard');
	}
}
