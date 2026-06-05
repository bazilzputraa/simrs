<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Pasien_model extends CI_Model
{
	public function get_all()
	{
		return $this->db->order_by('no_rm DESC')->get('pasien')->result();
	}

	public function get_by_id($id)
	{
		return $this->db->get_where('pasien', ['id' => $id])->row();
	}

	public function get_by_no_rm($no_rm)
	{
		return $this->db->get_where('pasien', ['no_rm' => $no_rm])->row();
	}

	public function get_by_nik($nik)
	{
		return $this->db->get_where('pasien', ['nik' => $nik])->row();
	}

	public function get_by_email($email)
	{
		return $this->db->get_where('pasien', ['email' => $email])->row();
	}

	public function search($q)
	{
		$this->db->group_start();
		$this->db->like('LOWER(nama)', strtolower($q));
		$this->db->or_like('no_rm', $q);
		$this->db->or_like('nik', $q);
		$this->db->group_end();
		return $this->db->get('pasien')->result();
	}

	public function get_last_rm($tahun_bulan)
	{
		$this->db->select_max('no_rm');
		$this->db->like('no_rm', 'RM-' . $tahun_bulan, 'after');
		return $this->db->get('pasien')->row()->no_rm;
	}

	public function insert($data)
	{
		$this->db->insert('pasien', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id)->update('pasien', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id)->delete('pasien');
	}

	public function count_all()
	{
		return $this->db->count_all('pasien');
	}

	public function count_by_jenis_kelamin($jk)
	{
		return $this->db->where('jenis_kelamin', $jk)->count_all_results('pasien');
	}
}
