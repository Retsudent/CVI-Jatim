<?php

namespace App\Controllers;

use App\Models\Model_app;
use App\Libraries\DataTables;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Pasar extends BaseController
{
	protected $session;
	protected $model;
	protected $request;
	protected $uuid;
	public function __construct()
	{
		$this->session = session();
		$this->model = new Model_app;
		$this->request = \Config\Services::request();
		$this->uuid = new \Ramsey\Uuid\UuidFactory();
		$this->DataTables = new DataTables();

		helper(['form', 'url','number','secgetUri()ty_helper']);
	}

	public function index()
	{
		if( session()->get('akses') == 1 || session()->get('akses') == 2 || session()->get('akses') == 5){
			$data = [
				'title' => 'Data Pasar',
				'aktif_pasar' => 'active',
				'open_pasar' => 'nav-item-expanded nav-item-open',
				'collapse_pasar' => 'show',
				'header' => 'Pasar',
				'headertitle' => 'Data Pasar',
				'dt_pasar' => $this->model->getAllPasar(),
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/pasar/v_pasar');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function tambah()
	{
		if( session()->get('akses') == 1 || session()->get('akses') == 2){
			$dt_setting = $this->model->getAllData('tbl_setting');
			foreach ($dt_setting as $row) {
				$idk = $row->id_kabupaten;
			}

			$data = [
				'title' => 'Tambah Pasar',
				'aktif_pasar' => 'active',
				'open_pasar' => 'nav-item-expanded nav-item-open',
				'collapse_pasar' => 'show',
				'header' => 'Pasar',
				'headertitle' => 'Tambah Pasar',
				'dt_kecamatan' => $this->model->getSelectedData('tbl_mkecamatan', ['id_kabupaten' => $idk])->getResult(),
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/pasar/v_pasar_tambah');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}
	
	public function prosestambah()
	{
		if( session()->get('akses') == 1 || session()->get('akses') == 2){
			$idpasar = str_replace("-", "", $this->uuid->uuid4());
			$datapasar = [
				'id_pasar' => $idpasar,
				'id_kecamatan' => $this->request->getPost('kecamatan'),
				'id_desa' => $this->request->getPost('desa'),
				'kode_pasar' => $this->request->getPost('kode_pasar'),
				'nama_pasar' => $this->request->getPost('nama_pasar'),
				'alamat_pasar' => $this->request->getPost('alamat_pasar'),
				'created_at' => date("Y-m-d H:i:s"),
			];
			$this->model->insertData('tbl_pasar', $datapasar);
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil ditambahkan", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('pasar');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}
	
	public function edit()
	{
		if( session()->get('akses') == 1 || session()->get('akses') == 2){
			$id = $this->request->getUri()->getSegment(3);
			$idx['id_pasar'] = $this->request->getUri()->getSegment(3);
			$dt_setting = $this->model->getAllData('tbl_setting');
			foreach ($dt_setting as $row) {
				$idk = $row->id_kabupaten;
			}
			$data = [
				'title' => 'Edit Pasar',
				'aktif_pasar' => 'active',
				'open_pasar' => 'nav-item-expanded nav-item-open',
				'collapse_pasar' => 'show',
				'header' => 'Pasar',
				'headertitle' => 'Edit Pasar',
				'dt_kecamatan' => $this->model->getSelectedData('tbl_mkecamatan', ['id_kabupaten' => $idk])->getResult(),
				'dt_desa' => $this->model->getAllWildesa($idk),
				'dt_pasar' => $this->model->getSelectedData('tbl_pasar', $idx)->getResult(),
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/pasar/v_pasar_edit');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}
	
	public function prosesedit()
	{
		if( session()->get('akses') == 1 || session()->get('akses') == 2){
			$idx['id_pasar'] = $this->request->getPost('idx');
			$datapasar = [
				'id_kecamatan' => $this->request->getPost('kecamatan'),
				'id_desa' => $this->request->getPost('desa'),
				'kode_pasar' => $this->request->getPost('kode_pasar'),
				'nama_pasar' => $this->request->getPost('nama_pasar'),
				'alamat_pasar' => $this->request->getPost('alamat_pasar'),
				'created_at' => date("Y-m-d H:i:s"),
			];
			$this->model->updateData('tbl_pasar', $datapasar, $idx);
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil diubah", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('pasar');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}
	
	public function hapus()
	{
		if( session()->get('akses') == 1 || session()->get('akses') == 2){
			$idx['id_pasar'] = $this->request->getUri()->getSegment(3);
			$cekdata = $this->model->getSelectedData('tbl_pedagang', $idx)->getNumRows();
			if($cekdata == 0){
				$this->model->deleteData('tbl_pasar', $idx);
				$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil dihapus", showConfirmButton: false, timer: 2000});;</script>');
			} else {
				$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Data pasar sudah digunakan, tidak dapat dihapus", showConfirmButton: false, timer: 2000});;</script>');
			}
			return redirect()->to('pasar');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}
	
	public function lihat()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_pasar'] = $this->request->getUri()->getSegment(3);
		$data = [
			'title' => 'Lihat Pasar',
			'aktif_pasar' => 'active',
			'open_pasar' => 'nav-item-expanded nav-item-open',
			'collapse_pasar' => 'show',
			'header' => 'Pasar',
			'headertitle' => 'Lihat Pasar',
			'dt_pasar' => $this->model->getDataPasar($id),
			'dt_petugas' => $this->model->getPetugasPasar($id),
			'dt_pedagang' => $this->model->getDataPedagangPasar($id),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/pasar/v_pasar_lihat');
		echo view('bo/pages/v_footer');
	}
	
	public function tambahpetugas()
	{
		if( session()->get('akses') == 1 || session()->get('akses') == 2){
			$id = $this->request->getUri()->getSegment(3);
			$idx['id_pasar'] = $this->request->getUri()->getSegment(3);
			$data = [
				'title' => 'Tambah Petugas',
				'aktif_pasar' => 'active',
				'open_pasar' => 'nav-item-expanded nav-item-open',
				'collapse_pasar' => 'show',
				'header' => 'Pasar',
				'headertitle' => 'Tambah Petugas',
				'dt_pasar' => $this->model->getSelectedData('tbl_pasar',$idx)->getResult(),
				'dt_akses' => $this->model->getSelectedData('tbl_akses',array('jenis_akses'=>'operator'))->getResult(),
				'idx' => $id,
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/pasar/v_petugas_tambah');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}
	
	public function prosestambahpetugas()
	{
		if( session()->get('akses') == 1 || session()->get('akses') == 2){
			$id = $this->request->getPost('idx');
			$iduser = str_replace("-", "", $this->uuid->uuid4());
			$datakoor = [
				'id_koor' => str_replace("-", "", $this->uuid->uuid4()),
				'id_user' => $iduser,
				'id_pasar' => $this->request->getPost('idx'),
				'nip_koor' => $this->request->getPost('nip'),
				'nama_koor' => $this->request->getPost('nama'),
				'alamat_koor' => $this->request->getPost('alamat'),
				'telp_koor' => $this->request->getPost('telp'),
				'created_at' => date("Y-m-d H:i:s"),
			];
			$datauser = [
				'id_user' => $iduser,
				'nama' => $this->request->getPost('nama'),
				'alamat' => $this->request->getPost('alamat'),
				'telp' => $this->request->getPost('telp'),
				'username' => $this->request->getPost('username'),
				'password'=>password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
				'akses'=>$this->request->getPost('akses'),
				'created_at' => date("Y-m-d H:i:s"),
			];
			$this->model->insertData('tbl_koordinator', $datakoor);
			$this->model->insertData('tbl_user', $datauser);
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil ditambahkan", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('pasar/lihat/'.$id);
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}
	
	public function editpetugas()
	{
		if( session()->get('akses') == 1 || session()->get('akses') == 2){
			$id = $this->request->getUri()->getSegment(3);
			$idx['id_petugas'] = $this->request->getUri()->getSegment(3);
			$data = [
				'title' => 'Edit Petugas',
				'aktif_pasar' => 'active',
				'open_pasar' => 'nav-item-expanded nav-item-open',
				'collapse_pasar' => 'show',
				'header' => 'Pasar',
				'headertitle' => 'Edit Petugas',
				'dt_pasar' => $this->model->getAllData('tbl_pasar'),
				'dt_akses' => $this->model->getSelectedData('tbl_akses',array('jenis_akses'=>'operator'))->getResult(),
				'dt_petugas' => $this->model->getDataPetugas($id),
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/pasar/v_petugas_edit');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}
	
	public function proseseditpetugas()
	{
		$idx['id_user'] = $this->request->getPost('idx');
		$idp = $this->request->getPost('pasar');
		$datakoor = [
			'id_pasar' => $this->request->getPost('pasar'),
			'nip_koor' => $this->request->getPost('nip'),
			'nama_koor' => $this->request->getPost('nama'),
			'alamat_koor' => $this->request->getPost('alamat'),
			'telp_koor' => $this->request->getPost('telp'),
			'updated_at' => date("Y-m-d H:i:s"),
		];
		$datauser = [
			'nama' => $this->request->getPost('nama'),
			'alamat' => $this->request->getPost('alamat'),
			'telp' => $this->request->getPost('telp'),
			'updated_at' => date("Y-m-d H:i:s"),
		];
		$this->model->updateData('tbl_koordinator', $datakoor, $idx);
		$this->model->updateData('tbl_user', $datauser, $idx);
		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil diubah", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to('pasar/lihat/'.$idp);
	}
	
	public function edituserpetugas()
	{
		if( session()->get('akses') == 1 || session()->get('akses') == 2){
			$id = $this->request->getUri()->getSegment(3);
			$idx['id_petugas'] = $this->request->getUri()->getSegment(3);
			$data = [
				'title' => 'Edit User Petugas',
				'aktif_pasar' => 'active',
				'open_pasar' => 'nav-item-expanded nav-item-open',
				'collapse_pasar' => 'show',
				'header' => 'Pasar',
				'headertitle' => 'Edit User Petugas',
				'dt_pasar' => $this->model->getAllData('tbl_pasar'),
				'dt_akses' => $this->model->getSelectedData('tbl_akses',array('jenis_akses'=>'operator'))->getResult(),
				'dt_petugas' => $this->model->getDataPetugas($id),
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/pasar/v_petugas_edit_user');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}
	
	public function prosesedituserpetugas()
	{
		$idx['id_user'] = $this->request->getPost('idx');
		$idp = $this->request->getPost('pasar');
		$datauser = [
			'username' => $this->request->getPost('username'),
			'password'=>password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
			'updated_at' => date("Y-m-d H:i:s"),
		];
		$this->model->updateData('tbl_user', $datauser, $idx);
		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil diubah", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to('pasar/lihat/'.$idp);
	}
	
	public function pedagang()
	{
		$admin = session()->get('akses') == 1;
		$opdinas = session()->get('akses') == 2;
		$opadmpasar = session()->get('akses') == 3;
		$oppasar = session()->get('akses') == 4;
		$opview = session()->get('akses') == 5;
		
		$idp = $this->session->get('id_pasar');
		$idpx['id_pasar'] = $this->session->get('id_pasar');
		if ($admin || $opdinas || $opview) {
			$dt_pedagang = $this->model->getAllPedagang();
		} else if ($opadmpasar || $oppasar) {
			$dt_pedagang = $this->model->getAllPedagangUser($idp);
		}
		
		$data = [
			'title' => 'Data Pedagang',
			'aktif_pedagang' => 'active',
			'open_pasar' => 'nav-item-expanded nav-item-open',
			'collapse_pasar' => 'show',
			'header' => 'Pasar',
			'headertitle' => 'Data Pedagang',
			'dt_pedagang' => $dt_pedagang,
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/pasar/v_pedagang');
		echo view('bo/pages/v_footer');
	}
	
	public function tambahpedagang()
	{
		if( session()->get('akses') == 1 || session()->get('akses') == 2 || session()->get('akses') == 3){
			$admin = session()->get('akses') == 1;
			$opdinas = session()->get('akses') == 2;
			$opadmpasar = session()->get('akses') == 3;
			$oppasar = session()->get('akses') == 4;
			$opview = session()->get('akses') == 5;
			
			$idp = $this->session->get('id_pasar');
			$idpx['id_pasar'] = $this->session->get('id_pasar');
			if ($admin || $opdinas || $opview) {
				$dt_pasar = $this->model->getAllData('tbl_pasar');
			} else if ($opadmpasar || $oppasar) {
				$dt_pasar = $this->model->getSelectedData('tbl_pasar',$idpx)->getResult();
			}
			
			$data = [
				'title' => 'Tambah Pedagang',
				'aktif_pedagang' => 'active',
				'open_pasar' => 'nav-item-expanded nav-item-open',
				'collapse_pasar' => 'show',
				'header' => 'Pasar',
				'headertitle' => 'Tambah Pedagang',
				'dt_pasar' => $dt_pasar,
				'dt_jenislapak' => $this->model->getAllData('tbl_mjenis_objekretribusi'),
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/pasar/v_pedagang_tambah');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function prosestambahpedagang()
	{
		$dt_setting = $this->model->getAllData('tbl_setting');
		foreach ($dt_setting as $row) {
			$opd = $row->kode_opd;
		}
		$jnsx['id_jenis_or'] = $this->request->getPost('jenis_lapak');
		$dt_jenisor = $this->model->getSelectedData('tbl_mjenis_objekretribusi', $jnsx)->getResult();
		foreach ($dt_jenisor as $row) {
			$kdor = $row->kode_jenis_or;
			$jenis_or = $row->jenis_or;
		}
		$idp = $this->request->getPost('pasar');
		$idpx['id_pasar'] = $this->request->getPost('pasar');
		$dt_pasar = $this->model->getSelectedData('tbl_pasar', $idpx)->getResult();
		foreach ($dt_pasar as $row){
			$kdp = $row->kode_pasar;
		}
		$kode_billing = $this->model->getKodeBilling($opd, $kdor, $kdp, $idp);
		$username = $this->request->getPost('username');
		if (!empty($username)) {
			$iduser = str_replace("-", "", $this->uuid->uuid4());
			$datauser = [
				'id_user' => $iduser,
				'nama' => $this->request->getPost('nama'),
				'alamat' => $this->request->getPost('alamat'),
				'telp' => $this->request->getPost('telp'),
				'username' => $this->request->getPost('username'),
				'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
				'akses' => 4,
				'created_at' => date("Y-m-d H:i:s"),
			];
			$this->model->insertData('tbl_user', $datauser);
		} else {
			$iduser = '';
		}
		$data = [
			'id_pedagang' => str_replace("-", "", $this->uuid->uuid4()),
			'id_user' => $iduser,
			'id_pasar' => $this->request->getPost('pasar'),
			'kode_billing' => $kode_billing,
			'year_billing' => date('Y'),
			'kode_lapak' => $this->request->getPost('kode_lapak'),
			'jenis_lapak' => $jenis_or,
			'nama_lapak' => $this->request->getPost('nama_lapak'),
			'jualan' => $this->request->getPost('jualan'),
			'dasaran' => $this->request->getPost('dasaran'),
			'nama_pedagang' => $this->request->getPost('nama_pedagang'),
			'alamat_pedagang' => $this->request->getPost('alamat_pedagang'),
			'telp_pedagang' => $this->request->getPost('telp_pedagang'),
			'telp_cek' => $this->request->getPost('telp_cek'),
			'tarif' => $this->request->getPost('tarif'),
			'terbilang' => $this->terbilang($this->request->getPost('tarif')),
			'qrdata' => $this->uuid->uuid4(),
			'created_at' => date("Y-m-d H:i:s"),
		];
		$this->model->insertData('tbl_pedagang', $data);
		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil ditambahkan", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to('pasar/pedagang');
	}
	
	public function editpedagang()
	{
		if( session()->get('akses') == 1 || session()->get('akses') == 2 || session()->get('akses') == 3){
			$admin = session()->get('akses') == 1;
			$opdinas = session()->get('akses') == 2;
			$opadmpasar = session()->get('akses') == 3;
			$oppasar = session()->get('akses') == 4;
			$opview = session()->get('akses') == 5;
			
			$idp = $this->session->get('id_pasar');
			$idpx['id_pasar'] = $this->session->get('id_pasar');
			if ($admin || $opdinas || $opview) {
				$dt_pasar = $this->model->getAllData('tbl_pasar');
			} else if ($opadmpasar || $oppasar) {
				$dt_pasar = $this->model->getSelectedData('tbl_pasar',$idpx)->getResult();
			}
			
			$id = $this->request->getUri()->getSegment(3);
			$idx['id_pedagang'] = $this->request->getUri()->getSegment(3);
			$dtpedagang = $this->model->getDataPedagang($id);

			$data = [
				'title' => 'Edit Pedagang',
				'aktif_pedagang' => 'active',
				'open_pasar' => 'nav-item-expanded nav-item-open',
				'collapse_pasar' => 'show',
				'header' => 'Pasar',
				'headertitle' => 'Edit Pedagang',
				'dt_pasar' => $dt_pasar,
				'dt_jenislapak' => $this->model->getAllData('tbl_mjenis_objekretribusi'),
				'dt_pedagang' => $dtpedagang,
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/pasar/v_pedagang_edit');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}
	
	public function proseseditpedagang()
	{
		$id = $this->request->getPost('idx');
		$idx['id_pedagang'] = $this->request->getPost('idx');
		$data = [
			'id_pasar' => $this->request->getPost('pasar'),
			'kode_lapak' => $this->request->getPost('kode_lapak'),
			'jenis_lapak' => $this->request->getPost('jenis_lapak'),
			'nama_lapak' => $this->request->getPost('nama_lapak'),
			'jualan' => $this->request->getPost('jualan'),
			'dasaran' => $this->request->getPost('dasaran'),
			'nama_pedagang' => $this->request->getPost('nama_pedagang'),
			'alamat_pedagang' => $this->request->getPost('alamat_pedagang'),
			'telp_pedagang' => $this->request->getPost('telp_pedagang'),
			'telp_cek' => $this->request->getPost('telp_cek'),
			'tarif' => $this->request->getPost('tarif'),
			'terbilang' => $this->terbilang($this->request->getPost('tarif')),
			'qrdata' => $this->uuid->uuid4(),
			'updated_at' => date("Y-m-d H:i:s"),
		];
		$this->model->updateData('tbl_pedagang', $data, $idx);
		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil diubah", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to('pasar/pedagang');
	}


	public function hapuspedagang()
	{
		if( session()->get('akses') == 1 || session()->get('akses') == 2 || session()->get('akses') == 3){
			$idx['id_pedagang'] = $this->request->getUri()->getSegment(3);
			$cekdata = $this->model->getSelectedData('tbl_retribusi', $idx)->getNumRows();
			if($cekdata == 0){
				$this->model->deleteData('tbl_pedagang', $idx);
				$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil dihapus", showConfirmButton: false, timer: 2000});;</script>');
			} else {
				$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Data pasar sudah digunakan, tidak dapat dihapus", showConfirmButton: false, timer: 2000});;</script>');
			}
			return redirect()->to('pasar/pedagang');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function lihatpedagang()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_pedagang'] = $this->request->getUri()->getSegment(3);
		$dtpedagang = $this->model->getDataPedagang($id);

		$data = [
			'title' => 'Lihat Pedagang',
			'aktif_pedagang' => 'active',
			'open_pasar' => 'nav-item-expanded nav-item-open',
			'collapse_pasar' => 'show',
			'header' => 'Pasar',
			'headertitle' => 'Lihat Pedagang',
			'dt_pedagang' => $dtpedagang,
			'dt_retribusi' => $this->model->getDataPedagangTagihan($id),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/pasar/v_pedagang_lihat');
		echo view('bo/pages/v_footer');
	}
	
	public function get_tableretribusipedagang($id)
    {
        $query = "SELECT * FROM tbl_retribusi";
        //$where  = array('id_pedagang' => $id);
       // $where  = null; 
        // jika memakai IS NULL pada where sql
        $isWhere = null;
        // $isWhere = 'artikel.deleted_at IS NULL';
        $search = array('phone','message');
        echo $this->DataTables->BuildDatatables($query, $where, $isWhere, $search);
    }
	

	
	public function get_desa()
	{
		$idx['id_kecamatan'] = $this->request->getGet('id');
		$desa = $this->model->getSelectedData('tbl_mdesa', $idx)->getResult();
		echo json_encode($desa);
	}

	public function get_korlap()
	{
		$idx['id_korlap'] = $this->request->getPost('id');
		$korlap = $this->model->getSelectedData('tbl_korlap', $idx)->getResult();
		echo json_encode($korlap);
	}

	public function get_ceknik()
	{
		$id['ktp_jukir'] = $this->request->getPost('id');
		$nik = $this->model->getSelectedData('tbl_jukir', $id)->getResult();
		echo json_encode($nik);
	}

	public function get_cekuser()
	{
		$idx['username'] = $this->request->getGet('id');
		$user = $this->model->getSelectedData('tbl_user', $idx)->getResult();
		echo json_encode($user);
	}

	public function get_billing()
	{
		$dt_setting = $this->model->getAllData('tbl_setting');
		foreach ($dt_setting as $row) {
			$kode = $row->kode_wilayah . '' . $row->kode_opd;
		}
		$id = $this->request->getGet('id');
		$idx['id_zona'] = $this->request->getGet('id');
		$dt_zona =  $this->model->getSelectedData('tbl_zona', $idx)->getResult();
		foreach ($dt_zona as $row) {
			$idz = $row->kode_zona;
		}
		$billing = $this->model->getKodeBilling($id, $idz, $kode);
		echo $billing;
	}

	public function get_dataobjekretribusi()
	{
		$idx['id_or'] = $this->request->getGet('id');
		$dtor = $this->model->getSelectedData('tbl_objek_retribusi', $idx)->getResult();
		echo json_encode($dtor);
	}

	private function generate_kode()
	{
		$length = 14;
		$characters = '1234567890ABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$charactersLength = strlen($characters);
		$randomString = '';
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[rand(0, $charactersLength - 1)];
		}
		return $randomString;
	}

	private function kekata($x)
	{
		$x = abs($x);
		$angka = [
			"", "Satu", "Dua", "Tiga", "Empat", "Lima",
			"Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas"
		];
		$temp = "";
		if ($x < 12) {
			$temp = " " . $angka[$x];
		} else if ($x < 20) {
			$temp = $this->kekata($x - 10) . " Belas";
		} else if ($x < 100) {
			$temp = $this->kekata($x / 10) . " Puluh" . $this->kekata($x % 10);
		} else if ($x < 200) {
			$temp = " Seratus" . $this->kekata($x - 100);
		} else if ($x < 1000) {
			$temp = $this->kekata($x / 100) . " Ratus" . $this->kekata($x % 100);
		} else if ($x < 2000) {
			$temp = " Seribu" . $this->kekata($x - 1000);
		} else if ($x < 1000000) {
			$temp = $this->kekata($x / 1000) . " Ribu" . $this->kekata($x % 1000);
		} else if ($x < 1000000000) {
			$temp = $this->kekata($x / 1000000) . " Juta" . $this->kekata($x % 1000000);
		} else if ($x < 1000000000000) {
			$temp = $this->kekata($x / 1000000000) . " Milyar" . $this->kekata(fmod($x, 1000000000));
		} else if ($x < 1000000000000000) {
			$temp = $this->kekata($x / 1000000000000) . " Trilyun" . $this->kekata(fmod($x, 1000000000000));
		}
		return $temp;
	}

	private function terbilang($x, $style = 4)
	{
		if ($x < 0) {
			$hasil = "minus " . trim($this->kekata($x));
		} else {
			$hasil = trim($this->kekata($x));
		}
		switch ($style) {
			case 1:
				$hasil = strtoupper($hasil);
				break;
			case 2:
				$hasil = strtolower($hasil);
				break;
			case 3:
				$hasil = ucwords($hasil);
				break;
			default:
				$hasil = ucfirst($hasil);
				break;
		}
		return $hasil;
	}
	
	private function kirimnotifakun($type, $nama, $telp, $username, $password)
	{
		$setting = $this->model->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		if (($telp != '') && ($telp != '-') && ($telp != '0')) {
			if($type=='add'){
				$typedata = 'dibuat';
			} else if($type=='edit'){
				$typedata = 'diperbarui';
			}
			$message = '*Dinas Lingkungan Hidup Kabupaten Tegal*' . PHP_EOL . '' . PHP_EOL . 'Pelanggan Yth. sdr/i *' . $nama . '*, ' . PHP_EOL . 'Akun Aplikasi Silansah (Sistem Retribusi Pelayanan Persampahan dan Kebersihan) anda telah '.$typedata.' dengan data berikut : ' . PHP_EOL . '' . PHP_EOL . 'Username : *' . $username . '*' . PHP_EOL . 'Password : *' . $password . '*' . PHP_EOL . '' . PHP_EOL . 'Harap simpan pesan ini serta jangan beritahukan username dan password anda kepada siapapun.' . PHP_EOL . '' . PHP_EOL . 'Terima kasih';
			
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
}
