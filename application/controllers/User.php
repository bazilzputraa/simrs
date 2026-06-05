<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->role_check(['admin']);
		$this->load->model('User_model');
	}

	public function index()
	{
		$this->data['judul'] = 'Data Pengguna';
		$this->data['users'] = $this->User_model->get_all();
		$this->render('user/list');
	}

	public function create()
	{
		$this->data['judul'] = 'Tambah Pengguna';
		$this->data['roles'] = $this->db->get('roles')->result();

		if ($this->input->post())
		{
			$this->form_validation->set_rules('username', 'Username', 'required|trim|is_unique[users.username]');
			$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
			$this->form_validation->set_rules('role_id', 'Role', 'required');
			$this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required|trim');

			if ($this->form_validation->run())
			{
				$user_data = [
					'username' => $this->input->post('username'),
					'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
					'email'    => $this->input->post('email'),
					'role_id'  => $this->input->post('role_id')
				];

				$user_id = $this->User_model->insert($user_data);

				$this->User_model->insert_profile([
					'user_id'      => $user_id,
					'nama_lengkap' => $this->input->post('nama_lengkap'),
					'nik'          => $this->input->post('nik'),
					'tempat_lahir' => $this->input->post('tempat_lahir'),
					'tanggal_lahir' => $this->input->post('tanggal_lahir'),
					'jenis_kelamin' => $this->input->post('jenis_kelamin'),
					'alamat'       => $this->input->post('alamat'),
					'no_telp'      => $this->input->post('no_telp')
				]);

				$this->flash_success('Pengguna berhasil ditambahkan');
				redirect('user');
			}
		}

		$this->render('user/form');
	}

	public function edit($id)
	{
		$this->data['judul'] = 'Edit Pengguna';
		$this->data['row'] = $this->User_model->get_by_id($id);
		$this->data['roles'] = $this->db->get('roles')->result();

		if ( ! $this->data['row'])
		{
			$this->flash_error('Data tidak ditemukan');
			redirect('user');
		}

		if ($this->input->post())
		{
			$this->form_validation->set_rules('role_id', 'Role', 'required');
			$this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required|trim');

			if ($this->form_validation->run())
			{
				$user_data = [
					'email'   => $this->input->post('email'),
					'role_id' => $this->input->post('role_id'),
					'is_active' => $this->input->post('is_active') ? TRUE : FALSE
				];

				if ($this->input->post('password'))
				{
					$user_data['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
				}

				$this->User_model->update($id, $user_data);

				$this->User_model->update_profile($id, [
					'nama_lengkap'  => $this->input->post('nama_lengkap'),
					'nik'           => $this->input->post('nik'),
					'tempat_lahir'  => $this->input->post('tempat_lahir'),
					'tanggal_lahir' => $this->input->post('tanggal_lahir'),
					'jenis_kelamin' => $this->input->post('jenis_kelamin'),
					'alamat'        => $this->input->post('alamat'),
					'no_telp'       => $this->input->post('no_telp')
				]);

				$this->flash_success('Pengguna berhasil diupdate');
				redirect('user');
			}
		}

		$this->render('user/form');
	}

	public function delete($id)
	{
		if ($id == $this->session->userdata('user_id'))
		{
			$this->flash_error('Tidak dapat menghapus akun sendiri');
			redirect('user');
		}

		$this->User_model->delete($id);
		$this->flash_success('Pengguna berhasil dihapus');
		redirect('user');
	}
}
