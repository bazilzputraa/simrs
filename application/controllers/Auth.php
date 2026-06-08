<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'core/Public_Controller.php';

class Auth extends Public_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
		$this->load->model('Pasien_model');
	}

	public function index()
	{
		if ($this->session->userdata('logged_in'))
		{
			redirect('dashboard');
		}
		$this->load->view('auth/login', $this->data);
	}

	public function login()
	{
		$this->form_validation->set_rules('username', 'Username', 'required|trim');
		$this->form_validation->set_rules('password', 'Password', 'required|trim');

		if ($this->form_validation->run() == FALSE)
		{
			$this->load->view('auth/login', $this->data);
			return;
		}

		$username = $this->input->post('username');
		$password = $this->input->post('password');

		$user = $this->User_model->get_by_username($username);

		if ($user && password_verify($password, $user->password))
		{
			if ( ! $user->is_active)
			{
				$this->session->set_flashdata('error', 'Akun Anda tidak aktif');
				redirect('auth');
			}

			$profile = $this->User_model->get_by_id($user->id);

			$session_data = array(
				'user_id'    => $user->id,
				'username'   => $user->username,
				'nama'       => $profile->nama_lengkap ?? $user->username,
				'role'       => $profile->role_kode ?? '',
				'role_id'    => $user->role_id,
				'role_nama'  => $profile->role_nama ?? '',
				'logged_in'  => TRUE
			);

			$this->session->set_userdata($session_data);
			$this->User_model->update($user->id, ['last_login' => date('Y-m-d H:i:s')]);

			redirect('dashboard');
		}

		$this->session->set_flashdata('error', 'Username atau password salah');
		redirect('auth');
	}

	public function logout()
	{
		$this->session->sess_destroy();
		redirect('auth');
	}

	// ─── Portal Pasien ─────────────────────────────────────────

	public function login_pasien()
	{
		if ($this->session->userdata('pasien_logged_in'))
		{
			redirect('pasien_portal');
		}

		if ($this->input->post())
		{
			$this->form_validation->set_rules('nik', 'NIK', 'required|trim');
			$this->form_validation->set_rules('password', 'Password', 'required|trim');

			if ($this->form_validation->run())
			{
				$nik = $this->input->post('nik');
				$password = $this->input->post('password');

				$pasien = $this->Pasien_model->get_by_nik($nik);

				if ($pasien && ! empty($pasien->password) && password_verify($password, $pasien->password))
				{
					$this->session->set_userdata([
						'pasien_logged_in' => TRUE,
						'pasien_id'        => $pasien->id,
						'pasien_nama'      => $pasien->nama,
						'pasien_no_rm'     => $pasien->no_rm,
						'pasien_nik'       => $pasien->nik,
					]);

					$this->Pasien_model->update($pasien->id, ['last_login' => date('Y-m-d H:i:s')]);

					redirect('pasien_portal');
				}

				$this->session->set_flashdata('error_pasien', 'NIK atau password salah');
				$this->load->view('auth/login_pasien', $this->data);
				return;
			}
		}

		$this->load->view('auth/login_pasien', $this->data);
	}

	public function register_pasien()
	{
		if ($this->session->userdata('pasien_logged_in'))
		{
			redirect('pasien_portal');
		}

		if ($this->input->post())
		{
			$this->form_validation->set_rules('nik', 'NIK', 'required|trim|min_length[16]|max_length[16]|is_unique[pasien.nik]');
			$this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|trim');
			$this->form_validation->set_rules('tempat_lahir', 'Tempat Lahir', 'required|trim');
			$this->form_validation->set_rules('tanggal_lahir', 'Tanggal Lahir', 'required');
			$this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required');
			$this->form_validation->set_rules('no_telp', 'No. Telepon', 'required|trim');
			$this->form_validation->set_rules('alamat', 'Alamat', 'required|trim');
			$this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[6]');
			$this->form_validation->set_rules('password_confirm', 'Konfirmasi Password', 'required|trim|matches[password]');

			if ($this->form_validation->run())
			{
				$bln = date('Ym');
				$last = $this->Pasien_model->get_last_rm($bln);
				$num = $last ? (int)substr($last, -4) + 1 : 1;

				$data = [
					'no_rm'         => no_rm($num - 1),
					'nik'           => $this->input->post('nik'),
					'nama'          => $this->input->post('nama'),
					'tempat_lahir'  => $this->input->post('tempat_lahir'),
					'tanggal_lahir' => $this->input->post('tanggal_lahir'),
					'jenis_kelamin' => $this->input->post('jenis_kelamin'),
					'golongan_darah' => $this->input->post('golongan_darah'),
					'alamat'        => $this->input->post('alamat'),
					'no_telp'       => $this->input->post('no_telp'),
					'email'         => $this->input->post('email'),
					'pekerjaan'     => $this->input->post('pekerjaan'),
					'status_pernikahan' => $this->input->post('status_pernikahan'),
					'nama_ibu'      => $this->input->post('nama_ibu'),
					'asuransi'      => $this->input->post('asuransi'),
					'no_asuransi'   => $this->input->post('no_asuransi'),
					'password'      => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
				];

				$this->Pasien_model->insert($data);

				$this->session->set_flashdata('success_pasien', 'Registrasi berhasil! Silakan login.');
				redirect('auth/login_pasien');
			}
		}

		$this->load->view('auth/register_pasien', $this->data);
	}

	public function logout_pasien()
	{
		$this->session->unset_userdata(['pasien_logged_in', 'pasien_id', 'pasien_nama', 'pasien_no_rm', 'pasien_nik']);
		redirect('beranda');
	}
}
