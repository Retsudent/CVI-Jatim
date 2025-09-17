<?php

namespace App\Controllers;

use App\Models\Model_app;

class Home extends BaseController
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
		$this->model = new Model_app;
	}

	public function index()
	{
		$data = [
			'title' => 'E-PASAR Kota Pekalongan',
			'aktif_beranda' => 'active',
			'header' => 'Home',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_beranda');
		echo view('landingpage/v_footer');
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
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'tiketlist' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_tiket_list');
		echo view('landingpage/v_footer');
	}
	
	public function tiketcekout()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'souvenirlist' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_tiket_cekout');
		echo view('landingpage/v_footer');
	}
	
	public function tiketotp()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'souvenirlist' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_tiket_otp');
		echo view('landingpage/v_footer');
	}
	
	public function tiketbayar()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'souvenirlist' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_tiket_bayar');
		echo view('landingpage/v_footer');
	}
	
	public function tiketsukses()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'souvenirlist' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_tiket_sukses');
		echo view('landingpage/v_footer');
	}
	//tiket end
	
	//wisata start
	public function wisata()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'wisata' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_wisata');
		echo view('landingpage/v_footer');
	}
	
	public function wisatalist()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'wisatalist' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_wisata_list');
		echo view('landingpage/v_footer');
	}
	
	public function wisatacekout()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'souvenirlist' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_wisata_cekout');
		echo view('landingpage/v_footer');
	}
	
	public function wisataotp()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'souvenirlist' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_wisata_otp');
		echo view('landingpage/v_footer');
	}
	
	public function wisatabayar()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'souvenirlist' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_wisata_bayar');
		echo view('landingpage/v_footer');
	}
	
	public function wisatasukses()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'souvenirlist' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_wisata_sukses');
		echo view('landingpage/v_footer');
	}
	//wisata end
	
	//souvenir start
		public function souvenir()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'souvenir' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_homestay');
		echo view('landingpage/v_footer');
	}
	
	public function souvenirlist()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'souvenirlist' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_souvenir_list');
		echo view('landingpage/v_footer');
	}
	
	public function souvenircekout()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'souvenirlist' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_souvenir_cekout');
		echo view('landingpage/v_footer');
	}
	
	public function souvenirotp()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'souvenirlist' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_souvenir_otp');
		echo view('landingpage/v_footer');
	}
	
	public function souvenirbayar()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'souvenirlist' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_souvenir_bayar');
		echo view('landingpage/v_footer');
	}
	
	public function souvenirsukses()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'souvenirlist' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_souvenir_sukses');
		echo view('landingpage/v_footer');
	}
	//souvenir start
	
	//homestay start
	public function homestay()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'homestay' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_homestay');
		echo view('landingpage/v_footer');
	}
	
	public function homestaylist()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'homestaylist' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_homestay_list');
		echo view('landingpage/v_footer');
	}
	
	public function homestaycekout()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'homestay' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_homestay_cekout');
		echo view('landingpage/v_footer');
	}
	
	public function homestayotp()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'homestay' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_homestay_otp');
		echo view('landingpage/v_footer');
	}
	
	public function homestaybayar()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'homestay' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_homestay_bayar');
		echo view('landingpage/v_footer');
	}
	
	public function homestaysukses()
	{
		$data = [
			'title' => 'Tentang E-PASAR Kota Pekalongan',
			'homestay' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_homestay_sukses');
		echo view('landingpage/v_footer');
	}
	//homestay end

	public function dokumen()
	{
		$data = [
			'title' => 'Dokumen E-PASAR Kota Pekalongan',
			'dokumen' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_dokumen');
		echo view('landingpage/v_footer');
	}

	public function pelayanan()
	{
		$data = [
			'title' => 'Pelayanan E-PASAR Kota Pekalongan',
			'dokumen' => 'active',
		];
		echo view('landingpage/v_header', $data);
		echo view('landingpage/v_pelayanan');
		echo view('landingpage/v_footer');
	}

	public function pelayananmobiledekstop()
	{
		$data = [
			'title' => 'Pelayanan E-PASAR Kota Pekalongan',
			'dokumen' => 'active',
		];

		echo view('app/app/v_headermobiledekstop', $data);
		echo view('app/app/v_pelayananmobiledekstop');
		echo view('app/app/v_footermobiledekstop');
	}

	public function prosespendaftaran()
	{
		$id = str_replace("-", "", $this->uuid->uuid4());
		//$noreg = $this->model->getNoRegistrasi();

		$data = array(
			'id_pelayanan' => $id,
			//'no_registrasi' => $noreg,
			'nama_pemohon' => $this->request->getPost('nama_pemohon'),
			'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
			'telp' => $this->request->getPost('telp'),
			'luas_lahan' => $this->request->getPost('luas_lahan'),
			'luas_bangunan' => $this->request->getPost('luas_bangunan'),
			'jumlah_lantai' => $this->request->getPost('jumlah_lantai'),
			'nib' => $this->request->getPost('nib'),
			'kbli' => $this->request->getPost('kbli'),
			'tgl_registrasi' => date('Y-m-d'),
			'status' => 1,
			'created_at' => date("Y-m-d H:i:s"),
		);
		$this->model->insertData('tbl_pelayanan', $data);

		$validationRule = [
			'doc_nib' => [
				'rules' => [
					'uploaded[doc_nib]',
					'mime_in[doc_nib,application/pdf]',
					'ext_in[doc_nib,pdf]',
					'max_size[doc_nib,10240]',
				],
			],
			'doc_usahamicro' => [
				'rules' => [
					'uploaded[doc_usahamicro]',
					'mime_in[doc_usahamicro,application/pdf]',
					'ext_in[doc_usahamicro,pdf]',
					'max_size[doc_usahamicro,10240]',
				],
			],
			'doc_tanah' => [
				'rules' => [
					'uploaded[doc_tanah]',
					'mime_in[doc_tanah,application/pdf]',
					'ext_in[doc_tanah,pdf]',
					'max_size[doc_tanah,10240]',
				],
			],
			'doc_fotolokasi' => [
				'rules' => [
					'uploaded[doc_fotolokasi]',
					'mime_in[doc_fotolokasi,application/pdf]',
					'ext_in[doc_fotolokasi,pdf]',
					'max_size[doc_fotolokasi,10240]',
				],
			],
			'doc_siteplan' => [
				'rules' => [
					'uploaded[doc_siteplan]',
					'mime_in[doc_siteplan,application/pdf]',
					'ext_in[doc_siteplan,pdf]',
					'max_size[doc_siteplan,10240]',
				],
			],
			'doc_akta' => [
				'rules' => [
					//'uploaded[doc_akta]',
					'mime_in[doc_akta,application/pdf]',
					'ext_in[doc_akta,pdf]',
					'max_size[doc_akta,10240]',
				],
			],
		];

		if (!$this->validate($validationRule)) {
			$this->session->setFlashdata('error', $this->validator->getErrors());
			return redirect()->back()->withInput();
		}

		if (!is_dir(WRITEPATH . 'files/docupload/' . $id)) {
			mkdir(WRITEPATH . 'files/docupload/' . $id, 0755, true);
		}

		$docupload = ['doc_nib', 'doc_usahamicro', 'doc_tanah', 'doc_fotolokasi', 'doc_siteplan', 'doc_akta'];
		foreach ($docupload as $i) {
			$fileupload = $this->request->getFile($i);
			if (!empty($fileupload)) {
				$fileName = $fileupload->getRandomName();
				if ($fileupload->isValid() && !$fileupload->hasMoved()) {
					$fileupload->move(WRITEPATH . 'files/docupload/' . $id, $fileName);

					$idx['id_pelayanan'] = $id;
					$docuploadfile[$i] = array(
						$i => $fileName,
					);
					$this->model->updateData('tbl_pelayanan', $docuploadfile[$i], $idx);
				}
			} else {
				// No file was uploaded
			}
		}

		/*
		$telp = $this->request->getPost('telp');
		$nama = $this->request->getPost('nama');
		$noanggota = $noanggota;
		$this->kirimnotifikasipendaftaran($telp, $nama, $noanggota);
		
		$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Pendaftaran berhasil, bukti registrasi akan dikirimkan melalui pesan whatsapp.", "success" );</script>');
		return redirect()->to('alumni');
		*/
	}
}
