<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Permission_model extends CI_Model
{
	public function get_all_permissions()
	{
		return $this->db->order_by('grup, nama')->get('permissions')->result();
	}

	public function get_permissions_by_role($role_id)
	{
		$rows = $this->db->select('permission_kode')
			->where('role_id', $role_id)
			->get('role_permissions')
			->result();
		return array_map(function($r) { return $r->permission_kode; }, $rows);
	}

	public function set_role_permissions($role_id, $kodes)
	{
		$this->db->trans_start();
		$this->db->where('role_id', $role_id)->delete('role_permissions');
		if ($kodes)
		{
			foreach ($kodes as $kode)
			{
				$this->db->insert('role_permissions', [
					'role_id'         => $role_id,
					'permission_kode' => $kode
				]);
			}
		}
		$this->db->trans_complete();
	}

	public function role_has_permission($role_id, $kode)
	{
		return $this->db->where('role_id', $role_id)
			->where('permission_kode', $kode)
			->count_all_results('role_permissions') > 0;
	}

	public function get_roles()
	{
		return $this->db->order_by('id')->get('roles')->result();
	}

	public function get_permissions_grouped()
	{
		$perms = $this->get_all_permissions();
		$grouped = [];
		foreach ($perms as $p)
		{
			$grouped[$p->grup][] = $p;
		}
		return $grouped;
	}
}
