<?php

namespace App\Controllers;

use App\Models\Model_app;
use App\Models\Model_api;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class Api extends ResourceController
{
	protected $session;
	protected $model_app;
	protected $model_api;
	protected $request;
	protected $uuid;

	public function __construct()
	{
		$this->session = session();
		$this->request = \Config\Services::request();
		$this->uuid = new \Ramsey\Uuid\UuidFactory();
		$this->model_app = new Model_app;
		$this->model_api = new Model_api;

		helper(['form', 'url', 'number', 'security']);
	}

	function index()
	{
		$response = [
			'status'   => '00',
			'error'    => null,
			'pesan' => 'Service Tidak Tersedia',
		];
		return $this->respondCreated($response);
	}

	function PaymentQr()
	{
		$id = $this->request->getJsonVar('billNumber');
		$idx['billnumber'] = $this->request->getJsonVar('billNumber');
		$billNumber = $this->request->getJsonVar('billNumber');
		$purposetrx = $this->request->getJsonVar('purposetrx');
		$storelabel = $this->request->getJsonVar('storelabel');
		$customerlabel = $this->request->getJsonVar('customerlabel');
		$terminalUser = $this->request->getJsonVar('terminalUser');
		$amount = $this->request->getJsonVar('amount');
		$core_reference = $this->request->getJsonVar('core_reference');
		$customerPan = $this->request->getJsonVar('customerPan');
		$merchantPan = $this->request->getJsonVar('merchantPan');
		$pjsp = $this->request->getJsonVar('pjsp');
		$invoice_number = $this->request->getJsonVar('invoice_number');
		$transactionDate = $this->request->getJsonVar('transactionDate');
		$transaksi = $this->model_api->getTransaksi($id);
		$transaksiLunas = $this->model_api->getTransaksiLunas($id);
		/*
		$id = $this->request->getPost('billNumber');
		$idx['billnumber'] = $this->request->getPost('billNumber');
		$billNumber = $this->request->getPost('billNumber');
		$purposetrx = $this->request->getPost('purposetrx');
		$storelabel = $this->request->getPost('storelabel');
		$customerlabel = $this->request->getPost('customerlabel');
		$terminalUser = $this->request->getPost('terminalUser');
		$amount = $this->request->getPost('amount');
		$core_reference = $this->request->getPost('core_reference');
		$customerPan = $this->request->getPost('customerPan');
		$merchantPan = $this->request->getPost('merchantPan');
		$pjsp = $this->request->getPost('pjsp');
		$invoice_number = $this->request->getPost('invoice_number');
		$transactionDate = $this->request->getPost('transactionDate');
		*/

		if ($id === null) {
			$response = [
				'responseCode' => "01",
				'responsDesc' => "False",
				'billNumber' => $billNumber,
				'purposetrx' => $purposetrx,
				'storelabel' => $storelabel,
				'customerlabel' => $customerlabel,
				'terminalUser' => $terminalUser,
				'amount' => $amount,
				'core_reference' => $core_reference,
				'customerpan' => $customerPan,
				'merchantpan' => $merchantPan,
				'pjsp' => $pjsp,
				'invoice_number' => $invoice_number,
				'transactiondate' => $transactionDate,
			];
			return $this->respondCreated($response);
		} else {
			$cekdata = $this->model_api->getCekBayarQR($id)->getNumRows();
			if ($cekdata == 1) {
				$cekbayar = $this->model_api->getCekBayarQR($id)->getResult();
				foreach ($cekbayar as $row) {
					$sta_bayar = $row->status_bayar;
				}

				if ($sta_bayar == 0) {
					$data = [
						'id_billing' => $id,
						'no_reff' => $core_reference,
						'tgl_reff' => $transactionDate,
						'tgl_bayar' => date('Y-m-d'),
						'datetime_bayar' => date('Y-m-d H:i:s'),
						'status_bayar' => 1,
						'metode_bayar' => 'QRIS',
						'updated_at' => date('Y-m-d H:i:s'),
					];

					if ($this->model_api->UpdateTransaksi($data, $id) > 0) {
						$dttransaksi = $this->model_api->getTransaksi($id);
						foreach ($dttransaksi as $row) {
							$idt = $row->id_tiket;
							$idtx = $row->idx_tiket;
							$id_billing = $row->id_billing;
							$tglreff = $row->tgl_reff;
							$tgl_bayar = $row->tgl_bayar;
							$tglbook = $row->tgl_tiket;
							$nama = $row->customer;
							$telp = $row->telpcustomer;
							$namawisata = $row->nama_wisata;
							$cpwisata = $row->cp_wisata;
							$kategori = $row->nama_kategori;
							$reff = $row->no_reff;
							$jmltiket = $row->jumlah_tiket;
							$amountiket = number_to_currency($row->amount_tiket, 'IDR', 'id_ID', 0);

							$databayar = array(
								'idx_tiket' => $idtx,
								'billnumber' => $billNumber,
								'purposetrx' => $purposetrx,
								'storelabel' => $storelabel,
								'customerlabel' => $customerlabel,
								'terminaluser' => $terminalUser,
								'amount' => $amount,
								'core_reference' => $core_reference,
								'customerpan' => $customerPan,
								'merchantpan' => $merchantPan,
								'pjsp' => $pjsp,
								'invoice_number' => $invoice_number,
								'transactiondate' => $transactionDate,
							);
							$this->model_api->updateData('tiket_qris', $databayar, $idx);

							if ($telp != '') {
								$this->generatepdfinvoice($idt, $idtx, $tgl_bayar);
								$this->kirimnotif($nama, $telp, $namawisata, $kategori, $idt, $id_billing, $tgl_bayar, $reff);
								$this->kirimfileinvoice($telp, $idt, $idtx, $tgl_bayar);
								$this->kirimnotifadmin($cpwisata, $namawisata, $nama, $telp, $id_billing, $tglbook, $jmltiket, $amountiket, $tgl_bayar, $idt);
							}

							$response = [
								'responseCode' => "00",
								'responsDesc' => "Success",
								'billNumber' => $billNumber,
								'purposetrx' => $purposetrx,
								'storelabel' => $storelabel,
								'customerlabel' => $customerlabel,
								'terminalUser' => $terminalUser,
								'amount' => $amount,
								'core_reference' => $core_reference,
								'customerpan' => $customerPan,
								'merchantpan' => $merchantPan,
								'pjsp' => $pjsp,
								'invoice_number' => $invoice_number,
								'transactiondate' => $transactionDate,
							];
							return $this->respondCreated($response);
						};
					} else {
						$response = [
							'responseCode' => "02",
							'responsDesc' => "False",
							'billNumber' => $billNumber,
							'purposetrx' => $purposetrx,
							'storelabel' => $storelabel,
							'customerlabel' => $customerlabel,
							'terminalUser' => $terminalUser,
							'amount' => $amount,
							'core_reference' => $core_reference,
							'customerpan' => $customerPan,
							'merchantpan' => $merchantPan,
							'pjsp' => $pjsp,
							'invoice_number' => $invoice_number,
							'transactiondate' => $transactionDate,
						];
						return $this->respondCreated($response);
					}
				} else if ($sta_bayar == 1) {
					foreach ($transaksiLunas as $row) {
						$response = [
							'responseCode' => "00",
							'responsDesc' => "Success",
							'billNumber' => $billNumber,
							'purposetrx' => $purposetrx,
							'storelabel' => $storelabel,
							'customerlabel' => $customerlabel,
							'terminalUser' => $terminalUser,
							'amount' => $amount,
							'core_reference' => $core_reference,
							'customerpan' => $customerPan,
							'merchantpan' => $merchantPan,
							'pjsp' => $pjsp,
							'invoice_number' => $invoice_number,
							'transactiondate' => $transactionDate,
						];
						return $this->respondCreated($response);
					}
				}
			} else {
				$response = [
					'responseCode' => "01",
					'responsDesc' => "False",
					'billNumber' => $billNumber,
					'purposetrx' => $purposetrx,
					'storelabel' => $storelabel,
					'customerlabel' => $customerlabel,
					'terminalUser' => $terminalUser,
					'amount' => $amount,
					'core_reference' => $core_reference,
					'customerpan' => $customerPan,
					'merchantpan' => $merchantPan,
					'pjsp' => $pjsp,
					'invoice_number' => $invoice_number,
					'transactiondate' => $transactionDate,
				];
				return $this->respondCreated($response);
			}
		}
	}

	private function kirimnotif($nama, $telp, $namawisata, $kategori, $idt, $id_billing, $tgl_bayar, $reff)
	{
		$setting = $this->model_app->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		if (($telp != '') && ($telp != '-')) {
			// API V1
			$message = '*DESA WISATA KARE*' . PHP_EOL . '' . PHP_EOL . 'Hai *' . $nama . '*, ' . PHP_EOL . 'Pembayaran ' . $kategori . ' ' . $namawisata . ' nomor transaksi ' . $id_billing . ' telah berhasil. Invoice pemesanan dapat diunduh pada lampiran pesan ini.' . PHP_EOL . '' . PHP_EOL . 'Terima kasih.';

			$curl = curl_init();
			$token = $api;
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
			$getResult = curl_exec($curl);
			curl_close($curl);

			$array = json_decode($getResult, true);
			foreach ($array['data']['messages'] as $row) {
				$idmessagge = $row["id"];
				$statusmessagge = $row["status"];
			}
			$deviceid = $array['data']['device_id'];

			$whatsapp = array(
				'sender' => $sender,
				'phone' => $telp,
				'message' => $message,
				'id_message' => $idmessagge,
				'device_id' => $deviceid,
				'status' => $statusmessagge,
				'date_create' => date('Y-m-d H:i:s'),
				'date_send' => date('Y-m-d H:i:s'),
			);
			$this->model_api->insertData('tbl_wagateway', $whatsapp);
		}
	}

	private function kirimfileinvoice($telp, $idt, $idtx, $tgl_bayar)
	{
		$setting = $this->model_app->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		$y = date('Y', strtotime($tgl_bayar));
		$m = date('m', strtotime($tgl_bayar));

		$fileinvoice = "E-Tiket_" . $idtx . ".pdf";

		if (($telp != '') && ($telp != '-')) {
			$curl = curl_init();
			$token = $api;
			$document = base_url() . 'download/invoice/' . $fileinvoice;
			$data = [
				'phone' => $telp,
				'document' => $document,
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
			curl_setopt($curl, CURLOPT_URL, $server . "/api/send-document");
			curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
			curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
			$getResult = curl_exec($curl);
			curl_close($curl);

			$array = json_decode($getResult, true);
			$status = $array['message'];
			if ($status != 'document invalid') {
				foreach ($array['data']['messages'] as $row) {
					$idmessagge = $row["id"];
					$statusmessagge = $row["status"];
				}
				$deviceid = $array['data']['device_id'];

				$whatsapp = [
					'sender' => $sender,
					'phone' => $telp,
					'message' => 'Dokumen ' . $fileinvoice,
					'id_message' => $idmessagge,
					'device_id' => $deviceid,
					'status' => $statusmessagge,
					'date_create' => date('Y-m-d H:i:s'),
					'date_send' => date('Y-m-d H:i:s'),
				];
				$this->model_app->insertData('tbl_wagateway', $whatsapp);
			}
		}
	}

	private function kirimnotifadmin($cpwisata, $namawisata, $nama, $telp, $id_billing, $tglbook, $jmltiket, $amountiket, $tgl_bayar, $idt)
	{
		$setting = $this->model_app->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		if (($cpwisata != '') && ($cpwisata != '-')) {
			// API V1
			$message = '*DESA WISATA KARE*' . PHP_EOL . '' . PHP_EOL . 'Informasi kunjungan wisata :' . PHP_EOL . '' . PHP_EOL . 'Wisata : ' . $namawisata . '' . PHP_EOL . 'Tanggal Booking : ' . date('d-m-Y', strtotime($tglbook)) . '' . PHP_EOL . 'Kode booking : ' . $id_billing . '' . PHP_EOL . 'Customer : ' . $nama . '' . PHP_EOL . 'Telp : ' . $telp . '' . PHP_EOL . 'Jumlah : ' . $jmltiket . ' Pak' . PHP_EOL . 'Payment : ' . $amountiket . '' . PHP_EOL . 'Tanggal Payment : ' . date('d-m-Y', strtotime($tgl_bayar)) . '' . PHP_EOL . '' . PHP_EOL . 'Terima kasih.';

			$curl = curl_init();
			$token = $api;
			$data = [
				'phone' => $cpwisata,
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
			$getResult = curl_exec($curl);
			curl_close($curl);

			$array = json_decode($getResult, true);
			foreach ($array['data']['messages'] as $row) {
				$idmessagge = $row["id"];
				$statusmessagge = $row["status"];
			}
			$deviceid = $array['data']['device_id'];

			$whatsapp = array(
				'sender' => $sender,
				'phone' => $cpwisata,
				'message' => $message,
				'id_message' => $idmessagge,
				'device_id' => $deviceid,
				'status' => $statusmessagge,
				'date_create' => date('Y-m-d H:i:s'),
				'date_send' => date('Y-m-d H:i:s'),
			);
			$this->model_api->insertData('tbl_wagateway', $whatsapp);
		}
	}

	private function generatepdfinvoice($idt, $idtx, $tgl_bayar)
	{
		$idtxx['id_tiket'] = $idt;
		$y = date('Y', strtotime($tgl_bayar));
		$m = date('m', strtotime($tgl_bayar));
		if (!is_dir(WRITEPATH . 'files/invoicepdf/' . $y . '/' . $m)) {
			mkdir(WRITEPATH . 'files/invoicepdf/' . $y . '/' . $m, 0777, true);
		}

		$title = "E-Tiket_" . $idtx . ".pdf";
		$data = array(
			'title' => $title,
			'dt_tiket' => $this->model_app->getTiket($idt),
			'dt_tiketdetail' => $this->model_app->getTiketDetail($idtx),
			'month' => $m,
			'year' => $y,
		);

		//Simpan PDF
		$datapdf = [
			'file_invoice' => $title,
		];
		$this->model_api->updateData('tiket', $datapdf, $idtxx);

		$this->response->setHeader('Content-Type', 'application/pdf');
		echo view('bo/tiket/v_cetak_tiket_pdf', $data);
	}

	private function kekata($x)
	{
		$x = abs($x);
		$angka = array(
			"",
			"Satu",
			"Dua",
			"Tiga",
			"Empat",
			"Lima",
			"Enam",
			"Tujuh",
			"Delapan",
			"Sembilan",
			"Sepuluh",
			"Sebelas"
		);
		$temp = "";
		if ($x < 12) {
			$temp = " " . $angka[$x];
		} else if ($x < 20) {
			$temp = $this->kekata($x - 10) . " Belas";
		} else if ($x < 100) {
			$temp = $this->kekata($x / 10) . " Puluh" . $this->kekata($x % 10);
		} else if ($x < 200) {
			$temp = " Seratus" . $this->kekata($x - 100);
		} else if ($x < 1000) {
			$temp = $this->kekata($x / 100) . " Ratus" . $this->kekata($x % 100);
		} else if ($x < 2000) {
			$temp = " Seribu" . $this->kekata($x - 1000);
		} else if ($x < 1000000) {
			$temp = $this->kekata($x / 1000) . " Ribu" . $this->kekata($x % 1000);
		} else if ($x < 1000000000) {
			$temp = $this->kekata($x / 1000000) . " Juta" . $this->kekata($x % 1000000);
		} else if ($x < 1000000000000) {
			$temp = $this->kekata($x / 1000000000) . " Milyar" . $this->kekata(fmod($x, 1000000000));
		} else if ($x < 1000000000000000) {
			$temp = $this->kekata($x / 1000000000000) . " Trilyun" . $this->kekata(fmod($x, 1000000000000));
		}
		return $temp;
	}

	private function terbilang($x, $style = 4)
	{
		if ($x < 0) {
			$hasil = "minus " . trim($this->kekata($x));
		} else {
			$hasil = trim($this->kekata($x));
		}
		switch ($style) {
			case 1:
				$hasil = strtoupper($hasil);
				break;
			case 2:
				$hasil = strtolower($hasil);
				break;
			case 3:
				$hasil = ucwords($hasil);
				break;
			default:
				$hasil = ucfirst($hasil);
				break;
		}
		return $hasil;
	}
}
