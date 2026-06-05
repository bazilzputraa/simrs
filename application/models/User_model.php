<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class User_model extends CI_Model
{
	public function get_all()
	{
		$this->db->select('users.*, roles.nama as role_nama, user_profiles.nama_lengkap');
		$this->db->join('roles', 'users.role_id = roles.id');
		$this->db->join('user_profiles', 'users.id = user_profiles.user_id', 'left');
		return $this->db->get('users')->result();
	}

	public function get_by_id($id)
	{
		$this->db->select('users.*, roles.nama as role_nama, roles.kode as role_kode, user_profiles.*');
		$this->db->join('roles', 'users.role_id = roles.id');
		$this->db->join('user_profiles', 'users.id = user_profiles.user_id', 'left');
		return $this->db->get_where('users', ['users.id' => $id])->row();
	}

	public function get_by_username($username)
	{
		return $this->db->get_where('users', ['username' => $username])->row();
	}

	public function insert($data)
	{
		$this->db->insert('users', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id)->update('users', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id)->delete('users');
	}

	public function insert_profile($data)
	{
		$this->db->insert('user_profiles', $data);
	}

	public function update_profile($user_id, $data)
	{
		$this->db->where('user_id', $user_id)->update('user_profiles', $data);
	}
}
