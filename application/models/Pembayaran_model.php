<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Pembayaran_model extends CI_Model
{
	public function get_all()
	{
		$this->db->select('pembayaran.*, pasien.nama as pasien_nama, pasien.no_rm');
		$this->db->join('pasien', 'pembayaran.pasien_id = pasien.id');
		return $this->db->order_by('pembayaran.tgl_bayar DESC')->get('pembayaran')->result();
	}

	public function get_by_id($id)
	{
		$this->db->select('pembayaran.*, pasien.nama as pasien_nama, pasien.no_rm,
			pasien.alamat, pendaftaran.no_registrasi');
		$this->db->join('pasien', 'pembayaran.pasien_id = pasien.id');
		$this->db->join('pendaftaran', 'pembayaran.pendaftaran_id = pendaftaran.id', 'left');
		return $this->db->get_where('pembayaran', ['pembayaran.id' => $id])->row();
	}

	public function get_detail($pembayaran_id)
	{
		return $this->db->get_where('detail_pembayaran', ['pembayaran_id' => $pembayaran_id])->result();
	}

	public function get_last_invoice($tgl)
	{
		$this->db->select_max('no_invoice');
		$this->db->like('no_invoice', 'INV-' . $tgl, 'after');
		return $this->db->get('pembayaran')->row()->no_invoice;
	}

	public function get_by_pendaftaran($pendaftaran_id)
	{
		return $this->db->get_where('pembayaran', ['pendaftaran_id' => $pendaftaran_id])->row();
	}

	public function insert($data)
	{
		$this->db->insert('pembayaran', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id)->update('pembayaran', $data);
	}

	public function insert_detail($data)
	{
		$this->db->insert('detail_pembayaran', $data);
	}

	public function delete_detail($pembayaran_id)
	{
		$this->db->where('pembayaran_id', $pembayaran_id)->delete('detail_pembayaran');
	}

	public function total_hari_ini()
	{
		$this->db->select('COALESCE(SUM(grand_total), 0) as total');
		$this->db->where('DATE(tgl_bayar)', date('Y-m-d'));
		$this->db->where('status', 'lunas');
		return $this->db->get('pembayaran')->row()->total;
	}

	public function get_by_pasien($pasien_id, $limit = 10)
	{
		$this->db->select('pembayaran.*, pendaftaran.no_registrasi');
		$this->db->join('pendaftaran', 'pembayaran.pendaftaran_id = pendaftaran.id', 'left');
		return $this->db->where('pembayaran.pasien_id', $pasien_id)
			->order_by('pembayaran.tgl_bayar DESC')
			->limit($limit)
			->get('pembayaran')->result();
	}

	public function count_by_pasien($pasien_id)
	{
		return $this->db->where('pasien_id', $pasien_id)->count_all_results('pembayaran');
	}

	public function total_lunas_by_pasien($pasien_id)
	{
		$this->db->select('COALESCE(SUM(grand_total), 0) as total');
		$this->db->where('pasien_id', $pasien_id);
		$this->db->where('status', 'lunas');
		return $this->db->get('pembayaran')->row()->total;
	}
}
