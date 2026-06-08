<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin', 'manajemen', 'kasir']);
		$this->load->model('Laporan_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Laporan';
		$start = $this->input->get('start_date') ?: date('Y-m-01');
		$end   = $this->input->get('end_date')   ?: date('Y-m-d');

		if ($this->input->get('filter'))
		{
			$this->data['pendapatan'] = $this->Laporan_model->pendapatan($start, $end);
			$this->data['kunjungan'] = $this->Laporan_model->kunjungan_per_poli($start, $end);
			$this->data['diagnosis'] = $this->Laporan_model->diagnosis_terbanyak($start, $end);
		}

		$this->data['stok_menipis'] = $this->Laporan_model->stok_menipis();
		$this->data['start_date'] = $start;
		$this->data['end_date'] = $end;
		$this->render('laporan/index');
	}

	public function pdf()
	{
		$start = $this->input->get('start_date') ?: date('Y-m-01');
		$end   = $this->input->get('end_date')   ?: date('Y-m-d');

		$data['pendapatan'] = $this->Laporan_model->pendapatan($start, $end);
		$data['kunjungan'] = $this->Laporan_model->kunjungan_per_poli($start, $end);
		$data['diagnosis'] = $this->Laporan_model->diagnosis_terbanyak($start, $end);
		$data['stok_menipis'] = $this->Laporan_model->stok_menipis();
		$data['start_date'] = $start;
		$data['end_date'] = $end;

		$data = array_merge($this->data, $data);

		$this->load->library('Pdf');
		$html = $this->load->view('laporan/laporan_pdf', $data, TRUE);

		$this->pdf->load_html($html, ['paper' => 'A4', 'orientation' => 'portrait']);
		$this->pdf->render();
		$this->pdf->output('LAPORAN_' . $start . '_' . $end . '.pdf', 'I');
	}
}
