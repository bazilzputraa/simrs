<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Tindakan_model extends CI_Model
{
	public function get_all()
	{
		$this->db->select('tindakan.*, kategori_tindakan.nama as kategori_nama');
		$this->db->join('kategori_tindakan', 'tindakan.kategori_id = kategori_tindakan.id', 'left');
		return $this->db->order_by('tindakan.kode')->get('tindakan')->result();
	}

	public function get_by_id($id)
	{
		$this->db->select('tindakan.*, kategori_tindakan.nama as kategori_nama');
		$this->db->join('kategori_tindakan', 'tindakan.kategori_id = kategori_tindakan.id', 'left');
		return $this->db->get_where('tindakan', ['tindakan.id' => $id])->row();
	}

	public function get_kategori()
	{
		return $this->db->get('kategori_tindakan')->result();
	}

	public function get_last_kode()
	{
		$this->db->select_max('kode');
		return $this->db->get('tindakan')->row()->kode;
	}

	public function insert($data)
	{
		$this->db->insert('tindakan', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id)->update('tindakan', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id)->delete('tindakan');
	}
}
