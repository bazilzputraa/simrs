<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rekam_medis extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin', 'dokter']);
		$this->load->model('RekamMedis_model');
		$this->load->model('Pendaftaran_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Rekam Medis';
		$this->data['rm'] = $this->RekamMedis_model->get_all();
		$this->render('rekam_medis/list');
	}

	public function create($pendaftaran_id = NULL)
	{
		$this->data['judul'] = 'Rekam Medis Baru';
		$this->data['diagnosa'] = $this->db->order_by('kode_icd')->get('diagnosa')->result();
		$this->data['tindakan_list'] = $this->db->where('status', TRUE)->get('tindakan')->result();

		if ($pendaftaran_id)
		{
			$this->data['daftar'] = $this->Pendaftaran_model->get_by_id($pendaftaran_id);
		}

		if ($this->input->post())
		{
			$this->form_validation->set_rules('pendaftaran_id', 'Pendaftaran', 'required');
			$this->form_validation->set_rules('pasien_id', 'Pasien', 'required');
			$this->form_validation->set_rules('anamnesa', 'Anamnesa', 'required|trim');

			if ($this->form_validation->run())
			{
				$rm_data = [
					'pendaftaran_id'    => $this->input->post('pendaftaran_id'),
					'pasien_id'         => $this->input->post('pasien_id'),
					'dokter_id'         => $this->session->userdata('user_id'),
					'anamnesa'          => $this->input->post('anamnesa'),
					'diagnosa_utama_id' => $this->input->post('diagnosa_utama_id') ?: NULL,
					'diagnosa_sekunder' => $this->input->post('diagnosa_sekunder'),
					'terapi'            => $this->input->post('terapi'),
					'catatan'           => $this->input->post('catatan'),
					'tgl_periksa'       => date('Y-m-d')
				];

				$this->db->trans_start();

				$rm_id = $this->RekamMedis_model->insert($rm_data);

				$tindakan_ids = $this->input->post('tindakan_id');
				if ($tindakan_ids)
				{
					foreach ($tindakan_ids as $i => $tid)
					{
						$this->RekamMedis_model->insert_tindakan([
							'rekam_medis_id' => $rm_id,
							'tindakan_id'    => $tid,
							'jumlah'         => $this->input->post('jumlah')[$i],
							'catatan'        => $this->input->post('catatan_tindakan')[$i] ?? ''
						]);
					}
				}

				$this->Pendaftaran_model->update($this->input->post('pendaftaran_id'), ['status' => 'selesai']);

				$this->db->trans_complete();

				$this->flash_success('Rekam medis berhasil disimpan');
				redirect('rekam_medis');
			}
		}

		$this->render('rekam_medis/form');
	}

	public function view($id)
	{
		$this->data['judul'] = 'Detail Rekam Medis';
		$this->data['row'] = $this->RekamMedis_model->get_by_id($id);

		if ( ! $this->data['row'])
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('rekam_medis');
		}

		$this->data['tindakan'] = $this->RekamMedis_model->get_tindakan($id);
		$this->load->model('Resep_model');
		$this->data['resep'] = $this->Resep_model->get_by_rm($id);

		$this->render('rekam_medis/detail');
	}

	public function delete($id)
	{
		$this->RekamMedis_model->delete($id);
		$this->flash_success('Rekam medis berhasil dihapus');
		redirect('rekam_medis');
	}

	public function pdf($id)
	{
		$row = $this->RekamMedis_model->get_by_id($id);

		if ( ! $row)
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('rekam_medis');
		}

		$tindakan = $this->RekamMedis_model->get_tindakan($id);

		$this->load->library('Pdf');
		$html = $this->load->view('rekam_medis/rm_pdf', array_merge($this->data, [
			'row'      => $row,
			'tindakan' => $tindakan
		]), TRUE);

		$this->pdf->load_html($html);
		$this->pdf->render();
		$this->pdf->output('RM_' . $row->no_rm . '.pdf', 'I');
	}
}
