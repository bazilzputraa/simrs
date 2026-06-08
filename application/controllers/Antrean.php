<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'core/Public_Controller.php';

class Antrean extends Public_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Poli_model');
		$this->load->model('Dokter_model');
		$this->load->model('Pendaftaran_model');
		$this->load->model('Pasien_model');
	}

	public function index()
	{
		$this->data['poli'] = $this->Poli_model->get_all();
		$this->load->view('antrean/index', $this->data);
	}

	public function ambil()
	{
		$this->data['poli'] = $this->Poli_model->get_all();

		if ($this->input->post())
		{
			$this->form_validation->set_rules('nik', 'NIK', 'required|trim|min_length[16]');
			$this->form_validation->set_rules('poli_id', 'Poli', 'required');
			$this->form_validation->set_rules('keluhan', 'Keluhan', 'required|trim');

			if ($this->form_validation->run())
			{
				$nik = $this->input->post('nik');

				$pasien = $this->Pasien_model->get_by_nik($nik);

				if ( ! $pasien)
				{
					$this->session->set_flashdata('error_antrean', 'NIK tidak terdaftar. Silakan daftar terlebih dahulu.');
					redirect('auth/register_pasien');
					return;
				}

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
					'pasien_id'     => $pasien->id,
					'poli_id'       => $poli_id,
					'dokter_id'     => $this->input->post('dokter_id') ?: NULL,
					'keluhan'       => $this->input->post('keluhan'),
					'cara_masuk'    => 'rawat_jalan',
					'cara_bayar'    => $this->input->post('cara_bayar') ?: 'umum',
					'status'        => 'menunggu',
					'no_antrean'    => $no_antrean
				];

				$this->db->trans_start();
				$daftar_id = $this->Pendaftaran_model->insert($data);
				$this->db->trans_complete();

				$reg = $this->Pendaftaran_model->get_by_id($daftar_id);
				$this->data['no_antrean'] = $reg->no_antrean;

				$this->data['poli_nama'] = $poli ? $poli->nama : '-';

				$this->data['pasien'] = $pasien;
				$this->data['success'] = TRUE;
				$this->load->view('antrean/sukses', $this->data);
				return;
			}
		}

		$this->load->view('antrean/form', $this->data);
	}

	public function dokter_by_poli()
	{
		$poli_id = $this->input->get('poli_id');
		$dokter = $this->Dokter_model->get_by_poli($poli_id);
		echo json_encode($dokter);
	}

	public function cek()
	{
		if ($this->input->get('no_registrasi'))
		{
			$no_reg = $this->input->get('no_registrasi');
			$this->db->select('pendaftaran.*, pasien.nama as pasien_nama, poli.nama as poli_nama');
			$this->db->join('pasien', 'pendaftaran.pasien_id = pasien.id');
			$this->db->join('poli', 'pendaftaran.poli_id = poli.id', 'left');
			$data = $this->db->get_where('pendaftaran', ['pendaftaran.no_registrasi' => $no_reg])->row();

			if ($data)
			{
				$this->data['registrasi'] = $data;
			}
			else
			{
				$this->data['not_found'] = TRUE;
			}
		}

		$this->load->view('antrean/cek', $this->data);
	}
}