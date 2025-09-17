<?php

namespace App\Controllers;

use App\Models\Model_app;
use App\Models\Model_akses;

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

class Appadmin extends BaseController
{
	protected $session;
	protected $model;
	protected $db;
	protected $request;
	protected $uuid;
	public function __construct()
	{
		$this->session = session();
		$this->model = new Model_app;
		$this->db = db_connect();
		$this->request = \Config\Services::request();
		$this->uuid = new \Ramsey\Uuid\UuidFactory();

		helper(['form', 'url', 'number']);
	}

	public function index()
	{
		$data = array(
			'title' => 'Desa Wisata Kare',
			'bodybg' => 'bg-white',
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_app');
		echo view('app/pages/v_footer');
	}



	public function tentang()
	{
		$data = array(
			'title' => 'Tentang Desa Wisata Kare',
			'bodybg' => 'bg-white',
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_tentang');
		echo view('app/pages/v_footer');
	}

	//START TIKET
	public function tiket()
	{
		$id = session()->get('id_wisata');
		$idx['id_wisata'] = session()->get('id_wisata');
		$data = array(
			'title' => 'Tiket',
			'dt_tarif' => $this->model->getSelectedData('wisata_tarif', $idx)->getResult(),
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_tiket');
		echo view('app/pages/v_footer');
	}

	public function prosestiket()
	{
		$tgltiket = date('Y-m-d');
		$idx = str_replace("-", "", $this->uuid->uuid4());
		$length = count($this->request->getPost('namatarif'));
		$billing = $this->model->getBilling();
		for ($i = 0; $i < $length; $i++) {
			if ($this->request->getPost('quant')[$i] != 0) {
				$result[$i] = $this->request->getPost('quant')[$i] * $this->request->getPost('price')[$i];
				$tiketdetail[$i] = array(
					'idx_tiket' => $idx,
					'nama_tiket' => $this->request->getPost('namatarif')[$i],
					'tarif' => $this->request->getPost('price')[$i],
					'jml_tiket' => $this->request->getPost('quant')[$i],
					'total_tarif' => $result[$i],
				);
				$this->model->insertData('tiket_detail', $tiketdetail[$i]);

				$qtytiket = $this->request->getPost('quant')[$i];
				for ($j = 0; $j < $qtytiket; $j++) {
					$tiketrincian = array(
						'idx_tiket' => $idx,
						'idx' => str_replace("-", "", $this->uuid->uuid4()),
						'name' => $this->request->getPost('namatarif')[$i],
						'amount' => $this->request->getPost('price')[$i],
						// 'datetime_tiket' => date('Y-m-d H:i:s'),
					);
					$this->model->insertData('tiket_rincian', $tiketrincian);
				}
			}
		}

		$dttiket = $this->model->getSumDataTiket($idx);
		foreach ($dttiket as $row) {
			$amount_tiket = $row->amount_tiket;
			$jumlah_tiket = $row->jml_tiket;
		}
		$datatiket = array(
			'idx_tiket' => $idx,
			'id_wisata' => session()->get('id_wisata'),
			'id_petugas' => session()->get('id_user'),
			'jenis_tiket' => 'Offline',
			'id_billing' => $billing,
			'exp_billing' => date('Y-m-d H:i:s', strtotime('+2 hour')),
			'customer' => 'Masyarakat',
			'otpverifystatus' => 1,
			'amount_tiket' => $amount_tiket,
			'jumlah_tiket' => $jumlah_tiket,
			'tgl_tiket' => date('Y-m-d'),
			'datetime_tiket' => date('Y-m-d H:i:s'),
			'status_bayar' => 0,
			'created_at' => date('Y-m-d H:i:s'),
		);
		$this->model->insertData('tiket', $datatiket);
		$jnsqr = 'tiket';
		$qrcode_data = $billing;
		$this->generate_qrcode($idx, $jnsqr, $qrcode_data, $billing, $tgltiket);
		return redirect()->to('appadmin/metodepembayaran/' . $idx);
	}

	public function metodepembayaran()
	{

		$id = $this->request->getUri()->getSegment(3);
		$idx['idx_tiket'] = $this->request->getUri()->getSegment(3);
		$data = array(
			'title' => 'Tiket',
			'dt_tiket' => $this->model->getDataTiket($id),
			'dt_tiketrinci' => $this->model->getSelectedData('tiket_detail', $idx)->getResult(),
			//'bodybg' => 'bg-white',
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_metode_pembayaran');
		echo view('app/pages/v_footer');
	}

	public function prosesbayartunai()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['idx_tiket'] = $this->request->getUri()->getSegment(3);
		$notrx = str_replace("-", "", $this->uuid->uuid4());
		$tgl = date('Y-m-d');
		$data = [
			'no_trx' => $notrx,
			'tgl_bayar' => $tgl,
			'datetime_bayar' => date('Y-m-d H:i:s'),
			'status_bayar' => 1,
			'metode_bayar' => 'Tunai',
			'updated_at' => date('Y-m-d H:i:s'),
		];
		$this->model->updateData('tiket', $data, $idx);
		//$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Sukses", showConfirmButton: false, timer: 2000});;</script>');
		//return redirect()->to('appadmin/cetakkwitansi/'.$id);

		$datatiket = array(
			'dt_tiket' => $this->model->getDataTiket($id),
			// 'dt_tiketrinci' => $this->model->getSelectedData('tiket_detail', $idx)->getResult(),
		);
		echo view('app/cetak/cetak_kwitansi', $datatiket);
	}

	public function prosesbayarqris()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['idx_tiket'] = $this->request->getUri()->getSegment(3);
		$notrx = str_replace("-", "", $this->uuid->uuid4());
		$tgl = date('Y-m-d');
		$dttiket = $this->model->getDataTiket($id);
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
				'idx_tiket' => $id,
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
			$this->generate_qrcode($id, $jnsqr, $qrcode_data, $billing, $tgltiket);
		}
		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Sukses", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to('appadmin/detailpembayaranqris/' . $id);
	}

	public function detailpembayaranqris()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['idx_tiket'] = $this->request->getUri()->getSegment(3);
		$dt_tiket = $this->model->getDataTiket($id);
		foreach ($dt_tiket as $row) {
			$status_bayar = $row->status_bayar;
		}

		if ($status_bayar == 0) {
			$data = array(
				'title' => 'Detail Pembayaran QRIS Desa Wisata Kare',
				//'bodybg' => 'bg-purple',
				'dt_tiket' => $this->model->getDataTiket($id),
				'dt_tiketrinci' => $this->model->getSelectedData('tiket_detail', $idx)->getResult(),
				'dt_tiketqris' => $this->model->getSelectedData('tiket_qris', $idx)->getResult(),
			);
			echo view('app/pages/v_header', $data);
			echo view('app/app/v_detail_pembayaran_qris');
			echo view('app/pages/v_footer');
		} else if ($status_bayar == 1) {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Sukses Pembayaran Berhasil", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('appadmin/cetakkwitansi/' . $id);
		} else {
			return redirect()->to('appadmin');
		}
	}

	public function cetakkwitansi()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['idx_tiket'] = $this->request->getUri()->getSegment(3);
		$data = array(
			'title' => 'Status Pembayaran Desa Wisata Kare',
			'bodybg' => 'bg-purple',
			'dt_tiket' => $this->model->getDataTiket($id),
			'dt_tiketrinci' => $this->model->getSelectedData('tiket_detail', $idx)->getResult(),
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_kwitansi_pembayaran');
		echo view('app/pages/v_footer');
	}

	public function pengunjung()
	{
		$data = array(
			'title' => 'Tiket',
			//'bodybg' => 'bg-white',
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_pengunjung');
		echo view('app/pages/v_footer');
	}

	function get_pengunjung()
	{
		$id = $this->request->getGet('id');
		$tgl = $this->request->getGet('tgl');
		$data = array(
			'dt_pengunjung' => $this->model->getAjaxPengunjung($id, $tgl),
			'dt_pengunjungtotal' => $this->model->getAjaxPengunjungTotal($id, $tgl),
		);
		echo view('app/app/ajax_pengunjung', $data);
	}

	public function pendapatan()
	{
		$data = array(
			'title' => 'Tiket',
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_pendapatan');
		echo view('app/pages/v_footer');
	}

	function get_pendapatan()
	{
		$id = $this->request->getGet('id');
		$tgl = $this->request->getGet('tgl');
		$data = array(
			'dt_pendapatan' => $this->model->getAjaxPendapatan($id, $tgl),
			'dt_pendapatanmetode' => $this->model->getAjaxPendapatanMetode($id, $tgl),
			'dt_pendapatantotal' => $this->model->getAjaxPendapatanTotal($id, $tgl),
		);
		echo view('app/app/ajax_pendapatan', $data);
	}


	//END TIKET



	public function pasar()
	{
		$id = $this->session->get('id_pasar');
		$idx['id_pasar'] = $this->session->get('id_pasar');
		$dtpasar = $this->model->getSelectedData('tbl_pasar', $idx)->getResult();
		if (!empty($dtpasar)) {
			$idp = $this->session->get('id_pasar');
			foreach ($dtpasar as $row) {
				$nama_pasar = $row->nama_pasar;
			}
		} else {
			$idp = '%%';
			$nama_pasar = 'Semua';
		}

		$data = array(
			'title' => 'Data Pasar Kota Pekalongan',
			'bodybg' => 'bg-purple',
			'id' => $idp,
			'nama_pasar' => $nama_pasar,
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_pasar');
		echo view('app/pages/v_footer');
	}

	function get_caripasar()
	{
		$id = $this->request->getGet('id');
		$idp = $this->request->getGet('idp');
		$data = array(
			'dt_pasar' => $this->model->getAjaxCariPasar($idp, $id),
		);
		echo view('app/app/v_ajax_pasar', $data);
	}

	public function pedagang()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_pasar'] = $this->request->getUri()->getSegment(3);
		$dtpasar = $this->model->getSelectedData('tbl_pasar', $idx)->getResult();
		foreach ($dtpasar as $row) {
			$nama_pasar = $row->nama_pasar;
		}
		$data = array(
			'title' => 'Data Pedagang Pasar ' . $nama_pasar . ' Kota Pekalongan',
			'bodybg' => 'bg-purple',
			'id' => $id,
			'nama_pasar' => $nama_pasar,
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_pedagang');
		echo view('app/pages/v_footer');
	}

	function get_caripedagang()
	{
		$id = $this->request->getGet('id');
		$idp = $this->request->getGet('idp');
		$data = array(
			'dt_pedagang' => $this->model->getAjaxCariPedagang($idp, $id),
		);
		echo view('app/app/v_ajax_pedagang', $data);
	}

	public function lihatpedagang()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_pedagang'] = $this->request->getUri()->getSegment(3);
		$data = array(
			'title' => 'Data Pedagang Kota Pekalongan',
			'bodybg' => 'bg-purple',
			'dt_pedagang' => $this->model->getSelectedData('tbl_pedagang', $idx)->getResult(),
			'dt_tagihan' => $this->model->getTagihanPedaganglihat($id),
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_pedagang_lihat');
		echo view('app/pages/v_footer');
	}

	public function rekaptagihan()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_pedagang'] = $this->request->getUri()->getSegment(3);
		$data = array(
			'title' => 'Detail Pembayaran Desa Wisata Kare',
			'bodybg' => 'bg-purple',
			'dt_pedagang' => $this->model->getSelectedData('tbl_pedagang', $idx)->getResult(),
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_rekap_tagihan');
		echo view('app/pages/v_footer');
	}

	public function cetak()
	{
		$jenis = $this->request->getUri()->getSegment(3);
		$id = $this->request->getUri()->getSegment(4);
		$data = array(
			'title' => 'Cetak Pembayaran',
			'dt_cetak' => $this->model->getCetakPembayaran($id),
		);
		echo view('app/pages/v_header', $data);
		if ($jenis == 'kwitansi') {
			echo view('app/app/v_status_pembayaran_lunas');
		} else if ($jenis == 'skrd') {
			echo view('app/app/v_status_pembayaran_tagihan');
		}
		echo view('app/pages/v_footer');
	}

	function prosesrekaptagihan()
	{
		$idp = $this->request->getPost('idx');
		$status = $this->request->getPost('status');
		$tglawal = $this->request->getPost('tglawal');
		$tglakhir = $this->request->getPost('tglakhir');
		$data = array(
			'dt_tagihan' => $this->model->getAjaxRekapTagihan($idp, $status, $tglawal, $tglakhir),
		);
		echo view('app/app/ajax_rekap_tagihan', $data);
	}

	public function tagihan()
	{
		$data = array(
			'title' => 'Tagihan Desa Wisata Kare',
			'bodybg' => 'bg-purple',
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_tagihan');
		echo view('app/pages/v_footer');
	}

	public function tagihanpedagang()
	{
		$id = $this->session->get('id_pasar');
		$idx['id_pasar'] = $this->session->get('id_pasar');
		$dtpasar = $this->model->getSelectedData('tbl_pasar', $idx)->getResult();
		if (!empty($dtpasar)) {
			$idp = $this->session->get('id_pasar');
			foreach ($dtpasar as $row) {
				$nama_pasar = $row->nama_pasar;
			}
		} else {
			$idp = '%%';
			$nama_pasar = 'Semua';
		}

		$data = array(
			'title' => 'Tagihan Pedagang Desa Wisata Kare',
			'bodybg' => 'bg-purple',
			'id' => $idp,
			'nama_pasar' => $nama_pasar,
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_tagihan_pedagang');
		echo view('app/pages/v_footer');
	}

	function get_tagihanpedagang()
	{
		$id = $this->request->getGet('id');
		$idp = $this->request->getGet('idp');
		$data = array(
			'dt_retribusi' => $this->model->getAjaxTagihanPedagang($idp, $id),
		);
		echo view('app/app/ajax_tagihan_pedagang', $data);
	}

	public function detailpembayaransebagian()
	{
		$id = $this->request->getUri()->getSegment(3);
		$data = array(
			'title' => 'Pembayaran Sebagian Desa Wisata Kare',
			'bodybg' => 'bg-purple',
			'dt_retribusi' => $this->model->getTagihanTotalPedagang($id),
			'dt_tagihan' => $this->model->getTagihanPedagang($id),
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_detail_pembayaran_sebagian');
		echo view('app/pages/v_footer');
	}

	public function prosespembayaransebagian()
	{
		$id = $this->request->getPost('idx');
		$idx['id_pedagang'] = $this->request->getPost('idx');
		// set pending tagihan
		$this->model->setPendingTagihanPedagang($id);
		// aktivasi tagihan
		$length = count($this->request->getPost('tgl_tagihan'));
		for ($i = 0; $i < $length; $i++) {
			if (!empty($_POST['tgl_tagihan'][$i])) {
				$idret = $this->request->getPost('tgl_tagihan')[$i];
				$idretx['id_retribusi'] = $this->request->getPost('tgl_tagihan')[$i];
				$status[$i] = array(
					'status_bayar' => 0,
					'updated_at' => date('Y-m-d H:i:s'),
				);
				$this->model->updateData('tbl_retribusi', $status[$i], $idretx);
			}
		}

		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Tagihan berhasil diperbarui", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to('appadmin/metodepembayaran/' . $id);
	}

	public function pembayaran()
	{
		$id = $this->session->get('id_pasar');
		$idx['id_pasar'] = $this->session->get('id_pasar');
		$dtpasar = $this->model->getSelectedData('tbl_pasar', $idx)->getResult();
		if (!empty($dtpasar)) {
			$idp = $this->session->get('id_pasar');
			foreach ($dtpasar as $row) {
				$nama_pasar = $row->nama_pasar;
			}
		} else {
			$idp = '%%';
			$nama_pasar = 'Semua';
		}

		$data = array(
			'title' => 'Pembayaran Retribusi Desa Wisata Kare',
			'bodybg' => 'bg-purple',
			'id' => $idp,
			'nama_pasar' => $nama_pasar,
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_pembayaran');
		echo view('app/pages/v_footer');
	}


	public function statuspembayaran()
	{
		$id = $this->request->getGet('id');
		$rdr = $this->request->getGet('rdr');
		$statuspembayaran = $this->model->getCekStatusBayar($id);
		if (!empty($statuspembayaran)) {
			foreach ($statuspembayaran as $row) {
				$idbayar = $row->id_bayar;
				return redirect()->to('appadmin/cetakkwitansi/' . $idbayar);
			}
		} else {
			return redirect()->to($rdr);
		}
	}

	public function tagihantanggal()
	{
		$id = $this->session->get('id_pasar');
		$idx['id_pasar'] = $this->session->get('id_pasar');
		$dtpasar = $this->model->getSelectedData('tbl_pasar', $idx)->getResult();
		if (!empty($dtpasar)) {
			$idp = $this->session->get('id_pasar');
			foreach ($dtpasar as $row) {
				$nama_pasar = $row->nama_pasar;
			}
		} else {
			$idp = '%%';
			$nama_pasar = 'Semua';
		}

		$data = array(
			'title' => 'Tagihan Pedagang Desa Wisata Kare',
			'bodybg' => 'bg-purple',
			'id' => $idp,
			'nama_pasar' => $nama_pasar,
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_tagihan_pedagang');
		echo view('app/pages/v_footer');
	}

	public function pendingpembayaran()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_pedagang'] = $this->request->getUri()->getSegment(3);
		// set pending tagihan
		$this->model->setPendingTagihanPedagang($id);
		// aktivasi tagihan
		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Tagihan berhasil dipending", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to('appadmin/tagihanpedagang');
	}

	public function aktivasitagihan()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_pedagang'] = $this->request->getUri()->getSegment(3);
		// set pending tagihan
		$this->model->setAktivasiTagihanPedagang($id);
		// aktivasi tagihan
		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Tagihan berhasil diaktifkan", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to('appadmin/metodepembayaran/' . $id);
	}

	public function tagihanpending()
	{
		$id = $this->session->get('id_pasar');
		$idx['id_pasar'] = $this->session->get('id_pasar');
		$dtpasar = $this->model->getSelectedData('tbl_pasar', $idx)->getResult();
		if (!empty($dtpasar)) {
			$idp = $this->session->get('id_pasar');
			foreach ($dtpasar as $row) {
				$nama_pasar = $row->nama_pasar;
			}
		} else {
			$idp = '%%';
			$nama_pasar = 'Semua';
		}

		$data = array(
			'title' => 'Tagihan Pending Pedagang Desa Wisata Kare',
			'bodybg' => 'bg-purple',
			'id' => $idp,
			'nama_pasar' => $nama_pasar,
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_tagihan_pending');
		echo view('app/pages/v_footer');
	}

	function get_tagihanpending()
	{
		$id = $this->request->getGet('id');
		$idp = $this->request->getGet('idp');
		$data = array(
			'dt_retribusi' => $this->model->getAjaxTagihanPending($idp, $id),
		);
		echo view('app/app/ajax_tagihan_pending', $data);
	}


	public function detailpembayarantunai()
	{
		$data = array(
			'title' => 'Detail Pembayaran Desa Wisata Kare',
			'bodybg' => 'bg-purple',
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_detail_pembayaran_tunai');
		echo view('app/pages/v_footer_pembayaran');
	}

	public function datapasar()
	{
		$data = array(
			'title' => 'Data Pasar Desa Wisata Kare',
			'bodybg' => 'bg-purple',
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_data_pasar');
		echo view('app/pages/v_footer');
	}

	//========================== tambahan menu end



	public function rekap()
	{
		$data = array(
			'title' => 'Rekap Desa Wisata Kare',
			'bodybg' => 'bg-white',
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_rekap');
		echo view('app/pages/v_footer');
	}



	public function detailtoko()
	{
		$data = array(
			'title' => 'Detail Toko Desa Wisata Kare',
			'bodybg' => 'bg-purple',
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_detailtoko');
		echo view('app/pages/v_footer');
	}



	public function detailpembayaran()
	{
		$data = array(
			'title' => 'Detail Pembayaran Desa Wisata Kare',
			'bodybg' => 'bg-purple',
		);
		echo view('app/pages/v_header', $data);
		echo view('app/app/v_detail_pembayaran');
		echo view('app/pages/v_footer_pembayaran');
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

	private function kekata($x)
	{
		$x = abs($x);
		$angka = [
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
		];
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

	public function logout()
	{
		$this->session->destroy();
		$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Logout berhasil", "success" );</script>');
		return redirect()->to('homeapp');
	}
}
