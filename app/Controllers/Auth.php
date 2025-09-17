<?php

namespace App\Controllers;

use CodeIgniter\Config\Services;
use App\Models\Model_app;
use CodeIgniter\Database\Database;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\Images\Image;

class Auth extends BaseController
{
	protected $session;
	protected $model_app;
	protected $db;
	public function __construct()
	{
		$this->session = session();
		$this->model_app = new Model_app;
		$this->db = db_connect();
		helper(['form', 'url']);
	}

	public function index()
	{
		if ($this->session->get('isLoggedIn')) {
			$this->session->setFlashdata('alert', '<script>swal( "Error", "Anda sudah login", "warning" );</script>');
			return redirect()->to('dashboard');
		} else {
			$data = [
				'title' => 'Login Administrator Sistem Pembayaran Desa Wisata Kare',
			];
			echo view('bo/pages/v_auth_header', $data);
			echo view('bo/pages/v_login');
			echo view('bo/pages/v_auth_footer');
		}
	}

	public function proseslogin()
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
			$data = [
				'title' => 'Login Administrator Sistem Pembayaran Desa Wisata Kare',
			];
			echo view('bo/pages/v_auth_header', $data);
			echo view('bo/pages/v_login');
			echo view('bo/pages/v_auth_footer');
		} else {
			$hasil = $this->cek_akun();
			switch ($hasil) {
				case 'login_sukses':
					$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Login Berhasil", showConfirmButton: false, timer: 2000});;</script>');
					return redirect()->to('dashboard');
					break;

				case 'password_salah':
					$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "error", title: "Login Gagal", showConfirmButton: false, timer: 2000});;</script>');
					$data = [
						'title' => 'Login Administrator Sistem Pembayaran Desa Wisata Kare',
						'error' => 'Login gagal, pastikan password yang anda masukan benar',
					];
					echo view('bo/pages/v_auth_header', $data);
					echo view('bo/pages/v_login');
					echo view('bo/pages/v_auth_footer');
					break;

				case 'akun_belum_aktif':
					$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "error", title: "Login Gagal", showConfirmButton: false, timer: 2000});;</script>');
					$data = [
						'title' => 'Login Administrator Sistem Pembayaran Desa Wisata Kare',
						'error' => 'Login gagal, akun tidak aktif. Silahkan hubungi admin',
					];
					echo view('bo/pages/v_auth_header', $data);
					echo view('bo/pages/v_login');
					echo view('bo/pages/v_auth_footer');
					break;

				case 'akun_tidak_ditemukan':
					$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "error", title: "Login Gagal", showConfirmButton: false, timer: 2000});;</script>');
					$data = [
						'title' => 'Login Administrator Sistem Pembayaran Desa Wisata Kare',
						'error' => 'Login gagal, akun tidak ditemukan.pastikan username dan password yang anda masukan benar',
					];
					echo view('bo/pages/v_auth_header', $data);
					echo view('bo/pages/v_login');
					echo view('bo/pages/v_auth_footer');
					break;
			}
		}
	}

	private function cek_akun()
	{
		$username = $this->request->getPost('username');
		$password = $this->request->getPost('password');

		$sql = "SELECT * FROM auth_user a inner join auth_akses b on a.akses=b.id_akses WHERE username =" . $this->db->escape($username) . " LIMIT 1";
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
					if ($akses == 1 || $akses == 2 || $akses == 3 || $akses == 4) {
						$session_data = [
							'id_user' => $row->id_user,
							'username' => $row->username,
							'nama' => $row->nama,
							'akses' => $row->akses,
							'nama_akses' => $row->nama_akses,
						];
						$this->set_session($session_data);
						return 'login_sukses';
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
			'username' => $session_data['username'],
			'nama' => $session_data['nama'],
			'akses' => $session_data['akses'],
			'nama_akses' => $session_data['nama_akses'],
			'isLoggedIn' => TRUE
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
		return redirect()->to('/loginbo');
	}
}
