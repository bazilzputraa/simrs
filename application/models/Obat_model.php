<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Obat_model extends CI_Model
{
	public function get_all()
	{
		$this->db->select('obat.*, kategori_obat.nama as kategori_nama');
		$this->db->join('kategori_obat', 'obat.kategori_id = kategori_obat.id', 'left');
		return $this->db->order_by('obat.kode')->get('obat')->result();
	}

	public function get_by_id($id)
	{
		$this->db->select('obat.*, kategori_obat.nama as kategori_nama');
		$this->db->join('kategori_obat', 'obat.kategori_id = kategori_obat.id', 'left');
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
		$this->db->set('stok', 'stok - ' . (int)$jumlah, FALSE);
		$this->db->where('id', $id);
		$this->db->update('obat');
	}
}
