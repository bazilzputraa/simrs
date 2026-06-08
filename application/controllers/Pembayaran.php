<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin', 'kasir']);
		$this->load->model('Pembayaran_model');
		$this->load->model('Pasien_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Data Pembayaran';
		$this->data['bayar'] = $this->Pembayaran_model->get_all();
		$this->render('pembayaran/list');
	}

	public function create()
	{
		$this->data['judul'] = 'Pembayaran Baru';

		if ($this->input->post())
		{
			$this->form_validation->set_rules('pasien_id', 'Pasien', 'required');

			if ($this->form_validation->run())
			{
				$tgl = date('Ymd');
				$last = $this->Pembayaran_model->get_last_invoice($tgl);
				$num = $last ? (int)substr($last, -4) + 1 : 1;

				$this->db->trans_start();

				$data = [
					'no_invoice'  => no_invoice($num - 1),
					'pasien_id'   => $this->input->post('pasien_id'),
					'pendaftaran_id' => $this->input->post('pendaftaran_id') ?: NULL,
					'total'       => str_replace('.', '', $this->input->post('total')),
					'diskon'      => str_replace('.', '', $this->input->post('diskon')),
					'grand_total' => str_replace('.', '', $this->input->post('grand_total')),
					'metode_bayar' => $this->input->post('metode_bayar'),
					'status'      => $this->input->post('status'),
					'user_id'     => $this->session->userdata('user_id')
				];

				$bayar_id = $this->Pembayaran_model->insert($data);

				$kategoris = $this->input->post('kategori');
				if ($kategoris)
				{
					foreach ($kategoris as $i => $kat)
					{
						$this->Pembayaran_model->insert_detail([
							'pembayaran_id' => $bayar_id,
							'kategori'      => $kat,
							'keterangan'    => $this->input->post('keterangan')[$i],
							'jumlah'        => str_replace('.', '', $this->input->post('jumlah_bayar')[$i]),
							'subtotal'      => str_replace('.', '', $this->input->post('subtotal')[$i])
						]);
					}
				}

				$this->db->trans_complete();

				$this->flash_success('Pembayaran berhasil dicatat');
				redirect('pembayaran');
			}
		}

		$this->render('pembayaran/form');
	}

	public function view($id)
	{
		$this->data['judul'] = 'Detail Pembayaran';
		$this->data['row'] = $this->Pembayaran_model->get_by_id($id);

		if ( ! $this->data['row'])
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('pembayaran');
		}

		$this->data['detail'] = $this->Pembayaran_model->get_detail($id);
		$this->render('pembayaran/detail');
	}

	public function lunas($id)
	{
		$this->Pembayaran_model->update($id, ['status' => 'lunas']);
		$this->flash_success('Pembayaran telah dilunasi');
		redirect('pembayaran');
	}

	public function batal($id)
	{
		$this->Pembayaran_model->update($id, ['status' => 'batal']);
		$this->flash_success('Pembayaran dibatalkan');
		redirect('pembayaran');
	}

	public function pdf($id)
	{
		$row = $this->Pembayaran_model->get_by_id($id);

		if ( ! $row)
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('pembayaran');
		}

		$detail = $this->Pembayaran_model->get_detail($id);

		$this->load->library('Pdf');
		$html = $this->load->view('pembayaran/invoice_pdf', array_merge($this->data, [
			'row'    => $row,
			'detail' => $detail
		]), TRUE);

		$this->pdf->load_html($html);
		$this->pdf->render();
		$this->pdf->output('INVOICE_' . $row->no_invoice . '.pdf', 'I');
	}
}
