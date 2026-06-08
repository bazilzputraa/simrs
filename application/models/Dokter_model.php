<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Dokter_model extends CI_Model
{
	public function get_all()
	{
		$this->db->select('dokter.*, poli.nama as poli_nama');
		$this->db->join('poli', 'dokter.poli_id = poli.id', 'left');
		return $this->db->order_by('dokter.kode')->get('dokter')->result();
	}

	public function get_by_id($id)
	{
		$this->db->select('dokter.*, poli.nama as poli_nama');
		$this->db->join('poli', 'dokter.poli_id = poli.id', 'left');
		return $this->db->get_where('dokter', ['dokter.id' => $id])->row();
	}

	public function get_by_poli($poli_id)
	{
		return $this->db->get_where('dokter', ['poli_id' => $poli_id, 'status' => TRUE])->result();
	}

	public function get_by_user($user_id)
	{
		return $this->db->get_where('dokter', ['user_id' => $user_id])->row();
	}

	public function get_last_kode()
	{
		$this->db->select_max('kode');
		return $this->db->get('dokter')->row()->kode;
	}

	public function insert($data)
	{
		$this->db->insert('dokter', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id)->update('dokter', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id)->delete('dokter');
	}
}
