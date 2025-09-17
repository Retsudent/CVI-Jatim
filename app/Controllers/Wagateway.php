<?php

namespace App\Controllers;

use App\Models\Model_app;
use App\Libraries\DataTables;

class Wagateway extends BaseController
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
	}

	public function pesan()
	{
		$data = array(
			'title' => 'Kirim Pesan WhatsApp',
			'open_wagateway' => 'nav-item-expanded nav-item-open',
			'aktif_wagatewaypesan' => 'active',
			'header' => 'WhatsApp Gateway',
			'headertitle' => 'Kirim Pesan WhatsApp',
		);
		echo view('bo/pages/v_header', $data);
		echo view('bo/wagateway/v_kirim_pesan');
		echo view('bo/pages/v_footer');
	}

	public function proseskirimpesan()
	{
		$message = $this->request->getPost('pesan');
		$penerima = $this->request->getPost('penerima');
		$telp = $this->request->getPost('penerima');
		$this->kirimpesankeluar($telp, $message);
		/*
		$dt_penerima = $this->model->getPenerimaPesan($penerima);
		foreach ($dt_penerima as $row) {
			$telp = $row->telp_or;
			$this->kirimpesankeluar($telp, $message);
		}
		*/
		$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Pesan berhasil dikirim", "success" );</script>');
		return redirect()->to('wagateway/rekap');
	}
	
	/*
	private function kirimpesankeluar($telp, $message)
	{
		$setting = $this->model->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		$message = '*DPUPR Kabupaten Indramayu*' . PHP_EOL . '' . PHP_EOL .$message;

		$whatsapp = array(
			'sender' => $sender,
			'phone' => $telp,
			'message' => $message,
			'status_pesan' => 0,
			'date_create' => date('Y-m-d H:i:s'),
		);
		$this->model->insertData('tbl_wagateway', $whatsapp);
	}
	*/
	
	private function kirimpesankeluar($telp, $message)
	{
		$setting = $this->model->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}
		$curl = curl_init();
		$token = $api;

		$message = '*DPUPR Kabupaten Indramayu*' . PHP_EOL . '' . PHP_EOL .$message;

		//API V1
		$data = [
			'phone' => $telp,
			'message' => $message,
		];
		curl_setopt(
			$curl,
			CURLOPT_HTTPHEADER,
			array(
				"Authorization: $token",
			)
		);
		curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
		curl_setopt($curl, CURLOPT_URL, $server . "/api/send-message");
		curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
		$result = curl_exec($curl);
		curl_close($curl);

		$array = json_decode($result, true);
		foreach ($array['data']['messages'] as $row) {
			$idmessagge = $row["id"];
			$statusmessagge = $row["status"];
		}
		$deviceid = $array['data']['device_id'];

		$whatsapp = array(
			'sender' => $sender,
			'phone' => $telp,
			'message' => $message,
			'status_pesan' => 1,
			'id_message' => $idmessagge,
			'device_id' => $deviceid,
			'status' => $statusmessagge,
			'date_create' => date('Y-m-d H:i:s'),
			'date_send' => date('Y-m-d H:i:s'),
		);
		$this->model->insertData('tbl_wagateway', $whatsapp);
	}

	public function rekap()
	{
		$dtwagateway = $this->model->getAllNotif();
		$data = array(
			'title' => 'WhatsApp Gateway',
			'open_wagateway' => 'nav-item-expanded nav-item-open',
			'aktif_wagatewayrekap' => 'active',
			'header' => 'WhatsApp Gateway',
			'headertitle' => 'Rekap Pesan Keluar',
			'dt_wagateway' => $dtwagateway,
		);
		echo view('bo/pages/v_header', $data);
		echo view('bo/wagateway/v_rekap_pesan');
		echo view('bo/pages/v_footer');
	}
	
	public function get_tablerekap()
    {
        $query = "SELECT * FROM tbl_wagateway";
        // $where  = array('nama_kategori' => 'Tutorial');
        $where  = null; 
        // jika memakai IS NULL pada where sql
        $isWhere = null;
        // $isWhere = 'artikel.deleted_at IS NULL';
        $search = array('phone','message');
        echo $this->DataTables->BuildDatatables($query, $where, $isWhere, $search);
    }
	
	public function hapuspesan(){
		$idx['id_wagateway'] = $this->request->uri->getSegment(3);
        $this->model->deleteData('tbl_wagateway',$idx);
        $this->session->setFlashdata('alert', '<script>swal( "Sukses", "Pesan berhasil dihapus.", "success" );</script>');
		return redirect()->back();
	}
}
