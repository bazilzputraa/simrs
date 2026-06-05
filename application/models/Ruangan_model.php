<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Ruangan_model extends CI_Model
{
	public function get_all_ruangan()
	{
		return $this->db->order_by('kode')->get('ruangan')->result();
	}

	public function get_ruangan_by_id($id)
	{
		return $this->db->get_where('ruangan', ['id' => $id])->row();
	}

	public function insert_ruangan($data)
	{
		$this->db->insert('ruangan', $data);
		return $this->db->insert_id();
	}

	public function update_ruangan($id, $data)
	{
		$this->db->where('id', $id)->update('ruangan', $data);
	}

	public function delete_ruangan($id)
	{
		$this->db->where('id', $id)->delete('ruangan');
	}

	public function get_tempat_tidur($ruangan_id = NULL)
	{
		if ($ruangan_id) $this->db->where('ruangan_id', $ruangan_id);
		$this->db->select('tempat_tidur.*, ruangan.nama as ruangan_nama');
		$this->db->join('ruangan', 'tempat_tidur.ruangan_id = ruangan.id');
		return $this->db->get('tempat_tidur')->result();
	}

	public function get_tempat_tidur_by_id($id)
	{
		return $this->db->get_where('tempat_tidur', ['id' => $id])->row();
	}

	public function get_tersedia($ruangan_id)
	{
		return $this->db->get_where('tempat_tidur', [
			'ruangan_id' => $ruangan_id,
			'status' => 'tersedia'
		])->result();
	}

	public function insert_tempat_tidur($data)
	{
		$this->db->insert('tempat_tidur', $data);
		return $this->db->insert_id();
	}

	public function update_tempat_tidur($id, $data)
	{
		$this->db->where('id', $id)->update('tempat_tidur', $data);
	}

	public function delete_tempat_tidur($id)
	{
		$this->db->where('id', $id)->delete('tempat_tidur');
	}
}
