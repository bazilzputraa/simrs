<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Laporan_model extends CI_Model
{
	public function pendapatan($start, $end)
	{
		$sql = "SELECT DATE(tgl_bayar) as tgl, COUNT(*) as jumlah_transaksi,
			COALESCE(SUM(grand_total), 0) as total
			FROM pembayaran
			WHERE status = 'lunas'
			AND DATE(tgl_bayar) BETWEEN ? AND ?
			GROUP BY DATE(tgl_bayar)
			ORDER BY tgl";
		return $this->db->query($sql, [$start, $end])->result();
	}

	public function kunjungan($start, $end)
	{
		$sql = "SELECT DATE(tgl_daftar) as tgl, poli.nama as poli_nama,
			COUNT(*) as jumlah
			FROM pendaftaran
			JOIN poli ON pendaftaran.poli_id = poli.id
			WHERE DATE(tgl_daftar) BETWEEN ? AND ?
			GROUP BY DATE(tgl_daftar), poli.nama
			ORDER BY tgl, poli_nama";
		return $this->db->query($sql, [$start, $end])->result();
	}

	public function kunjungan_per_poli($start, $end)
	{
		$sql = "SELECT poli.nama, COUNT(*) as jumlah
			FROM pendaftaran
			JOIN poli ON pendaftaran.poli_id = poli.id
			WHERE DATE(tgl_daftar) BETWEEN ? AND ?
			GROUP BY poli.nama
			ORDER BY jumlah DESC";
		return $this->db->query($sql, [$start, $end])->result();
	}

	public function diagnosis_terbanyak($start, $end)
	{
		$sql = "SELECT diagnosa.kode_icd, diagnosa.nama, COUNT(*) as jumlah
			FROM rekam_medis
			JOIN diagnosa ON rekam_medis.diagnosa_utama_id = diagnosa.id
			WHERE tgl_periksa BETWEEN ? AND ?
			GROUP BY diagnosa.id, diagnosa.kode_icd, diagnosa.nama
			ORDER BY jumlah DESC
			LIMIT 10";
		return $this->db->query($sql, [$start, $end])->result();
	}

	public function stok_menipis()
	{
		return $this->db->where('stok <= stok_minimal', NULL, FALSE)
			->where('status', TRUE)
			->order_by('stok ASC')
			->get('obat')->result();
	}

	public function total_pasien()
	{
		return $this->db->count_all('pasien');
	}

	public function total_dokter()
	{
		return $this->db->where('status', TRUE)->count_all_results('dokter');
	}
}
