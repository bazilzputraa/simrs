<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penerimaan_obat extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin', 'farmasi']);
		$this->load->model('Penerimaan_obat_model');
		$this->load->model('Obat_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Penerimaan Obat';
		$this->data['penerimaan'] = $this->Penerimaan_obat_model->get_all();
		$this->render('penerimaan_obat/list');
	}

	public function create()
	{
		$this->data['judul'] = 'Penerimaan Obat Baru';
		$this->data['obat'] = $this->Obat_model->get_all();
		$this->data['supplier'] = $this->Penerimaan_obat_model->get_all_supplier();

		if ($this->input->post())
		{
			$this->form_validation->set_rules('tgl_terima', 'Tanggal', 'required|trim');
			$this->form_validation->set_rules('supplier_id', 'Supplier', 'required');
			$this->form_validation->set_rules('obat_id[]', 'Obat', 'required');

			if ($this->form_validation->run())
			{
				$tgl = date('Ymd');
				$last = $this->Penerimaan_obat_model->get_last_kode($tgl);
				$num = $last ? (int)substr($last, -4) + 1 : 1;

				$this->db->trans_start();

				$penerimaan_data = [
					'kode'        => 'PO-' . $tgl . '-' . str_pad($num, 4, '0', STR_PAD_LEFT),
					'tgl_terima'  => $this->input->post('tgl_terima'),
					'supplier_id' => $this->input->post('supplier_id'),
					'user_id'     => $this->session->userdata('user_id'),
					'catatan'     => $this->input->post('catatan')
				];

				$penerimaan_id = $this->Penerimaan_obat_model->insert($penerimaan_data);

				$supplier_id = $this->input->post('supplier_id');
				$obat_ids = $this->input->post('obat_id');
				foreach ($obat_ids as $i => $obat_id)
				{
					$qty = (float)str_replace(',', '.', $this->input->post('qty')[$i]);
					if ($qty <= 0) continue;

					$obat = $this->Obat_model->get_by_id($obat_id);
					if ( ! $obat || $obat->supplier_id != $supplier_id)
					{
						$this->db->trans_rollback();
						$this->flash_error('Obat ' . ($obat ? $obat->nama : 'tidak dikenal') . ' tidak sesuai dengan supplier yang dipilih');
						redirect('penerimaan_obat/create');
						return;
					}

					$this->Penerimaan_obat_model->insert_detail([
						'penerimaan_id' => $penerimaan_id,
						'obat_id'       => $obat_id,
						'qty'           => $qty,
						'harga_beli'    => (float)preg_replace('/[^0-9]/', '', $this->input->post('harga_beli')[$i])
					]);

					$this->Obat_model->tambah_stok($obat_id, $qty);

					$harga_beli = (float)preg_replace('/[^0-9]/', '', $this->input->post('harga_beli')[$i]);
					if ($harga_beli > 0)
					{
						$this->Obat_model->update_harga_beli($obat_id, $harga_beli);
					}
				}

				$this->db->trans_complete();

				$this->flash_success('Penerimaan obat berhasil disimpan');
				redirect('penerimaan_obat');
			}
		}

		$this->render('penerimaan_obat/form');
	}

	public function view($id)
	{
		$penerimaan = $this->Penerimaan_obat_model->get_by_id($id);
		if ( ! $penerimaan)
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('penerimaan_obat');
		}

		$this->data['judul'] = 'Detail Penerimaan Obat';
		$this->data['penerimaan'] = $penerimaan;
		$this->data['detail'] = $this->Penerimaan_obat_model->get_detail($id);
		$this->render('penerimaan_obat/detail');
	}

	public function pdf($id)
	{
		$penerimaan = $this->Penerimaan_obat_model->get_by_id($id);

		if ( ! $penerimaan)
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('penerimaan_obat');
		}

		$detail = $this->Penerimaan_obat_model->get_detail($id);

		$this->load->library('Pdf');
		$html = $this->load->view('penerimaan_obat/penerimaan_pdf', array_merge($this->data, [
			'penerimaan' => $penerimaan,
			'detail'     => $detail
		]), TRUE);

		$this->pdf->load_html($html);
		$this->pdf->render();
		$this->pdf->output('PO_' . $penerimaan->kode . '.pdf', 'I');
	}

	public function delete($id)
	{
		$this->Penerimaan_obat_model->delete($id);
		$this->flash_success('Data penerimaan berhasil dihapus');
		redirect('penerimaan_obat');
	}

	// ── Supplier ──

	public function supplier()
	{
		$this->data['judul'] = 'Data Supplier';
		$this->data['supplier'] = $this->Penerimaan_obat_model->get_all_supplier();
		$this->render('penerimaan_obat/supplier_list');
	}

	public function supplier_create()
	{
		$this->data['judul'] = 'Tambah Supplier';

		if ($this->input->post())
		{
			$this->form_validation->set_rules('nama', 'Nama Supplier', 'required|trim');

			if ($this->form_validation->run())
			{
				$this->Penerimaan_obat_model->insert_supplier([
					'nama'    => $this->input->post('nama'),
					'alamat'  => $this->input->post('alamat'),
					'no_telp' => $this->input->post('no_telp'),
					'email'   => $this->input->post('email'),
					'npwp'    => $this->input->post('npwp')
				]);
				$this->flash_success('Supplier berhasil ditambahkan');
				redirect('penerimaan_obat/supplier');
			}
		}

		$this->render('penerimaan_obat/supplier_form');
	}

	public function supplier_edit($id)
	{
		$this->data['judul'] = 'Edit Supplier';
		$this->data['row'] = $this->Penerimaan_obat_model->get_supplier($id);

		if ( ! $this->data['row'])
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('penerimaan_obat/supplier');
		}

		if ($this->input->post())
		{
			$this->form_validation->set_rules('nama', 'Nama Supplier', 'required|trim');

			if ($this->form_validation->run())
			{
				$this->Penerimaan_obat_model->update_supplier($id, [
					'nama'    => $this->input->post('nama'),
					'alamat'  => $this->input->post('alamat'),
					'no_telp' => $this->input->post('no_telp'),
					'email'   => $this->input->post('email'),
					'npwp'    => $this->input->post('npwp')
				]);
				$this->flash_success('Supplier berhasil diupdate');
				redirect('penerimaan_obat/supplier');
			}
		}

		$this->render('penerimaan_obat/supplier_form');
	}

	public function supplier_delete($id)
	{
		$this->Penerimaan_obat_model->delete_supplier($id);
		$this->flash_success('Supplier berhasil dihapus');
		redirect('penerimaan_obat/supplier');
	}
}
