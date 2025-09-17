<?php

namespace App\Controllers;

use App\Models\Model_app;

class User extends BaseController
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
	}

	public function index()
	{
	}

	public function profile()
	{
		$admin = $this->session->get('akses') == 1;
		$operator1 = $this->session->get('akses') == 2;
		$operator2 = $this->session->get('akses') == 3;
		$operator3 = $this->session->get('akses') == 4;

		$id = $this->session->get('id_user');
		$idx['id_user'] = $this->session->get('id_user');
		$dt_informasi = $this->model->getSelectedData('tbl_user', $idx)->getResult();
		
		$data = array(
			'title' => 'Profile User Simtaru',
			'header' => 'User',
			'headertitle' => 'Profile User',
			'dt_informasi' => $dt_informasi,
			'dt_user' => $this->model->getSelectedData('tbl_user', $idx)->getResult(),
		);
		echo view('bo/pages/v_header', $data);
		echo view('bo/user/v_profile');
		echo view('bo/pages/v_footer');
	}

	public function editprofile()
	{
		$idx['id_user'] = $this->request->getPost('idx');
		$datauser = array(
			'nama' => $this->request->getPost('nama'),
			'alamat' => $this->request->getPost('alamat'),
			'telp' => $this->request->getPost('telp'),
			'email' => $this->request->getPost('email'),
			'updated_at' => date("Y-m-d H:i:s"),
		);
		$this->model->updateData('tbl_user', $datauser, $idx);
		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil diubah", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to('user/profile');
	}

	public function editkeamanan()
	{
		$idx['id_user'] = $this->request->getPost('idx');
		$datauser = array(
			'username' => $this->request->getPost('username'),
			'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
			'updated_at' => date("Y-m-d H:i:s"),
		);
		$this->model->updateData('tbl_user', $datauser, $idx);
		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil diubah", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to('user/profile');
	}
}
