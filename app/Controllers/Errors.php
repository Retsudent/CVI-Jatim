<?php

namespace App\Controllers;

class Errors extends BaseController
{
	public function __construct()
	{
	}

	public function index()
	{
		$data = array(
			'title' => 'Error',
		);
		echo view('bo/pages/v_auth_header', $data);
		echo view('bo/pages/v_error');
		echo view('bo/pages/v_auth_footer');
	}
}
