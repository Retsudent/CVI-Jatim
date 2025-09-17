<?php

namespace App\Controllers;

use App\Models\Model_app;

class Setting extends BaseController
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
		$data = array(
			'title' => 'Pengaturan Aplikasi',
			'open_master' => 'nav-item-expanded nav-item-open',
			'collapse_master' => 'show',
			'aktif_setting' => 'active',
			'header' => 'Master',
			'headertitle' => 'Pengaturan',
			'dt_kabupaten' => $this->model->getAllData('tbl_mkabupaten'),
			'dt_setting' => $this->model->getAllData('setting'),
		);
		echo view('bo/pages/v_header', $data);
		echo view('bo/pages/v_setting');
		echo view('bo/pages/v_footer');
	}

	public function update()
	{
		helper('security_helper');
		$id['idx'] = $this->request->getUri()->getSegment(3);
		$data = array(
			'id_kabupaten' => $this->request->getPost('kabupaten'),
			'nama_kabupaten' => $this->request->getPost('nama_kabupaten'),
			'kode_wilayah' => $this->request->getPost('kode_wilayah'),
			'kode_opd' => $this->request->getPost('kode_opd'),
			'nama_opd' => $this->request->getPost('nama_opd'),
			'notifikasi' => $this->request->getPost('notifikasi'),
			'cronjobkey'=>$this->request->getPost('cronjobkey'),
			'cronjobkeyencrypted'=>encrypt_url($this->request->getPost('cronjobkey')),
			'merchantPan' => $this->request->getPost('merchantPan'),
			'merchanthashkey' => $this->request->getPost('merchanthashkey'),
			'terminalUser' => $this->request->getPost('terminalUser'),
			'storelabel' => $this->request->getPost('storelabel'),
		);
		$this->model->updateData('setting', $data, $id);
		return redirect()->to('setting');
	}
}
