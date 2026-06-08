<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Resep extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin', 'dokter', 'farmasi']);
		$this->load->model('Resep_model');
		$this->load->model('Obat_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Data Resep';
		$this->data['resep'] = $this->Resep_model->get_all();
		$this->render('resep/list');
	}

	public function create($rekam_medis_id = NULL)
	{
		$this->data['judul'] = 'Buat Resep';
		$this->data['obat'] = $this->Obat_model->get_all();
		$this->data['rekam_medis_id'] = $rekam_medis_id;

		if ($rekam_medis_id)
		{
			$this->load->model('RekamMedis_model');
			$this->data['rm'] = $this->RekamMedis_model->get_by_id($rekam_medis_id);
		}

		if ($this->input->post())
		{
			$this->form_validation->set_rules('rekam_medis_id', 'Rekam Medis', 'required');
			$this->form_validation->set_rules('obat_id[]', 'Obat', 'required');

			if ($this->form_validation->run())
			{
				$tgl = date('Ymd');
				$last = $this->Resep_model->get_last_kode($tgl);
				$num = $last ? (int)substr($last, -4) + 1 : 1;

				$this->db->trans_start();

				$resep_data = [
					'kode'           => kode_resep($num - 1),
					'rekam_medis_id' => $this->input->post('rekam_medis_id'),
					'dokter_id'      => $this->session->userdata('user_id'),
					'catatan'        => $this->input->post('catatan')
				];

				$resep_id = $this->Resep_model->insert($resep_data);
				$total = 0;

				$obat_ids = $this->input->post('obat_id');
				foreach ($obat_ids as $i => $obat_id)
				{
					$jml = (float)str_replace(',', '.', $this->input->post('jumlah')[$i]);
					$obat = $this->Obat_model->get_by_id($obat_id);
					$subtotal = $obat ? $obat->harga_jual * $jml : 0;
					$total += $subtotal;

					$this->Resep_model->insert_detail([
						'resep_id'     => $resep_id,
						'obat_id'      => $obat_id,
						'jumlah'       => $jml,
						'aturan_pakai' => $this->input->post('aturan_pakai')[$i]
					]);

					$this->Obat_model->kurangi_stok($obat_id, $jml);
				}

				$this->Resep_model->update($resep_id, ['total_harga' => $total]);

				$this->db->trans_complete();

				$this->flash_success('Resep berhasil dibuat');
				redirect('resep');
			}
		}

		$this->render('resep/form');
	}

	public function view($id)
	{
		$this->data['judul'] = 'Detail Resep';
		$this->data['row'] = $this->Resep_model->get_by_id($id);

		if ( ! $this->data['row'])
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('resep');
		}

		$this->data['detail'] = $this->Resep_model->get_detail($id);
		$this->render('resep/detail');
	}

	public function tebus($id)
	{
		$this->role_check(['admin', 'farmasi']);
		$this->Resep_model->update($id, ['status' => 'ditebus']);
		$this->flash_success('Resep telah ditebus');
		redirect('resep');
	}

	public function selesai($id)
	{
		$this->role_check(['admin', 'farmasi']);
		$this->Resep_model->update($id, ['status' => 'selesai']);
		$this->flash_success('Resep selesai diproses');
		redirect('resep');
	}

	public function batal($id)
	{
		$this->role_check(['admin', 'dokter']);
		$this->Resep_model->update($id, ['status' => 'batal']);
		$this->flash_success('Resep dibatalkan');
		redirect('resep');
	}

	public function pdf($id)
	{
		$row = $this->Resep_model->get_by_id($id);

		if ( ! $row)
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('resep');
		}

		$detail = $this->Resep_model->get_detail($id);

		$this->load->library('Pdf');
		$html = $this->load->view('resep/resep_pdf', array_merge($this->data, [
			'row'    => $row,
			'detail' => $detail
		]), TRUE);

		$this->pdf->load_html($html);
		$this->pdf->render();
		$this->pdf->output('RESEP_' . $row->kode . '.pdf', 'I');
	}
}
