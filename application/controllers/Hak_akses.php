<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hak_akses extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin']);
		$this->load->model('Permission_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Hak Akses (RBAC)';
		$this->data['roles'] = $this->Permission_model->get_roles();
		$this->render('hak_akses/list');
	}

	public function edit($role_id)
	{
		$role = $this->db->where('id', $role_id)->get('roles')->row();
		if ( ! $role)
		{
			$this->flash_error('Role tidak ditemukan');
			redirect('hak_akses');
		}

		if ($role->kode === 'admin')
		{
			$this->flash_error('Hak akses role admin tidak dapat diubah');
			redirect('hak_akses');
		}

		$this->data['judul'] = 'Atur Hak Akses — ' . $role->nama;
		$this->data['role'] = $role;
		$this->data['permissions'] = $this->Permission_model->get_permissions_grouped();
		$this->data['role_perms'] = $this->Permission_model->get_permissions_by_role($role_id);
		$this->render('hak_akses/form');
	}

	public function save($role_id)
	{
		$role = $this->db->where('id', $role_id)->get('roles')->row();
		if ( ! $role)
		{
			$this->flash_error('Role tidak ditemukan');
			redirect('hak_akses');
		}

		$kodes = $this->input->post('permissions') ?: [];
		$this->Permission_model->set_role_permissions($role_id, $kodes);
		$this->flash_success('Hak akses untuk role ' . $role->nama . ' berhasil disimpan');
		redirect('hak_akses');
	}
}
