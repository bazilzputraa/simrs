<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Konsultasi_model extends CI_Model
{
	public function get_by_pasien($pasien_id, $limit = 20)
	{
		$sql = "SELECT k.*, d.nama as dokter_nama, d.spesialisasi
			FROM konsultasi k
			JOIN dokter d ON k.dokter_id = d.id
			WHERE k.pasien_id = ?
			ORDER BY k.tgl_kirim DESC
			LIMIT ?";
		return $this->db->query($sql, [$pasien_id, $limit])->result();
	}

	public function get_by_dokter($dokter_id, $limit = 20)
	{
		$sql = "SELECT k.*, p.nama as pasien_nama, p.no_rm
			FROM konsultasi k
			JOIN pasien p ON k.pasien_id = p.id
			WHERE k.dokter_id = ?
			ORDER BY k.tgl_kirim DESC
			LIMIT ?";
		return $this->db->query($sql, [$dokter_id, $limit])->result();
	}

	public function get_by_id($id)
	{
		$sql = "SELECT k.*, p.nama as pasien_nama, d.nama as dokter_nama
			FROM konsultasi k
			JOIN pasien p ON k.pasien_id = p.id
			JOIN dokter d ON k.dokter_id = d.id
			WHERE k.id = ?";
		return $this->db->query($sql, [$id])->row();
	}

	public function count_belum_dibaca($dokter_id)
	{
		$sql = "SELECT COUNT(*) as jumlah FROM konsultasi
			WHERE dokter_id = ? AND status = 'menunggu'";
		return $this->db->query($sql, [$dokter_id])->row()->jumlah;
	}

	public function insert($data)
	{
		$this->db->insert('konsultasi', $data);
		return $this->db->insert_id();
	}

	public function balas($id, $balasan)
	{
		$this->db->set('balasan', $balasan);
		$this->db->set('status', 'dibalas');
		$this->db->set('tgl_balas', date('Y-m-d H:i:s'));
		$this->db->set('balasan_pasien', NULL);
		$this->db->set('tgl_balas_pasien', NULL);
		$this->db->where('id', $id);
		$this->db->update('konsultasi');
	}

	public function balas_pasien($id, $pesan)
	{
		$this->db->set('balasan_pasien', $pesan);
		$this->db->set('tgl_balas_pasien', date('Y-m-d H:i:s'));
		$this->db->set('status', 'menunggu');
		$this->db->set('balasan', NULL);
		$this->db->set('tgl_balas', NULL);
		$this->db->where('id', $id);
		$this->db->update('konsultasi');
	}
}
