<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Pendaftaran_model extends CI_Model
{
	public function get_all()
	{
		$this->db->select('pendaftaran.*, pasien.nama as pasien_nama, pasien.no_rm,
			poli.nama as poli_nama, dokter.nama as dokter_nama');
		$this->db->join('pasien', 'pendaftaran.pasien_id = pasien.id');
		$this->db->join('poli', 'pendaftaran.poli_id = poli.id', 'left');
		$this->db->join('dokter', 'pendaftaran.dokter_id = dokter.id', 'left');
		return $this->db->order_by('pendaftaran.tgl_daftar DESC')->get('pendaftaran')->result();
	}

	public function get_by_id($id)
	{
		$this->db->select('pendaftaran.*, pasien.nama as pasien_nama, pasien.no_rm, pasien.nik,
			pasien.tanggal_lahir, pasien.jenis_kelamin, pasien.alamat, pasien.no_telp, pasien.asuransi,
			poli.nama as poli_nama, poli.kode as poli_kode,
			dokter.nama as dokter_nama');
		$this->db->join('pasien', 'pendaftaran.pasien_id = pasien.id');
		$this->db->join('poli', 'pendaftaran.poli_id = poli.id', 'left');
		$this->db->join('dokter', 'pendaftaran.dokter_id = dokter.id', 'left');
		return $this->db->get_where('pendaftaran', ['pendaftaran.id' => $id])->row();
	}

	public function get_by_status($status)
	{
		$this->db->select('pendaftaran.*, pasien.nama as pasien_nama, pasien.no_rm,
			poli.nama as poli_nama');
		$this->db->join('pasien', 'pendaftaran.pasien_id = pasien.id');
		$this->db->join('poli', 'pendaftaran.poli_id = poli.id', 'left');
		return $this->db->get_where('pendaftaran', ['pendaftaran.status' => $status])->result();
	}

	public function get_last_reg($tgl)
	{
		$this->db->select_max('no_registrasi');
		$this->db->like('no_registrasi', 'REG-' . $tgl, 'after');
		return $this->db->get('pendaftaran')->row()->no_registrasi;
	}

	public function insert($data)
	{
		$this->db->insert('pendaftaran', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id)->update('pendaftaran', $data);
	}

	public function count_by_status($status)
	{
		return $this->db->where('status', $status)->count_all_results('pendaftaran');
	}

	public function count_today()
	{
		return $this->db->where('DATE(tgl_daftar)', date('Y-m-d'))->count_all_results('pendaftaran');
	}

	public function get_by_pasien($pasien_id, $limit = 10)
	{
		$this->db->select('pendaftaran.*, poli.nama as poli_nama, dokter.nama as dokter_nama');
		$this->db->join('poli', 'pendaftaran.poli_id = poli.id', 'left');
		$this->db->join('dokter', 'pendaftaran.dokter_id = dokter.id', 'left');
		return $this->db->where('pendaftaran.pasien_id', $pasien_id)
			->order_by('pendaftaran.tgl_daftar DESC')
			->limit($limit)
			->get('pendaftaran')->result();
	}

	public function count_by_pasien($pasien_id)
	{
		return $this->db->where('pasien_id', $pasien_id)->count_all_results('pendaftaran');
	}

	// ── Queue (Liveboard) methods ──

	public function get_last_antrean($tgl, $poli_id)
	{
		$this->db->select('no_antrean');
		$this->db->where('DATE(tgl_daftar)', $tgl);
		$this->db->where('poli_id', $poli_id);
		$this->db->where('no_antrean IS NOT NULL');
		$this->db->order_by('id', 'DESC');
		$this->db->limit(1);
		$q = $this->db->get('pendaftaran');
		return $q->num_rows() ? $q->row()->no_antrean : NULL;
	}

	public function get_antrean_by_poli($poli_id, $limit = 50)
	{
		$this->db->select('pendaftaran.*, pasien.nama as pasien_nama');
		$this->db->join('pasien', 'pendaftaran.pasien_id = pasien.id');
		$this->db->where('pendaftaran.poli_id', $poli_id);
		$this->db->where_in('pendaftaran.status', ['menunggu', 'dipanggil']);
		$this->db->where('DATE(pendaftaran.tgl_daftar)', date('Y-m-d'));
		$this->db->order_by('pendaftaran.no_antrean ASC');
		return $this->db->limit($limit)->get('pendaftaran')->result();
	}

	public function get_all_antrean($limit = 100)
	{
		$this->db->select('pendaftaran.*, pasien.nama as pasien_nama, poli.nama as poli_nama, poli.kode as poli_kode');
		$this->db->join('pasien', 'pendaftaran.pasien_id = pasien.id');
		$this->db->join('poli', 'pendaftaran.poli_id = poli.id', 'left');
		$this->db->where_in('pendaftaran.status', ['menunggu', 'dipanggil']);
		$this->db->where('DATE(pendaftaran.tgl_daftar)', date('Y-m-d'));
		$this->db->order_by('pendaftaran.poli_id, pendaftaran.no_antrean ASC');
		return $this->db->limit($limit)->get('pendaftaran')->result();
	}

	public function count_by_periode($start, $end)
	{
		$sql = "SELECT DATE(tgl_daftar) as tgl, COUNT(*) as jumlah
			FROM pendaftaran
			WHERE DATE(tgl_daftar) BETWEEN ? AND ?
			GROUP BY DATE(tgl_daftar)
			ORDER BY tgl";
		return $this->db->query($sql, [$start, $end])->result();
	}

	public function count_by_poli_today()
	{
		$sql = "SELECT poli.nama, COUNT(*) as jumlah
			FROM pendaftaran
			JOIN poli ON pendaftaran.poli_id = poli.id
			WHERE DATE(pendaftaran.tgl_daftar) = CURRENT_DATE
			GROUP BY poli.nama
			ORDER BY jumlah DESC";
		return $this->db->query($sql)->result();
	}

	public function count_by_status_all()
	{
		$sql = "SELECT status, COUNT(*) as jumlah
			FROM pendaftaran
			WHERE DATE(tgl_daftar) = CURRENT_DATE
			GROUP BY status";
		return $this->db->query($sql)->result();
	}

	public function hitung_antrean($poli_id = NULL)
	{
		if ($poli_id) $this->db->where('poli_id', $poli_id);
		$this->db->where_in('status', ['menunggu']);
		$this->db->where('DATE(tgl_daftar)', date('Y-m-d'));
		return $this->db->count_all_results('pendaftaran');
	}

	public function panggil($id)
	{
		$this->db->set('status', 'dipanggil');
		$this->db->set('panggilan_ke', 'COALESCE(panggilan_ke, 0) + 1', FALSE);
		$this->db->set('panggilan_terakhir', date('Y-m-d H:i:s'));
		$this->db->where('id', $id);
		$this->db->update('pendaftaran');
	}

	public function lewati($id)
	{
		$this->db->set('status', 'menunggu');
		$this->db->set('panggilan_ke', 0);
		$this->db->where('id', $id);
		$this->db->update('pendaftaran');
	}
}
