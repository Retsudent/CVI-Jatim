<?php
namespace App\Controllers;

use App\Models\Model_app;

class Surat extends BaseController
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

		helper('security_helper');
	}

	public function teguran()
	{
		$data = array(
			'title' => 'Surat Teguran',
			'aktif_suratteguran' => 'active',
			'open_surat' => 'nav-item-expanded nav-item-open',
			'header' => 'Verifikasi',
			'headertitle' => 'Surat Teguran',
			'dt_surat' => $this->model->getAllSuratTeguran(),
		);
		echo view('bo/pages/v_header', $data);
		echo view('bo/surat/v_surat_teguran');
		echo view('bo/pages/v_footer');
	}

	public function verifikasiteguran()
	{
		$data = array(
			'title' => 'Verifikasi Surat Teguran',
			'aktif_verifikasiteguran' => 'active',
			'open_surat' => 'nav-item-expanded nav-item-open',
			'header' => 'Verifikasi',
			'headertitle' => 'Surat Teguran',
			'dt_surat' => $this->model->getAllVerifikasiTeguran(),
		);
		echo view('bo/pages/v_header', $data);
		echo view('bo/surat/v_verifikasi_teguran');
		echo view('bo/pages/v_footer');
	}

	public function prosesverifikasi()
	{
		$id = $this->request->getGet('id');
		$rdr = decrypt_url($this->request->getGet('rdr'));
		$dt_surat = $this->model->getDataVerifikasiTeguran($id);

		foreach ($dt_surat as $row) {
			$ids = $row->id_surat;
			$idsx['id_surat'] = $row->id_surat;
			$namaor = $row->nama_or;
			$alamator = $row->alamat_or;
			$telp = $row->telp_or;
			$cektelp = $row->telp_cek;
			$billing = $row->id_billing;
			$tarif = $row->total_tagihan;
			$periodetunggakan = $row->periodetunggakan;
			$tglsurat = $row->tgl_surat;
			$filesurat = $row->file_surat;
			if ($cektelp == 1) {
				$this->kirimnotifteguran($namaor, $alamator, $telp, $periodetunggakan, $billing, $tarif);
				$this->kirimfileteguran($telp, $tglsurat, $filesurat);
				$status = 2;
			} else {
				$status = 3;
			}
			
			$data = array(
				'status' => $status,
				'updated_at' => date('Y-m-d H:i:s'),
			);
			$this->model->updateData('tbl_surat', $data, $idsx);
		}
		$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Verifikasi berhasil", "success" );</script>');
		return redirect()->to($rdr);
	}

	public function prosesverifikasisemua()
	{
		$dt_surat = $this->model->getAllVerifikasiTeguran();
		foreach ($dt_surat as $row) {
			$ids = $row->id_surat;
			$idsx['id_surat'] = $row->id_surat;
			$namaor = $row->nama_or;
			$alamator = $row->alamat_or;
			$telp = $row->telp_or;
			$cektelp = $row->telp_cek;
			$billing = $row->id_billing;
			$tarif = $row->total_tagihan;
			$periodetunggakan = $row->periodetunggakan;
			$tglsurat = $row->tgl_surat;
			$filesurat = $row->file_surat;
			if ($cektelp == 1) {
				$this->kirimnotifteguran($namaor, $alamator, $telp, $periodetunggakan, $billing, $tarif);
				$this->kirimfileteguran($telp, $tglsurat, $filesurat);
				$status = 2;
			} else {
				$status = 3;
			}

			$data = array(
				'status' => $status,
				'updated_at' => date('Y-m-d H:i:s'),
			);
			$this->model->updateData('tbl_surat', $data, $idsx);
		}
		$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Verifikasi berhasil", "success" );</script>');
		return redirect()->to('surat/verifikasiteguran');
	}

	public function kirimulangnotifikasi()
	{
		$dt_surat = $this->model->getResendSuratTeguran();
		foreach ($dt_surat as $row) {
			$ids = $row->id_surat;
			$idsx['id_surat'] = $row->id_surat;
			$namaor = $row->nama_or;
			$alamator = $row->alamat_or;
			$telp = $row->telp_or;
			$cektelp = $row->telp_cek;
			$billing = $row->id_billing;
			$tarif = $row->total_tagihan;
			$periodetunggakan = $row->periodetunggakan;
			$tglsurat = $row->tgl_surat;
			$filesurat = $row->file_surat;
			if ($cektelp == 1) {
				$this->kirimnotifteguran($namaor, $alamator, $telp, $periodetunggakan, $billing, $tarif);
				$this->kirimfileteguran($telp, $tglsurat, $filesurat);
				$status = 2;
			} else {
				$status = 3;
			}

			$data = array(
				'status' => $status,
				'updated_at' => date('Y-m-d H:i:s'),
			);
			$this->model->updateData('tbl_surat', $data, $idsx);
		}
		$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Kirim ulang notifikasi berhasil", "success" );</script>');
		return redirect()->to('surat/teguran');
	}

	private function kirimnotifteguran($namaor, $alamator, $telp, $periodetunggakan, $billing, $tarif)
	{
		$setting = $this->model->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		if (($telp != '') && ($telp != '-') && ($telp != '0')) {
			//API V1		
			$message = '*Dinas Lingkungan Hidup Kabupaten Tegal*' . PHP_EOL . '' . PHP_EOL . 'Pelanggan Yth. *' . $namaor . '*, ' . PHP_EOL . 'Kami informasikan bahwa hingga pesan ini dikirimkan saudara masih mempunyai tunggakan Retribusi Persampahan sebagai berikut: ' . PHP_EOL . '' . PHP_EOL . 'Nomor Pelanggan : *' . $billing . '*' . PHP_EOL . 'Nama : ' . $namaor . '' . PHP_EOL . 'Alamat : ' . $alamator . '' . PHP_EOL . 'Periode Tunggakan : ' . $periodetunggakan . '' . PHP_EOL . 'Total Tunggakan : *Rp ' . number_format($tarif, 0, ",", ".") . '* ' . PHP_EOL . '' . PHP_EOL . 'Segera lakukan pembayaran tagihan retribusi anda melalui atm bank jateng / bank lain, internet banking, mobile banking, agen lakupandai, dan QRIS Bank Indonesia.' . PHP_EOL . 'Surat teguran dan cara pembayaran retribusi non tunai dapat diunduh pada lampiran pesan ini.' . PHP_EOL . '' . PHP_EOL . 'Terima kasih' . PHP_EOL . '' . PHP_EOL . 'NB : _Abaikan pesan ini jika sudah melakukan pembayaran retribusi_';

			$curl = curl_init();
			$token = $api;
			$data = [
				'phone' => $telp,
				'message' => $message,
			];
			curl_setopt(
				$curl,
				CURLOPT_HTTPHEADER,
				[
					"Authorization: $token",
				]
			);
			curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
			curl_setopt($curl, CURLOPT_URL, $server . "/api/send-message");
			curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
			curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
			$getResult = curl_exec($curl);
			curl_close($curl);

			$array = json_decode($getResult, true);
			foreach ($array['data']['messages'] as $row) {
				$idmessagge = $row["id"];
				$statusmessagge = $row["status"];
			}
			$deviceid = $array['data']['device_id'];

			$whatsapp = [
				'sender' => $sender,
				'phone' => $telp,
				'message' => $message,
				'id_message' => $idmessagge,
				'device_id' => $deviceid,
				'status' => $statusmessagge,
				'date_create' => date('Y-m-d H:i:s'),
				'date_send' => date('Y-m-d H:i:s'),
			];
			$this->model->insertData('tbl_wagateway', $whatsapp);
		}
	}
	
	private function kirimfileteguran($telp, $tglsurat, $filesurat)
	{
		$setting = $this->model->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		$y = date('Y', strtotime($tglsurat));
		$m = date('m', strtotime($tglsurat));

		if (($telp != '') && ($telp != '-')) {
			$curl = curl_init();
			$token = $api;
			$document = base_url() . 'download/teguran/'.$filesurat;
			$data = [
				'phone' => $telp,
				'document' => $document,
			];

			curl_setopt(
				$curl,
				CURLOPT_HTTPHEADER,
				[
					"Authorization: $token",
				]
			);
			curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
			curl_setopt($curl, CURLOPT_URL, $server . "/api/send-document");
			curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
			curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
			$getResult = curl_exec($curl);
			curl_close($curl);
			
			$array = json_decode($getResult, true);
			$status = $array['message'];
			if($status!='document invalid'){
				foreach ($array['data']['messages'] as $row) {
					$idmessagge = $row["id"];
					$statusmessagge = $row["status"];
				}
				$deviceid = $array['data']['device_id'];

				$whatsapp = [
					'sender' => $sender,
					'phone' => $telp,
					'message' => $filesurat,
					'id_message' => $idmessagge,
					'device_id' => $deviceid,
					'status' => $statusmessagge,
					'date_create' => date('Y-m-d H:i:s'),
					'date_send' => date('Y-m-d H:i:s'),
				];
				$this->model->insertData('tbl_wagateway', $whatsapp);
			}
		}
	}
}
