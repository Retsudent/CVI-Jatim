<?php

namespace App\Controllers;

use App\Models\Model_app;

class Peta extends BaseController
{
	protected $session;
	protected $model_app;
	
	public function __construct()
	{
		$this->session = session();
		$this->model_app = new Model_app;
	}

	public function index()
	{
		$data = [
			'title' => 'Peta Kabupaten Indramayu',
		];
		echo view('map/v_peta', $data);
	}
}
