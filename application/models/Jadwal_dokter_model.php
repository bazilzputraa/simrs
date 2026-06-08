<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Jadwal_dokter_model extends CI_Model
{
	public function get_all()
	{
		$sql = "SELECT j.*, d.nama as dokter_nama, d.kode as dokter_kode,
			poli.nama as poli_nama
			FROM dokter_jadwal j
			JOIN dokter d ON j.dokter_id = d.id
			LEFT JOIN poli ON j.poli_id = poli.id
			ORDER BY j.hari, j.jam_mulai";
		return $this->db->query($sql)->result();
	}

	public function get_by_id($id)
	{
		$sql = "SELECT j.*, d.nama as dokter_nama, d.kode as dokter_kode
			FROM dokter_jadwal j
			JOIN dokter d ON j.dokter_id = d.id
			WHERE j.id = ?";
		return $this->db->query($sql, [$id])->row();
	}

	public function get_by_dokter($dokter_id)
	{
		return $this->db->order_by('hari, jam_mulai')
			->get_where('dokter_jadwal', ['dokter_id' => $dokter_id])->result();
	}

	public function get_by_hari($hari, $poli_id = NULL)
	{
		if ($poli_id) $this->db->where('j.poli_id', $poli_id);
		$sql = "SELECT j.*, d.nama as dokter_nama, d.kode as dokter_kode
			FROM dokter_jadwal j
			JOIN dokter d ON j.dokter_id = d.id
			WHERE j.hari = ? AND j.status = TRUE
			ORDER BY j.jam_mulai";
		return $this->db->query($sql, [$hari])->result();
	}

	public function get_hari_today()
	{
		$hari_map = [
			'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
			'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu',
			'Sunday' => 'Minggu'
		];
		return $hari_map[date('l')] ?? 'Senin';
	}

	public function insert($data)
	{
		$this->db->insert('dokter_jadwal', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id)->update('dokter_jadwal', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id)->delete('dokter_jadwal');
	}
}
