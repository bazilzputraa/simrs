<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
	public $data = array();
	public $role;
	public $role_id;

	private $_perms = NULL;

	public function __construct()
	{
		parent::__construct();

		if ( ! $this->session->userdata('logged_in'))
		{
			redirect('auth');
		}

		$this->role = $this->session->userdata('role');
		$this->role_id = $this->session->userdata('role_id');
		$this->data['judul'] = 'SIMRS';
		$this->data['user_nama'] = $this->session->userdata('nama');
		$this->data['user_role'] = $this->role;
		$this->data['has_permission'] = array($this, 'has_permission');

		if ($this->_table_exists('setting'))
		{
			$this->load->model('Setting_model');
			$this->data['nama_rs'] = $this->Setting_model->get('nama_rs', 'SIMRS');
			$this->data['alamat_rs'] = $this->Setting_model->get('alamat_rs', '');
			$this->data['kota_rs'] = $this->Setting_model->get('kota_rs', '');
			$this->data['telp_rs'] = $this->Setting_model->get('telp_rs', '');
			$this->data['email_rs'] = $this->Setting_model->get('email_rs', '');
			$this->data['website_rs'] = $this->Setting_model->get('website_rs', '');
		}
		else
		{
			$this->data['nama_rs'] = 'SIMRS';
			$this->data['alamat_rs'] = '';
			$this->data['kota_rs'] = '';
			$this->data['telp_rs'] = '';
			$this->data['email_rs'] = '';
			$this->data['website_rs'] = '';
		}
	}

	private function _table_exists($table)
	{
		$q = $this->db->query("SELECT EXISTS (SELECT 1 FROM information_schema.tables WHERE table_schema = 'public' AND table_name = '$table') AS exists");
		$r = $q->row();
		return $r && ! empty($r->exists);
	}

	private function _load_perms()
	{
		if ($this->_perms === NULL)
		{
			if ( ! $this->_table_exists('permissions'))
			{
				$this->_perms = [];
				return $this->_perms;
			}
			if ($this->role === 'admin')
			{
				$all = $this->db->select('kode')->get('permissions')->result();
				$this->_perms = array_map(function($r) { return $r->kode; }, $all);
			}
			else
			{
				$this->load->model('Permission_model');
				$this->_perms = $this->Permission_model->get_permissions_by_role($this->role_id);
			}
		}
		return $this->_perms;
	}

	protected function render($view, $layout = 'layouts/template')
	{
		$this->data['content'] = $this->load->view($view, $this->data, TRUE);
		$this->load->view($layout, $this->data);
	}

	protected function flash_success($msg)
	{
		$this->session->set_flashdata('success', $msg);
	}

	protected function flash_error($msg)
	{
		$this->session->set_flashdata('error', $msg);
	}

	protected function role_check($allowed)
	{
		if ( ! in_array($this->role, $allowed))
		{
			$this->flash_error('Akses ditolak');
			redirect('dashboard');
		}
	}

	public function has_permission($kode)
	{
		return in_array($kode, $this->_load_perms());
	}
}
