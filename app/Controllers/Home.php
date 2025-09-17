<?php

namespace App\Controllers;

use App\Models\Model_app;

//QR Code
use Endroid\QrCode\Color\Colors;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelLow;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\RoundBlockSizeMode\RoundBlockSizeModeMargin;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\ValidationException;

class Home extends BaseController
{
	protected $session;
	protected $model;
	protected $request;
	protected $uuid;
	protected $db;
	protected $pager;

	public function __construct()
	{
		$this->session = session();
		$this->request = \Config\Services::request();
		$this->uuid = new \Ramsey\Uuid\UuidFactory();
		$this->model = new Model_app;
		$this->db = db_connect();
		$this->pager = \Config\Services::pager();

		helper(['form', 'url', 'number', 'security']);
	}

	public function index()
	{
		$data = [
			'title' => 'Desa Wisata Kare - Kabupaten Madiun',
			'aktif_beranda' => 'active',
			'header' => 'Home',
			'dt_homestay' => $this->model->getHomeHomestay(),
			'dt_paket' => $this->model->getHomePaketwisata(),
			'dt_souvenir' => $this->model->getHomeSouvenir(),
			'dt_wisata' => $this->model->getHomeWisata(),
			'dt_slider' => $this->model->getHomeBanner(),
			'dt_headerpromo' => $this->model->getHomeHeaderPromo(),
			'dt_footerpromo' => $this->model->getHomeFooterPromo(),
			'dt_video' => $this->model->getHomeVideo(),
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_beranda');
		echo view('landingpage/v_footer');
	}

	public function lihat()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_wisata'] = $this->request->getUri()->getSegment(3);
		$data = [
			'title' => 'Wisata Desa Kare',
			'homestay' => 'active',
			'dt_wisata' => $this->model->getDataWisata($id),
			'dt_tarif' => $this->model->getTarifwisata($id),
			'dt_foto' => $this->model->getSelectedData('wisata_foto', $idx)->getResult(),
			'dt_fasilitas' => $this->model->getFasilitasWisata($id),
			'dt_deskripsi' => $this->model->getSelectedData('wisata_deskripsi', $idx)->getResult(),
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_lihat');
		echo view('landingpage/v_footer');
	}

	public function checkout()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_wisata'] = $this->request->getUri()->getSegment(3);
		$dt_wisata = $this->model->getDataWisata($id);
		foreach ($dt_wisata as $row) {
			if ($row->aktif == 1) {
				if ($row->id_kategori == 2) {
					$data = [
						'title' => 'Checkout Wisata Desa Kare',
						'dt_wisata' => $this->model->getDataWisata($id),
						'dt_tarif' => $this->model->getTarifwisata($id),
					];
					echo view('landingpage/v_header', $data);
					echo view('landingpage/v_checkout_homestay');
					echo view('landingpage/v_footer');
				} else {
					$data = [
						'title' => 'Checkout Wisata Desa Kare',
						'dt_wisata' => $this->model->getDataWisata($id),
						'dt_tarif' => $this->model->getTarifwisata($id),
					];
					echo view('landingpage/v_header', $data);
					echo view('landingpage/v_checkout');
					echo view('landingpage/v_footer');
				}
			} else {
				return redirect()->to('home');
			}
		}
	}

	public function prosescheckout()
	{
		$idx = str_replace("-", "", $this->uuid->uuid4());
		$billing = $this->model->getBilling();
		$kat = $this->request->getUri()->getSegment(3);
		if ($kat == 2) {
			$tgltiket = $this->request->getPost('tgl_checkin');
			$tgltiketout = $this->request->getPost('tgl_checkout');
			$length = count($this->request->getPost('namatarif'));
			$lengthdate = $this->request->getPost('waktu_inap');
			for ($i = 0; $i < $length; $i++) {
				$lengthqty = $this->request->getPost('qty')[$i];
				$namatarif = $this->request->getPost('namatarif')[$i];
				$pricetarif = $this->request->getPost('price')[$i];
				$result[$i] = $this->request->getPost('waktu_inap') * $this->request->getPost('qty')[$i] * $this->request->getPost('price')[$i];
				$tiketdetail[$i] = array(
					'idx_tiket' => $idx,
					'nama_tiket' => $this->request->getPost('namatarif')[$i],
					'tarif' => $this->request->getPost('price')[$i],
					'jml_tiket' => $this->request->getPost('qty')[$i],
					'jml_tiket1' => $this->request->getPost('waktu_inap'),
					'total_tarif' => $result[$i],
				);
				$this->model->insertData('tiket_detail', $tiketdetail[$i]);
			}

			$startdate = $this->request->getPost('tgl_checkin');
			for ($j = 0; $j < $lengthdate; $j++) {
				$date[$j] = date('Y-m-d', strtotime('+' . $j . ' days', strtotime($startdate)));
				for ($k = 0; $k < $lengthqty; $k++) {
					$tiketrincian = array(
						'idx_tiket' => $idx,
						'idx' => str_replace("-", "", $this->uuid->uuid4()),
						'name' => $namatarif,
						'amount' => $pricetarif,
						'date_tiket' => $date[$j],
						'created_tiket' => date('Y-m-d H:i:s'),
					);
					$this->model->insertData('tiket_rincian', $tiketrincian);
					//echo $date[$j];
				}
			}
		} else {
			$tgltiket = $this->request->getPost('tgl_tiket');
			$tgltiketout = $this->request->getPost('tgl_tiket');
			$length = count($this->request->getPost('namatarif'));
			for ($i = 0; $i < $length; $i++) {
				$result[$i] = $this->request->getPost('qty')[$i] * $this->request->getPost('price')[$i];
				$tiketdetail[$i] = array(
					'idx_tiket' => $idx,
					'nama_tiket' => $this->request->getPost('namatarif')[$i],
					'tarif' => $this->request->getPost('price')[$i],
					'jml_tiket' => $this->request->getPost('qty')[$i],
					'total_tarif' => $result[$i],
				);
				$this->model->insertData('tiket_detail', $tiketdetail[$i]);

				$qtytiket = $this->request->getPost('qty')[$i];
				for ($j = 0; $j < $qtytiket; $j++) {
					$tiketrincian = array(
						'idx_tiket' => $idx,
						'idx' => str_replace("-", "", $this->uuid->uuid4()),
						'name' => $this->request->getPost('namatarif')[$i],
						'amount' => $this->request->getPost('price')[$i],
						'created_tiket' => date('Y-m-d H:i:s'),
					);
					$this->model->insertData('tiket_rincian', $tiketrincian);
				}
			}
		}

		$nama = $this->request->getPost('nama');
		$telp = $this->request->getPost('telp');
		$otp = $this->generate_otp();
		$datatiket = array(
			'idx_tiket' => $idx,
			'id_wisata' => $this->request->getPost('idx'),
			'id_petugas' => '',
			'jenis_tiket' => 'Online',
			'id_billing' => $billing,
			'exp_billing' => date('Y-m-d H:i:s', strtotime('+2 hour')),
			'customer' => $this->request->getPost('nama'),
			'telpcustomer' => $this->request->getPost('telp'),
			'emailcustomer' => $this->request->getPost('email'),
			'otpverify' => $otp,
			'amount_tiket' => $this->request->getPost('total_result'),
			'jumlah_tiket' => $this->request->getPost('total_qty'),
			'tgl_tiket' => $tgltiket,
			'tgl_tiketout' => $tgltiketout,
			'datetime_tiket' => date('Y-m-d H:i:s'),
			'status_bayar' => 0,
			'created_at' => date('Y-m-d H:i:s'),
		);
		$this->model->insertData('tiket', $datatiket);
		$jnsqr = 'tiket';
		$qrcode_data = $billing;
		$this->generate_qrcode($idx, $jnsqr, $qrcode_data, $billing, $tgltiket);
		$this->sendotp($nama, $telp, $otp);
		return redirect()->to('home/verifyotp/' . $idx);
	}

	public function verifyotp()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['idx_tiket'] = $this->request->getUri()->getSegment(3);
		$dt_tiket = $this->model->getSelectedData('tiket', $idx)->getResult();
		if (!empty($dt_tiket)) {
			$data = [
				'title' => 'Verifikasi OTP Wisata Desa Kare',
				'homestay' => 'active',
				'dt_tiket' => $dt_tiket,
			];
			echo view('landingpage/v_header', $data);
			echo view('landingpage/v_verifyotp');
			echo view('landingpage/v_footer');
		} else {
			return redirect()->to('home');
		}
	}

	public function prosesverifyotp()
	{
		$otp = $this->request->getPost('otp_1') . '' . $this->request->getPost('otp_2') . '' . $this->request->getPost('otp_3') . '' . $this->request->getPost('otp_4');
		$id = $this->db->escape($this->request->getPost('idx'));
		$idt = $this->request->getPost('idx');

		$sql = "SELECT * FROM tiket where idx_tiket =" . $id . " LIMIT 1";
		$result = $this->db->query($sql);
		$row = $result->getRow();

		if ($result->getNumRows() === 1) {
			if ($otp == $row->otpverify) {
				$idxtiket = str_replace("-", "", $this->uuid->uuid4());
				$idx['idx_tiket'] = $row->idx_tiket;
				$customerlabel = $row->customer;
				$dtverifyotp = [
					'idx_tiket' => $idxtiket,
					'otpverify' => '',
					'otpverifystatus' => 1,
				];
				$this->model->updateData('tiket', $dtverifyotp, $idx);
				$dtchangetiket = [
					'idx_tiket' => $idxtiket,
				];
				$this->model->updateData('tiket_detail', $dtchangetiket, $idx);
				$this->model->updateData('tiket_rincian', $dtchangetiket, $idx);

				$notrx = str_replace("-", "", $this->uuid->uuid4());
				$tgl = date('Y-m-d');
				$dttiket = $this->model->getDataTiketOnline($idxtiket);
				foreach ($dttiket as $row) {
					$merchantpan = $row->merchantpan;
					$merchanthashkey = $row->merchanthashkey;
					$terminaluser = $row->terminaluser;
					$storelabel = mb_strimwidth($row->storelabel, 0, 20);
					$billnumber = $row->id_billing;
					$purposetrx = mb_strimwidth($row->nama_wisata, 0, 20);
					$customerlabel = mb_strimwidth($row->customer, 0, 20);
					$expireddate = $row->exp_billing;
					$amount = $row->amount_tiket;
					$tgltiket = $row->tgl_tiket;
				}
				$billing = $billnumber;
				$billx['billnumber'] = $billnumber;
				$cekbill = $this->model->getSelectedData('tiket_qris', $billx)->getNumRows();
				//echo $cekbill;

				if ($cekbill == 0) {
					$hashcode = $merchantpan . '' . $billnumber . '' . $terminaluser . '' . $merchanthashkey;
					//echo $hashcode;
					$hashcodeKey = hash('sha256', $hashcode);

					$curl = curl_init();
					$payload = [
						"merchantPan" => $merchantpan,
						"hashcodeKey" => $hashcodeKey,
						"billNumber" => $billnumber,
						"purposetrx" => $purposetrx,
						"storelabel" => $storelabel,
						"customerlabel" => $customerlabel,
						"terminalUser" => $terminaluser,
						"expiredDate" => $expireddate,
						"amount" => $amount,
					];
					//print_r(json_encode($payload));

					curl_setopt(
						$curl,
						CURLOPT_HTTPHEADER,
						array(
							//"Authorization: $token",
							"Content-Type: application/json"
						)
					);
					curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
					curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
					curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($payload));
					curl_setopt($curl, CURLOPT_URL, "https://jatimva.bankjatim.co.id/MC/Qris/Dynamic");
					curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
					curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);

					$result = curl_exec($curl);
					curl_close($curl);

					//print_r($result);

					$array = json_decode($result);
					$totalAmount = $array->totalAmount;
					$qrValue = $array->qrValue;
					$nmid = $array->nmid;
					$invoice_number = $array->invoice_number;
					$status = $array->status;
					$merchantName = $array->merchantName;
					//echo $qrValue;

					$data = array(
						'idx_tiket' => $idxtiket,
						'qrvalue' => $qrValue,
						'amount' => $totalAmount,
						'expiredDate' => $expireddate,
						'nmid' => $nmid,
						'billNumber' => $billnumber,
						'merchantPan' => $merchantpan,
						'invoice_number' => $invoice_number,
						'status' => $status,
						'merchantName' => $merchantName,
					);
					$this->model->insertData('tiket_qris', $data);

					$jnsqr = 'qris';
					$qrcode_data = $qrValue;
					$this->generate_qrcode($idxtiket, $jnsqr, $qrcode_data, $billing, $tgltiket);
				}
				return redirect()->to('home/checkoutbayar/' . $idxtiket);
			} else {
				$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Kode OTP salah, silahkan ulangi lagi", showConfirmButton: false, timer: 3000});;</script>');
				return redirect()->to('home/verifyotp/' . $idt);
			}
		} else {
			return redirect()->to('home/verifyotp/' . $idt);
		}
	}

	public function checkoutbayar()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_wisata'] = $this->request->getUri()->getSegment(3);
		$data = [
			'title' => 'Pembayaran QRIS Wisata Desa Kare',
			'dt_tiket' => $this->model->getDataTiketQrisOnline($id),
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_checkout_bayar');
		echo view('landingpage/v_footer');
	}

	public function checkoutstatus()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_wisata'] = $this->request->getUri()->getSegment(3);
		$data = [
			'title' => 'Pembayaran QRIS Wisata Desa Kare',
			'dt_tiket' => $this->model->getDataTiketQrisOnline($id),
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_checkout_status');
		echo view('landingpage/v_footer');
	}

	public function cekwhatsapp()
	{
		$secwablas = getenv('SECRET_KEY_WABLAS');
		$setting = $this->model_app->getSelectedData('tbl_wagateway_server', ['aktif' => 1])->getResult();
		foreach ($setting as $row) {
			$server = $row->server_wa;
			$api = $row->api_wa;
		}

		$phones = $this->request->getGet('id');
		$token = $api;
		$curl = curl_init();
		curl_setopt(
			$curl,
			CURLOPT_HTTPHEADER,
			[
				"Authorization: $token.$secwablas",
				"url: $server",
			]
		);
		curl_setopt($curl, CURLOPT_URL,  "https://phone.wablas.com/check-phone-number?phones=$phones");
		curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "GET");
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);

		$getResult = curl_exec($curl);
		curl_close($curl);
		echo $getResult;
	}

	public function cekpembayaran()
	{
		$id = $this->request->getGet('id');
		$tiket = $this->model->getStatusBayar($id);
		echo json_encode($tiket);
	}

	public function cekhomestay()
	{
		$id = $this->request->getGet('id');
		$tgl = $this->request->getGet('tgl');
		$tiket = $this->model->getCekHomestay($id, $tgl);
		echo json_encode($tiket);
	}

	private function generate_otp()
	{
		$length = 4;
		$characters = '1234567890';
		$charactersLength = strlen($characters);
		$randomString = '';
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[rand(0, $charactersLength - 1)];
		}
		return $randomString;
	}

	private function sendotp($nama, $telp, $otp)
	{
		$secwablas = getenv('SECRET_KEY_WABLAS');
		$setting = $this->model->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		$message = 'Kode OTP Anda untuk pemesanan Wisata Desa Kare adalah *' . $otp . '*' . PHP_EOL . 'Jangan berikan kode ini ke siapapun.';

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
				"Authorization: $token.$secwablas",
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

	public function foto()
	{
		helper("filesystem");
		$id = $this->request->getGet('id');
		$path = WRITEPATH . 'files/img/' . $id . '/';
		$filename = $this->request->getGet('foto');

		$fullpath = $path . $filename;
		$file = new \CodeIgniter\Files\File($fullpath, true);
		$binary = readfile($fullpath);
		return $this->response
			->setHeader('Content-Type', $file->getMimeType())
			->setHeader('Content-disposition', 'inline; filename="' . $file->getBasename() . '"')
			->setStatusCode(200)
			->setBody($binary);
	}

	public function banner()
	{
		helper("filesystem");
		$path = WRITEPATH . 'files/imgbanner/';
		$filename = $this->request->getUri()->getSegment(3);

		$fullpath = $path . $filename;
		$file = new \CodeIgniter\Files\File($fullpath, true);
		$binary = readfile($fullpath);
		return $this->response
			->setHeader('Content-Type', $file->getMimeType())
			->setHeader('Content-disposition', 'inline; filename="' . $file->getBasename() . '"')
			->setStatusCode(200)
			->setBody($binary);
	}

	public function qrcode()
	{
		helper("filesystem");
		$jns = $this->request->getGet('jns');
		$tgl = $this->request->getGet('tgl');
		$y = date('Y', strtotime($tgl));
		$m = date('m', strtotime($tgl));
		$path = WRITEPATH . 'files/' . $jns . '/' . $y . '/' . $m . '/';
		$filename = $this->request->getGet('name');

		$fullpath = $path . $filename;
		$file = new \CodeIgniter\Files\File($fullpath, true);
		$binary = readfile($fullpath);
		return $this->response
			->setHeader('Content-Type', $file->getMimeType())
			->setHeader('Content-disposition', 'inline; filename="' . $file->getBasename() . '"')
			->setStatusCode(200)
			->setBody($binary);
	}

	public function download()
	{
		$jns = $this->request->getUri()->getSegment(2);
		$id = $this->request->getUri()->getSegment(3);

		$idx['file_invoice'] = $id;
		$dtfile = $this->model->getSelectedData('tiket', $idx)->getResult();

		if (!empty($dtfile)) {
			foreach ($dtfile as $row) {
				$tgl_bayar = $row->tgl_bayar;
				$files = $row->file_invoice;
			}
			$y = date('Y', strtotime($tgl_bayar));
			$m = date('m', strtotime($tgl_bayar));

			//echo $y;
			return $this->response->download(WRITEPATH . 'files/invoicepdf/' . $y . '/' . $m . '/' . $files, null)->setFileName($files);
		} else {
			return redirect()->to('/show404');
		}
	}

	public function tentang()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'tentang' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_tentang');
		echo view('landingpage/v_footer');
	}


	//tiket start
	public function tiket()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'tiket' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_homestay');
		echo view('landingpage/v_footer');
	}

	public function tiketlist()
	{
		$idk = 1;
		$num = $this->model->getJumlahListWisata($idk);
		$perPage = 9;

		if ($this->request->getGet('page') == null || $this->request->getGet('page') == 1) {
			$dari = 0;
		} elseif ($this->request->getGet('page') !== null || $this->request->getGet('page') !== 1) {
			$dari = $this->request->getGet('page') * $perPage - $perPage;
		}

		$page    = (int) ($this->request->getGet('page'));
		$pagination = $this->pager->makeLinks($page, $perPage, $num, 'travolo_pagination');

		$data = [
			'title' => 'Atraksi Wisata Desa Kare',
			'tiket' => 'active',
			'dt_wisata' => $this->model->getListWisataPagination($perPage, $dari, $idk),
			'pagination' => $pagination,
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_tiket_list');
		echo view('landingpage/v_footer');
	}
	//tiket end

	//wisata start
	public function wisatalist()
	{
		$idk = 3;
		$num = $this->model->getJumlahListWisata($idk);
		$perPage = 9;

		if ($this->request->getGet('page') == null || $this->request->getGet('page') == 1) {
			$dari = 0;
		} elseif ($this->request->getGet('page') !== null || $this->request->getGet('page') !== 1) {
			$dari = $this->request->getGet('page') * $perPage - $perPage;
		}

		$page    = (int) ($this->request->getGet('page'));
		$pagination = $this->pager->makeLinks($page, $perPage, $num, 'travolo_pagination');

		$data = [
			'title' => 'Paket Wisata Desa Kare',
			'wisata' => 'active',
			'dt_wisata' => $this->model->getListWisataPagination($perPage, $dari, $idk),
			'pagination' => $pagination,
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_wisata_list');
		echo view('landingpage/v_footer');
	}
	//wisata end

	//souvenir start
	public function souvenirlist()
	{
		$idk = 4;
		$num = $this->model->getJumlahListWisata($idk);
		$perPage = 9;

		if ($this->request->getGet('page') == null || $this->request->getGet('page') == 1) {
			$dari = 0;
		} elseif ($this->request->getGet('page') !== null || $this->request->getGet('page') !== 1) {
			$dari = $this->request->getGet('page') * $perPage - $perPage;
		}

		$page    = (int) ($this->request->getGet('page'));
		$pagination = $this->pager->makeLinks($page, $perPage, $num, 'travolo_pagination');

		$data = [
			'title' => 'Souvenir Wisata Desa Kare',
			'souvenir' => 'active',
			'dt_wisata' => $this->model->getListWisataPagination($perPage, $dari, $idk),
			'pagination' => $pagination,
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_souvenir_list');
		echo view('landingpage/v_footer');
	}

	//souvenir start

	//homestay start
	/*
	public function homestay()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_wisata'] = $this->request->getUri()->getSegment(3);
		$data = [
			'title' => 'Desa Wisata Kare',
			'homestay' => 'active',
			'dt_wisata' => $this->model->getDataWisata($id),
			'dt_tarif' => $this->model->getTarifwisata($id),
			'dt_foto' => $this->model->getSelectedData('wisata_foto', $idx)->getResult(),
			'dt_fasilitas' => $this->model->getFasilitasWisata($id),
			'dt_deskripsi' => $this->model->getSelectedData('wisata_deskripsi', $idx)->getResult(),
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_homestay');
		echo view('landingpage/v_footer');
	}
	*/

	public function homestaylist()
	{
		$idk = 2;
		$num = $this->model->getJumlahListWisata($idk);
		$perPage = 9;

		if ($this->request->getGet('page') == null || $this->request->getGet('page') == 1) {
			$dari = 0;
		} elseif ($this->request->getGet('page') !== null || $this->request->getGet('page') !== 1) {
			$dari = $this->request->getGet('page') * $perPage - $perPage;
		}

		$page    = (int) ($this->request->getGet('page'));
		$pagination = $this->pager->makeLinks($page, $perPage, $num, 'travolo_pagination');

		$data = [
			'title' => 'Homestay Wisata Desa Kare',
			'homestay' => 'active',
			'dt_wisata' => $this->model->getListWisataPagination($perPage, $dari, $idk),
			'pagination' => $pagination,
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_homestay_list');
		echo view('landingpage/v_footer');
	}

	// generate QRCODE
	private function generate_qrcode($idx, $jnsqr, $qrcode_data, $billing, $tgltiket)
	{
		$y = date('Y', strtotime($tgltiket));
		$m = date('m', strtotime($tgltiket));
		if (!is_dir(WRITEPATH . 'files/' . $jnsqr . '/' . $y . '/' . $m)) {
			mkdir(WRITEPATH . './files/' . $jnsqr . '/' . $y . '/' . $m, 0755, TRUE);
		}

		$writer = new PngWriter();
		// Create QR code
		$qrCode = QrCode::create($qrcode_data)
			->setEncoding(new Encoding('UTF-8'))
			->setErrorCorrectionLevel(new ErrorCorrectionLevelLow())
			->setSize(300)
			->setMargin(10)
			->setRoundBlockSizeMode(new RoundBlockSizeModeMargin())
			->setForegroundColor(new Colors(0, 0, 0))
			->setBackgroundColor(new Colors(255, 255, 255));

		// Create generic logo
		$logo = Logo::create(FCPATH . 'assets/appuser/images/desa_wisata_kare.png')
			->setResizeToWidth(10);

		// Create generic label
		$label = Label::create($billing)
			->setTextColor(new Colors(0, 0, 0));

		$result = $writer->write($qrCode, $logo, $label);

		$result->saveToFile(WRITEPATH . '/files/' . $jnsqr . '/' . $y . '/' . $m . '/' . $idx . '.png');
	}
	//homestay end

	public function get_wisata()
	{
		$search = $this->request->getGet('search');
		$kategori = $this->request->getGet('kategori');

		$data = [
			'dt_tiket' => $this->model->getCariListWisata($search, $kategori),
		];

		echo view('landingpage/v_ajax_wisata', $data);
	}
}
