<?php

namespace App\Controllers;

use App\Models\Model_app;

class Statistik extends BaseController
{
	protected $session;
	protected $model;
	public function __construct()
	{
		$this->session = session();
		$this->model = new Model_app;
	}

	public function index()
	{
		$data = array(
			'title' => 'Statistik Aplikasi Siresa',
			'aktif_statistik' => 'active',
			'header' => 'Statistik',
			'headertitle' => 'Siresa',
		);
		echo view('bo/pages/v_header', $data);
		echo view('bo/statistik/v_statistik');
		echo view('bo/pages/v_footer');
	}
}
