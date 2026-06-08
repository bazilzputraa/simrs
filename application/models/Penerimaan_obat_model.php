<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Penerimaan_obat_model extends CI_Model
{
	public function get_all()
	{
		$this->db->select('penerimaan_obat.*, supplier.nama as supplier_nama');
		$this->db->join('supplier', 'penerimaan_obat.supplier_id = supplier.id', 'left');
		return $this->db->order_by('penerimaan_obat.tgl_terima DESC, penerimaan_obat.id DESC')
			->get('penerimaan_obat')->result();
	}

	public function get_by_id($id)
	{
		$this->db->select('penerimaan_obat.*, supplier.nama as supplier_nama');
		$this->db->join('supplier', 'penerimaan_obat.supplier_id = supplier.id', 'left');
		return $this->db->get_where('penerimaan_obat', ['penerimaan_obat.id' => $id])->row();
	}

	public function get_detail($penerimaan_id)
	{
		$this->db->select('detail_penerimaan_obat.*, obat.nama as obat_nama, obat.kode as obat_kode, obat.satuan');
		$this->db->join('obat', 'detail_penerimaan_obat.obat_id = obat.id');
		return $this->db->where('penerimaan_id', $penerimaan_id)
			->get('detail_penerimaan_obat')->result();
	}

	public function get_last_kode($tgl)
	{
		$this->db->select_max('kode');
		$this->db->like('kode', 'PO-' . $tgl, 'after');
		return $this->db->get('penerimaan_obat')->row()->kode;
	}

	public function insert($data)
	{
		$this->db->insert('penerimaan_obat', $data);
		return $this->db->insert_id();
	}

	public function insert_detail($data)
	{
		$this->db->insert('detail_penerimaan_obat', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id)->delete('penerimaan_obat');
	}

	// ── Supplier ──

	public function get_all_supplier()
	{
		return $this->db->order_by('nama')->get('supplier')->result();
	}

	public function get_supplier($id)
	{
		return $this->db->get_where('supplier', ['id' => $id])->row();
	}

	public function insert_supplier($data)
	{
		$this->db->insert('supplier', $data);
		return $this->db->insert_id();
	}

	public function update_supplier($id, $data)
	{
		$this->db->where('id', $id)->update('supplier', $data);
	}

	public function delete_supplier($id)
	{
		$this->db->where('id', $id)->delete('supplier');
	}
}
