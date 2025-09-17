<?php

namespace App\Controllers;

use App\Models\Model_app;

class Webapp extends BaseController
{
	protected $session;
	protected $model_app;
	protected $request;
	protected $uuid;
	
	public function __construct()
	{
		$this->session = session();
		$this->model = new Model_app;
		$this->db = db_connect();
		$this->request = \Config\Services::request();
		$this->uuid = new \Ramsey\Uuid\UuidFactory();
	}
	
	public function index(){
		$data = [
			'title'=>'Pelayanan Sistem Informasi Penataan Ruang Kabupaten Indramayu',
			'aktif_dashboard'=>'active',
			'header'=>'Beranda',
			'headertitle'=>'Dashboard',
		];
		echo view('webapp/pages/v_header',$data);
		echo view('webapp/pages/v_dashboard');
		echo view('webapp/pages/v_footer');
	}
	
	public function tracking(){
		$data=array(
			'title'=>'Tracking Pelayanan KKPR',
			'aktif_tracking'=>'active',
			'header'=>'Tracking',
			'headertitle'=>'Tracking Pelayanan KKPR',
		);
		echo view('webapp/pages/v_header',$data);
		echo view('webapp/pages/v_tracking');
		echo view('webapp/pages/v_footer');
	}
	
	public function trackingreklame(){
		$data=array(
			'title'=>'Tracking Pelayanan Reklame',
			'aktif_tracking'=>'active',
			'header'=>'Tracking',
			'headertitle'=>'Tracking Pelayanan Reklame',
		);
		echo view('webapp/pages/v_header',$data);
		echo view('webapp/pages/v_tracking_reklame');
		echo view('webapp/pages/v_footer');
	}
	
	public function prosestracking(){
		$id = $this->request->getPost('noreg');
		$data=array(
			'dt_status'=>$this->model->getCekStatusKKPR($id),
		);
		echo view('webapp/pages/v_ajax_tracking',$data);
	}
	
	public function persyaratan(){
		$data=array(
			'title'=>'Persyaratan Pelayanan Tata Ruang',
			'aktif_persyaratan'=>'active',
			'header'=>'Persyaratan',
			'headertitle'=>'Pelayanan Tata Ruang',
		);
		echo view('webapp/pages/v_header',$data);
		echo view('webapp/pages/v_persyaratan');
		echo view('webapp/pages/v_footer');
	}
	
	public function daftarakun(){
		$data=array(
			'title'=>'Daftar Akun Generasi Petarung',
		);
		echo view('webapp/pages/v_auth_header',$data);
		echo view('webapp/pages/v_daftar_akun');
		echo view('webapp/pages/v_auth_footer');
	}
	
	public function prosesdaftarakun(){
		$nama = $this->request->getPost('nama');
		$alamat = $this->request->getPost('alamat');
		$email = $this->request->getPost('email');
		$telp = $this->request->getPost('telp');
		$password = $this->request->getPost('repassword');
		
		$rules = $this->validate(
			[
				'nama'  => 'trim|required',
				'alamat'  => 'trim|required',
				'email'  => 'trim|required',
				'telp' => 'trim|required',
				'password'  => 'trim|required',
				'repassword'  => 'trim|required',
			]
		);
		
		if (!$rules) {
			$data=array(
				'title'=>'Pendaftaran Akun Generasi Petarung',
			);
			$this->session->setFlashdata('alert', '<script>swal( "Eror", "Pendaftaran akun gagal, silahkan periksa kembali form pendaftaran", "error" );</script>');
			echo view('home/pages/v_auth_header',$data);
			echo view('home/pages/v_daftar_akun');
			echo view('home/pages/v_auth_footer');
		} else {
			$sql = "SELECT * FROM tbl_user WHERE telp=" . $this->db->escape($telp) . " LIMIT 1";
			$getResult = $this->db->query($sql);
			$row = $getResult->getRow();

			if ($getResult->getNumRows() === 1) {
				$this->session->setFlashdata('alert', '<script>swal( "Eror", "Pendaftaran akun gagal, nomor telepon sudah digunakan.", "error" );</script>');
				return redirect()->to('daftarakun');
			} else {
				$aktivasi = $this->generate_token();
				$iduser = str_replace("-", "", $this->uuid->uuid4());
				$user=array(
					'id_user'=>$iduser,
					'username'=>$telp,
					'password' =>password_hash($password, PASSWORD_BCRYPT),
					'nama'=>$nama,
					'alamat'=>$alamat,
					'telp'=>$telp,
					'email'=>$email,
					'akses'=>3,
					'kode_aktivasi'=>$aktivasi,
					'created_at'=>date('Y-m-d H:i:s'),
					'aktif'=>0,
				);
				$this->model->insertData('tbl_user',$user);
				$this->kirimnotifaktivasi($nama, $telp, $aktivasi);
				//$this->kirimnotifakun($nama,$telp,$password);
				$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Pendaftaran akun berhasil, Silahkan aktivasi akun anda.", "success" );</script>');
				$this->session->setFlashdata('username', $telp);
				return redirect()->to('aktivasi');
			}
			
		}
	}
	
	public function aktivasi(){
		$data=array(
			'title'=>'Aktivasi Akun Generasi Petarung',
		);
		echo view('webapp/pages/v_auth_header',$data);
		echo view('webapp/pages/v_aktivasi');
		echo view('webapp/pages/v_auth_footer');
	}
	
	public function prosesaktivasi(){
		$telp = $this->request->getPost('telp');
		$aktivasi = $this->request->getPost('aktivasi');
		
		$rules = $this->validate(
			[
				'telp'  => 'trim|required',
				'aktivasi'  => 'trim|required',
			]
		);
		
		if (!$rules) {
			$data=array(
				'title'=>'Aktivasi Akun Generasi Petarung',
			);
			$this->session->setFlashdata('alert', '<script>swal( "Eror", "Aktivasi akun gagal, silahkan periksa kembali form aktivasi", "error" );</script>');
			echo view('webapp/pages/v_auth_header',$data);
			echo view('webapp/pages/v_aktivasi');
			echo view('webapp/pages/v_auth_footer');
		} else {
			$cekaktivasi = $this->cek_aktivasi();
			switch($cekaktivasi) {
				case 'aktivasi_sukses':
					$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Aktivasi berhasil, silahkan login dengan menggunakan akun anda.", "success" );</script>');
					return redirect()->to('webapp');
					break;
					
				case 'token_salah':
					$data = [
						'title'=>'Aktivasi Akun Generasi Petarung',
						'error' => 'Aktivasi gagal, kode aktivasi yang anda masukan salah',
					];
					$this->session->setFlashdata('telp', $telp);
					$this->session->setFlashdata('alert', '<script>swal( "Error", "Aktivasi gagal, kode aktivasi yang anda masukan salah.", "error" );</script>');
					echo view('webapp/pages/v_auth_header',$data);
					echo view('webapp/pages/v_aktivasi');
					echo view('webapp/pages/v_auth_footer');
					break;
					
				case 'akun_sudah_aktif':
					$data = [
						'title'=>'Aktivasi Akun Generasi Petarung',
						'error' => 'Aktivasi gagal, akun anda sudah aktif',
					];
					$this->session->setFlashdata('alert', '<script>swal( "Error", "Aktivasi gagal, akun anda sudah aktif", "error" );</script>');
					return redirect()->to('webapp');
					break;

				case 'akun_tidak_ditemukan':
					$data = [
						'title'=>'Aktivasi Akun Generasi Petarung',
						'error' => 'Aktivasi gagal, akun / username / nomor whatsapp tidak ditemukan',
					];
					$this->session->setFlashdata('telp', $telp);
					$this->session->setFlashdata('alert', '<script>swal( "Error", "Aktivasi gagal, akun / username / nomor whatsapp tidak ditemukan.", "error" );</script>');
					echo view('webapp/pages/v_auth_header',$data);
					echo view('webapp/pages/v_aktivasi');
					echo view('webapp/pages/v_auth_footer');
					break;
			}
		}
	}
	
	private function cek_aktivasi()
	{
		$telp = $this->request->getPost('telp');
		$token = $this->request->getPost('aktivasi');

		$sql = "SELECT * FROM tbl_user a inner join tbl_akses b on a.akses=b.id_akses WHERE username =" . $this->db->escape($telp) . " LIMIT 1";
		$result = $this->db->query($sql);
		$row = $result->getRow();

		if ($result->getNumRows() === 1) {
			if($row->aktif == 0){
				if($token == $row->kode_aktivasi){
					$idx['id_user'] = $row->id_user;
					$aktivasi=array(
						'tgl_aktivasi'=>date('Y-m-d H:i:s'),
						'aktif'=>1,
						'kode_aktivasi'=>'',
						'updated_at'=>date('Y-m-d H:i:s'),
					);
					$this->model->updateData('tbl_user',$aktivasi,$idx);
					return 'aktivasi_sukses';
				} else {
					return 'token_salah';
				}
			} else {
				return 'akun_sudah_aktif';
			}
		} else {
			return 'akun_tidak_ditemukan';
		}
	}
	
	public function cek_nowhatsapp()
	{
		$setting = $this->model->getSelectedData('tbl_wagateway_server', ['aktif' => 1])->getResult();
		foreach ($setting as $row) {
			//$server = $row->server_wa;
			//$api = $row->api_wa;
			$server = 'https://pati.wablas.com';
			$api = 'fZfsrfPsa6kkhDn8bNTzlQ6GzSSMHriMx3ZikDubyg4omqeahoQAdeFkPMILwdh2';
		}

		$phones = $this->request->getGet('id');
		$token = $api;
		$curl = curl_init();
		curl_setopt(
			$curl,
			CURLOPT_HTTPHEADER,
			[
				"Authorization: $token",
				"url: $server",
			]
		);
		curl_setopt($curl, CURLOPT_URL,  "https://phone.wablas.com/check-phone-number?phones=$phones");
		curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "GET");
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);

		$getResult = curl_exec($curl);
		curl_close($curl);
		echo $getResult;
	}
	
	public function cek_user(){
		$telp = $this->request->getGet('id');
		$pertama = mb_substr($telp, 0, 2);
		if($pertama=="62"){
			$idx['telp'] = substr_replace($telp,'0',0,2);
		} else if($pertama=="+6"){
			$idx['telp'] = substr_replace($telp,'0',0,3);
		} else {
			$idx['telp'] = $telp;
		}
		$user = $this->model->getSelectedData('tbl_user',$idx)->getResult();
		echo json_encode($user);
	}
	
	public function login_user()
	{
		/*
		$rules = [
			'username'  => 'trim|required',
			'password' => 'trim|required',
			'g-recaptcha-response' => 'required|verifyrecaptcha',
		];
		*/
		
		$rules = $this->validate(
			[
				'username'  => 'trim|required',
				'password' => 'trim|required',
				//'g-recaptcha-response' => 'required|verifyrecaptcha',
			],[
				'g-recaptcha-response' => [
				'required' => 'Please verify captcha',
			],
		]);

		if (!$rules) {
			$data = [
				'title'=>'Pelayanan Sistem Informasi Penataan Ruang Kabupaten Indramayu',
				'aktif_dashboard'=>'active',
				'header'=>'Beranda',
				'headertitle'=>'Dashboard',
			];
			echo view('webapp/pages/v_header',$data);
			echo view('webapp/pages/v_dashboard');
			echo view('webapp/pages/v_footer');
		} else {
			$hasil = $this->cek_akun();
			switch($hasil) {
				case 'login_sukses':
					$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Login berhasil", "success" );</script>');
					return redirect()->to('webapp');
					break;
					
				case 'password_salah':
					$data = [
						'title'=>'Pelayanan Sistem Informasi Penataan Ruang Kabupaten Indramayu',
						'aktif_dashboard'=>'active',
						'header'=>'Beranda',
						'headertitle'=>'Dashboard',
						'error' => 'Login gagal, pastikan password yang anda masukan benar',
					];
					$this->session->setFlashdata('alert', '<script>swal( "Login Gagal", "Pastikan password yang anda masukan benar.", "error" );</script>');
					echo view('webapp/pages/v_header',$data);
					echo view('webapp/pages/v_dashboard');
					echo view('webapp/pages/v_footer');
					break;
					
				case 'akun_belum_aktif':
					$data = [
						'title'=>'Pelayanan Sistem Informasi Penataan Ruang Kabupaten Indramayu',
						'aktif_dashboard'=>'active',
						'header'=>'Beranda',
						'headertitle'=>'Dashboard',
						'error' => 'Login gagal, akun belum aktif silahkan aktivasi akun anda',
					];
					$this->session->setFlashdata('alert', '<script>swal( "Login Gagal", "Akun belum aktif silahkan aktivasi akun anda.", "error" );</script>');
					return redirect()->to('aktivasi');
					break;

				case 'akun_tidak_ditemukan':
					$data = [
						'title'=>'Pelayanan Sistem Informasi Penataan Ruang Kabupaten Indramayu',
						'aktif_dashboard'=>'active',
						'header'=>'Beranda',
						'headertitle'=>'Dashboard',
						'error' => 'Login gagal, akun tidak ditemukan.pastikan username dan password yang anda masukan benar',
					];
					$this->session->setFlashdata('alert', '<script>swal( "Login Gagal", "Akun tidak ditemukan, pastikan username dan password yang anda masukan benar.", "error" );</script>');
					echo view('webapp/pages/v_header',$data);
					echo view('webapp/pages/v_dashboard');
					echo view('webapp/pages/v_footer');
					break;
			}
		}
	}

	private function cek_akun()
	{
		$username = $this->request->getPost('username');
		$password = $this->request->getPost('password');

		$sql = "SELECT * FROM tbl_user a inner join tbl_akses b on a.akses=b.id_akses WHERE username =" . $this->db->escape($username) . " LIMIT 1";
		$result = $this->db->query($sql);
		$row = $result->getRow();

		if ($result->getNumRows() === 1) {
			if($row->aktif == 1){
				if (password_verify($password, $row->password)) {
					$id['id_user'] = $row->id_user;
					$tgl_login = date('Y-m-d H:i:s');
					$login = [
						'last_login' => $tgl_login,
					];
					$this->model->updateData('tbl_user', $login, $id);
					$akses = $row->akses;
					if ($akses == 1 || $akses == 2 || $akses == 3 || $akses == 4 || $akses == 5) {
						$session_data = [
							'id_user' => $row->id_user,
							'username' => $row->username,
							'nama' => $row->nama,
							'akses' => $row->akses,
							'nama_akses' => $row->nama_akses,
						];
						$this->set_session($session_data);
						return 'login_sukses';
					} else {
						return 'akun_tidak_ditemukan';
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
			'isLoggedInApp' => TRUE
		];
		$this->session->set($sess_data);
	}
	
	public function logout()
	{
		$this->session->destroy();
		$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Logout berhasil", "success" );</script>');
		return redirect()->to('webapp');
	}
	
	// PELAYANAN
	public function kkprumk(){
		$dt_setting = $this->model->getAllData('tbl_setting');
		foreach ($dt_setting as $row) {
			$idk = $row->id_kabupaten;
		}
		
		$data = [
			'title'=>'Pelayanan Verifikasi Pernyataan Mandiri UMK OSS',
			'aktif_pelayanan'=>'active',
			'header'=>'Pelayanan',
			'headertitle'=>'Verifikasi Pernyataan Mandiri UMK OSS',
			'dtkabupaten'=>$this->model->getAllData('tbl_mkabupaten'),
			'dtkecamatan'=>$this->model->getSelectedData('tbl_mkecamatan', ['id_kabupaten' => $idk])->getResult(),
			'mjenis_pelayanan' => $this->model->getSelectedData('tbl_mjenis_pelayanan', ['jenis_pelayanan' => 'tataruang'])->getResult(),
		];
		echo view('webapp/pages/v_header',$data);
		echo view('webapp/pelayanan/v_kkprumk');
		echo view('webapp/pages/v_footer');
	}
	
	public function kkprotomatis(){
		$dt_setting = $this->model->getAllData('tbl_setting');
		foreach ($dt_setting as $row) {
			$idk = $row->id_kabupaten;
		}
		
		$data = [
			'title'=>'Pelayanan Verifikasi KKPR Terbit Otomatis',
			'aktif_pelayanan'=>'active',
			'header'=>'Pelayanan',
			'headertitle'=>'Verifikasi KKPR Terbit Otomatis',
			'dtkabupaten'=>$this->model->getAllData('tbl_mkabupaten'),
			'dtkecamatan'=>$this->model->getSelectedData('tbl_mkecamatan', ['id_kabupaten' => $idk])->getResult(),
			'mjenis_pelayanan' => $this->model->getSelectedData('tbl_mjenis_pelayanan', ['jenis_pelayanan' => 'tataruang'])->getResult(),
		];
		echo view('webapp/pages/v_header',$data);
		echo view('webapp/pelayanan/v_kkprotomatis');
		echo view('webapp/pages/v_footer');
	}
	
	public function prosesformtataruang(){
		$id = str_replace("-", "", $this->uuid->uuid4());
		$idx['id_pelayanan'] = $id;
		$noregistrasi = $this->model->getNoRegistrasi();
		$nama = $this->request->getPost('nama');
		$telp = $this->request->getPost('telp');
		
		$data = array(
			'id_pelayanan' => $id,
			'id_user' => session()->get('id_user'),
			'jenis_layanan' => $this->request->getPost('jenis_layanan'),
			'no_registrasi' => $noregistrasi,
			'nama_pemohon' => $this->request->getPost('nama_pemohon'),
			'alamat_pemohon' => $this->request->getPost('alamat_pemohon'),
			'kab_pemohon' => $this->request->getPost('kab_pemohon'),
			'kec_pemohon' => $this->request->getPost('kec_pemohon'),
			'desa_pemohon' => $this->request->getPost('desa_pemohon'),
			'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
			'kec_lokasi' => $this->request->getPost('kec_lokasi'),
			'desa_lokasi' => $this->request->getPost('desa_lokasi'),
			'telp' => $this->request->getPost('telp'),
			'email' => $this->request->getPost('email'),
			'luas_lahan' => $this->request->getPost('luas_lahan'),
			'luas_bangunan' => $this->request->getPost('luas_bangunan'),
			'jumlah_lantai' => $this->request->getPost('jumlah_lantai'),
			'nib' => $this->request->getPost('nib'),
			'kbli' => $this->request->getPost('kbli'),
			'tgl_registrasi' => date('Y-m-d'),
			'datetime_registrasi' => date("Y-m-d H:i:s"),
			'status' => 1,
			'created_at' => date("Y-m-d H:i:s"),
		);
		$this->model->insertData('tbl_pelayanan', $data);
		
		if (!is_dir(WRITEPATH . 'files/docupload/' . $id)) {
			mkdir(WRITEPATH . 'files/docupload/' . $id, 0755, true);
		}
		
		$docupload = ['doc_nib','doc_kkpr','doc_kkprlain','doc_usahamicro','doc_tanah','doc_fotolokasi','doc_siteplan','doc_akta','doc_keaslian'];
		foreach($docupload as $i){
			$fileupload = $this->request->getFile($i);
			if (!empty($fileupload)) {
				$validationRule = [
					$i => [
						'rules' => [
							//'uploaded['.$i.']',
							'mime_in['.$i.',application/pdf]',
							'ext_in['.$i.',pdf]',
							'max_size['.$i.',10240]',
						],
					]
				];
				
				if (! $this->validate($validationRule)) {
					//$this->session->setFlashdata('alert', $this->validator->getErrors());
					return redirect()->back()->withInput();
				}
				
				$fileName = $fileupload->getRandomName();
				if ( $fileupload->isValid() && ! $fileupload->hasMoved()) {
					$fileupload->move(WRITEPATH . 'files/docupload/'.$id, $fileName);
					
					$docuploadfile[$i] = array(
						$i => $fileName,
					);
					$this->model->updateData('tbl_pelayanan', $docuploadfile[$i], $idx);				
				}
			} else {
				// No file was uploaded
			} 
		}
		
		$datastatus = [
			'id_pelayanan' => $id,
			'ket_status' => 'Formulir pemohonan dikirim.',
			'datetime' => date("Y-m-d H:i:s"),
		];
		$this->model->insertData('tbl_status',$datastatus);
		
		$this->kirimnotifikasipendaftaran($telp, $nama, $noregistrasi);
		$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Permohonan berhasil dikirim, Dokumen akan diverifikasi oleh admin.", "success" );</script>');
		return redirect()->to('webapp/rekappelayanan');
	}
	
	public function rekappelayanan(){
		$id = session()->get('id_user');
		$data = [
			'title'=>'Pelayanan Sistem Informasi Penataan Ruang Kabupaten Indramayu',
			'aktif_rekappelayanan'=>'active',
			'header'=>'Pelayanan',
			'headertitle'=>'Rekap Pelayanan',
			'dt_pelayanantataruang'=>$this->model->getPelayananTaruUser($id),
			'dt_pelayananreklame'=>$this->model->getPelayananReklameUser($id),
		];
		echo view('webapp/pages/v_header',$data);
		echo view('webapp/pelayanan/v_rekap_pelayanan');
		echo view('webapp/pages/v_footer');
	}
	
	public function tataruangrevisidokumen()
	{
		$dt_setting = $this->model->getAllData('tbl_setting');
		foreach ($dt_setting as $row) {
			$idk = $row->id_kabupaten;
		}
		
		$id = $this->request->uri->getSegment(3);
		$idx['id_pelayanan'] = $this->request->uri->getSegment(3);
		
		$dtpelayanan = $this->model->getDataPelayananTaru($id);
		foreach($dtpelayanan as $row){
			$kecx['id_kabupaten'] = $row->kab_pemohon;
			$desx['id_kecamatan'] = $row->kec_pemohon;
			$deslx['id_kecamatan'] = $row->kec_lokasi;
		}
		
		$data = [
			'title'=>'Pelayanan Sistem Informasi Penataan Ruang Kabupaten Indramayu',
			'aktif_rekappelayanan'=>'active',
			'header'=>'Pelayanan',
			'headertitle'=>'Revisi Dokumen',
			'dt_pelayanan' => $this->model->getDataPelayananTaru($id),
			'dtkabupaten'=>$this->model->getAllData('tbl_mkabupaten'),
			'dtkecamatan'=>$this->model->getSelectedData('tbl_mkecamatan', ['id_kabupaten' => $idk])->getResult(),
			'dtkecamatanpemohon'=>$this->model->getSelectedData('tbl_mkecamatan', ['id_kabupaten' => $kecx])->getResult(),
			'dtdesapemohon'=>$this->model->getSelectedData('tbl_mdesa', ['id_kecamatan' => $desx])->getResult(),
			'dtdesalokasi'=>$this->model->getSelectedData('tbl_mdesa', ['id_kecamatan' => $deslx])->getResult(),
		];
		echo view('webapp/pages/v_header',$data);
		echo view('webapp/pelayanan/v_revisidokumen');
		echo view('webapp/pages/v_footer');
	}
	
	public function tataruangprosesrevisi()
	{
		$id = $this->request->getPost('id_pelayanan');
		$idx['id_pelayanan'] = $this->request->getPost('id_pelayanan');
		
		$docupload = ['doc_nib','doc_kkpr','doc_kkprlain','doc_usahamicro','doc_tanah','doc_fotolokasi','doc_siteplan','doc_akta','doc_keaslian'];
		foreach($docupload as $i){
			$fileupload = $this->request->getFile($i);
			if (!empty($fileupload)) {
				$validationRule = [
					$i => [
						'rules' => [
							//'uploaded[doc_nib]',
							'mime_in['.$i.',application/pdf]',
							'ext_in['.$i.',pdf]',
							'max_size['.$i.',10240]',
						],
					]
				];
				
				if (! $this->validate($validationRule)) {
					$this->session->setFlashdata('error', $this->validator->getErrors());
					return redirect()->back()->withInput();
				}
				
				$fileName = $fileupload->getRandomName();
				if ( $fileupload->isValid() && ! $fileupload->hasMoved()) {
					$fileupload->move(WRITEPATH . 'files/docupload/'.$id, $fileName);
					
					$docuploadfile[$i] = array(
						$i => $fileName,
					);
					$this->model->updateData('tbl_pelayanan', $docuploadfile[$i], $idx);				
				}
			} else {
				// No file was uploaded
			} 
		}
		
		$status = 3;
		$keterangan = 'Dokumen sudah direvisi, verifikasi awal ulang.';
		$data = [
			'status' => $status,
			'updated_at' => date("Y-m-d H:i:s"),
		];
		$this->model->updateData('tbl_pelayanan', $data, $idx);
			
		$datastatus = [
			'id_pelayanan' => $id,
			'ket_status' => $keterangan,
			'datetime' => date("Y-m-d H:i:s"),
		];
		$this->model->insertData('tbl_status',$datastatus);
		
		$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Dokumen revisi dikirim, Dokumen akan diverifikasi ulang oleh admin.", "success" );</script>');
		return redirect()->to('webapp/rekappelayanan');
	}
	
	public function tataruanglihat(){
		$id = $this->request->uri->getSegment(3);
		$idx['id_pelayanan'] = $this->request->uri->getSegment(3);
		$idu = session()->get('id_user');
		$data = [
			'title'=>'Pelayanan Sistem Informasi Penataan Ruang Kabupaten Indramayu',
			'aktif_rekappelayanan'=>'active',
			'header'=>'Pelayanan',
			'headertitle'=>'Lihat Data Pelayanan',
			'dt_pelayanan'=>$this->model->getDataPelayananTaruUser($idu, $id),
			'dt_status'=>$this->model->getSelectedData('tbl_status',$idx)->getResult(),
		];
		echo view('webapp/pages/v_header',$data);
		echo view('webapp/pelayanan/v_penataanruang_lihat');
		echo view('webapp/pages/v_footer');
	}
	
	public function reklame(){
		$data = [
			'title'=>'Pelayanan Sistem Informasi Penataan Ruang Kabupaten Indramayu',
			'aktif_pelayanan'=>'active',
			'header'=>'Pelayanan',
			'headertitle'=>'Kajian Reklame',
		];
		echo view('webapp/pages/v_header',$data);
		echo view('webapp/pelayanan/v_reklame');
		echo view('webapp/pages/v_footer');
	}
	
	public function prosesformreklame(){
		$id = str_replace("-", "", $this->uuid->uuid4());
		$idx['id_reklame'] = $id;
		$noregistrasi = $this->model->getNoRegistrasi();		
		$data = array(
			'id_reklame' => $id,
			'id_user' => session()->get('id_user'),
			'no_registrasi' => $noregistrasi,
			'nama_pemohon' => $this->request->getPost('nama_pemohon'),
			'telp' => $this->request->getPost('telp'),
			'nib' => $this->request->getPost('nib_perusahaan'),
			'nama_perusahaan' => $this->request->getPost('nama_perusahaan'),
			'alamat_perusahaan' => $this->request->getPost('alamat_perusahaan'),
			'email_perusahaan' => $this->request->getPost('email_perusahaan'),
			'tgl_registrasi' => date('Y-m-d'),
			'status' => 1,
			'created_at' => date("Y-m-d H:i:s"),
		);
		$this->model->insertData('tbl_reklame', $data);
		
		if (!is_dir(WRITEPATH . 'files/docupload/' . $id)) {
			mkdir(WRITEPATH . 'files/docupload/' . $id, 0755, true);
		}
		
		$docupload = ['doc_nib','doc_ktp'];
		foreach($docupload as $i){
			$fileupload = $this->request->getFile($i);
			if (!empty($fileupload)) {
				$validationRule = [
					$i => [
						'rules' => [
							'uploaded['.$i.']',
							'mime_in['.$i.',application/pdf]',
							'ext_in['.$i.',pdf]',
							'max_size['.$i.',10240]',
						],
					]
				];
				
				if (! $this->validate($validationRule)) {
					$this->session->setFlashdata('error', $this->validator->getErrors());
					return redirect()->back()->withInput();
				}
				
				$fileName = $fileupload->getRandomName();
				if ( $fileupload->isValid() && ! $fileupload->hasMoved()) {
					$fileupload->move(WRITEPATH . 'files/docupload/'.$id, $fileName);
					
					$docuploadfile[$i] = array(
						$i => $fileName,
					);
					$this->model->updateData('tbl_reklame', $docuploadfile[$i], $idx);				
				}
			} else {
				// No file was uploaded
			} 
		}
		
		$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Permohonan berhasil dikirim, silahkan lengkapi detail lokasi titik reklame", "success" );</script>');
		return redirect()->to('webapp/krkreklame/'.$id);
	}
	
	public function reklamelihat(){
		$id = $this->request->uri->getSegment(3);
		$idx['id_reklame'] = $this->request->uri->getSegment(3);
		$data = [
			'title'=>'Pelayanan Sistem Informasi Penataan Ruang Kabupaten Indramayu',
			'aktif_pelayanan'=>'active',
			'header'=>'Pelayanan',
			'headertitle'=>'Kajian Reklame',
			'dt_reklame' => $this->model->getSelectedData('tbl_reklame',$idx)->getResult(),
			'dt_reklame_detail' => $this->model->getSelectedData('tbl_reklame_detail',$idx)->getResult(),
		];
		echo view('webapp/pages/v_header',$data);
		echo view('webapp/pelayanan/v_reklame_lihat');
		echo view('webapp/pages/v_footer');
	}
	
	public function proseskrkreklame(){
		$id = $this->request->getGet('id');
		$idx['id_reklame'] = $this->request->getGet('id');
		
		$nama = $this->request->getPost('nama_pemohon');
		$telp = $this->request->getPost('telp');
		$noregistrasi = $this->request->getGet('noreg');
		
		$data = array(
			'nama_pemohon' => $this->request->getPost('nama_pemohon'),
			'telp' => $this->request->getPost('telp'),
			'nib' => $this->request->getPost('nib_perusahaan'),
			'nama_perusahaan' => $this->request->getPost('nama_perusahaan'),
			'alamat_perusahaan' => $this->request->getPost('alamat_perusahaan'),
			'email_perusahaan' => $this->request->getPost('email_perusahaan'),
			'tgl_registrasi' => date('Y-m-d'),
			'status' => 2,
			'updated_at' => date("Y-m-d H:i:s"),
		);
		$this->model->updateData('tbl_reklame', $data, $idx);
		
		if (!is_dir(WRITEPATH . 'files/docupload/' . $id)) {
			mkdir(WRITEPATH . 'files/docupload/' . $id, 0755, true);
		}
		
		$docupload = ['doc_nib','doc_ktp'];
		foreach($docupload as $i){
			$fileupload = $this->request->getFile($i);
			if (!empty($fileupload)) {
				$validationRule = [
					$i => [
						'rules' => [
							'mime_in['.$i.',application/pdf]',
							'ext_in['.$i.',pdf]',
							'max_size['.$i.',10240]',
						],
					]
				];
				
				if (! $this->validate($validationRule)) {
					$this->session->setFlashdata('error', $this->validator->getErrors());
					return redirect()->back()->withInput();
				}
				
				$fileName = $fileupload->getRandomName();
				if ( $fileupload->isValid() && ! $fileupload->hasMoved()) {
					$fileupload->move(WRITEPATH . 'files/docupload/'.$id, $fileName);
					
					$docuploadfile[$i] = array(
						$i => $fileName,
					);
					$this->model->updateData('tbl_reklame', $docuploadfile[$i], $idx);				
				}
			} else {
				// No file was uploaded
			} 
		}
		
		$datastatus = [
			'id_pelayanan' => $id,
			'ket_status' => 'Formulir pemohonan dikirim.',
			'datetime' => date("Y-m-d H:i:s"),
		];
		$this->model->insertData('tbl_status',$datastatus);
		
		$this->kirimnotifikasipendaftaran($telp, $nama, $noregistrasi);
		$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Permohonan berhasil dikirim, Dokumen akan diverifikasi oleh admin.", "success" );</script>');
		return redirect()->to('webapp/rekappelayanan');
	}
	
	public function krkreklame(){
		$id = $this->request->uri->getSegment(3);
		$idx['id_reklame'] = $this->request->uri->getSegment(3);
		$data = [
			'title'=>'Pelayanan Sistem Informasi Penataan Ruang Kabupaten Indramayu',
			'aktif_pelayanan'=>'active',
			'header'=>'Pelayanan',
			'headertitle'=>'Kajian Reklame',
			'dt_reklame' => $this->model->getSelectedData('tbl_reklame',$idx)->getResult(),
			'dt_reklame_detail' => $this->model->getSelectedData('tbl_reklame_detail',$idx)->getResult(),
		];
		echo view('webapp/pages/v_header',$data);
		echo view('webapp/pelayanan/v_reklame_formupload');
		echo view('webapp/pages/v_footer');
	}

	public function tambahkrkdetail(){
		$data = [
			'title'=>'Pelayanan Sistem Informasi Penataan Ruang Kabupaten Indramayu',
			'aktif_pelayanan'=>'active',
			'header'=>'Pelayanan',
			'headertitle'=>'Kajian Reklame',
			'idreklame' => $this->request->getGet('id'),
			'rdr' => $this->request->getGet('rdr'),
		];
		echo view('webapp/pages/v_header',$data);
		echo view('webapp/pelayanan/v_reklame_formupload_detail');
		echo view('webapp/pages/v_footer');
	}
	
	public function prosestambahkrkdetail(){
		$idr = $this->request->getGet('id');
		$rdr = $this->request->getGet('rdr');	
		$id = str_replace("-", "", $this->uuid->uuid4());
		$idx['id_reklame_detail'] = $id;
		$data = array(
			'id_reklame_detail' => $id,
			'id_reklame' => $idr,
			'brand_reklame' => $this->request->getPost('brand_reklame'),
			'alamat_reklame' => $this->request->getPost('alamat_reklame'),
			'lat_reklame' => $this->request->getPost('lat_reklame'),
			'lng_reklame' => $this->request->getPost('lng_reklame'),
			'penempatan_reklame' => $this->request->getPost('penempatan_reklame'),
			'kondisi_eksisting' => $this->request->getPost('kondisi_eksisting'),
		);
		$this->model->insertData('tbl_reklame_detail', $data);
		
		if (!is_dir(WRITEPATH . 'files/docupload/' . $idr . '/fotoreklame')) {
			mkdir(WRITEPATH . 'files/docupload/' . $idr . '/fotoreklame', 0755, true);
		}
		
		$docupload = ['foto_reklame1','foto_reklame2','ilustrasi_reklame'];
		foreach($docupload as $i){
			$fileupload = $this->request->getFile($i);
			if (!empty($fileupload)) {
				$validationRule = [
					$i => [
						'rules' => [
							'uploaded['.$i.']',
							'is_image['.$i.']',
							'mime_in['.$i.',image/jpg,image/jpeg,image/bmp,image/png]',
							'max_size['.$i.',10240]',
						],
					]
				];
				
				if (! $this->validate($validationRule)) {
					$this->session->setFlashdata('error', $this->validator->getErrors());
					return redirect()->back()->withInput();
				}
				
				$fileName = $fileupload->getRandomName();
				if ( $fileupload->isValid() && ! $fileupload->hasMoved()) {
					$fileupload->move(WRITEPATH . 'files/docupload/'.$idr.'/fotoreklame', $fileName);
					
					$docuploadfile[$i] = array(
						$i => $fileName,
					);
					$this->model->updateData('tbl_reklame_detail', $docuploadfile[$i], $idx);				
				}
			} else {
				// No file was uploaded
			} 
		}
		
		$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Data berhasil diinput", "success" );</script>');
		return redirect()->to('webapp/krkreklame/'.$idr);
	}
	
	public function lihatdtreklame(){
		$idx['id_reklame_detail'] = $this->request->uri->getSegment(3);
		$data = [
			'title'=>'Pelayanan Sistem Informasi Penataan Ruang Kabupaten Indramayu',
			'aktif_pelayanan'=>'active',
			'header'=>'Pelayanan',
			'headertitle'=>'Kajian Reklame',
			'dt_reklame_detail' => $this->model->getSelectedData('tbl_reklame_detail',$idx)->getResult(),
		];
		echo view('webapp/pages/v_header',$data);
		echo view('webapp/pelayanan/v_reklame_lihatdetail');
		echo view('webapp/pages/v_footer');
	}
	
	public function fotoreklame()
	{
		helper("filesystem");
		$id = $this->request->getGet('id');
		$foto = $this->request->getGet('foto');
		$path = WRITEPATH . 'files/docupload/'.$id.'/fotoreklame/';
		$filename = $this->request->getGet('foto');

		$fullpath = $path . $filename;
		$file = new \CodeIgniter\Files\File($fullpath, true);
		$binary = readfile($fullpath);
		return $this->response
			->setHeader('Content-Type', $file->getMimeType())
			->setHeader('Content-disposition', 'inline; filename="' . $file->getBasename() . '"')
			->setStatusCode(200)
			->setBody($binary);
	}
	
	public function lihatdokumen()
	{
		$id = $this->request->getGet('id');
		$filename = $this->request->getGet('doc');
		$data = [
			'title' => $filename,
			'doc' => $filename,
			'id' => $id,
		];
		echo view('webapp/pelayanan/v_lihat_dokumen',$data);
	}
	
	public function filedokumen()
	{
		helper("filesystem");
		$id = $this->request->getGet('id');
		$path = WRITEPATH . 'files/docupload/'.$id.'/';
		$filename = $this->request->getGet('doc');

		$fullpath = $path . $filename;
		$file = new \CodeIgniter\Files\File($fullpath, true);
		$binary = readfile($fullpath);
		return $this->response
			->setHeader('Content-Type', $file->getMimeType())
			->setHeader('Content-disposition', 'inline; filename="' . $file->getBasename() . '"')
			->setStatusCode(200)
			->setBody($binary);
	}
	
	private function kirimnotifikasipendaftaran($telp, $nama, $noregistrasi)
	{
		$setting = $this->model->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		if (($telp != '') && ($telp != '-') && ($telp != '0')) {
			//API V1
			$message = '*DPUPR Kabupaten Indramayu*' . PHP_EOL . '' . PHP_EOL . 'Dokumen permohonan anda telah kami terima dengan nomor registrasi *'.$noregistrasi.'*'. PHP_EOL .'Permohonan dan dokumen akan diverifikasi terlebih dahulu oleh Admin.'. PHP_EOL .'Status permohonan dapat dilihat pada menu tracking status.';

			$curl = curl_init();
			$token = $api;
			$data = [
				'phone' => $telp,
				'message' => $message,
			];
			curl_setopt(
				$curl,
				CURLOPT_HTTPHEADER,
				[
					"Authorization: $token",
				]
			);
			curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
			curl_setopt($curl, CURLOPT_URL, $server . "/api/send-message");
			curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
			curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
			$getResult = curl_exec($curl);
			curl_close($curl);

			$array = json_decode($getResult, true);
			foreach ($array['data']['messages'] as $row) {
				$idmessagge = $row["id"];
				$statusmessagge = $row["status"];
			}
			$deviceid = $array['data']['device_id'];

			$whatsapp = [
				'sender' => $sender,
				'phone' => $telp,
				'message' => $message,
				'id_message' => $idmessagge,
				'device_id' => $deviceid,
				'status' => $statusmessagge,
				'date_create' => date('Y-m-d H:i:s'),
				'date_send' => date('Y-m-d H:i:s'),
			];
			$this->model->insertData('tbl_wagateway', $whatsapp);
		}
	}
	
	private function kirimnotifaktivasi($nama, $telp, $aktivasi)
	{
		$setting = $this->model->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		if (($telp != '') && ($telp != '-') && ($telp != '0')) {
			//API V1
			$message = '*DPUPR Kabupaten Indramayu*' . PHP_EOL . '' . PHP_EOL . 'Pendaftaran akun Generasi Petarung anda berhasil. '. PHP_EOL .'Gunakan Kode Aktivasi *'.$aktivasi.'* untuk mengaktifkan akun anda.';

			$curl = curl_init();
			$token = $api;
			$data = [
				'phone' => $telp,
				'message' => $message,
			];
			curl_setopt(
				$curl,
				CURLOPT_HTTPHEADER,
				[
					"Authorization: $token",
				]
			);
			curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
			curl_setopt($curl, CURLOPT_URL, $server . "/api/send-message");
			curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
			curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
			$getResult = curl_exec($curl);
			curl_close($curl);

			$array = json_decode($getResult, true);
			foreach ($array['data']['messages'] as $row) {
				$idmessagge = $row["id"];
				$statusmessagge = $row["status"];
			}
			$deviceid = $array['data']['device_id'];

			$whatsapp = [
				'sender' => $sender,
				'phone' => $telp,
				'message' => $message,
				'id_message' => $idmessagge,
				'device_id' => $deviceid,
				'status' => $statusmessagge,
				'date_create' => date('Y-m-d H:i:s'),
				'date_send' => date('Y-m-d H:i:s'),
			];
			$this->model->insertData('tbl_wagateway', $whatsapp);
		}
	}
	
	private function kirimnotifakun($nama, $telp, $password)
	{
		$setting = $this->model->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		if (($telp != '') && ($telp != '-') && ($telp != '0')) {
			//API V1
			$message = '*DPUPR Kabupaten Indramayu*' . PHP_EOL . '' . PHP_EOL . 'Pendaftaran akun Generasi Petarung anda berhasil. '. PHP_EOL .'Nama : *'.$nama.'*'. PHP_EOL .'Username : *'.$telp.'*'. PHP_EOL .'Password : *'.$password.'*'. PHP_EOL .''. PHP_EOL .'Harap simpan pesan ini serta jangan beritahukan username dan password kepada siapapun.';

			$curl = curl_init();
			$token = $api;
			$data = [
				'phone' => $telp,
				'message' => $message,
			];
			curl_setopt(
				$curl,
				CURLOPT_HTTPHEADER,
				[
					"Authorization: $token",
				]
			);
			curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
			curl_setopt($curl, CURLOPT_URL, $server . "/api/send-message");
			curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
			curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
			$getResult = curl_exec($curl);
			curl_close($curl);

			$array = json_decode($getResult, true);
			foreach ($array['data']['messages'] as $row) {
				$idmessagge = $row["id"];
				$statusmessagge = $row["status"];
			}
			$deviceid = $array['data']['device_id'];

			$whatsapp = [
				'sender' => $sender,
				'phone' => $telp,
				'message' => $message,
				'id_message' => $idmessagge,
				'device_id' => $deviceid,
				'status' => $statusmessagge,
				'date_create' => date('Y-m-d H:i:s'),
				'date_send' => date('Y-m-d H:i:s'),
			];
			$this->model->insertData('tbl_wagateway', $whatsapp);
		}
	}
	
	private function generate_token(){
		$length = 6;
		$characters = '1234567890';
		$charactersLength = strlen($characters);
		$randomString = '';
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[rand(0, $charactersLength - 1)];
		}
		return $randomString;
	}
	
	public function get_kecamatan(){
		$idx['id_kabupaten'] = $this->request->getGet('id');
		$kecamatan = $this->model->getSelectedData('tbl_mkecamatan',$idx)->getResult();
		echo json_encode($kecamatan);
	}
	
	public function get_desa(){
		$idx['id_kecamatan'] = $this->request->getGet('id');
		$desa = $this->model->getSelectedData('tbl_mdesa',$idx)->getResult();
		echo json_encode($desa);
	}
}
