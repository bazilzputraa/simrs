<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Public_Controller extends CI_Controller
{
	public $data = array();

	public function __construct()
	{
		parent::__construct();

		if ($this->_table_exists('setting'))
		{
			$this->load->model('Setting_model');
			$this->data['nama_rs']    = $this->Setting_model->get('nama_rs', 'SIMRS');
			$this->data['alamat_rs']  = $this->Setting_model->get('alamat_rs', '');
			$this->data['kota_rs']    = $this->Setting_model->get('kota_rs', '');
			$this->data['telp_rs']    = $this->Setting_model->get('telp_rs', '');
			$this->data['email_rs']   = $this->Setting_model->get('email_rs', '');
			$this->data['website_rs'] = $this->Setting_model->get('website_rs', '');
		}
		else
		{
			$this->data['nama_rs']    = 'SIMRS';
			$this->data['alamat_rs']  = '';
			$this->data['kota_rs']    = '';
			$this->data['telp_rs']    = '';
			$this->data['email_rs']   = '';
			$this->data['website_rs'] = '';
		}
	}

	private function _table_exists($table)
	{
		$q = $this->db->query("SELECT EXISTS (SELECT 1 FROM information_schema.tables WHERE table_schema = 'public' AND table_name = '$table') AS exists");
		$r = $q->row();
		return $r && ! empty($r->exists);
	}
}
