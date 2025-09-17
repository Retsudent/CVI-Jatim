<?php

namespace App\Models;

use CodeIgniter\Model;

class Model_akses extends Model
{
	protected $session;
	public function __construct()
	{
		$this->session = session();
	}

	public function akses_superadmin()
	{
		$akses = $this->session->get('akses');
		if ($akses == 4) {
			$this->session->setFlashdata('alert', '<script>alert("Anda tidak memiliki akses pada menu ini.");</script>');
			redirect('dashboard');
		} else if ($akses == 3) {
			$this->session->setFlashdata('alert', '<script>alert("Anda tidak memiliki akses pada menu ini.");</script>');
			redirect('dashboard');
		} else if ($akses == 2) {
			$this->session->setFlashdata('alert', '<script>alert("Anda tidak memiliki akses pada menu ini.");</script>');
			redirect('dashboard');
		} else if ($akses == 1) {
			return;
		}
	}

	public function akses_admin()
	{
		$akses = $this->session->get('akses');
		if ($akses == 4) {
			$this->session->setFlashdata('alert', '<script>alert("Anda tidak memiliki akses pada menu ini.");</script>');
			redirect('dashboard');
		} else if ($akses == 3) {
			$this->session->setFlashdata('alert', '<script>alert("Anda tidak memiliki akses pada menu ini.");</script>');
			redirect('dashboard');
		} else if ($akses == 2) {
			$this->session->setFlashdata('alert', '<script>alert("Anda tidak memiliki akses pada menu ini.");</script>');
			redirect('dashboard');
		} else if ($akses == 1) {
			return;
		}
	}

	public function akses_petugas()
	{
		$akses = $this->session->get('akses');
		if ($akses == 4) {
			$this->session->setFlashdata('alert', '<script>alert("Anda tidak memiliki akses pada menu ini.");</script>');
			redirect('dashboard');
		} else if ($akses == 3) {
			$this->session->setFlashdata('alert', '<script>alert("Anda tidak memiliki akses pada menu ini.");</script>');
			redirect('dashboard');
		} else if ($akses == 2) {
			return;
		} else if ($akses == 1) {
			return;
		}
	}

	public function akses_all()
	{
		$akses = $this->session->get('akses');
		if ($akses == 4) {
			return;
		} else if ($akses == 3) {
			return;
		} else if ($akses == 2) {
			return;
		} else if ($akses == 1) {
			return;
		}
	}
}
