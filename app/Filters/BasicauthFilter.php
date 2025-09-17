<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class BasicauthFilter implements FilterInterface
{
	public function before(RequestInterface $request, $arguments = null)
	{
		//print_r($_SERVER);
		$username = isset($_SERVER['PHP_AUTH_USER']) ? $_SERVER['PHP_AUTH_USER'] : "";
		$password = isset($_SERVER['PHP_AUTH_PW']) ? $_SERVER['PHP_AUTH_PW'] : "";
		
		if($username != "S1r35ikSl4wi" || $password != "h2H44pSiRe5ikDLHSl4wi"){
          
			header("Content-type: application/json");
          
			echo json_encode(array(
				"resp_code" => "03",
				"rest_desc" => "Failed to Get Token"
			));
			die;
		}
	}

	public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
	{
		//
	}
}