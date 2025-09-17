<?php

namespace App\Controllers;

use App\Models\Model_app;
use App\Models\Model_akses;

class Cetak extends BaseController
{
	protected $session;
	protected $model;
	protected $db;
	protected $request;
	protected $uuid;
	public function __construct()
	{
		$this->session = session();
		$this->model = new Model_app;
		$this->db = db_connect();
		$this->request = \Config\Services::request();
		$this->uuid = new \Ramsey\Uuid\UuidFactory();

		helper(['form', 'url', 'number']);
	}

	public function kwitansitunai()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['idx_tiket'] = $this->request->getUri()->getSegment(3);
		$data = array(
			'dt_tiket' => $this->model->getDataTiket($id),
			'dt_tiketrinci' => $this->model->getSelectedData('tiket_detail', $idx)->getResult(),
		);
		echo view('app/cetak/cetak_kwitansi', $data);
	}

	public function qris()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['idx_tiket'] = $this->request->getUri()->getSegment(3);
		$data = array(
			'dt_tiket' => $this->model->getDataTiketQris($id),
		);
		echo view('app/cetak/cetak_qris', $data);
	}
}
