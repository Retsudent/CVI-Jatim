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

class Cronjob extends BaseController
{
	protected $session;
	protected $model;
	protected $request;
	protected $uuid;
	public function __construct()
	{
		$this->session = session();
		$this->model_app = new Model_app();
		$this->request = \Config\Services::request();
		$this->uuid = new \Ramsey\Uuid\UuidFactory();
	}

	public function generatetagihan()
	{
		helper('security_helper');
		$key = decrypt_url($this->request->getGet('key'));
		
		$dtsetting = $this->model_app->getAllData('tbl_setting');
		foreach ($dtsetting as $row) {
			$cronjobkey = $row->cronjobkey;
		}
		
		if($key === $cronjobkey){
		
			$jns = $this->request->getGet('jns');
			if ($jns == 'Umum') {
				$tglpenetapan = date('Y-m') . '-01';
				$tgljthtempo = date('Y-m') . '-20';
			} else if ($jns == 'Desa') {
				$tglpenetapan = date('Y-m') . '-20';
				$tgljthtempo = date("Y-m-d", strtotime('+1 month', strtotime($tglpenetapan)));
			}

			$tgltagihan = $tglpenetapan;
			$tglnotiftagihan = strftime("%B %Y", strtotime($tgltagihan));
			$tgljthtempo = $tgljthtempo;
			$objekretribusi = $this->model_app->getGenAllTagihan($jns);
			$dt_setting = $this->model_app->getAllData('tbl_setting');
			foreach ($dt_setting as $row) {
				$kodeopd = $row->kode_opd;
				$namaopd = $row->nama_opd;
				$jbt = 'kadis';
			}
			$dt_ttd = $this->model_app->getTtdSKRD($jbt);
			foreach ($dt_ttd as $row) {
				$idttd = $row->id_pejabat;
			}
			foreach ($objekretribusi as $row) {
				$jenis_tagihan = $row->jenis_or;
				$idor = $row->id_or;
				$namaor = $row->nama_or;
				$alamator = $row->alamat_or;
				$billing = $row->kode_billing;
				$tarif_retribusi = $row->tarif;
				$total_tarif = $row->total_tarif;
				if ($jenis_tagihan == 'Umum') {
					$tarif = $tarif_retribusi;
					$ket_tagihan = $tglnotiftagihan;
				} else if ($jenis_tagihan == 'Desa') {
					$tarif = $total_tarif;
					$ket_tagihan = $tglnotiftagihan . ' - ' . $row->ritase.' rit';
				}
				$telp = $row->telp_or;
				$cektelp = $row->telp_cek;
				$cektagihan = $this->model_app->getCekTagihan($idor, $tgltagihan);
				if ($cektagihan < 1) {
					$idx = str_replace("-", "", $this->uuid->uuid4());
					if ($cektelp == 1) {
						$notifikasi_tagihan = 1;
					} else {
						$notifikasi_tagihan = 0;
					}
					$tagihan = [
						'id_or' => $idor,
						'idx' => $idx,
						'id_billing' => $billing,
						'no_dokumen' => $this->model_app->getNoSKRD($tgltagihan),
						'jenis_tagihan' => $jenis_tagihan,
						'pjb_dokumen' => $idttd,
						'no_kwitansi' => '',
						'tgl_tagihan' => $tgltagihan,
						'ket_tagihan' => $ket_tagihan,
						'tgl_jth_tempo' => $tgljthtempo,
						'tagihan' => $tarif,
						'terbilang_tagihan' => $this->terbilang($tarif),
						'kode_opd' => $kodeopd,
						'nama_opd' => $namaopd,
						'notifikasi_tagihan' => $notifikasi_tagihan,
						'created_at' => date('Y-m-d H:i:s'),
					];
					$this->model_app->insertData('tbl_retribusi', $tagihan);

					if ($jenis_tagihan == 'Desa') {
						$ket_rincian = 'Tagihan Retribusi Sampah Bulan ' . $tglnotiftagihan . ' Jumlah ' . $row->ritase . ' rit';
						$ritase = $row->ritase;
						$tagihandesa = [
							'id_retribusi_desa' => str_replace("-", "", $this->uuid->uuid4()),
							'idx' => $idx,
							'id_or' => $idor,
							'tgl_rincian' => date('Y-m-d'),
							'ket_rincian' => $ket_rincian,
							'tarif_dasar' => $tarif_retribusi,
							'ritase_tagihan' => $ritase,
							'retribusi_tagihan' => $total_tarif,
							'status' => 0,
						];
						$this->model_app->insertData('tbl_retribusi_desa', $tagihandesa);
					}
					$qrcode_data = base_url() . 'carabayar/' . $idx;
					//Generate QR Pembayaran
					$jnsqr = 'skrd';
					$this->generate_qrcode($jnsqr, $idx, $billing, $qrcode_data, $tgltagihan);
					
					$linktutorial = $qrcode_data;
					//Kirim notifikasi
					if ($cektelp == 1) {
						if ($jenis_tagihan == 'Umum') {
							$this->kirimnotiftagihan($namaor, $alamator, $telp, $billing, $tarif, $tglnotiftagihan, $tgljthtempo);
						} else if ($jenis_tagihan == 'Desa') {
							$linkkonfirmasi = base_url() . 'konfirmasitagihan/' . $idx;
							$this->kirimnotiftagihandesa($namaor, $alamator, $telp, $billing, $tarif, $ritase, $total_tarif, $ket_rincian, $tgljthtempo, $linkkonfirmasi);
						}
					}
					//Generate Etiket PDF
					$filetagihan = "SKRD_" . $billing . "_" . $idx . ".pdf";
					$this->generatepdfskrd($jenis_tagihan, $idx, $billing, $tgltagihan);
					//Kirim pdf tagihan
					if ($cektelp == 1) {
						$this->kirimfiletagihan($idx, $telp, $filetagihan);
					}
				}
			}
		} else {
			echo "salah";
		}
	}

	public function checktelpor()
	{
		$setting = $this->model_app->getSelectedData('tbl_wagateway_server', array('aktif' => 1))->getResult();
		foreach ($setting as $row) {
			$server = $row->server_wa;
			$api = $row->api_wa;
		}

		$dtor = $this->model_app->getCekTelpOjbekRetribusi();
		foreach ($dtor as $row) {
			$id = $row->id_or;
			$idx['id_or'] = $row->id_or;
			$telp = $row->telp_or;

			if (($telp != '') && ($telp != '-') && ($telp != '0')) {
				// Cek Nomor
				$phones = $telp;
				$token = $api;
				$curl = curl_init();
				curl_setopt(
					$curl,
					CURLOPT_HTTPHEADER,
					array(
						"Authorization: $token",
						"url: $server",
					)
				);
				curl_setopt($curl, CURLOPT_URL,  "https://phone.wablas.com/check-phone-number?phones=$phones");
				curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "GET");
				curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
				curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);

				$result = curl_exec($curl);
				curl_close($curl);
				$array = json_decode($result, true);
				print_r($result);
				
				if($result!=''){
					$cekresult = $array['status'];
					if($cekresult == 'success'){
						foreach ($array['data'] as $row) {
							$status = $row["status"];
						}
						
						if ($status == 'online') {
							$telpcek = 1;
						} else if ($status == 'offline') {
							$telpcek = 0;
						} else {
							$telpcek = 0;
						}

						$data = array(
							'telp_cek' => $telpcek,
						);
						$this->model_app->updateData('tbl_objek_retribusi', $data, $idx);
					}
				}
			}
		}
	}
	
	public function cekwhatsapp()
	{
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
				"Authorization: $token",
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

	public function generatepiutangor()
	{
		helper('security_helper');
		$key = decrypt_url($this->request->getGet('key'));
			
		$dt_setting = $this->model_app->getAllData('tbl_setting');
		foreach ($dt_setting as $row) {
			$cronjobkey = $row->cronjobkey;
			$kodeopd = $row->kode_opd;
			$namaopd = $row->nama_opd;
			$jbt = 'kadis';
		}
		
		if($key === $cronjobkey){
			
			$dt_ttd = $this->model_app->getTtdSKRD($jbt);
			foreach ($dt_ttd as $row) {
				$idttd = $row->id_pejabat;
			}

			$dtpiutang = $this->model_app->getNotifikasiPiutangOR();
			foreach ($dtpiutang as $row) {
				$idsurat = str_replace("-", "", $this->uuid->uuid4());
				$idx = $idsurat;
				$tgl = date("Y-m-d");
				$tgltagihan = $tgl;
				$namaor = $row->nama_or;
				$alamator = $row->alamat_or;
				$telp = $row->telp_or;
				$cektelp = $row->telp_cek;
				$billing = $row->id_billing;
				$tarif = $row->tagihan;
				$periodetunggakan = $row->bulan_tagihan;;
				$linktutorial = base_url() . 'teguran/' . $idsurat;
				if ($cektelp == 1) {
					//$this->kirimnotifpiutangor($namaor,$alamator,$telp,$periodetunggakan,$billing,$tarif,$linksurat,$linktutorial);
				}
				
				$qrcode_data = $linktutorial;
				$jnsqr = 'teguran';
				$this->generate_qrcode($jnsqr, $idx, $billing, $qrcode_data, $tgltagihan);

				$dtsurat = [
					'id_surat' => $idsurat,
					'id_or' => $row->id_or,
					'id_pejabat' => $idttd,
					'id_billing' => $billing,
					'no_surat' => $this->model_app->getNoTeguran($tgl),
					'tgl_surat' => $tgl,
					'jenis_surat' => 'teguran',
					'periodetunggakan' => $periodetunggakan,
					'total_tagihan' => $row->tagihan,
					'terbilang_tagihan' => $this->terbilang($row->tagihan),
					'created_at' => date('Y-m-d H:i:s'),
				];
				$this->model_app->insertData('tbl_surat', $dtsurat);
				$dttagihan = $this->model_app->getTunggakanDetail($billing);
				foreach ($dttagihan as $row) {
					$dtsuratdetail = [
						'id_surat' => $idsurat,
						'idx' => $row->idx,
						'no_skrd' => $row->no_dokumen,
						'tgl_tagihan' => $row->tgl_tagihan,
						'ket_tagihan' => $row->ket_tagihan,
						'tgl_jth_tempo' => $row->tgl_jth_tempo,
						'tagihan' => $row->tagihan,
					];
					$this->model_app->insertData('tbl_surat_teguran', $dtsuratdetail);
				}
				
				//Generate PDF Teguran
				$this->generatepdfteguran($idx, $billing, $tgltagihan);
			}
		}
	}
	
	private function generatepdfteguran($idx, $billing, $tgltagihan)
	{
		$ids = $idx;
		$idsx['id_surat'] = $idx;
		
		$y = date('Y', strtotime($tgltagihan));
		$m = date('m', strtotime($tgltagihan));
		if (!is_dir(WRITEPATH . 'files/teguranpdf/' . $y . '/' . $m)) {
			mkdir(WRITEPATH . 'files/teguranpdf/' . $y . '/' . $m, 0777, true);
		}

		$title = "TEGURAN_" . $billing . "_" . $idx . ".pdf";
		$data = [
			'title' => $title,
			'dt_surat' => $this->model_app->getCetakTeguran($ids),
			'dt_suratdetail' => $this->model_app->getSelectedData('tbl_surat_teguran', $idsx)->getResult(),
			'month' => $m,
			'year' => $y,
			'idx' => $idx,
		];
		
		//Simpan PDF
		$datapdf = [
			'file_surat' => $title,
		];
		$this->model_app->updateData('tbl_surat', $datapdf, $idsx);
		
		$this->response->setHeader('Content-Type', 'application/pdf');
		echo view('bo/retribusi/v_cetak_teguran_pdf', $data);
	}

	private function kirimnotiftagihan($namaor, $alamator, $telp, $billing, $tarif, $tglnotiftagihan, $tgljthtempo)
	{
		$setting = $this->model_app->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		if (($telp != '') && ($telp != '-') && ($telp != '0')) {
			//API V1
			$message = '*Dinas Lingkungan Hidup Kabupaten Tegal*' . PHP_EOL . '' . PHP_EOL . 'Pelanggan Yth. *' . $namaor . '*, ' . PHP_EOL . 'Kami informasikan bahwa tagihan Retribusi Persampahan anda sudah terbit sebagai berikut: ' . PHP_EOL . '' . PHP_EOL . 'Nomor Pelanggan : *' . $billing . '*' . PHP_EOL . 'Keterangan Periode Bayar : ' . $tglnotiftagihan . '' . PHP_EOL . 'Nama : ' . $namaor . '' . PHP_EOL . 'Alamat : ' . $alamator . '' . PHP_EOL . 'Total Tagihan : *Rp ' . number_format($tarif, 0, ",", ".") . '* ' . PHP_EOL . 'Tanggal Jatuh Tempo : *' . strftime("%d %B %Y", strtotime($tgljthtempo)) . '* ' . PHP_EOL . '' . PHP_EOL . 'Segera lakukan pembayaran tagihan retribusi anda melalui atm bank jateng / bank lain, internet banking, mobile banking, agen lakupandai, dan QRIS Bank Indonesia. ' . PHP_EOL . 'Surat tagihan dan cara pembayaran retribusi non tunai dapat diunduh pada lampiran pesan ini.' . PHP_EOL . '' . PHP_EOL . 'Terima kasih.' . PHP_EOL . '' . PHP_EOL . 'NB : _Abaikan pesan ini jika sudah melakukan pembayaran retribusi_';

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
			$this->model_app->insertData('tbl_wagateway', $whatsapp);
		}
	}

	private function kirimnotiftagihandesa($namaor, $alamator, $telp, $billing, $tarif, $ritase, $total_tarif, $ket_rincian, $tgljthtempo, $linkkonfirmasi)
	{
		$setting = $this->model_app->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		if (($telp != '') && ($telp != '-') && ($telp != '0')) {
			//API V1
			$message = '*Dinas Lingkungan Hidup Kabupaten Tegal*' . PHP_EOL . '' . PHP_EOL . 'Pelanggan Yth. *' . $namaor . '*, ' . PHP_EOL . 'Kami informasikan bahwa tagihan Retribusi Sampah anda sudah terbit sebagai berikut: ' . PHP_EOL . '' . PHP_EOL . 'Nomor Pelanggan : *' . $billing . '*' . PHP_EOL . 'Keterangan : ' . $ket_rincian . '' . PHP_EOL . 'Nama : ' . $namaor . '' . PHP_EOL . 'Alamat : ' . $alamator . '' . PHP_EOL . 'Tarif : *Rp ' . number_format($tarif, 0, ",", ".") . '* ' . PHP_EOL . 'Ritase : ' . $ritase . ' rit' . PHP_EOL . 'Total Tagihan : *Rp ' . number_format($total_tarif, 0, ",", ".") . '* ' . PHP_EOL . 'Tanggal Jatuh Tempo : *' . strftime("%d %B %Y", strtotime($tgljthtempo)) . '* ' . PHP_EOL . '' . PHP_EOL . 'Jika total tagihan tidak sesuai dengan jumlah ritase sampah yang diangkut. Silahkan melakukan konfirmasi pada halaman link dibawah ini : ' . PHP_EOL . $linkkonfirmasi . PHP_EOL . 'Atau menghubungi admin DLH melalui WhatsApp http://wa.me/085742913814' . PHP_EOL . '*Batas waktu konfirmasi paling lama pada akhir bulan setelah pemberitahuan ini diterima*' . PHP_EOL . '' . PHP_EOL . 'Segera lakukan pembayaran tagihan retribusi anda melalui atm bank jateng / bank lain, internet banking, mobile banking, agen lakupandai, dan QRIS Bank Indonesia. ' . PHP_EOL . 'Surat tagihan dan cara pembayaran retribusi non tunai dapat diunduh pada lampiran pesan ini.' . PHP_EOL . '' . PHP_EOL . 'Terima kasih.' . PHP_EOL . '' . PHP_EOL . 'NB : _Abaikan pesan ini jika sudah melakukan pembayaran retribusi_';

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
			$this->model_app->insertData('tbl_wagateway', $whatsapp);
		}
	}

	private function kirimfiletagihan($idx, $telp, $filetagihan)
	{
		$setting = $this->model_app->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		if (($telp != '') && ($telp != '-')) {
			$curl = curl_init();
			$token = $api;
			$document = base_url() . 'download/skrd/'.$idx;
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
					'message' => 'Dokumen '.$filetagihan,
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

	private function generate_qrcode($jnsqr, $idx, $billing, $qrcode_data, $tgltagihan)
	{
		$y = date('Y',strtotime($tgltagihan));
		$m = date('m',strtotime($tgltagihan));
		if (!is_dir(WRITEPATH . 'files/'.$jnsqr.'/'.$y.'/'.$m)) {
			mkdir(WRITEPATH . './files/'.$jnsqr.'/'.$y.'/'.$m, 0777, TRUE);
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
        $logo = Logo::create( FCPATH .'assets/bo/images/logo-kab-tegal.png')
            ->setResizeToWidth(50);

        // Create generic label
        $label = Label::create($billing)
            ->setTextColor(new Colors(0, 0, 0));

        $result = $writer->write($qrCode, $logo, $label);
        
        $result->saveToFile(WRITEPATH . '/files/'.$jnsqr.'/'.$y.'/'.$m.'/'.$billing.'_'.$idx.'.png');
	}

	private function kekata($x)
	{
		$x = abs($x);
		$angka = array(
			"", "Satu", "Dua", "Tiga", "Empat", "Lima",
			"Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas"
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
	
	public function kirimpesanblast()
	{
		helper('security_helper');
		$key = decrypt_url($this->request->getGet('key'));
		
		$dtsetting = $this->model_app->getAllData('tbl_setting');
		foreach ($dtsetting as $row) {
			$cronjobkey = $row->cronjobkey;
		}
		
		if($key === $cronjobkey){
			$dtserver = $this->model_app->getServerWa();
			foreach ($dtserver as $row) {
				$sender = $row->no_wa;
				$api = $row->api_wa;
				$server = $row->server_wa;
			}
		
			$dtnotif = $this->model_app->getDataNotif();
			
			foreach($dtnotif as $row){
				$curl = curl_init();
				$token = $api;

				//API V1
				$data = [
					'phone' => $row->phone,
					'message' => $row->message,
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
				foreach ($array['data']['messages'] as $rows) {
					$idmessagge = $rows["id"];
					$statusmessagge = $rows["status"];
				}
				$deviceid = $array['data']['device_id'];
				
				$idx['id_wagateway'] = $row->id_wagateway;
				$whatsapp = [
					'sender' => $sender,
					'id_message' => $idmessagge,
					'device_id' => $deviceid,
					'status' => $statusmessagge,
					'status_pesan' => 1,
					'date_send' => date('Y-m-d H:i:s'),
				];
				$this->model_app->updateData('tbl_wagateway',$whatsapp,$idx);
			}
		}
	}
}
