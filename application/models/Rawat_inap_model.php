<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Rawat_inap_model extends CI_Model
{
	public function get_all_aktif()
	{
		$sql = "SELECT r.*, ps.nama as pasien_nama, ps.no_rm,
			rg.nama as ruangan_nama, tk.kode as tt_kode,
			pf.no_registrasi, d.nama as dokter_nama,
			AGE(CURRENT_TIMESTAMP, r.tgl_masuk) as lama_rawat
			FROM rawat_inap r
			JOIN pasien ps ON r.pasien_id = ps.id
			JOIN ruangan rg ON r.ruangan_id = rg.id
			JOIN tempat_tidur tk ON r.tempat_tidur_id = tk.id
			LEFT JOIN pendaftaran pf ON r.pendaftaran_id = pf.id
			LEFT JOIN dokter d ON pf.dokter_id = d.id
			WHERE r.status = 'rawat'
			ORDER BY r.tgl_masuk DESC";
		return $this->db->query($sql)->result();
	}

	public function get_all_riwayat()
	{
		$sql = "SELECT r.*, ps.nama as pasien_nama, ps.no_rm,
			rg.nama as ruangan_nama, tk.kode as tt_kode,
			pf.no_registrasi
			FROM rawat_inap r
			JOIN pasien ps ON r.pasien_id = ps.id
			JOIN ruangan rg ON r.ruangan_id = rg.id
			JOIN tempat_tidur tk ON r.tempat_tidur_id = tk.id
			LEFT JOIN pendaftaran pf ON r.pendaftaran_id = pf.id
			WHERE r.status IN ('keluar', 'pindah')
			ORDER BY r.tgl_keluar DESC
			LIMIT 50";
		return $this->db->query($sql)->result();
	}

	public function get_by_id($id)
	{
		$sql = "SELECT r.*, ps.nama as pasien_nama, ps.no_rm, ps.nik,
			ps.tanggal_lahir, ps.jenis_kelamin, ps.alamat,
			rg.nama as ruangan_nama, rg.kelas, rg.tarif,
			tk.kode as tt_kode, pf.no_registrasi, pf.keluhan,
			d.nama as dokter_nama
			FROM rawat_inap r
			JOIN pasien ps ON r.pasien_id = ps.id
			JOIN ruangan rg ON r.ruangan_id = rg.id
			JOIN tempat_tidur tk ON r.tempat_tidur_id = tk.id
			LEFT JOIN pendaftaran pf ON r.pendaftaran_id = pf.id
			LEFT JOIN dokter d ON pf.dokter_id = d.id
			WHERE r.id = ?";
		return $this->db->query($sql, [$id])->row();
	}

	public function get_by_pendaftaran($pendaftaran_id)
	{
		return $this->db->get_where('rawat_inap', ['pendaftaran_id' => $pendaftaran_id])->row();
	}

	public function get_catatan($rawat_inap_id)
	{
		$sql = "SELECT c.*, u.username as petugas_nama
			FROM catatan_perawat c
			LEFT JOIN users u ON c.petugas_id = u.id
			WHERE c.rawat_inap_id = ?
			ORDER BY c.created_at DESC";
		return $this->db->query($sql, [$rawat_inap_id])->result();
	}

	public function insert($data)
	{
		$this->db->insert('rawat_inap', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id)->update('rawat_inap', $data);
	}

	public function insert_catatan($data)
	{
		$this->db->insert('catatan_perawat', $data);
	}

	public function count_aktif()
	{
		return $this->db->where('status', 'rawat')->count_all_results('rawat_inap');
	}

	public function get_by_pasien($pasien_id, $limit = 10)
	{
		$sql = "SELECT r.*, rg.nama as ruangan_nama, tk.kode as tt_kode,
			AGE(CASE WHEN r.status = 'rawat' THEN CURRENT_TIMESTAMP ELSE r.tgl_keluar END, r.tgl_masuk) as lama_rawat
			FROM rawat_inap r
			JOIN ruangan rg ON r.ruangan_id = rg.id
			JOIN tempat_tidur tk ON r.tempat_tidur_id = tk.id
			WHERE r.pasien_id = ?
			ORDER BY r.tgl_masuk DESC
			LIMIT ?";
		return $this->db->query($sql, [$pasien_id, $limit])->result();
	}
}
