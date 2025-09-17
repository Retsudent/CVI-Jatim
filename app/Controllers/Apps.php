<?php

namespace App\Controllers;

use App\Models\Model_app;
use App\Models\Model_akses;
use Endroid\QrCode\Color\Colors;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelLow;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode\RoundBlockSizeModeMargin;
use Endroid\QrCode\Writer\PngWriter;

class Apps extends BaseController
{
	protected $session;
	protected $model;
	protected $akses;
	protected $db;
	protected $request;
	protected $uuid;
	protected $pager;

	public function __construct()
	{
		$this->session = session();
		$this->model = new Model_app;
		$this->akses = new Model_akses;
		$this->db = db_connect();
		$this->request = \Config\Services::request();
		$this->uuid = new \Ramsey\Uuid\UuidFactory();
		$this->pager = \Config\Services::pager();

		helper(['form', 'url', 'number', 'security']);
	}

	public function showQrCode()
	{
		$idx['idx_tiket'] = $this->request->getUri()->getSegment(3);
		$data = [
			'title' => 'Home',
			'home' => 'active',
			'row_tiket' => $this->model->getSelectedData('tiket', $idx)->getRow(),
		];

		echo view('appuser/pages/v_header', $data);
		echo view('appuser/pages/v_qrcode_data');
		echo view('appuser/pages/v_footer');
	}
	public function index()
	{
		$data = [
			'title' => 'Home',
			'home' => 'active',
			'model_app' => $this->model,
			'dt_homestay' => $this->model->getHomeHomestay(),
			'dt_wisata' => $this->model->getHomeWisata(),
			'dt_souvenir' => $this->model->getHomeSouvenir(),
			'dt_headerpromo' => $this->model->getHomeHeaderPromo(),
		];

		echo view('appuser/pages/v_header', $data);
		echo view('appuser/pages/v_home');
		echo view('appuser/pages/v_footer');
	}

	public function lihat_event()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_wisata'] = $this->request->getUri()->getSegment(3);

		$data = [
			'title' => 'Lihat Event',
			'model_app' => $this->model,
			'dt_wisata' => $this->model->getDataWisata($id),
			'dt_tarif' => $this->model->getTarifwisata($id),
			'dt_foto' => $this->model->getSelectedData('wisata_foto', $idx)->getResult(),
			'dt_fasilitas' => $this->model->getFasilitasWisata($id),
			'dt_deskripsi' => $this->model->getSelectedData('wisata_deskripsi', $idx)->getResult(),
		];

		echo view('appuser/pages/v_header', $data);
		echo view('appuser/pages/v_lihat_event');
		echo view('appuser/pages/v_footer');
	}

	public function lihat_merchandise()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_wisata'] = $this->request->getUri()->getSegment(3);

		$data = [
			'title' => 'Lihat Merchandise',
			'model_app' => $this->model,
			'dt_wisata' => $this->model->getDataWisata($id),
			'dt_tarif' => $this->model->getTarifwisata($id),
			'dt_foto' => $this->model->getSelectedData('wisata_foto', $idx)->getResult(),
			'dt_fasilitas' => $this->model->getFasilitasWisata($id),
			'dt_deskripsi' => $this->model->getSelectedData('wisata_deskripsi', $idx)->getResult(),
		];

		echo view('appuser/pages/v_header', $data);
		echo view('appuser/pages/v_lihat_merchandise');
		echo view('appuser/pages/v_footer');
	}
	public function lihat_campground()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_wisata'] = $this->request->getUri()->getSegment(3);

		$data = [
			'title' => 'Lihat Campground',
			'model_app' => $this->model,
			'dt_wisata' => $this->model->getDataWisata($id),
			'dt_tarif' => $this->model->getTarifwisata($id),
			'dt_foto' => $this->model->getSelectedData('wisata_foto', $idx)->getResult(),
			'dt_fasilitas' => $this->model->getFasilitasWisata($id),
			'dt_deskripsi' => $this->model->getSelectedData('wisata_deskripsi', $idx)->getResult(),
		];

		echo view('appuser/pages/v_header', $data);
		echo view('appuser/pages/v_lihat_campground');
		echo view('appuser/pages/v_footer');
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
						'idx' => $id,
						'dt_wisata' => $this->model->getDataWisata($id),
						'dt_tarif' => $this->model->getTarifwisata($id),
						'row_user' => $this->model->getSelectedData('auth_user', ['id_user' => session()->get('id_user')])->getRow(),
					];
					echo view('appuser/pages/v_header', $data);
					echo view('appuser/pages/v_checkout_homestay');
					echo view('appuser/pages/v_footer');
				} else {
					$data = [
						'title' => 'Checkout Wisata Desa Kare',
						'idx' => $id,
						'dt_wisata' => $this->model->getDataWisata($id),
						'row_user' => $this->model->getSelectedData('auth_user', ['id_user' => session()->get('id_user')])->getRow(),
					];
					echo view('appuser/pages/v_header', $data);
					echo view('appuser/pages/v_checkout');
					echo view('appuser/pages/v_footer');
				}
			} else {
				return redirect()->to('appuser');
			}
		}
	}

	public function prosescheckout()
	{
		$idx = str_replace("-", "", $this->uuid->uuid4());
		$billing = $this->model->getBilling();
		$kat = $this->request->getUri()->getSegment(3);
		$idx_wisata = $this->request->getPost('idx_wisata');

		$no_whatsapp = $this->request->getPost('no_whatsapp');
		$no_plat = $this->request->getPost('no_plat');
		$cek_tiket = $this->model->getSelectedData('tiket', ['no_whatsapp' => $no_whatsapp, 'no_plat' => $no_plat, 'id_wisata' => $idx_wisata])->getNumRows();
		if ($cek_tiket > 0) {
			return redirect()->to('appuser/checkout/' . $idx_wisata)->with('error', 'Anda sudah terdaftar pada event ini!');
		}

		foreach ($this->model->getTarifwisata($idx_wisata) as $row_tarif) {
			$nama_tarif = $row_tarif->nama_tarif;
			$id_tarif = $row_tarif->id_tarif;
		}

		$row_tarif = $this->model->getSelectedData('wisata_tarif', ['id_tarif' => $id_tarif, 'aktif' => 1])->getRow();

		$tgltiket = date('Y-m-d');
		$tgltiketout = date('Y-m-d');
		for ($i = 0; $i < 1; $i++) {
			$jml[$i] = (int)$this->request->getPost('jml_dewasa') + (int)$this->request->getPost('jml_anak');
			$result[$i] = $jml[$i] * $row_tarif->tarif;
			$tiketdetail[$i] = array(
				'idx_tiket' => $idx,
				'nama_tiket' => $nama_tarif,
				'tarif' => $row_tarif->tarif,
				'jml_tiket' => $jml[$i],
				'total_tarif' => $result[$i],
			);
			$this->model->insertData('tiket_detail', $tiketdetail[$i]);

			$qtytiket = $jml[$i];
			for ($j = 0; $j < $qtytiket; $j++) {
				$tiketrincian = array(
					'idx_tiket' => $idx,
					'idx' => str_replace("-", "", $this->uuid->uuid4()),
					'name' => $nama_tarif,
					'amount' => $row_tarif->tarif,
					'created_tiket' => date('Y-m-d H:i:s'),
				);
				$this->model->insertData('tiket_rincian', $tiketrincian);
			}

			$amount_tiket = $result[$i];
			$jumlah_tiket = $jml[$i];
		}


		$nama = $this->request->getPost('nama_lengkap');
		$telp = $this->request->getPost('no_whatsapp');
		$otp = $this->generate_otp();
		$datatiket = array(
			'idx_tiket' => $idx,
			'id_wisata' => $this->request->getPost('idx_wisata'),
			'id_petugas' => '',
			'jenis_tiket' => 'Online',
			'id_billing' => $billing,
			'exp_billing' => date('Y-m-d H:i:s', strtotime('+2 hour')),
			'customer' => $nama,
			'telpcustomer' => $telp,
			'emailcustomer' => '',
			'otpverify' => $otp,
			'nama_sapaan' => $this->request->getPost('nama_sapaan'),
			'alamat' => $this->request->getPost('alamat'),
			'no_whatsapp' => $this->request->getPost('no_whatsapp'),
			'no_plat' => $this->request->getPost('no_plat'),
			'jml_dewasa' => $this->request->getPost('jml_dewasa'),
			'jml_anak' => $this->request->getPost('jml_anak'),
			'undian' => $this->generate_undian(),
			'amount_tiket' => $amount_tiket,
			'jumlah_tiket' => $jumlah_tiket,
			'tgl_tiket' => $tgltiket,
			'tgl_tiketout' => $tgltiketout,
			'datetime_tiket' => date('Y-m-d H:i:s'),
			'status_bayar' => 1,
			'created_at' => date('Y-m-d H:i:s'),
		);
		$this->model->insertData('tiket', $datatiket);
		$jnsqr = 'tiket';
		$qrcode_data = base_url() . 'appuser/showQrCode/' . $datatiket['idx_tiket'];
		$this->generate_qrcode($idx, $jnsqr, $qrcode_data, $datatiket['undian'], $tgltiket, $this->request->getPost('no_plat'));
		// $this->sendotp($nama, $telp, $otp);
		return redirect()->to('appuser/checkoutstatus/' . $idx);
	}

	// public function prosescheckout()
	// {
	// 	$idx = str_replace("-", "", $this->uuid->uuid4());
	// 	$billing = $this->model->getBilling();
	// 	$kat = $this->request->getUri()->getSegment(3);
	// 	if ($kat == 2) {
	// 		$tgltiket = $this->request->getPost('tgl_checkin');
	// 		$tgltiketout = $this->request->getPost('tgl_checkout');
	// 		$length = count($this->request->getPost('namatarif'));
	// 		$lengthdate = $this->request->getPost('waktu_inap');
	// 		for ($i = 0; $i < $length; $i++) {
	// 			$lengthqty = $this->request->getPost('qty')[$i];
	// 			$namatarif = $this->request->getPost('namatarif')[$i];
	// 			$pricetarif = $this->request->getPost('price')[$i];
	// 			$result[$i] = $this->request->getPost('waktu_inap') * $this->request->getPost('qty')[$i] * $this->request->getPost('price')[$i];
	// 			$tiketdetail[$i] = array(
	// 				'idx_tiket' => $idx,
	// 				'nama_tiket' => $this->request->getPost('namatarif')[$i],
	// 				'tarif' => $this->request->getPost('price')[$i],
	// 				'jml_tiket' => $this->request->getPost('qty')[$i],
	// 				'jml_tiket1' => $this->request->getPost('waktu_inap'),
	// 				'total_tarif' => $result[$i],
	// 			);
	// 			$this->model->insertData('tiket_detail', $tiketdetail[$i]);
	// 		}

	// 		$startdate = $this->request->getPost('tgl_checkin');
	// 		for ($j = 0; $j < $lengthdate; $j++) {
	// 			$date[$j] = date('Y-m-d', strtotime('+' . $j . ' days', strtotime($startdate)));
	// 			for ($k = 0; $k < $lengthqty; $k++) {
	// 				$tiketrincian = array(
	// 					'idx_tiket' => $idx,
	// 					'idx' => str_replace("-", "", $this->uuid->uuid4()),
	// 					'name' => $namatarif,
	// 					'amount' => $pricetarif,
	// 					'date_tiket' => $date[$j],
	// 					'created_tiket' => date('Y-m-d H:i:s'),
	// 				);
	// 				$this->model->insertData('tiket_rincian', $tiketrincian);
	// 				//echo $date[$j];
	// 			}
	// 		}
	// 	} else {
	// 		$tgltiket = $this->request->getPost('tgl_tiket');
	// 		$tgltiketout = $this->request->getPost('tgl_tiket');
	// 		$length = count($this->request->getPost('namatarif'));
	// 		for ($i = 0; $i < $length; $i++) {
	// 			$result[$i] = $this->request->getPost('qty')[$i] * $this->request->getPost('price')[$i];
	// 			$tiketdetail[$i] = array(
	// 				'idx_tiket' => $idx,
	// 				'nama_tiket' => $this->request->getPost('namatarif')[$i],
	// 				'tarif' => $this->request->getPost('price')[$i],
	// 				'jml_tiket' => $this->request->getPost('qty')[$i],
	// 				'total_tarif' => $result[$i],
	// 			);
	// 			$this->model->insertData('tiket_detail', $tiketdetail[$i]);

	// 			$qtytiket = $this->request->getPost('qty')[$i];
	// 			for ($j = 0; $j < $qtytiket; $j++) {
	// 				$tiketrincian = array(
	// 					'idx_tiket' => $idx,
	// 					'idx' => str_replace("-", "", $this->uuid->uuid4()),
	// 					'name' => $this->request->getPost('namatarif')[$i],
	// 					'amount' => $this->request->getPost('price')[$i],
	// 					'created_tiket' => date('Y-m-d H:i:s'),
	// 				);
	// 				$this->model->insertData('tiket_rincian', $tiketrincian);
	// 			}
	// 		}
	// 	}

	// 	$nama = $this->request->getPost('nama');
	// 	$telp = $this->request->getPost('telp');
	// 	$otp = $this->generate_otp();
	// 	$datatiket = array(
	// 		'idx_tiket' => $idx,
	// 		'id_wisata' => $this->request->getPost('idx'),
	// 		'id_petugas' => '',
	// 		'jenis_tiket' => 'Online',
	// 		'id_billing' => $billing,
	// 		'exp_billing' => date('Y-m-d H:i:s', strtotime('+2 hour')),
	// 		'customer' => $this->request->getPost('nama'),
	// 		'telpcustomer' => $this->request->getPost('telp'),
	// 		'emailcustomer' => $this->request->getPost('email'),
	// 		'otpverify' => $otp,
	// 		'amount_tiket' => $this->request->getPost('total_result'),
	// 		'jumlah_tiket' => $this->request->getPost('total_qty'),
	// 		'tgl_tiket' => $tgltiket,
	// 		'tgl_tiketout' => $tgltiketout,
	// 		'datetime_tiket' => date('Y-m-d H:i:s'),
	// 		'status_bayar' => 0,
	// 		'created_at' => date('Y-m-d H:i:s'),
	// 	);
	// 	$this->model->insertData('tiket', $datatiket);
	// 	$jnsqr = 'tiket';
	// 	$qrcode_data = $billing;
	// 	$this->generate_qrcode($idx, $jnsqr, $qrcode_data, $billing, $tgltiket);
	// 	$this->sendotp($nama, $telp, $otp);
	// 	return redirect()->to('appuser/verifyotp/' . $idx);
	// }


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
			echo view('appuser/pages/v_header', $data);
			echo view('appuser/pages/v_verifyotp');
			echo view('appuser/pages/v_footer');
		} else {
			return redirect()->to('appuser');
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
				$idx['idx_tiket'] = $row->idx_tiket;
				$dtverifyotp = [
					'otpverify' => '',
					'otpverifystatus' => 1,
					'status_bayar' => 1,
				];
				$this->model->updateData('tiket', $dtverifyotp, $idx);


				return redirect()->to('appuser/checkoutstatus/' . $row->idx_tiket);
			} else {
				$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Kode OTP salah, silahkan ulangi lagi", showConfirmButton: false, timer: 3000});;</script>');
				return redirect()->to('appuser/verifyotp/' . $idt);
			}
		} else {
			return redirect()->to('appuser/verifyotp/' . $idt);
		}
	}

	public function checkoutbayar()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_wisata'] = $this->request->getUri()->getSegment(3);
		$data = [
			'title' => 'Detail Pendaftaran',
			'dt_tiket' => $this->model->getDataTiketQrisOnline($id),
		];

		echo view('appuser/pages/v_header', $data);
		echo view('appuser/pages/v_checkout_bayar');
		echo view('appuser/pages/v_footer');
	}

	public function downloadQrcode()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['idx_tiket'] = $this->request->getUri()->getSegment(3);
		$dtfile = $this->model->getSelectedData('tiket', $idx)->getResult();

		if (!empty($dtfile)) {
			foreach ($dtfile as $row) {
				$tgl_tiket = $row->tgl_tiket;
			}
			$y = date('Y', strtotime($tgl_tiket));
			$m = date('m', strtotime($tgl_tiket));

			//echo $y;
			$files = $id . '.png';
			return $this->response->download(WRITEPATH . 'files/qris/' . $y . '/' . $m . '/' . $files, null)->setFileName($files);
		} else {
			return redirect()->to('/show404');
		}
	}

	public function checkoutstatus()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['idx_tiket'] = $this->request->getUri()->getSegment(3);
		$data = [
			'title' => 'Pembayaran QRIS Wisata Desa Kare',
			'dt_tiket' => $this->model->getSelectedData('tiket', $idx)->getResult(),
		];
		echo view('appuser/pages/v_header', $data);
		echo view('appuser/pages/v_checkout_status');
		echo view('appuser/pages/v_footer');
	}

	public function list()
	{
		$idk = $this->request->getGet('kat');
		$num = $this->model->getJumlahListWisata($idk);
		$perPage = 9;

		if ($this->request->getGet('page') == null || $this->request->getGet('page') == 1) {
			$dari = 0;
		} elseif ($this->request->getGet('page') !== null || $this->request->getGet('page') !== 1) {
			$dari = $this->request->getGet('page') * $perPage - $perPage;
		}

		$page    = (int) ($this->request->getGet('page'));
		$pagination = $this->pager->makeLinks($page, $perPage, $num, 'bootstrap_pagination');

		$data = [
			'title' => 'Homestay Wisata Desa Kare',
			'homestay' => 'active',
			'dt_wisata' => $this->model->getListWisataPagination($perPage, $dari, $idk),
			'pagination' => $pagination,
			'num' => $num,
		];
		echo view('appuser/pages/v_header', $data);
		echo view('appuser/pages/v_list');
		echo view('appuser/pages/v_footer');
	}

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
		$pagination = $this->pager->makeLinks($page, $perPage, $num, 'default_full');

		$data = [
			'title' => 'Homestay Wisata Desa Kare',
			'homestay' => 'active',
			'dt_wisata' => $this->model->getListWisataPagination($perPage, $dari, $idk),
			'pagination' => $pagination,
			'num' => $num,
		];
		echo view('appuser/pages/v_header', $data);
		echo view('appuser/pages/v_homestay_list');
		echo view('appuser/pages/v_footer');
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
		$pagination = $this->pager->makeLinks($page, $perPage, $num, 'bootstrap_pagination');

		$data = [
			'title' => 'Atraksi Wisata Desa Kare',
			'tiket' => 'active',
			'dt_wisata' => $this->model->getListWisataPagination($perPage, $dari, $idk),
			'pagination' => $pagination,
			'num' => $num,
		];
		echo view('appuser/pages/v_header', $data);
		echo view('appuser/pages/v_tiket_list');
		echo view('appuser/pages/v_footer');
	}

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
		$pagination = $this->pager->makeLinks($page, $perPage, $num, 'bootstrap_pagination');

		$data = [
			'title' => 'Souvenir Wisata Desa Kare',
			'souvenir' => 'active',
			'dt_wisata' => $this->model->getListWisataPagination($perPage, $dari, $idk),
			'pagination' => $pagination,
			'num' => $num,
		];
		echo view('appuser/pages/v_header', $data);
		echo view('appuser/pages/v_souvenir_list');
		echo view('appuser/pages/v_footer');
	}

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
		$pagination = $this->pager->makeLinks($page, $perPage, $num, 'bootstrap_pagination');

		$data = [
			'title' => 'Paket Wisata Desa Kare',
			'wisata' => 'active',
			'dt_wisata' => $this->model->getListWisataPagination($perPage, $dari, $idk),
			'pagination' => $pagination,
			'num' => $num,
		];
		echo view('appuser/pages/v_header', $data);
		echo view('appuser/pages/v_wisata_list');
		echo view('appuser/pages/v_footer');
	}

	public function settingAccount()
	{
		$data = [
			'title' => 'Setting Akun',
			'row_user' => $this->model->getSelectedData('auth_user', ['id_user' => session()->get('id_user')])->getRow(),
		];
		echo view('appuser/pages/v_header', $data);
		echo view('appuser/pages/v_settingAccount');
		echo view('appuser/pages/v_footer');
	}

	public function processSettingAccount()
	{
		$id_user = $this->request->getPost('id_user');
		$secret = $this->request->getPost('secret');

		if ($secret !== null && $secret !== '') {
			$data = [
				'nama' => $this->request->getPost('name'),
				'email' => $this->request->getPost('email'),
				'secret' => password_hash($secret, PASSWORD_BCRYPT),
			];
		} else {
			$data = [
				'nama' => $this->request->getPost('name'),
				'email' => $this->request->getPost('email'),
			];
		}

		$this->model->updateData('auth_user', $data, ['id_user' => $id_user]);

		return redirect()->to('appuser/settingAccount')->with('success', 'Data berhasil diubah!');
	}


	public function get_wisata()
	{
		$search = $this->request->getGet('search');
		$kategori = $this->request->getGet('kategori');

		$data = [
			'dt_tiket' => $this->model->getCariListWisata($search, $kategori),
		];

		echo view('appuser/pages/v_ajax_wisata', $data);
	}

	private function generate_qrcode($idx, $jnsqr, $qrcode_data, $billing, $tgltiket, $plat)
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
		$labelText = $billing . ' | ' . $plat;
		$label = Label::create($labelText)
			->setTextColor(new Colors(0, 0, 0));

		$result = $writer->write($qrCode, $logo, $label);

		$result->saveToFile(WRITEPATH . '/files/' . $jnsqr . '/' . $y . '/' . $m . '/' . $idx . '.png');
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
	private function generate_undian()
	{
		$length = 5;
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

		$message = 'Kode OTP Anda untuk pemesanan Cvi Wirotaman adalah *' . $otp . '*' . PHP_EOL . 'Jangan berikan kode ini ke siapapun.';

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
}
