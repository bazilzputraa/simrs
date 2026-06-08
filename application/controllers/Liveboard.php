<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'core/Public_Controller.php';

class Liveboard extends Public_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Pendaftaran_model');
		$this->load->model('Poli_model');
	}

	public function index()
	{
		$this->data['poli'] = $this->Poli_model->get_all();
		$this->load->view('liveboard/index', $this->data);
	}

	public function data()
	{
		$antrean = $this->Pendaftaran_model->get_all_antrean();

		$per_poli = [];
		foreach ($antrean as $a)
		{
			$pid = $a->poli_id;
			if ( ! isset($per_poli[$pid]))
			{
				$per_poli[$pid] = [
					'nama'   => $a->poli_nama,
					'antrean' => []
				];
			}
			$per_poli[$pid]['antrean'][] = [
				'no_antrean'  => $a->no_antrean,
				'pasien'      => $a->pasien_nama,
				'poli_id'     => $a->poli_id,
				'status'      => $a->status,
				'panggilan_ke' => (int)$a->panggilan_ke,
				'id'          => $a->id
			];
		}

		header('Content-Type: application/json');
		echo json_encode([
			'now'     => date('H:i:s'),
			'per_poli' => $per_poli
		]);
	}
}
