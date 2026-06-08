<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Setting_model extends CI_Model
{
	public function get_all()
	{
		$rows = $this->db->get('setting')->result();
		$result = [];
		foreach ($rows as $r)
		{
			$result[$r->key] = $r->value;
		}
		return $result;
	}

	public function get($key, $default = '')
	{
		$row = $this->db->get_where('setting', ['key' => $key])->row();
		return $row ? $row->value : $default;
	}

	public function set($key, $value)
	{
		$exists = $this->db->get_where('setting', ['key' => $key])->row();
		if ($exists)
		{
			$this->db->where('key', $key)->update('setting', ['value' => $value]);
		}
		else
		{
			$this->db->insert('setting', ['key' => $key, 'value' => $value]);
		}
	}

	public function update_batch($data)
	{
		foreach ($data as $key => $value)
		{
			$this->set($key, $value);
		}
	}
}
