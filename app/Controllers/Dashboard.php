<?php

namespace App\Controllers;

use App\Models\Model_app;

class Dashboard extends BaseController
{
	protected $session;
	protected $model_app;
	
	public function __construct()
	{
		$this->session = session();
		$this->model_app = new Model_app;
		
		helper(['number']);
	}

	public function index()
	{
		$data = [
			'title' => 'Dashboard Desa Wisata Kare',
			'open_dashboard' => 'open',
			'aktif_dashboard' => 'active',
			'open_dashboard' => 'nav-item-expanded nav-item-open',
			'header' => 'Home',
			'headertitle' => 'Dashboard',
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/pages/v_dashboard');
		echo view('bo/pages/v_footer');
	}
}
