<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rawat_inap extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin', 'dokter', 'perawat']);
		$this->load->model('Rawat_inap_model');
		$this->load->model('Ruangan_model');
		$this->load->model('Pendaftaran_model');
		$this->load->model('Pasien_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Rawat Inap';
		$this->data['aktif'] = $this->Rawat_inap_model->get_all_aktif();
		$this->data['riwayat'] = $this->Rawat_inap_model->get_all_riwayat();
		$this->render('rawat_inap/list');
	}

	public function admisi($pendaftaran_id = NULL)
	{
		$this->data['judul'] = 'Admisi Rawat Inap';
		$this->data['ruangan'] = $this->Ruangan_model->get_all_ruangan();

		if ($pendaftaran_id)
		{
			$this->data['pendaftaran'] = $this->Pendaftaran_model->get_by_id($pendaftaran_id);
		}

		if ($this->input->post())
		{
			$this->form_validation->set_rules('pasien_id', 'Pasien', 'required');
			$this->form_validation->set_rules('ruangan_id', 'Ruangan', 'required');
			$this->form_validation->set_rules('tempat_tidur_id', 'Tempat Tidur', 'required');
			$this->form_validation->set_rules('diagnosa_masuk', 'Diagnosa Masuk', 'required');

			if ($this->form_validation->run())
			{
				$tt = $this->Ruangan_model->get_tempat_tidur_by_id($this->input->post('tempat_tidur_id'));
				if ( ! $tt || $tt->status != 'tersedia')
				{
					$this->flash_error('Tempat tidur tidak tersedia');
					redirect('rawat_inap/admisi');
				}

				$this->db->trans_start();

				$data = [
					'pendaftaran_id'  => $this->input->post('pendaftaran_id') ?: NULL,
					'pasien_id'       => $this->input->post('pasien_id'),
					'ruangan_id'      => $this->input->post('ruangan_id'),
					'tempat_tidur_id' => $this->input->post('tempat_tidur_id'),
					'diagnosa_masuk'  => $this->input->post('diagnosa_masuk'),
				];
				$ri_id = $this->Rawat_inap_model->insert($data);

				$this->Ruangan_model->update_tempat_tidur($tt->id, ['status' => 'terisi']);

				if ($this->input->post('pendaftaran_id'))
				{
					$this->Pendaftaran_model->update($this->input->post('pendaftaran_id'), ['status' => 'diperiksa']);
				}

				$this->db->trans_complete();

				if ($this->db->trans_status())
				{
					$this->flash_success('Pasien dirawat inap');
					redirect('rawat_inap/detail/'.$ri_id);
				}
				else
				{
					$this->flash_error('Gagal memproses admisi');
					redirect('rawat_inap/admisi');
				}
			}
		}

		$this->render('rawat_inap/admisi');
	}

	public function detail($id)
	{
		$this->data['judul'] = 'Detail Rawat Inap';
		$this->data['row'] = $this->Rawat_inap_model->get_by_id($id);

		if ( ! $this->data['row'])
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('rawat_inap');
		}

		$this->data['catatan'] = $this->Rawat_inap_model->get_catatan($id);

		// ── Tambah catatan perawat ──
		if ($this->input->post('tambah_catatan'))
		{
			$catatan_data = [
				'rawat_inap_id' => $id,
				'petugas_id'    => $this->session->userdata('user_id'),
				'catatan'       => $this->input->post('catatan'),
				'tindakan'      => $this->input->post('tindakan'),
			];
			$this->Rawat_inap_model->insert_catatan($catatan_data);
			$this->flash_success('Catatan ditambahkan');
			redirect('rawat_inap/detail/'.$id);
		}

		$this->render('rawat_inap/detail');
	}

	public function discharge($id)
	{
		$row = $this->Rawat_inap_model->get_by_id($id);
		if ( ! $row)
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('rawat_inap');
		}

		if ($this->input->post())
		{
			$this->form_validation->set_rules('diagnosa_keluar', 'Diagnosa Keluar', 'required');

			if ($this->form_validation->run())
			{
				$this->db->trans_start();

				$this->Rawat_inap_model->update($id, [
					'tgl_keluar'     => date('Y-m-d H:i:s'),
					'diagnosa_keluar' => $this->input->post('diagnosa_keluar'),
					'status'         => 'keluar',
				]);

				$this->Ruangan_model->update_tempat_tidur($row->tempat_tidur_id, ['status' => 'tersedia']);

				$this->db->trans_complete();

				if ($this->db->trans_status())
				{
					$this->flash_success('Pasien selesai rawat inap');
					redirect('rawat_inap');
				}
			}
		}

		$this->data['judul'] = 'Discharge Rawat Inap';
		$this->data['row'] = $row;
		$this->render('rawat_inap/discharge');
	}

	public function get_tt_tersedia()
	{
		$ruangan_id = $this->input->get('ruangan_id');
		$tt = $this->Ruangan_model->get_tersedia($ruangan_id);
		header('Content-Type: application/json');
		echo json_encode($tt);
	}
}
