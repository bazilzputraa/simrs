<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Poli_model extends CI_Model
{
	public function get_all()
	{
		return $this->db->order_by('kode')->get('poli')->result();
	}

	public function get_by_id($id)
	{
		return $this->db->get_where('poli', ['id' => $id])->row();
	}

	public function get_last_kode()
	{
		$this->db->select_max('kode');
		return $this->db->get('poli')->row()->kode;
	}

	public function insert($data)
	{
		$this->db->insert('poli', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id)->update('poli', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id)->delete('poli');
	}
}
