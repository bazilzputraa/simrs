<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if ( ! function_exists('format_rupiah'))
{
	function format_rupiah($angka)
	{
		return 'Rp ' . number_format($angka, 0, ',', '.');
	}
}

if ( ! function_exists('format_tanggal'))
{
	function format_tanggal($tgl)
	{
		if (empty($tgl)) return '-';
		$hari = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
		$bulan = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
			'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
		$t = strtotime($tgl);
		return $hari[date('w', $t)] . ', ' . date('j', $t) . ' ' . $bulan[(int)date('m', $t)] . ' ' . date('Y', $t);
	}
}

if ( ! function_exists('format_tanggal_singkat'))
{
	function format_tanggal_singkat($tgl)
	{
		if (empty($tgl)) return '-';
		return date('d/m/Y', strtotime($tgl));
	}
}

if ( ! function_exists('status_badge'))
{
	function status_badge($status)
	{
		$map = array(
			'menunggu'  => 'warning text-dark',
			'dipanggil' => 'primary',
			'diperiksa' => 'info text-dark',
			'selesai'   => 'success',
			'batal'     => 'danger',
			'pending'   => 'warning text-dark',
			'lunas'     => 'success',
			'rawat'     => 'info text-dark',
			'keluar'    => 'secondary',
			'tersedia'  => 'success',
			'terisi'    => 'danger',
			'perbaikan' => 'warning text-dark',
			'aktif'     => 'success',
			'tidak_aktif' => 'danger',
			'ditebus'   => 'primary',
		);
		$b = $map[$status] ?? 'secondary';
		return '<span class="badge bg-' . $b . '">' . ucfirst($status) . '</span>';
	}
}

if ( ! function_exists('level_label'))
{
	function level_label($role)
	{
		$map = array(
			'admin'       => 'danger',
			'dokter'      => 'primary',
			'perawat'     => 'info',
			'farmasi'     => 'success',
			'pendaftaran' => 'warning',
			'kasir'       => 'success',
			'laborat'     => 'secondary',
			'radiologi'   => 'secondary',
			'manajemen'   => 'dark',
		);
		$b = $map[$role] ?? 'secondary';
		return '<span class="badge badge-' . $b . '">' . ucfirst($role) . '</span>';
	}
}

if ( ! function_exists('generate_kode'))
{
	function generate_kode($prefix, $last_num = 0)
	{
		return $prefix . '-' . str_pad($last_num + 1, 4, '0', STR_PAD_LEFT);
	}
}

if ( ! function_exists('no_rm'))
{
	function no_rm($last_num = 0)
	{
		$bln = date('Ym');
		return 'RM-' . $bln . '-' . str_pad($last_num + 1, 4, '0', STR_PAD_LEFT);
	}
}

if ( ! function_exists('no_registrasi'))
{
	function no_registrasi($last_num = 0)
	{
		$tgl = date('Ymd');
		return 'REG-' . $tgl . '-' . str_pad($last_num + 1, 4, '0', STR_PAD_LEFT);
	}
}

if ( ! function_exists('no_invoice'))
{
	function no_invoice($last_num = 0)
	{
		$tgl = date('Ymd');
		return 'INV-' . $tgl . '-' . str_pad($last_num + 1, 4, '0', STR_PAD_LEFT);
	}
}

if ( ! function_exists('kode_resep'))
{
	function kode_resep($last_num = 0)
	{
		$tgl = date('Ymd');
		return 'RCP-' . $tgl . '-' . str_pad($last_num + 1, 4, '0', STR_PAD_LEFT);
	}
}
