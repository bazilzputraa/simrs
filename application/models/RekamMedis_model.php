<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class RekamMedis_model extends CI_Model
{
	public function get_all()
	{
		$this->db->select('rekam_medis.*, pasien.nama as pasien_nama, pasien.no_rm,
			dokter.nama as dokter_nama');
		$this->db->join('pasien', 'rekam_medis.pasien_id = pasien.id');
		$this->db->join('dokter', 'rekam_medis.dokter_id = dokter.id');
		return $this->db->order_by('rekam_medis.tgl_periksa DESC')->get('rekam_medis')->result();
	}

	public function get_by_id($id)
	{
		$this->db->select('rekam_medis.*, pasien.nama as pasien_nama, pasien.no_rm, pasien.tanggal_lahir,
			pasien.jenis_kelamin, pasien.alamat, pasien.no_telp, pasien.asuransi,
			dokter.nama as dokter_nama, dokter.kode as dokter_kode,
			pendaftaran.keluhan, pendaftaran.no_registrasi,
			pendaftaran.cara_bayar, pendaftaran.cara_masuk,
			poli.nama as poli_nama,
			diagnosa.nama as diagnosa_nama, diagnosa.kode_icd');
		$this->db->join('pasien', 'rekam_medis.pasien_id = pasien.id');
		$this->db->join('dokter', 'rekam_medis.dokter_id = dokter.id');
		$this->db->join('pendaftaran', 'rekam_medis.pendaftaran_id = pendaftaran.id', 'left');
		$this->db->join('poli', 'pendaftaran.poli_id = poli.id', 'left');
		$this->db->join('diagnosa', 'rekam_medis.diagnosa_utama_id = diagnosa.id', 'left');
		return $this->db->get_where('rekam_medis', ['rekam_medis.id' => $id])->row();
	}

	public function get_by_pendaftaran($pendaftaran_id)
	{
		$this->db->select('rekam_medis.*, dokter.nama as dokter_nama');
		$this->db->join('dokter', 'rekam_medis.dokter_id = dokter.id');
		return $this->db->get_where('rekam_medis', ['rekam_medis.pendaftaran_id' => $pendaftaran_id])->row();
	}

	public function get_tindakan($rm_id)
	{
		$this->db->select('rekam_medis_tindakan.*, tindakan.nama as tindakan_nama, tindakan.tarif');
		$this->db->join('tindakan', 'rekam_medis_tindakan.tindakan_id = tindakan.id');
		return $this->db->get_where('rekam_medis_tindakan', ['rekam_medis_id' => $rm_id])->result();
	}

	public function insert($data)
	{
		$this->db->insert('rekam_medis', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id)->update('rekam_medis', $data);
	}

	public function get_by_pasien($pasien_id, $limit = 10)
	{
		$this->db->select('rekam_medis.*, dokter.nama as dokter_nama, diagnosa.nama as diagnosa_nama,
			pendaftaran.keluhan, pendaftaran.no_registrasi');
		$this->db->join('dokter', 'rekam_medis.dokter_id = dokter.id');
		$this->db->join('pendaftaran', 'rekam_medis.pendaftaran_id = pendaftaran.id', 'left');
		$this->db->join('diagnosa', 'rekam_medis.diagnosa_utama_id = diagnosa.id', 'left');
		return $this->db->where('rekam_medis.pasien_id', $pasien_id)
			->order_by('rekam_medis.tgl_periksa DESC')
			->limit($limit)
			->get('rekam_medis')->result();
	}

	public function count_by_pasien($pasien_id)
	{
		return $this->db->where('pasien_id', $pasien_id)->count_all_results('rekam_medis');
	}

	public function insert_tindakan($data)
	{
		$this->db->insert('rekam_medis_tindakan', $data);
	}

	public function delete_tindakan($id)
	{
		$this->db->where('id', $id)->delete('rekam_medis_tindakan');
	}
}
