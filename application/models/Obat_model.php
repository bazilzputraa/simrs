<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Obat_model extends CI_Model
{
	public function get_all($status = TRUE)
	{
		$this->db->select('obat.*, kategori_obat.nama as kategori_nama, supplier.nama as supplier_nama');
		$this->db->join('kategori_obat', 'obat.kategori_id = kategori_obat.id', 'left');
		$this->db->join('supplier', 'obat.supplier_id = supplier.id', 'left');
		if ($status !== NULL)
			$this->db->where('obat.status', $status);
		return $this->db->order_by('obat.kode')->get('obat')->result();
	}

	public function get_by_id($id)
	{
		$this->db->select('obat.*, kategori_obat.nama as kategori_nama, supplier.nama as supplier_nama');
		$this->db->join('kategori_obat', 'obat.kategori_id = kategori_obat.id', 'left');
		$this->db->join('supplier', 'obat.supplier_id = supplier.id', 'left');
		return $this->db->get_where('obat', ['obat.id' => $id])->row();
	}

	public function get_last_kode()
	{
		$this->db->select_max('kode');
		return $this->db->get('obat')->row()->kode;
	}

	public function insert($data)
	{
		$this->db->insert('obat', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id)->update('obat', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id)->delete('obat');
	}

	public function kurangi_stok($id, $jumlah)
	{
		$this->db->set('stok', 'stok - ' . (float)$jumlah, FALSE);
		$this->db->where('id', $id);
		$this->db->update('obat');
	}

	public function tambah_stok($id, $jumlah)
	{
		$this->db->set('stok', 'stok + ' . (float)$jumlah, FALSE);
		$this->db->where('id', $id);
		$this->db->update('obat');
	}

	public function update_harga_beli($id, $harga)
	{
		$this->db->set('harga_beli', (float)$harga);
		$this->db->where('id', $id);
		$this->db->update('obat');
	}
}
