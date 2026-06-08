<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'core/Public_Controller.php';

class Pasien_portal extends Public_Controller
{
	private $_pasien_id;

	public function __construct()
	{
		parent::__construct();
		if ( ! $this->session->userdata('pasien_logged_in'))
		{
			redirect('auth/login_pasien');
		}
		$this->_pasien_id = $this->session->userdata('pasien_id');
		$this->load->model('Pasien_model');
		$this->load->model('Pendaftaran_model');
		$this->load->model('RekamMedis_model');
		$this->load->model('Resep_model');
		$this->load->model('Pembayaran_model');
		$this->load->model('Jadwal_dokter_model');
		$this->load->model('Rawat_inap_model');
		$this->load->model('Laborat_model');
		$this->load->model('Radiologi_model');
		$this->load->model('Konsultasi_model');
		$this->load->model('Dokter_model');
	}

	// ── Dashboard ──
	public function index()
	{
		$id = $this->_pasien_id;
		$this->data['pasien'] = $this->Pasien_model->get_by_id($id);
		$this->data['pendaftaran'] = $this->Pendaftaran_model->get_by_pasien($id);
		$this->data['rekam_medis'] = $this->RekamMedis_model->get_by_pasien($id);
		$this->data['resep'] = $this->Resep_model->get_by_pasien($id);
		$this->data['pembayaran'] = $this->Pembayaran_model->get_by_pasien($id);
		$this->data['total_kunjungan'] = $this->Pendaftaran_model->count_by_pasien($id);
		$this->data['total_rm'] = $this->RekamMedis_model->count_by_pasien($id);
		$this->data['total_resep'] = $this->Resep_model->count_by_pasien($id);

		// Jadwal dokter
		$hari_ini = $this->Jadwal_dokter_model->get_hari_today();
		$this->data['jadwal_hari_ini'] = $this->Jadwal_dokter_model->get_by_hari($hari_ini);

		// Antrean aktif hari ini
		$this->data['antrean_aktif'] = $this->db->select('pendaftaran.*, poli.nama as poli_nama')
			->join('poli', 'pendaftaran.poli_id = poli.id', 'left')
			->where('pendaftaran.pasien_id', $id)
			->where('DATE(pendaftaran.tgl_daftar)', date('Y-m-d'))
			->where_in('pendaftaran.status', ['menunggu', 'dipanggil', 'diperiksa'])
			->order_by('pendaftaran.id', 'DESC')
			->limit(1)
			->get('pendaftaran')->row();

		// Rawat inap
		$this->data['rawat_inap'] = $this->Rawat_inap_model->get_by_pasien($id);

		// Lab & Radiologi
		$this->data['hasil_lab'] = $this->Laborat_model->get_hasil_by_pasien($id);
		$this->data['hasil_rad'] = $this->Radiologi_model->get_hasil_by_pasien($id);

		$this->load->view('pasien_portal/index', $this->data);
	}

	// ── Profil ──
	public function profil()
	{
		$this->data['pasien'] = $this->Pasien_model->get_by_id($this->_pasien_id);

		if ($this->input->post())
		{
			$update = [
				'no_telp'  => $this->input->post('no_telp'),
				'email'    => $this->input->post('email'),
				'alamat'   => $this->input->post('alamat'),
				'pekerjaan' => $this->input->post('pekerjaan'),
			];

			if ($this->input->post('password'))
			{
				$update['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
			}

			$this->Pasien_model->update($this->_pasien_id, $update);
			$this->session->set_flashdata('success_profil', 'Profil berhasil diperbarui');
			redirect('pasien_portal/profil');
		}

		$this->load->view('pasien_portal/profil', $this->data);
	}

	// ── Antrean ──
	public function antrean()
	{
		$this->load->model('Poli_model');
		$this->load->model('Pendaftaran_model');
		$this->data['poli'] = $this->Poli_model->get_all();

		// Cek apakah sudah punya antrean aktif hari ini
		$aktif = $this->db->select('pendaftaran.*, poli.nama as poli_nama')
			->join('poli', 'pendaftaran.poli_id = poli.id', 'left')
			->where('pendaftaran.pasien_id', $this->_pasien_id)
			->where('DATE(pendaftaran.tgl_daftar)', date('Y-m-d'))
			->where_in('pendaftaran.status', ['menunggu', 'dipanggil', 'diperiksa'])
			->order_by('pendaftaran.id', 'DESC')
			->limit(1)
			->get('pendaftaran')->row();

		$this->data['antrean_aktif'] = $aktif;
		$this->data['riwayat_antrean'] = $this->Pendaftaran_model->get_by_pasien($this->_pasien_id);

		$this->load->view('pasien_portal/antrean', $this->data);
	}

	public function antrean_ambil()
	{
		$this->load->model('Poli_model');
		$this->load->model('Pendaftaran_model');

		$this->form_validation->set_rules('poli_id', 'Poli', 'required');
		$this->form_validation->set_rules('keluhan', 'Keluhan', 'required|trim');

		if ($this->form_validation->run())
		{
			$pasien = $this->Pasien_model->get_by_id($this->_pasien_id);
			if ( ! $pasien) {
				$this->session->set_flashdata('error', 'Data pasien tidak ditemukan');
				redirect('pasien_portal/antrean');
			}

			$poli_id = $this->input->post('poli_id');
			$poli = $this->Poli_model->get_by_id($poli_id);
			if ( ! $poli) {
				$this->session->set_flashdata('error', 'Poli tidak ditemukan');
				redirect('pasien_portal/antrean');
			}

			$last_antrean = $this->Pendaftaran_model->get_last_antrean(date('Y-m-d'), $poli_id);
			$seq = $last_antrean ? (int)substr($last_antrean, -4) + 1 : 1;
			$prefix = strtoupper(substr($poli->kode ?? 'POL', -3));
			$no_antrean = $prefix . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT);

			$tgl = date('Ymd');
			$last_reg = $this->Pendaftaran_model->get_last_reg($tgl);
			$num = $last_reg ? (int)substr($last_reg, -4) + 1 : 1;

			$data = [
				'no_registrasi' => no_registrasi($num - 1),
				'pasien_id'     => $this->_pasien_id,
				'poli_id'       => $poli_id,
				'dokter_id'     => $this->input->post('dokter_id') ?: NULL,
				'keluhan'       => $this->input->post('keluhan'),
				'cara_masuk'    => 'rawat_jalan',
				'cara_bayar'    => $this->input->post('cara_bayar') ?: 'umum',
				'status'        => 'menunggu',
				'no_antrean'    => $no_antrean
			];

			$this->db->trans_start();
			$daftar_id = $this->Pendaftaran_model->insert($data);
			$this->db->trans_complete();

			$this->session->set_flashdata('success', 'Antrean berhasil diambil dengan nomor <strong>' . $no_antrean . '</strong>');
			redirect('pasien_portal/antrean');
		}

		// Jika validasi gagal
		$this->antrean();
	}

	public function dokter_by_poli()
	{
		$this->load->model('Dokter_model');
		$poli_id = $this->input->get('poli_id');
		$dokter = $this->Dokter_model->get_by_poli($poli_id);
		echo json_encode($dokter);
	}

	// ── Jadwal Dokter ──
	public function jadwal_dokter()
	{
		$this->data['jadwal'] = $this->Jadwal_dokter_model->get_all();
		$this->data['hari_ini'] = $this->Jadwal_dokter_model->get_hari_today();
		$hari_map = [
			'Senin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 4,
			'Jumat' => 5, 'Sabtu' => 6, 'Minggu' => 7
		];
		$this->data['hari_list'] = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
		$this->data['hari_angka'] = $hari_map[$this->data['hari_ini']] ?? 1;
		$this->load->view('pasien_portal/jadwal_dokter', $this->data);
	}

	public function batal_antrean($id)
	{
		$daftar = $this->Pendaftaran_model->get_by_id($id);
		if ( ! $daftar || $daftar->pasien_id != $this->_pasien_id || $daftar->status != 'menunggu')
		{
			$this->session->set_flashdata('error', 'Antrean tidak dapat dibatalkan');
			redirect('pasien_portal');
		}
		$this->Pendaftaran_model->update($id, ['status' => 'batal']);
		$this->session->set_flashdata('success', 'Antrean berhasil dibatalkan');
		redirect('pasien_portal');
	}

	// ── Detail JSON ──
	public function detail_rm($id)
	{
		$rm = $this->RekamMedis_model->get_by_id($id);
		if ( ! $rm || $rm->pasien_id != $this->_pasien_id) {
			return $this->_json_error();
		}
		$tindakan = $this->RekamMedis_model->get_tindakan($id);
		$this->_json([
			'html' => $this->_rm_detail_html($rm, $tindakan)
		]);
	}

	public function detail_resep($id)
	{
		$resep = $this->Resep_model->get_by_id($id);
		if ( ! $resep || $resep->pasien_id != $this->_pasien_id) {
			return $this->_json_error();
		}
		$detail = $this->Resep_model->get_detail($id);
		$this->_json([
			'html' => $this->_resep_detail_html($resep, $detail)
		]);
	}

	public function detail_pembayaran($id)
	{
		$bayar = $this->Pembayaran_model->get_by_id($id);
		if ( ! $bayar || $bayar->pasien_id != $this->_pasien_id) {
			return $this->_json_error();
		}
		$detail = $this->Pembayaran_model->get_detail($id);
		$this->_json([
			'html' => $this->_bayar_detail_html($bayar, $detail)
		]);
	}

	// ── PDF ──
	public function pdf_resep($id)
	{
		$resep = $this->Resep_model->get_by_id($id);
		if ( ! $resep || $resep->pasien_id != $this->_pasien_id) show_404();
		$detail = $this->Resep_model->get_detail($id);
		$html = $this->load->view('pasien_portal/pdf_resep', [
			'resep'  => $resep,
			'detail' => $detail,
			'nama_rs' => $this->data['nama_rs'],
			'alamat_rs' => $this->data['alamat_rs'],
			'telp_rs' => $this->data['telp_rs'],
		], TRUE);
		$this->load->library('Pdf');
		$this->pdf->load_html($html);
		$this->pdf->render();
		$this->pdf->output('Resep-' . $resep->kode . '.pdf', 'D');
	}

	public function pdf_invoice($id)
	{
		$bayar = $this->Pembayaran_model->get_by_id($id);
		if ( ! $bayar || $bayar->pasien_id != $this->_pasien_id) show_404();
		$detail = $this->Pembayaran_model->get_detail($id);
		$html = $this->load->view('pasien_portal/pdf_invoice', [
			'bayar'  => $bayar,
			'detail' => $detail,
			'nama_rs' => $this->data['nama_rs'],
			'alamat_rs' => $this->data['alamat_rs'],
			'telp_rs' => $this->data['telp_rs'],
			'email_rs' => $this->data['email_rs'],
		], TRUE);
		$this->load->library('Pdf');
		$this->pdf->load_html($html);
		$this->pdf->render();
		$this->pdf->output('Invoice-' . $bayar->no_invoice . '.pdf', 'D');
	}

	// ── e-Konsultasi ──
	public function konsultasi()
	{
		$this->data['konsultasi'] = $this->Konsultasi_model->get_by_pasien($this->_pasien_id);
		$this->data['dokter'] = $this->Dokter_model->get_all();
		$this->load->view('pasien_portal/konsultasi', $this->data);
	}

	public function konsultasi_kirim()
	{
		if ($this->input->post())
		{
			$this->form_validation->set_rules('dokter_id', 'Dokter', 'required');
			$this->form_validation->set_rules('pesan', 'Pesan', 'required|trim|min_length[10]');

			if ($this->form_validation->run())
			{
				$this->Konsultasi_model->insert([
					'pasien_id' => $this->_pasien_id,
					'dokter_id' => $this->input->post('dokter_id'),
					'pesan'     => $this->input->post('pesan'),
				]);
				$this->session->set_flashdata('success', 'Pesan berhasil dikirim');
			}
		}
		redirect('pasien_portal/konsultasi');
	}

	public function konsultasi_balas()
	{
		if ($this->input->post())
		{
			$id = $this->input->post('id');
			$k = $this->Konsultasi_model->get_by_id($id);
			if ($k && $k->pasien_id == $this->_pasien_id && $k->status == 'dibalas')
			{
				$this->form_validation->set_rules('pesan', 'Pesan', 'required|trim|min_length[5]');
				if ($this->form_validation->run())
				{
					$this->Konsultasi_model->balas_pasien($id, $this->input->post('pesan'));
					$this->session->set_flashdata('success', 'Balasan berhasil dikirim');
				}
			}
		}
		redirect('pasien_portal/konsultasi');
	}

	// ── Live Status JSON ──
	public function live_status()
	{
		$daftar = $this->db->select('pendaftaran.status, pendaftaran.no_antrean, pendaftaran.panggilan_ke, poli.nama as poli_nama')
			->join('poli', 'pendaftaran.poli_id = poli.id', 'left')
			->where('pendaftaran.pasien_id', $this->_pasien_id)
			->where('DATE(pendaftaran.tgl_daftar)', date('Y-m-d'))
			->order_by('pendaftaran.id', 'DESC')
			->limit(1)
			->get('pendaftaran')->row();

		$this->_json([
			'status'     => $daftar ? $daftar->status : null,
			'no_antrean' => $daftar ? $daftar->no_antrean : null,
			'poli_nama'  => $daftar ? $daftar->poli_nama : null,
		]);
	}

	public function keluar()
	{
		$this->session->unset_userdata(['pasien_logged_in', 'pasien_id', 'pasien_nama', 'pasien_no_rm', 'pasien_nik']);
		redirect('beranda');
	}

	// ── Private helpers ──
	private function _json($data)
	{
		header('Content-Type: application/json');
		echo json_encode($data);
		exit;
	}

	private function _json_error()
	{
		$this->_json(['error' => 'Data tidak ditemukan']);
	}

	private function _rm_detail_html($rm, $tindakan)
	{
		$html = '<table class="table table-sm table-bordered mb-3">';
		$html .= '<tr><td width="140"><strong>No. Registrasi</strong></td><td>' . ($rm->no_registrasi ?? '-') . '</td></tr>';
		$html .= '<tr><td><strong>Tanggal</strong></td><td>' . format_tanggal($rm->tgl_periksa) . '</td></tr>';
		$html .= '<tr><td><strong>Dokter</strong></td><td>' . $rm->dokter_nama . '</td></tr>';
		$html .= '<tr><td><strong>Poli</strong></td><td>' . ($rm->poli_nama ?? '-') . '</td></tr>';
		$html .= '<tr><td><strong>Keluhan</strong></td><td>' . ($rm->keluhan ?? '-') . '</td></tr>';
		$html .= '<tr><td><strong>Diagnosa</strong></td><td>' . ($rm->diagnosa_nama ?? '-') . '</td></tr>';
		$html .= '<tr><td><strong>Cara Bayar</strong></td><td>' . ucfirst($rm->cara_bayar ?? '-') . '</td></tr>';
		$html .= '</table>';

		if ($tindakan) {
			$html .= '<h6 class="fw-semibold mb-2">Tindakan</h6>';
			$html .= '<table class="table table-sm table-bordered mb-0">';
			$html .= '<thead><tr><th>Tindakan</th><th>Tarif</th></tr></thead><tbody>';
			$total = 0;
			foreach ($tindakan as $t) {
				$html .= '<tr><td>' . $t->tindakan_nama . '</td><td>' . format_rupiah($t->tarif) . '</td></tr>';
				$total += $t->tarif;
			}
			$html .= '<tr class="table-active"><td><strong>Total</strong></td><td><strong>' . format_rupiah($total) . '</strong></td></tr>';
			$html .= '</tbody></table>';
		}
		return $html;
	}

	private function _resep_detail_html($resep, $detail)
	{
		$html = '<table class="table table-sm table-bordered mb-3">';
		$html .= '<tr><td width="140"><strong>Kode Resep</strong></td><td>' . $resep->kode . '</td></tr>';
		$html .= '<tr><td><strong>Dokter</strong></td><td>' . $resep->dokter_nama . '</td></tr>';
		$html .= '<tr><td><strong>Tanggal</strong></td><td>' . format_tanggal($resep->tgl_resep) . '</td></tr>';
		$html .= '<tr><td><strong>Status</strong></td><td>' . status_badge($resep->status) . '</td></tr>';
		$html .= '</table>';

		$html .= '<h6 class="fw-semibold mb-2">Detail Obat</h6>';
		$html .= '<table class="table table-sm table-bordered mb-0">';
		$html .= '<thead><tr><th>Obat</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead><tbody>';
		$total = 0;
		foreach ($detail as $d) {
			$sub = $d->jumlah * $d->harga_jual;
			$html .= '<tr><td>' . $d->obat_nama . '</td><td>' . $d->jumlah . '</td><td>' . format_rupiah($d->harga_jual) . '</td><td>' . format_rupiah($sub) . '</td></tr>';
			$total += $sub;
		}
		$html .= '<tr class="table-active"><td colspan="3"><strong>Total</strong></td><td><strong>' . format_rupiah($total) . '</strong></td></tr>';
		$html .= '</tbody></table>';
		return $html;
	}

	private function _bayar_detail_html($bayar, $detail)
	{
		$html = '<table class="table table-sm table-bordered mb-3">';
		$html .= '<tr><td width="140"><strong>Invoice</strong></td><td>' . $bayar->no_invoice . '</td></tr>';
		$html .= '<tr><td><strong>No. Registrasi</strong></td><td>' . ($bayar->no_registrasi ?? '-') . '</td></tr>';
		$html .= '<tr><td><strong>Tanggal</strong></td><td>' . format_tanggal($bayar->tgl_bayar) . '</td></tr>';
		$html .= '<tr><td><strong>Status</strong></td><td>' . status_badge($bayar->status) . '</td></tr>';
		$html .= '</table>';

		$html .= '<h6 class="fw-semibold mb-2">Rincian Biaya</h6>';
		$html .= '<table class="table table-sm table-bordered mb-0">';
		$html .= '<thead><tr><th>Item</th><th>Jumlah</th><th>Subtotal</th></tr></thead><tbody>';
		foreach ($detail as $d) {
			$html .= '<tr><td>' . $d->keterangan . '</td><td>' . $d->jumlah . '</td><td>' . format_rupiah($d->subtotal ?? 0) . '</td></tr>';
		}
		$html .= '<tr class="table-active"><td><strong>Grand Total</strong></td><td></td><td><strong>' . format_rupiah($bayar->grand_total) . '</strong></td></tr>';
		$html .= '</tbody></table>';
		return $html;
	}
}
