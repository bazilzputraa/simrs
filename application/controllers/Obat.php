<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Obat extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin', 'farmasi', 'dokter', 'manajemen']);
		$this->load->model('Obat_model');
		$this->load->model('Penerimaan_obat_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Data Obat';
		$this->data['obat'] = $this->Obat_model->get_all();
		$this->render('obat/list');
	}

	public function create()
	{
		$this->data['judul'] = 'Tambah Obat';
		$this->data['kategori'] = $this->db->get('kategori_obat')->result();
		$this->data['supplier'] = $this->Penerimaan_obat_model->get_all_supplier();

		if ($this->input->post())
		{
			$this->form_validation->set_rules('nama', 'Nama Obat', 'required|trim');
			$this->form_validation->set_rules('satuan', 'Satuan', 'required|trim');

			if ($this->form_validation->run())
			{
				$last = $this->Obat_model->get_last_kode();
				$num = $last ? (int)substr($last, 4) + 1 : 1;

				$data = [
					'kode'        => 'OBT-' . str_pad($num, 4, '0', STR_PAD_LEFT),
					'nama'        => $this->input->post('nama'),
					'kategori_id' => $this->input->post('kategori_id') ?: NULL,
					'supplier_id' => $this->input->post('supplier_id') ?: NULL,
					'satuan'      => $this->input->post('satuan'),
					'harga_beli'  => str_replace(',', '', $this->input->post('harga_beli')),
					'harga_jual'  => str_replace(',', '', $this->input->post('harga_jual')),
					'stok'        => str_replace(',', '.', $this->input->post('stok')),
					'stok_minimal' => str_replace(',', '.', $this->input->post('stok_minimal')),
					'expired_date' => $this->input->post('expired_date') ?: NULL
				];

				$this->Obat_model->insert($data);
				$this->flash_success('Obat berhasil ditambahkan');
				redirect('obat');
			}
		}

		$this->render('obat/form');
	}

	public function edit($id)
	{
		$this->data['judul'] = 'Edit Obat';
		$this->data['row'] = $this->Obat_model->get_by_id($id);
		$this->data['kategori'] = $this->db->get('kategori_obat')->result();
		$this->data['supplier'] = $this->Penerimaan_obat_model->get_all_supplier();

		if ( ! $this->data['row'])
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('obat');
		}

		if ($this->input->post())
		{
			$this->form_validation->set_rules('nama', 'Nama Obat', 'required|trim');

			if ($this->form_validation->run())
			{
				$data = [
					'nama'        => $this->input->post('nama'),
					'kategori_id' => $this->input->post('kategori_id') ?: NULL,
					'supplier_id' => $this->input->post('supplier_id') ?: NULL,
					'satuan'      => $this->input->post('satuan'),
					'harga_beli'  => str_replace(',', '', $this->input->post('harga_beli')),
					'harga_jual'  => str_replace(',', '', $this->input->post('harga_jual')),
					'stok'        => str_replace(',', '.', $this->input->post('stok')),
					'stok_minimal' => str_replace(',', '.', $this->input->post('stok_minimal')),
					'expired_date' => $this->input->post('expired_date') ?: NULL,
					'status'      => $this->input->post('status') ? TRUE : FALSE
				];

				$this->Obat_model->update($id, $data);
				$this->flash_success('Obat berhasil diupdate');
				redirect('obat');
			}
		}

		$this->render('obat/form');
	}

	public function delete($id)
	{
		$this->Obat_model->update($id, ['status' => FALSE]);
		$this->flash_success('Obat berhasil dinonaktifkan');
		redirect('obat');
	}

	public function aktifkan($id)
	{
		$this->Obat_model->update($id, ['status' => TRUE]);
		$this->flash_success('Obat berhasil diaktifkan');
		redirect('obat');
	}
}
