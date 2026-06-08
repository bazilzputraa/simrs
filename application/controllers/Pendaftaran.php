<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pendaftaran extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin', 'pendaftaran', 'dokter']);
		$this->load->model('Pendaftaran_model');
		$this->load->model('Pasien_model');
		$this->load->model('Poli_model');
		$this->load->model('Dokter_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Data Pendaftaran';
		$this->data['daftar'] = $this->Pendaftaran_model->get_all();
		$this->render('pendaftaran/list');
	}

	public function create()
	{
		$this->data['judul'] = 'Pendaftaran Baru';
		$this->data['poli'] = $this->Poli_model->get_all();

		if ($this->input->post())
		{
			$this->form_validation->set_rules('pasien_id', 'Pasien', 'required');
			$this->form_validation->set_rules('poli_id', 'Poli', 'required');

			if ($this->form_validation->run())
			{
				$tgl = date('Ymd');
				$last = $this->Pendaftaran_model->get_last_reg($tgl);
				$num = $last ? (int)substr($last, -4) + 1 : 1;

				$poli_id = $this->input->post('poli_id');
				$poli = $this->Poli_model->get_by_id($poli_id);

				$last_antrean = $this->Pendaftaran_model->get_last_antrean(date('Y-m-d'), $poli_id);
				$seq = $last_antrean ? (int)substr($last_antrean, -4) + 1 : 1;
				$prefix = strtoupper(substr($poli->kode ?? 'POL', -3));
				$no_antrean = $prefix . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT);

				$data = [
					'no_registrasi' => no_registrasi($num - 1),
					'pasien_id'     => $this->input->post('pasien_id'),
					'poli_id'       => $poli_id,
					'dokter_id'     => $this->input->post('dokter_id') ?: NULL,
					'keluhan'       => $this->input->post('keluhan'),
					'cara_masuk'    => $this->input->post('cara_masuk'),
					'cara_bayar'    => $this->input->post('cara_bayar'),
					'no_antrean'    => $no_antrean
				];

				$this->Pendaftaran_model->insert($data);
				$this->flash_success('Pendaftaran berhasil');
				redirect('pendaftaran');
			}
		}

		$this->render('pendaftaran/form');
	}

	public function edit($id)
	{
		$this->data['judul'] = 'Edit Pendaftaran';
		$this->data['row'] = $this->Pendaftaran_model->get_by_id($id);
		$this->data['poli'] = $this->Poli_model->get_all();

		if ( ! $this->data['row'])
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('pendaftaran');
		}

		if ($this->input->post())
		{
			$data = [
				'poli_id'    => $this->input->post('poli_id'),
				'dokter_id'  => $this->input->post('dokter_id') ?: NULL,
				'keluhan'    => $this->input->post('keluhan'),
				'status'     => $this->input->post('status')
			];

			$this->Pendaftaran_model->update($id, $data);
			$this->flash_success('Pendaftaran berhasil diupdate');
			redirect('pendaftaran');
		}

		$this->render('pendaftaran/form');
	}

	public function get_dokter()
	{
		$poli_id = $this->input->get('poli_id');
		$dokter = $this->Dokter_model->get_by_poli($poli_id);
		echo json_encode($dokter);
	}

	public function get_pasien()
	{
		$q = $this->input->get('q');
		$pasien = $this->Pasien_model->search($q);
		echo json_encode($pasien);
	}

	public function pdf($id)
	{
		$row = $this->Pendaftaran_model->get_by_id($id);

		if ( ! $row)
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('pendaftaran');
		}

		$this->load->library('Pdf');
		$html = $this->load->view('pendaftaran/pendaftaran_pdf', array_merge($this->data, ['row' => $row]), TRUE);

		$this->pdf->load_html($html);
		$this->pdf->render();
		$this->pdf->output('REG_' . $row->no_registrasi . '.pdf', 'I');
	}
}
