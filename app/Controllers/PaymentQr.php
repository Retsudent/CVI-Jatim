<?php

namespace App\Controllers;

use App\Models\Model_app;
use App\Models\Model_api;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class PaymentQr extends ResourceController
{
	protected $session;
	protected $model_app;
	protected $request;
	protected $uuid;

	public function __construct()
	{
		$this->session = session();
		$this->request = \Config\Services::request();
		$this->uuid = new \Ramsey\Uuid\UuidFactory();
		$this->model_app = new Model_app;
		$this->model_api = new Model_api;
	}

	public function index()
	{
		$response = [
			'status'   => '00',
			'error'    => null,
			'pesan' => 'Service Tidak Tersedia',
		];
		return $this->respondCreated($response);
	}

	public function create()
	{
		$id = $this->request->getPost('billNumber');
		$idx['billNumber'] = $this->request->getPost('billNumber');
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
		$transaksi = $this->model_api->getTransaksi($id);
		$transaksiLunas = $this->model_api->getTransaksiLunas($id);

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
			$cekdata = $this->model->getCekBayarQR($id)->getNumRows();
			if ($cekdata == 1) {
				$cekbayar = $this->model->getCekBayar($id)->getResult();
				foreach ($cekbayar as $row) {
					$sta_bayar = $row->status_bayar;
				}

				if ($sta_bayar == 0) {
					$data = [
						'id_billing' => $id,
						'no_reff' => $core_reference,
						'tgl_reff' => $transactionDate,
						'status_bayar' => 1,
					];

					if ($this->model->UpdateTransaksi($data, $id) > 0) {
						foreach ($transaksi as $row) {
							$id_billing = $row->id_billing;
							$tglreff = $row->tgl_reff;

							$databayar = array(
								'idx_tiket' => $row->idx_tiket,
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
							$this->model->updateData('tiket_qris', $databayar, $idx);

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

	/*
	function PaymentQr()
	{
		$id = $this->request->getPost('billNumber');
		$idx['billNumber'] = $this->request->getPost('billNumber');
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
		$transaksi = $this->model_api->getTransaksi($id);
		$transaksiLunas = $this->model_api->getTransaksiLunas($id);
		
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
			$cekdata = $this->model->getCekBayarQR($id)->getNumRows();
			if ($cekdata == 1) {
				$cekbayar = $this->model->getCekBayar($id)->getResult();
				foreach ($cekbayar as $row) {
					$sta_bayar = $row->status_bayar;
				}

				if ($sta_bayar == 0) {
					$data = [
						'id_billing' => $id,
						'no_reff' => $core_reference,
						'tgl_reff' => $transactionDate,
						'status_bayar' => 1,
					];

					if ($this->model->UpdateTransaksi($data, $id) > 0) {
						foreach ($transaksi as $row) {
							$id_billing = $row->id_billing;
							$tglreff = $row->tgl_reff;

							$databayar = array(
								'idx_tiket' => $row->idx_tiket,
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
							$this->model->updateData('tiket_qris', $databayar, $idx);
							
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
	*/

	private function kirimnotif($nama, $telp, $kw_id, $kw_setoran, $no_kwitansi, $ket_tagihan, $tgl_bayar, $reff)
	{
		$setting = $this->model_app->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		if (($telp != '') && ($telp != '-')) {
			// API V1
			$message = '*Dinas Lingkungan Hidup Kabupaten Tegal*' . PHP_EOL . '' . PHP_EOL . 'Pelanggan Yth. *' . $nama . '*, ' . PHP_EOL . 'Terima kasih telah melakukan pembayaran retribusi persampahan sebagai berikut : ' . PHP_EOL . '' . PHP_EOL . 'Kode pelanggan : *' . $kw_id . '*' . PHP_EOL . 'Periode Bayar : ' . $ket_tagihan . '' . PHP_EOL . 'Nomor Kwitansi : *' . $no_kwitansi . '*' . PHP_EOL . 'Tanggal Pembayaran : ' . $tgl_bayar . '' . PHP_EOL . 'Tarif Retribusi : *Rp ' . number_format($kw_setoran, 0, ",", ".") . '*' . PHP_EOL . 'Nomor referensi : *' . $reff . '*' . PHP_EOL . '' . PHP_EOL . 'Kwitansi bukti pembayaran retribusi non tunai dapat diunduh pada lampiran pesan ini.' . PHP_EOL . '' . PHP_EOL . 'Terima kasih.';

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

	private function kirimfilekwitansi($telp, $kw_id, $kw_idx, $tgl_bayar)
	{
		$setting = $this->model_app->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		$y = date('Y', strtotime($tgl_bayar));
		$m = date('m', strtotime($tgl_bayar));

		$filekwitansi = "KWITANSI_" . $kw_id . "_" . $kw_idx . ".pdf";

		if (($telp != '') && ($telp != '-')) {
			$curl = curl_init();
			$token = $api;
			$document = base_url() . 'download/kwitansi/' . $filekwitansi;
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
					'message' => 'Dokumen ' . $filekwitansi,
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

	private function generatepdfkwitansi($kw_id, $kw_idx, $tgl_bayar)
	{
		$kw_idxx['idx'] = $kw_idx;
		$y = date('Y', strtotime($tgl_bayar));
		$m = date('m', strtotime($tgl_bayar));
		if (!is_dir(WRITEPATH . 'files/kwitansipdf/' . $y . '/' . $m)) {
			mkdir(WRITEPATH . 'files/kwitansipdf/' . $y . '/' . $m, 0777, true);
		}

		$title = "KWITANSI_" . $kw_id . "_" . $kw_idx . ".pdf";
		$data = array(
			'title' => $title,
			'dt_kwitansi' => $this->model_app->getCetakKwitansiApp($kw_idx),
			'month' => $m,
			'year' => $y,
		);

		//Simpan PDF
		$datapdf = [
			'file_kwitansi' => $title,
		];
		$this->model_api->updateData('tbl_retribusi', $datapdf, $kw_idxx);

		$this->response->setHeader('Content-Type', 'application/pdf');
		echo view('bo/retribusi/v_cetak_kwitansi_pdf', $data);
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
