<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Radiologi_model extends CI_Model
{
	public function get_all_hasil($limit = 100)
	{
		$sql = "SELECT h.*, r.kode as rad_kode, r.nama as rad_nama,
			ps.nama as pasien_nama, ps.no_rm,
			u.username as petugas_nama
			FROM hasil_radiologi h
			JOIN radiologi r ON h.radiologi_id = r.id
			JOIN rekam_medis rm ON h.rekam_medis_id = rm.id
			JOIN pasien ps ON rm.pasien_id = ps.id
			LEFT JOIN users u ON h.petugas_id = u.id
			ORDER BY h.created_at DESC
			LIMIT ?";
		return $this->db->query($sql, [$limit])->result();
	}

	public function get_hasil_by_rm($rekam_medis_id)
	{
		$sql = "SELECT h.*, r.kode as rad_kode, r.nama as rad_nama,
			u.username as petugas_nama
			FROM hasil_radiologi h
			JOIN radiologi r ON h.radiologi_id = r.id
			LEFT JOIN users u ON h.petugas_id = u.id
			WHERE h.rekam_medis_id = ?
			ORDER BY r.nama";
		return $this->db->query($sql, [$rekam_medis_id])->result();
	}

	public function get_by_id($id)
	{
		$sql = "SELECT h.*, r.nama as rad_nama
			FROM hasil_radiologi h
			JOIN radiologi r ON h.radiologi_id = r.id
			WHERE h.id = ?";
		return $this->db->query($sql, [$id])->row();
	}

	public function get_pemeriksaan()
	{
		return $this->db->get_where('radiologi', ['status' => TRUE])->result();
	}

	public function get_hasil_by_pasien($pasien_id, $limit = 10)
	{
		$sql = "SELECT h.*, r.nama as rad_nama,
			rm.tgl_periksa, d.nama as dokter_nama
			FROM hasil_radiologi h
			JOIN radiologi r ON h.radiologi_id = r.id
			JOIN rekam_medis rm ON h.rekam_medis_id = rm.id
			JOIN dokter d ON rm.dokter_id = d.id
			WHERE rm.pasien_id = ?
			ORDER BY h.created_at DESC
			LIMIT ?";
		return $this->db->query($sql, [$pasien_id, $limit])->result();
	}

	public function insert($data)
	{
		$this->db->insert('hasil_radiologi', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id)->update('hasil_radiologi', $data);
	}
}
