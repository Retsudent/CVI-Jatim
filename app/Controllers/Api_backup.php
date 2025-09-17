<?php

namespace App\Controllers;

use App\Models\Model_app;
use App\Models\Model_api;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class Api extends ResourceController {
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

    function index() {
		$response = [
            'status'   => '00',
            'error'    => null,
            'pesan' => 'Service Tidak Tersedia',
        ];
		return $this->respondCreated($response);
    }
	
	function pembayaran(){
		$id = $this->request->getGet('id');
		$transaksi = $this->model_api->getTransaksi($id);
		$transaksitagihan = $this->model_api->getTransaksiTagihan($id);
        if ($id === null) {
			$response = [
				'status' => '99',
				'error'    => null,
				'pesan' => 'Data Tidak Ditemukan',
			];
			return $this->respondCreated($response);
        } else {
            if($transaksi){
				$bayar = $this->model_api->getCekBayar($id);		
				foreach($bayar as $row){
					$sta_bayar = $row->status_bayar;
				}
				if($sta_bayar == "0"){
					foreach($transaksi as $row){
						$idbilling = $row->id_billing;
						$kode_opd = $row->kode_opd;
						$nama_opd = $row->nama_opd;
						$no_dokumen = $row->no_dokumen;
						$tgl_penetapan = $row->tgl_tagihan;
						$tgl_jth_tempo	= $row->tgl_jth_tempo;
						$nop_wr	= $row->id_billing;
						$nama_wr = $row->nama_or;
						$alamat_wr = $row->alamat_or;
						$keterangan = 'Retribusi Persampahan Kabupaten Tegal';
						
					};
					foreach($transaksitagihan as $row){
						$ket_blj_1 = 'Tagihan '.$row->ket_blj_1;
						$amt_blj_1 = $row->amt_blj_1;
					}
					
					$response = [
						'id_billing'=> $idbilling,
						'kode_opd' => $kode_opd,
						'nama_opd' => $nama_opd,
						'no_dokumen' => $no_dokumen,
						'tgl_penetapan' => $tgl_penetapan,
						'tgl_jth_tempo' => $tgl_jth_tempo,
						'nop_wr' => $nop_wr,
						'nama_wr' => $nama_wr,
						'alamat_wr' => $alamat_wr,
						'keterangan' => $keterangan,
						'kode_blj_1' => $no_dokumen,
						'ket_blj_1' => $ket_blj_1,
						'amt_blj_1' => $amt_blj_1,
						'status' => '00',
						'error'    => null,
						'pesan' => 'Data Ditemukan',
					];
					return $this->respondCreated($response);
			
				} else {
					$response = [
						'status' => '02',
						'error'    => null,
						'pesan' => 'Tagihan Telah Dibayar / Lunas',
					];
					return $this->respondCreated($response);
				}
			} else {
				$response = [
					'status' => '99',
					'error'    => null,
					'pesan' => 'Data Tidak Ditemukan',
				];
				return $this->respondCreated($response);
			}
        }
	}
	
	function transaksi(){
		$id = $this->request->getPost('id');
		
		$transaksi = $this->model_api->getTransaksi($id);
		foreach($transaksi as $row){
			$idx = $row->idx;
			$idor = $row->id_or;
			$idbilling = $row->id_billing;
			$idbx['id_billing'] = $row->id_billing;
			$kode_opd = $row->kode_opd;
			$nama_opd = $row->nama_opd;
			$no_dokumen = $row->no_dokumen;
			$tgl_penetapan = $row->tgl_tagihan;
			$tgl_jth_tempo	= $row->tgl_jth_tempo;
			$nop = $row->id_billing;
			$nama = $row->nama_or;
			$alamat = $row->alamat_or;
			$telp = $row->telp_or;
			$cektelp = $row->telp_cek;
			$keterangan = 'Retribusi Persampahan Kabupaten Tegal';
			$setoran = $row->tagihan;
		}
		
		$transaksitagihan = $this->model_api->getTransaksiTagihan($id);
		foreach($transaksitagihan as $row){
			$ket_blj_1 = 'Tagihan '.$row->ket_blj_1;
			$amt_blj_1 = $row->amt_blj_1;
			$retribusi = $row->amt_blj_1;
		}
		
		$tgl_bayar = date('Y-m-d');
		$no_kwitansi = $this->model_app->getNoKwitansi($tgl_bayar);
		
		$dt_setting = $this->model_app->getAllData('tbl_setting');
		foreach($dt_setting as $row){
			$jbt = $row->pjb_kwitansi;
		}
		$dt_ttd = $this->model_app->getTtdSKRD($jbt);
		foreach($dt_ttd as $row){
			$idttd = $row->id_pejabat;
		}
		
		$reff = $this->request->getPost('noreff');
		if ($id === null) {
           $response = [
				'status' => '99',
				'error'    => null,
				'pesan' => 'Data Tidak Ditemukan',
			];
			return $this->respondCreated($response);
        } else {
			if($transaksi){
				$bayar = $this->model_api->getCekBayar($id);		
				foreach($bayar as $row){
					$sta_bayar = $row->status_bayar;
				}
				if($sta_bayar == "0"){
					$data = [
						'id_billing' => $id,
						'no_kwitansi' => $no_kwitansi,
						'pjb_kwitansi'=>$idttd,
						'setoran' => $setoran,
						'tgl_bayar' => $tgl_bayar,
						'no_reff' => $this->request->getPost('noreff'),
						'tgl_reff' => $this->request->getPost('tgl'),
						'status_bayar'=>1,
						'updated_at'=> date('Y-m-d H:i:s'),
					];
				
					if($this->model_api->UpdateTransaksi($data, $id) > 0){
						$datapembayaran=array(
							'id_or'=>$idor,
							'idx'=>$idx,
							'id_billing'=>$idbilling,
							'no_dokumen'=>$no_dokumen,
							'no_kwitansi'=>$no_kwitansi,
							'tgl_penetapan'=>$tgl_penetapan,
							'tgl_jth_tempo'=>$tgl_jth_tempo,
							'nop_wr'=>$nop,
							'nama_wr'=>$nama,
							'alamat_wr'=>$alamat,
							'kode_blj_1'=>$no_dokumen,
							'amt_blj_1'=>$amt_blj_1,
							'ket_blj_1'=>$ket_blj_1,
							'kode_opd'=>$kode_opd,
							'nama_opd'=>$nama_opd,
							'tgl_bayar'=>$tgl_bayar,
							'no_reff' => $this->request->getPost('noreff'),
							'tgl_reff' => $this->request->getPost('tgl'),
							'created_at'=>date('Y-m-d H:i:s'),
						);
						$this->model_api->insertData('tbl_pembayaran',$datapembayaran);
						
						//Generate Kwitansi
						$this->generatepdfkwitansi($id,$idx,$tgl_bayar);
						
						//Kirim notif kwitansi
						if($cektelp==1){
							$this->kirimnotif($nama,$telp,$id,$idx,$retribusi,$reff);
							$this->kirimfilekwitansi($telp,$id,$idx,$tgl_bayar);
						}
						
						//Update Surat Teguran
						$datasurat=array(
							'status'=>4,
						);
						$this->model_api->updateData('tbl_surat',$datasurat,$idbx);

						$response = [
							'status'   => '00',
							'error'    => null,
							'pesan' => 'sukses',
						];
						return $this->respondCreated($response);
					} else {
						$response = [
							'status' => '01',
							'error'    => null,
							'pesan' => 'Transaksi Gagal / Data Tidak Ditemukan',
						];
						return $this->respondCreated($response);
					}
				} else {
					$response = [
						'status' => '02',
						'error'    => null,
						'pesan' => 'Tagihan Telah Dibayar / Lunas',
					];
					return $this->respondCreated($response);
				}
			} else {
				$response = [
					'status' => 'S3',
					'error'    => null,
					'pesan' => 'Data Tidak Ditemukan',
				];
				return $this->respondCreated($response);
			} 
		}
	}
	
	function reversal_get() {
		$id = $this->get('id');
		$tgl = $this->get('tgl');
		$transaksi = $this->model->getTransaksi($id);
		$tagihan = $this->model->getTagihanRetribusi($id);
        if ($id === null) {
            $this->response([
				'status' => '99',
				'pesan' => 'Data Tidak Ditemukan',
			], RestController::HTTP_OK);
        } else {
            if($transaksi){
				$bayar = $this->model->getCekBayar($id);		
				foreach($bayar as $row){
					$sta_bayar = $row->status_bayar;
				}
				if($sta_bayar == "0"){
					foreach($transaksi as $row){
						$kode_opd = $row->kode_opd;
						$nama_opd = $row->nama_opd;
						$no_dokumen = $row->no_dokumen;
						$tgl_penetapan = $row->tgl_tagihan;
						$tgl_jth_tempo	= $row->tgl_jth_tempo;
						$nop_wr	= $row->id_billing;
						$nama_wr = $row->nama_or;
						$alamat_wr = $row->alamat_or;
						$keterangan = 'Ret Sampah '.$row->nama_or;
					};
					
					$this->response([	
						'kode_opd' => $kode_opd,
						'nama_opd' => $nama_opd,
						'no_dokumen' => $no_dokumen,
						'tgl_penetapan' => $tgl_penetapan,
						'tgl_jth_tempo' => $tgl_jth_tempo,
						'nop_wr' => $nop_wr,
						'nama_wr' => $nama_wr,
						'alamat_wr' => $alamat_wr,
						'keterangan' => $keterangan,
						'Tagihan' => $tagihan,
						'status' => '00',
						'pesan' => 'Data Ditemukan',
					], RestController::HTTP_OK);
				} else {
					$this->response([
						'status' => '02',
						'pesan' => 'Tagihan Telah Dibayar / Lunas',
					], RestController::HTTP_OK);
				}
			} else {
				$this->response([
					'status' => '99',
					'pesan' => 'Data Tidak Ditemukan',
				], RestController::HTTP_OK);
			}
        }
    }
	
	private function kirimnotif($nama,$telp,$id,$idx,$retribusi,$reff){
		$setting = $this->model_app->getServerWa();
		foreach ($setting as $row){
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}
		
		if(($telp!='') && ($telp!='-')){			
			// API V1
			$message = '*Dinas Lingkungan Hidup Kabupaten Tegal*'. PHP_EOL .''. PHP_EOL .'Pelanggan Yth. *'.$nama.'*, '. PHP_EOL .'Terima kasih telah melakukan pembayaran retribusi persampahan kode pelanggan *'.$id.'*, total retribusi *Rp '.number_format($retribusi, 0, ",", ".").'* nomor referensi *'.$reff.'*. '. PHP_EOL .''. PHP_EOL .'Terima kasih.';
			
			$curl = curl_init();
			$token = $api;
			$data = [
				'phone' => $telp,
				'message' => $message,
			];
			curl_setopt($curl, CURLOPT_HTTPHEADER,
				array(
					"Authorization: $token",
				)
			);
			curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
			curl_setopt($curl, CURLOPT_URL, $server."/api/send-message");
			curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
			curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
			$getResult = curl_exec($curl);
			curl_close($curl);
			
			$array = json_decode($getResult, true);
			foreach($array['data']['messages'] as $row){
				$idmessagge = $row["id"];
				$statusmessagge = $row["status"];
			}
			$deviceid = $array['data']['device_id'];
			
			$whatsapp=array(
				'sender'=>$sender,
				'phone'=>$telp,
				'message'=>$message,
				'id_message'=>$idmessagge,
				'device_id'=>$deviceid,
				'status'=>$statusmessagge,
				'date_create'=>date('Y-m-d H:i:s'),
				'date_send'=>date('Y-m-d H:i:s'),
			);
			$this->model_api->insertData('tbl_wagateway',$whatsapp);
		}
	}
	
	private function kirimfilekwitansi($telp,$id,$idx,$tgl_bayar){
		$setting = $this->model_app->getServerWa();
		foreach ($setting as $row){
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}
		
		$y = date('Y',strtotime($tgl_bayar));
		$m = date('m',strtotime($tgl_bayar));
		
		$filekwitansi = "KWITANSI_" . $id . "_" . $idx . ".pdf";
		
		if(($telp!='') && ($telp!='-')){
			$curl = curl_init();
			$token = $api;
			$document = base_url() . 'download/kwitansi/'.$filekwitansi;
			$data = [
				'phone' => $telp,
				'document' => $document,
			];
			
			curl_setopt($curl, CURLOPT_HTTPHEADER,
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
			if($status!='document invalid'){
				foreach ($array['data']['messages'] as $row) {
					$idmessagge = $row["id"];
					$statusmessagge = $row["status"];
				}
				$deviceid = $array['data']['device_id'];

				$whatsapp = [
					'sender' => $sender,
					'phone' => $telp,
					'message' => 'Dokumen '.$filekwitansi,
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
	
	private function generatepdfkwitansi($id,$idx,$tgl_bayar){
		$idxx['idx'] = $idx;
		$y = date('Y', strtotime($tgl_bayar));
		$m = date('m', strtotime($tgl_bayar));
		if (!is_dir(WRITEPATH . 'files/kwitansipdf/' . $y . '/' . $m)) {
			mkdir(WRITEPATH . 'files/kwitansipdf/' . $y . '/' . $m, 0777, true);
		}
		
		$title = "KWITANSI_".$id."_".$idx.".pdf";
		$data=array(
			'title' => $title,
			'dt_kwitansi' => $this->model_app->getCetakKwitansiApp($idx),
			'month' => $m,
			'year' => $y,
		);
		
		//Simpan PDF
		$datapdf = [
			'file_kwitansi' => $title,
		];
		$this->model_api->updateData('tbl_retribusi', $datapdf, $idxx);
		
		$this->response->setHeader('Content-Type', 'application/pdf');
		echo view('bo/retribusi/v_cetak_kwitansi_pdf',$data);
	}
}
