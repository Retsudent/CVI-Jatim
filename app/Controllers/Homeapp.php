<?php

namespace App\Controllers;

use App\Models\Model_app;
use App\Models\Model_akses;

class Homeapp extends BaseController
{
	protected $session;
	protected $model_app;
	protected $db;
	protected $request;
	protected $uuid;
	public function __construct()
	{
		$this->session = session();
		$this->model_app = new Model_app;
		$this->db = db_connect();
		$this->request = \Config\Services::request();
		$this->uuid = new \Ramsey\Uuid\UuidFactory();
	}

	public function index()
	{
		if ($this->session->get('isLoggedInApp')) {
			return redirect()->to('appadmin');
		} else {
			return redirect()->to('homeapp/splashscreen');
		}
	}

	public function splashscreen()
	{
		if ($this->session->get('isLoggedInApp')) {
			return redirect()->to('appadmin');
		} else {
			$data = array(
				'title' => 'Splash Sistem Pembayaran Desa Wisata Kare',
				'bodybg' => 'bg-white',
			);
			echo view('app/pages/v_header_public', $data);
			echo view('app/pages/v_splashscreen');
		}
	}

	public function login()
	{
		if ($this->session->get('isLoggedInApp')) {
			$this->session->setFlashdata('alert', '<script>swal( "Error", "Anda sudah login", "warning" );</script>');
			return redirect()->to('appadmin');
		} else {
			$data = array(
				'title' => 'Login Sistem Pembayaran Desa Wisata Kare',
			);
			echo view('app/pages/v_header_public', $data);
			echo view('app/pages/v_login');
		}
	}

	public function loginapp()
	{
		$rules = $this->validate(
			[
				'username'  => 'trim|required',
				'password' => 'trim|required',
				//'g-recaptcha-response' => 'required|verifyrecaptcha',
			],
			[
				'g-recaptcha-response' => [
					'required' => 'Please verify captcha',
				],
			]
		);

		if (!$rules) {
			$data = array(
				'title' => 'Login Sistem Pembayaran Desa Wisata Kare',
			);
			echo view('app/pages/v_header_public', $data);
			echo view('app/pages/v_login');
		} else {
			$hasil = $this->cek_login();
			switch ($hasil) {
				case 'login_sukses':
					$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Login Berhasil", showConfirmButton: false, timer: 2000});;</script>');
					if ($this->session->get('akses') == 1 || $this->session->get('akses') == 2 || $this->session->get('akses') == 3 || $this->session->get('akses') == 4) {
						return redirect()->to('/appadmin');
					}
					break;

				case 'password_salah':
					$data = array(
						'title' => 'Login Sistem Pembayaran Desa Wisata Kare',
						'error' => 'Login gagal, pastikan kata sandi yang Anda masukkan benar',
					);
					$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "error", title: "Login Gagal", showConfirmButton: false, timer: 2000});;</script>');
					echo view('app/pages/v_header_public', $data);
					echo view('app/pages/v_login');
					break;

				case 'akun_tidak_ditemukan':
					$data = array(
						'title' => 'Login Sistem Pembayaran Desa Wisata Kare',
						'error' => 'Login gagal, akun tidak ditemukan. Pastikan nama pengguna dan kata sandi yang Anda masukkan benar',
					);
					$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "error", title: "Login Gagal", showConfirmButton: false, timer: 2000});;</script>');;
					echo view('app/pages/v_header_public', $data);
					echo view('app/pages/v_login');
					break;

				case 'akses_ditolak':
					$data = array(
						'title' => 'Login Sistem Pembayaran Desa Wisata Kare',
						'error' => 'Akses ditolak, silahkan login pada panel admin',
					);
					$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "error", title: "Login Gagal", showConfirmButton: false, timer: 2000});;</script>');
					echo view('app/pages/v_header_public', $data);
					echo view('app/pages/v_login');
					break;
			}
		}
	}

	private function cek_login()
	{
		$username = $this->request->getPost('username');
		$password = $this->request->getPost('password');

		$sql = "SELECT * FROM auth_user a inner join auth_akses b on a.akses=b.id_akses inner join wisata_user c 
		ON a.id_user=c.id_user WHERE username =" . $this->db->escape($username) . " LIMIT 1";
		$result = $this->db->query($sql);
		$row = $result->getRow();

		if ($result->getNumRows() === 1) {
			if ($row->aktif == 1) {
				if (password_verify($password, $row->secret)) {
					$idx['id_user'] = $row->id_user;
					$tgl_login = date('Y-m-d H:i:s');
					$login = [
						'last_login' => $tgl_login,
					];
					$this->model_app->updateData('auth_user', $login, $idx);
					$akses = $row->akses;
					if ($akses == 4) {
						$session_data = [
							'id_user' => $row->id_user,
							'id_wisata' => $row->id_wisata,
							'username' => $row->username,
							'nama' => $row->nama,
							'akses' => $row->akses,
							'nama_akses' => $row->nama_akses,
						];
						$this->set_session($session_data);
						return 'login_sukses';
					} else {
						return 'akses_ditolak';
					}
				} else {
					return 'password_salah';
				}
			} else {
				return 'akun_belum_aktif';
			}
		} else {
			return 'akun_tidak_ditemukan';
		}
	}

	private function set_session($session_data)
	{
		$sess_data = [
			'id_user' => $session_data['id_user'],
			'id_wisata' => $session_data['id_wisata'],
			'username' => $session_data['username'],
			'nama' => $session_data['nama'],
			'akses' => $session_data['akses'],
			'nama_akses' => $session_data['nama_akses'],
			'isLoggedInApp' => TRUE
		];
		$this->session->set($sess_data);
	}

	private function aktifitas_login($session_data, RequestInterface $request, Database $db)
	{
		$aktifitas = [
			'id_user' => $this->session->get('id_user'),
			'aktifitas' => 'Login dari IP ' . $request->getIPAddress(),
			'modul' => service('router')->fetch_method()
		];
		$db = db_connect();
		$builder = $db->table('tbl_log_aktifitas', $aktifitas);
		$builder->insert('tbl_log_aktifitas');
	}

	public function logout()
	{
		$this->session->destroy();
		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Berhasil Keluar Aplikasi", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to('homeapp/login');
	}
}
