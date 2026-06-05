<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Resep_model extends CI_Model
{
	public function get_all()
	{
		$this->db->select('resep.*, pasien.nama as pasien_nama, dokter.nama as dokter_nama');
		$this->db->join('rekam_medis', 'resep.rekam_medis_id = rekam_medis.id');
		$this->db->join('pasien', 'rekam_medis.pasien_id = pasien.id');
		$this->db->join('dokter', 'resep.dokter_id = dokter.id');
		return $this->db->order_by('resep.tgl_resep DESC')->get('resep')->result();
	}

	public function get_by_id($id)
	{
		$this->db->select('resep.*, rekam_medis.pasien_id, pasien.nama as pasien_nama, pasien.no_rm,
			dokter.nama as dokter_nama');
		$this->db->join('rekam_medis', 'resep.rekam_medis_id = rekam_medis.id');
		$this->db->join('pasien', 'rekam_medis.pasien_id = pasien.id');
		$this->db->join('dokter', 'resep.dokter_id = dokter.id');
		return $this->db->get_where('resep', ['resep.id' => $id])->row();
	}

	public function get_detail($resep_id)
	{
		$this->db->select('detail_resep.*, obat.nama as obat_nama, obat.harga_jual');
		$this->db->join('obat', 'detail_resep.obat_id = obat.id');
		return $this->db->get_where('detail_resep', ['resep_id' => $resep_id])->result();
	}

	public function get_by_rm($rm_id)
	{
		return $this->db->get_where('resep', ['rekam_medis_id' => $rm_id])->result();
	}

	public function get_by_pasien($pasien_id, $limit = 10)
	{
		$this->db->select('resep.*, dokter.nama as dokter_nama, rekam_medis.tgl_periksa');
		$this->db->join('rekam_medis', 'resep.rekam_medis_id = rekam_medis.id');
		$this->db->join('dokter', 'resep.dokter_id = dokter.id');
		return $this->db->where('rekam_medis.pasien_id', $pasien_id)
			->order_by('resep.tgl_resep DESC')
			->limit($limit)
			->get('resep')->result();
	}

	public function count_by_pasien($pasien_id)
	{
		$this->db->join('rekam_medis', 'resep.rekam_medis_id = rekam_medis.id');
		return $this->db->where('rekam_medis.pasien_id', $pasien_id)->count_all_results('resep');
	}

	public function get_last_kode($tgl)
	{
		$this->db->select_max('kode');
		$this->db->like('kode', 'RCP-' . $tgl, 'after');
		return $this->db->get('resep')->row()->kode;
	}

	public function insert($data)
	{
		$this->db->insert('resep', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id)->update('resep', $data);
	}

	public function insert_detail($data)
	{
		$this->db->insert('detail_resep', $data);
	}

	public function delete_detail($resep_id)
	{
		$this->db->where('resep_id', $resep_id)->delete('detail_resep');
	}
}
