<?php

namespace App\Controllers;

use App\Models\Model_app;

use CodeIgniter\Encryption\Encryption;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Wabot extends BaseController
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

		helper(['form', 'url']);
		helper('security_helper');
	}
	
	public function index()
	{
		$data = [
			'title' => 'WhatsApp Bot',
			'aktif_wabot' => 'active',
			'header' => 'WhatsApp Bot',
			'headertitle' => 'Teks WhatsApp',
			'dt_wabot' => $this->model->getAllData('tbl_whatsapp_bot'),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/wabot/v_whatsapp_bot');
		echo view('bo/pages/v_footer');
	}
	
	public function lihat()
	{
		$id = $this->request->uri->getSegment(4);
		$idx['idx_wabot'] = $this->request->uri->getSegment(4);
		$idpx['parent_bot'] = $this->request->uri->getSegment(3);
		$data = [
			'title' => 'WhatsApp Bot',
			'aktif_wabot' => 'active',
			'header' => 'WhatsApp Bot',
			'headertitle' => 'Teks WhatsApp',
			'dt_wabot' => $this->model->getSelectedData('tbl_whatsapp_bot',$idx)->getResult(),
			'dt_list' => $this->model->getSelectedData('tbl_whatsapp_bot',$idpx)->getResult(),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/wabot/v_whatsapp_lihat');
		echo view('bo/pages/v_footer');
	}
	
	public function tambah()
	{
		$data = [
			'title' => 'WhatsApp Bot',
			'aktif_wabot' => 'active',
			'header' => 'WhatsApp Bot',
			'headertitle' => 'Tambah Teks Bot',
			'dtparent'=>$this->model->getAllData('tbl_whatsapp_bot'),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/wabot/v_whatsapp_tambah');
		echo view('bo/pages/v_footer');
	}
	
	public function prosestambah()
	{
		$data = [
			'idx_wabot' => str_replace("-", "", $this->uuid->uuid4()),
			'index_bot' => $this->request->getPost('index'),
			'parent_bot' => $this->request->getPost('parent'),
			'jenis_bot' => $this->request->getPost('jenis'),
			'keyword' => $this->request->getPost('keyword'),
			'konten_header' => $this->request->getPost('header'),
			'konten_isi' => $this->request->getPost('isi'),
			'konten_footer' => $this->request->getPost('footer'),
			'created_at' => date("Y-m-d H:i:s"),
		];
		$this->model->insertData('tbl_whatsapp_bot',$data);
		
		return redirect()->to('/wabot');
	}
	
	public function prosestambahlist()
	{
		$rdr = $this->request->getGet('rdr');
		$idparent = $this->request->getPost('parent');
		if (empty($idparent)) {
			$this->session->setFlashdata('alert', '<script>swal( "Error", "Data tidak ditemukan", "warning" );</script>');
			return redirect()->to($rdr);
		} else {
			$idx_wabot = str_replace("-", "", $this->uuid->uuid4());
			$data = [
				'idx_wabot' => $idx_wabot,
				'index_bot' => $this->request->getPost('index'),
				'keyword' => $this->request->getPost('parent_header').' <~ '.$this->request->getPost('header').'#',
				'parent_bot' => $this->request->getPost('parent'),
				'jenis_bot' => $this->request->getPost('jenis'),
				'konten_header' => $this->request->getPost('header'),
				'konten_isi' => $this->request->getPost('isi'),
				'konten_footer' => $this->request->getPost('footer'),
				'created_at' => date("Y-m-d H:i:s"),
			];
			$this->model->insertData('tbl_whatsapp_bot',$data);
			
			$fileupload = $this->request->getFile('media');
			if(isset($fileupload)){
				$validationRule = [
					'media' => [
						'rules' => [
							//'uploaded[media]',
							'mime_in[media,application/pdf,image/jpg,image/jpeg,image/bmp,image/png,video/mp4,video/mjpeg]',
							//'ext_in[media,pdf]',
							'max_size[media,10240]',
						],
					]
				];
				
				if (! $this->validate($validationRule)) {
					$this->session->setFlashdata('error', $this->validator->getErrors());
					return redirect()->back()->withInput();
				}
				
				$fileName = $fileupload->getRandomName();
				if ( $fileupload->isValid() && ! $fileupload->hasMoved()) {
					$fileupload->move(WRITEPATH . 'files/data/'.$idx_wabot, $fileName);
					
					$docuploadfile = array(
						'media' => $fileName,
					);
					$this->model->updateData('tbl_whatsapp_bot', $docuploadfile, $idx_wabot);				
				}
			}
			
			return redirect()->to($rdr);
		}
	}
	
	public function edit()
	{
		$id = $this->request->getGet('idx');
		$idx['idx_wabot'] = $this->request->getGet('idx');
		$rdr = $this->request->getGet('rdr');
		if (empty($id)) {
			$this->session->setFlashdata('alert', '<script>swal( "Error", "Data tidak ditemukan", "warning" );</script>');
			return redirect()->to($rdr);
		} else {
			$data = [
				'title' => 'WhatsApp Bot',
				'aktif_wabot' => 'active',
				'header' => 'WhatsApp Bot',
				'headertitle' => 'Edit Teks Bot',
				'dt_wabot' => $this->model->getSelectedData('tbl_whatsapp_bot',$idx)->getResult(),
				'rdr' => $rdr,
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/wabot/v_whatsapp_edit');
			echo view('bo/pages/v_footer');
		}
	}
	
	public function prosesedit()
	{
		$rdr = $this->request->getGet('rdr');
		$idx = $this->request->getPost('id_wabot');
		$idxx['idx_wabot'] = $this->request->getPost('id_wabot');
		if (empty($idx)) {
			$this->session->setFlashdata('alert', '<script>swal( "Error", "Data tidak ditemukan", "warning" );</script>');
			return redirect()->to($rdr);
		} else {
			$data = [
				'jenis_bot' => $this->request->getPost('jenis'),
				'keyword' => $this->request->getPost('keyword'),
				'konten_header' => $this->request->getPost('header'),
				'konten_isi' => $this->request->getPost('isi'),
				'konten_footer' => $this->request->getPost('footer'),
				'created_at' => date("Y-m-d H:i:s"),
			];
			$this->model->updateData('tbl_whatsapp_bot',$data,$idxx);
			
			$fileupload = $this->request->getFile('media');
			if(isset($fileupload)){
				$validationRule = [
					'media' => [
						'rules' => [
							//'uploaded[media]',
							'mime_in[media,application/pdf,image/jpg,image/jpeg,image/bmp,image/png,video/mp4,video/mjpeg]',
							//'ext_in[media,pdf]',
							'max_size[media,10240]',
						],
					]
				];
				
				if (! $this->validate($validationRule)) {
					$this->session->setFlashdata('error', $this->validator->getErrors());
					return redirect()->back()->withInput();
				}
				
				$fileName = $fileupload->getRandomName();
				if ( $fileupload->isValid() && ! $fileupload->hasMoved()) {
					$fileupload->move(WRITEPATH . 'files/data/'.$idx_wabot, $fileName);
					
					$docuploadfile = array(
						'media' => $fileName,
					);
					$this->model->updateData('tbl_whatsapp_bot', $docuploadfile, $idxx);				
				}
			}
			return redirect()->to($rdr);
		}
	}
	
	public function tambahlist()
	{
		$data = [
			'title' => 'WhatsApp Bot',
			'aktif_wabot' => 'active',
			'header' => 'WhatsApp Bot',
			'headertitle' => 'Tambah Teks Bot',
			'dtparent'=>$this->model->getAllData('tbl_whatsapp_bot'),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/wabot/v_whatsapp_tambahlist');
		echo view('bo/pages/v_footer');
	}

	public function tataruangmasuk()
	{
		$data = [
			'title' => 'Dokumen Masuk - Pelayanan Tata Ruang',
			'open_pelayanan' => 'nav-item-expanded nav-item-open',
			'open_peltaru' => 'nav-item-expanded nav-item-open',
			'aktif_pelmasuk' => 'active',
			'header' => 'KKPR',
			'headertitle' => 'Dokumen Masuk',
			'dt_pelayanan' => $this->model->getAllPelayananTaruMasuk(),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/pelayanan/v_penataanruang_masuk');
		echo view('bo/pages/v_footer');
	}
	
	public function tataruangverifikasiawal()
	{
		$dt_setting = $this->model->getAllData('tbl_setting');
		foreach ($dt_setting as $row) {
			$idk = $row->id_kabupaten;
		}
		
		$id = $this->request->uri->getSegment(3);
		$idx['id_pelayanan'] = $this->request->uri->getSegment(3);
		
		$dtpelayanan = $this->model->getDataPelayananTaru($id);
		foreach($dtpelayanan as $row){
			$kecx['id_kabupaten'] = $row->kab_pemohon;
			$desx['id_kecamatan'] = $row->kec_pemohon;
			$deslx['id_kecamatan'] = $row->kec_lokasi;
		}
		
		$data = [
			'title' => 'Verifikasi Awal Dokumen',
			'open_pelayanan' => 'nav-item-expanded nav-item-open',
			'open_peltaru' => 'nav-item-expanded nav-item-open',
			'aktif_pelmasuk' => 'active',
			'header' => 'KKPR',
			'headertitle' => 'Verifikasi Awal',
			'dt_pelayanan' => $this->model->getDataPelayananTaru($id),
			'dtkabupaten'=>$this->model->getAllData('tbl_mkabupaten'),
			'dtkecamatan'=>$this->model->getSelectedData('tbl_mkecamatan', ['id_kabupaten' => $idk])->getResult(),
			'dtkecamatanpemohon'=>$this->model->getSelectedData('tbl_mkecamatan', ['id_kabupaten' => $kecx])->getResult(),
			'dtdesapemohon'=>$this->model->getSelectedData('tbl_mdesa', ['id_kecamatan' => $desx])->getResult(),
			'dtdesalokasi'=>$this->model->getSelectedData('tbl_mdesa', ['id_kecamatan' => $deslx])->getResult(),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/pelayanan/v_penataanruang_verifikasiawal');
		echo view('bo/pages/v_footer');
	}
	
	public function tataruangprosesverifikasiawal()
	{
		$id = $this->request->getPost('id_pelayanan');
		$idx['id_pelayanan'] = $this->request->getPost('id_pelayanan');
		
		$jenislayanan = $this->request->getPost('jenis_layanan');
		$noreg = $this->request->getPost('no_registrasi');
		$nama = $this->request->getPost('nama_pemohon');
		$telp = $this->request->getPost('telp');
		
		$data = [
			'nama_pemohon' => $this->request->getPost('nama_pemohon'),
			'alamat_pemohon' => $this->request->getPost('alamat_pemohon'),
			'kab_pemohon' => $this->request->getPost('kab_pemohon'),
			'kec_pemohon' => $this->request->getPost('kec_pemohon'),
			'desa_pemohon' => $this->request->getPost('desa_pemohon'),
			'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
			'kec_lokasi' => $this->request->getPost('kec_lokasi'),
			'desa_lokasi' => $this->request->getPost('desa_lokasi'),
			'telp' => $this->request->getPost('telp'),
			'email' => $this->request->getPost('email'),
			'luas_lahan' => $this->request->getPost('luas_lahan'),
			'luas_bangunan' => $this->request->getPost('luas_bangunan'),
			'jumlah_lantai' => $this->request->getPost('jumlah_lantai'),
			'nib' => $this->request->getPost('nib'),
			'kbli' => $this->request->getPost('kbli'),
			'status' => $this->request->getPost('status_verifikasi'),
			'catatan_nib' => $this->request->getPost('catatan_nib'),
			'catatan_usahamicro' => $this->request->getPost('catatan_usahamicro'),
			'catatan_kkpr' => $this->request->getPost('catatan_kkpr'),
			'catatan_kkprlain' => $this->request->getPost('catatan_kkprlain'),
			'catatan_tanah' => $this->request->getPost('catatan_tanah'),
			'catatan_fotolokasi' => $this->request->getPost('catatan_fotolokasi'),
			'catatan_siteplan' => $this->request->getPost('catatan_siteplan'),
			'catatan_akta' => $this->request->getPost('catatan_akta'),
			'catatan_keaslian' => $this->request->getPost('catatan_keaslian'),
			'datetime_verifikasiawal' => date("Y-m-d H:i:s"),
			'updated_at' => date("Y-m-d H:i:s"),
		];
		$this->model->updateData('tbl_pelayanan', $data, $idx);
		
		$status = $this->request->getPost('status_verifikasi');
		if($status==2){
			$ketnotif = 'Permohonan '.$jenislayanan.' anda nomor registrasi *'.$noreg.'* sudah diverifikasi dengan hasil *REVISI DOKUMEN*.' . PHP_EOL . 'Catatan revisi dokumen dapat dilihat pada detail permohonan di menu rekap pelayanan. Silahkan untuk melakukan perbaikan dokumen dan mengupload ulang dokumen revisi.';
			$keterangan = 'Verifikasi awal gagal, dokumen perlu direvisi';
			$this->kirimnotifikasi($nama,$telp,$ketnotif);
		} else if($status==4){
			$keterangan = 'Verifikasi awal sukses, dokumen sudah diverifikasi admin';
		}
			
		$datastatus = [
			'id_pelayanan' => $id,
			'ket_status' => $keterangan,
			'datetime' => date("Y-m-d H:i:s"),
		];
		$this->model->insertData('tbl_status',$datastatus);
		
		return redirect()->to('/pelayanan/trmasuk');
	}
	
	public function lihatdokumen()
	{
		$id = $this->request->getGet('id');
		$filename = $this->request->getGet('doc');
		$data = [
			'title' => $filename,
			'doc' => $filename,
			'id' => $id,
		];
		echo view('bo/pelayanan/v_lihat_dokumen',$data);
	}
	
	public function filedokumen()
	{
		helper("filesystem");
		$id = $this->request->getGet('id');
		$path = WRITEPATH . 'files/docupload/'.$id.'/';
		$filename = $this->request->getGet('doc');

		$fullpath = $path . $filename;
		$file = new \CodeIgniter\Files\File($fullpath, true);
		$binary = readfile($fullpath);
		return $this->response
			->setHeader('Content-Type', $file->getMimeType())
			->setHeader('Content-disposition', 'inline; filename="' . $file->getBasename() . '"')
			->setStatusCode(200)
			->setBody($binary);
	}
	
	public function tataruangrevisidokumen()
	{
		$dt_setting = $this->model->getAllData('tbl_setting');
		foreach ($dt_setting as $row) {
			$idk = $row->id_kabupaten;
		}
		
		$id = $this->request->uri->getSegment(3);
		$idx['id_pelayanan'] = $this->request->uri->getSegment(3);
		
		$dtpelayanan = $this->model->getDataPelayananTaru($id);
		foreach($dtpelayanan as $row){
			$kecx['id_kabupaten'] = $row->kab_pemohon;
			$desx['id_kecamatan'] = $row->kec_pemohon;
			$deslx['id_kecamatan'] = $row->kec_lokasi;
		}
		
		$data = [
			'title' => 'Revisi Dokumen',
			'open_pelayanan' => 'nav-item-expanded nav-item-open',
			'open_peltaru' => 'nav-item-expanded nav-item-open',
			'aktif_pelmasuk' => 'active',
			'header' => 'KKPR',
			'headertitle' => 'Revisi Dokumen',
			'dt_pelayanan' => $this->model->getDataPelayananTaru($id),
			'dtkabupaten'=>$this->model->getAllData('tbl_mkabupaten'),
			'dtkecamatan'=>$this->model->getSelectedData('tbl_mkecamatan', ['id_kabupaten' => $idk])->getResult(),
			'dtkecamatanpemohon'=>$this->model->getSelectedData('tbl_mkecamatan', ['id_kabupaten' => $kecx])->getResult(),
			'dtdesapemohon'=>$this->model->getSelectedData('tbl_mdesa', ['id_kecamatan' => $desx])->getResult(),
			'dtdesalokasi'=>$this->model->getSelectedData('tbl_mdesa', ['id_kecamatan' => $deslx])->getResult(),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/pelayanan/v_penataanruang_revisidokumen');
		echo view('bo/pages/v_footer');
	}
	
	public function tataruangprosesrevisi()
	{
		$id = $this->request->getPost('id_pelayanan');
		$idx['id_pelayanan'] = $this->request->getPost('id_pelayanan');
		
		$docupload = ['doc_nib','doc_kkpr','doc_kkprlain','doc_usahamicro','doc_tanah','doc_fotolokasi','doc_siteplan','doc_akta','doc_keaslian'];
		foreach($docupload as $i){
			$fileupload = $this->request->getFile($i);
			if (!empty($fileupload)) {
				$validationRule = [
					$i => [
						'rules' => [
							//'uploaded[doc_nib]',
							'mime_in['.$i.',application/pdf]',
							'ext_in['.$i.',pdf]',
							'max_size['.$i.',10240]',
						],
					]
				];
				
				if (! $this->validate($validationRule)) {
					$this->session->setFlashdata('error', $this->validator->getErrors());
					return redirect()->back()->withInput();
				}
				
				$fileName = $fileupload->getRandomName();
				if ( $fileupload->isValid() && ! $fileupload->hasMoved()) {
					$fileupload->move(WRITEPATH . 'files/docupload/'.$id, $fileName);
					
					$docuploadfile[$i] = array(
						$i => $fileName,
					);
					$this->model->updateData('tbl_pelayanan', $docuploadfile[$i], $idx);				
				}
			} else {
				// No file was uploaded
			} 
		}
		
		$status = 3;
		$keterangan = 'Dokumen sudah direvisi, verifikasi awal ulang.';
		$data = [
			'nama_pemohon' => $this->request->getPost('nama_pemohon'),
			'alamat_pemohon' => $this->request->getPost('alamat_pemohon'),
			'kab_pemohon' => $this->request->getPost('kab_pemohon'),
			'kec_pemohon' => $this->request->getPost('kec_pemohon'),
			'desa_pemohon' => $this->request->getPost('desa_pemohon'),
			'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
			'kec_lokasi' => $this->request->getPost('kec_lokasi'),
			'desa_lokasi' => $this->request->getPost('desa_lokasi'),
			'telp' => $this->request->getPost('telp'),
			'email' => $this->request->getPost('email'),
			'luas_lahan' => $this->request->getPost('luas_lahan'),
			'luas_bangunan' => $this->request->getPost('luas_bangunan'),
			'jumlah_lantai' => $this->request->getPost('jumlah_lantai'),
			'nib' => $this->request->getPost('nib'),
			'kbli' => $this->request->getPost('kbli'),
			'status' => $status,
			'updated_at' => date("Y-m-d H:i:s"),
		];
		$this->model->updateData('tbl_pelayanan', $data, $idx);
			
		$datastatus = [
			'id_pelayanan' => $id,
			'ket_status' => $keterangan,
			'datetime' => date("Y-m-d H:i:s"),
		];
		$this->model->insertData('tbl_status',$datastatus);
		
		return redirect()->to('/pelayanan/trmasuk');
	}
	
	public function tataruangverifikasiulang()
	{
		$dt_setting = $this->model->getAllData('tbl_setting');
		foreach ($dt_setting as $row) {
			$idk = $row->id_kabupaten;
		}
		
		$id = $this->request->uri->getSegment(3);
		$idx['id_pelayanan'] = $this->request->uri->getSegment(3);
		
		$dtpelayanan = $this->model->getDataPelayananTaru($id);
		foreach($dtpelayanan as $row){
			$kecx['id_kabupaten'] = $row->kab_pemohon;
			$desx['id_kecamatan'] = $row->kec_pemohon;
			$deslx['id_kecamatan'] = $row->kec_lokasi;
		}
		
		$data = [
			'title' => 'Verifikasi Ulang Dokumen',
			'open_pelayanan' => 'nav-item-expanded nav-item-open',
			'open_peltaru' => 'nav-item-expanded nav-item-open',
			'aktif_pelmasuk' => 'active',
			'header' => 'KKPR',
			'headertitle' => 'Verifikasi Ulang',
			'dt_pelayanan' => $this->model->getDataPelayananTaru($id),
			'dtkabupaten'=>$this->model->getAllData('tbl_mkabupaten'),
			'dtkecamatan'=>$this->model->getSelectedData('tbl_mkecamatan', ['id_kabupaten' => $idk])->getResult(),
			'dtkecamatanpemohon'=>$this->model->getSelectedData('tbl_mkecamatan', ['id_kabupaten' => $kecx])->getResult(),
			'dtdesapemohon'=>$this->model->getSelectedData('tbl_mdesa', ['id_kecamatan' => $desx])->getResult(),
			'dtdesalokasi'=>$this->model->getSelectedData('tbl_mdesa', ['id_kecamatan' => $deslx])->getResult(),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/pelayanan/v_penataanruang_verifikasiulang');
		echo view('bo/pages/v_footer');
	}
	
	public function tataruangprosesverifikasiulang()
	{
		$id = $this->request->getPost('id_pelayanan');
		$idx['id_pelayanan'] = $this->request->getPost('id_pelayanan');
		
		$jenislayanan = $this->request->getPost('jenis_layanan');
		$noreg = $this->request->getPost('no_registrasi');
		$nama = $this->request->getPost('nama_pemohon');
		$telp = $this->request->getPost('telp');
		
		$status = $this->request->getPost('status_verifikasi');
		if($status==2){
			$data = [
				'status' => $this->request->getPost('status_verifikasi'),
				'catatan_nib' => $this->request->getPost('catatan_nib'),
				'catatan_usahamicro' => $this->request->getPost('catatan_usahamicro'),
				'catatan_kkpr' => $this->request->getPost('catatan_kkpr'),
				'catatan_kkprlain' => $this->request->getPost('catatan_kkprlain'),
				'catatan_tanah' => $this->request->getPost('catatan_tanah'),
				'catatan_fotolokasi' => $this->request->getPost('catatan_fotolokasi'),
				'catatan_siteplan' => $this->request->getPost('catatan_siteplan'),
				'catatan_akta' => $this->request->getPost('catatan_akta'),
				'catatan_keaslian' => $this->request->getPost('catatan_keaslian'),
				'datetime_verifikasiawal' => date("Y-m-d H:i:s"),
				'updated_at' => date("Y-m-d H:i:s"),
			];
			$this->model->updateData('tbl_pelayanan', $data, $idx);
		
			$ketnotif = 'Permohonan '.$jenislayanan.' anda nomor registrasi *'.$noreg.'* sudah diverifikasi dengan hasil *REVISI DOKUMEN*.' . PHP_EOL . 'Catatan revisi dokumen dapat dilihat pada detail permohonan di menu rekap pelayanan. Silahkan untuk melakukan perbaikan dokumen dan mengupload ulang dokumen revisi.';
			$keterangan = 'Verifikasi awal gagal, dokumen perlu direvisi';
			$this->kirimnotifikasi($nama,$telp,$ketnotif);
			
		} else if($status==4){
			$data = [
				'status' => $this->request->getPost('status_verifikasi'),
				'catatan_nib' => '',
				'catatan_usahamicro' => '',
				'catatan_kkpr' => '',
				'catatan_kkprlain' => '',
				'catatan_tanah' => '',
				'catatan_fotolokasi' => '',
				'catatan_siteplan' => '',
				'catatan_akta' => '',
				'catatan_keaslian' => '',
				'datetime_verifikasiawal' => date("Y-m-d H:i:s"),
				'updated_at' => date("Y-m-d H:i:s"),
			];
			$this->model->updateData('tbl_pelayanan', $data, $idx);
		
			$keterangan = 'Verifikasi ulang sukses, dokumen dalam proses kajian';
		}
			
		$datastatus = [
			'id_pelayanan' => $id,
			'ket_status' => $keterangan,
			'datetime' => date("Y-m-d H:i:s"),
		];
		$this->model->insertData('tbl_status',$datastatus);
		
		return redirect()->to('/pelayanan/trmasuk');
	}
	
	public function tataruangproses()
	{
		$data = [
			'title' => 'Dokumen Proses - Pelayanan Tata Ruang',
			'open_pelayanan' => 'nav-item-expanded nav-item-open',
			'open_peltaru' => 'nav-item-expanded nav-item-open',
			'aktif_pelproses' => 'active',
			'header' => 'KKPR',
			'headertitle' => 'Dokumen Proses',
			'dt_pelayanan' => $this->model->getAllPelayananTaruProses(),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/pelayanan/v_penataanruang_proses');
		echo view('bo/pages/v_footer');
	}
	
	public function tataruangprosesdokumen()
	{
		$dt_setting = $this->model->getAllData('tbl_setting');
		foreach ($dt_setting as $row) {
			$idk = $row->id_kabupaten;
		}
		
		$id = $this->request->uri->getSegment(3);
		$idx['id_pelayanan'] = $this->request->uri->getSegment(3);
		
		$dtpelayanan = $this->model->getDataPelayananTaru($id);
		foreach($dtpelayanan as $row){
			$kecx['id_kabupaten'] = $row->kab_pemohon;
			$desx['id_kecamatan'] = $row->kec_pemohon;
			$deslx['id_kecamatan'] = $row->kec_lokasi;
		}
		
		$data = [
			'title' => 'Proses Hasil Kajian',
			'open_pelayanan' => 'nav-item-expanded nav-item-open',
			'open_peltaru' => 'nav-item-expanded nav-item-open',
			'aktif_pelproses' => 'active',
			'header' => 'KKPR',
			'headertitle' => 'Proses Hasil Kajian',
			'dt_pelayanan' => $this->model->getDataPelayananTaru($id),
			'dtkabupaten'=>$this->model->getAllData('tbl_mkabupaten'),
			'dtkecamatan'=>$this->model->getSelectedData('tbl_mkecamatan', ['id_kabupaten' => $idk])->getResult(),
			'dtkecamatanpemohon'=>$this->model->getSelectedData('tbl_mkecamatan', ['id_kabupaten' => $kecx])->getResult(),
			'dtdesapemohon'=>$this->model->getSelectedData('tbl_mdesa', ['id_kecamatan' => $desx])->getResult(),
			'dtdesalokasi'=>$this->model->getSelectedData('tbl_mdesa', ['id_kecamatan' => $deslx])->getResult(),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/pelayanan/v_penataanruang_prosesdokumen');
		echo view('bo/pages/v_footer');
	}
	
	public function get_formhasil(){
		$hk =  $this->request->getGet('hk');
		$data=array(
			'dt_reg'=>$hk,
		);
		echo view('bo/pelayanan/v_ajax_hasil', $data);
	}
	
	public function tataruangprosesdokumenpelayanan()
	{
		$id = $this->request->getPost('id_pelayanan');
		$idx['id_pelayanan'] = $this->request->getPost('id_pelayanan');
		$status = $this->request->getPost('hasil_kajian');
		$jenislayanan = $this->request->getPost('jenis_layanan');
		$noreg = $this->request->getPost('no_registrasi');
		$nama = $this->request->getPost('nama_pemohon');
		$telp = $this->request->getPost('telp');
		
		if($status==5){
			$data = [
				'status' => $status,
				'datetime_proses' => date("Y-m-d H:i:s"),
				'updated_at' => date("Y-m-d H:i:s"),
			];
			$this->model->updateData('tbl_pelayanan', $data, $idx);
		
			$keterangan = 'Dokumen dalam proses pembahasan forum penataan ruang';
		} else if($status==6){		
			$data = [
				'tgl_selesai' => date('Y-m-d'),
				'status' => $status,
				'datetime_proses' => date("Y-m-d H:i:s"),
				'datetime_selesai' => date("Y-m-d H:i:s"),
				'updated_at' => date("Y-m-d H:i:s"),
			];
			$this->model->updateData('tbl_pelayanan', $data, $idx);
		
			$keterangan = 'Dokumen selesai dikaji';
			$ketnotif = 'Permohonan '.$jenislayanan.' anda nomor registrasi *'.$noreg.'* sudah *SELESAI DIKAJI*.' . PHP_EOL . 'Dokumen dapat diambil pada jam kerja di Ruang Pelayanan Bidang Tata Ruang Dinas Pekerjaan Umum dan Tata Ruang Kabupaten Indramayu.' . PHP_EOL . '' . PHP_EOL . 'Terima kasih.';
			$this->kirimnotifikasi($nama,$telp,$ketnotif);
		}
		
		if($status==6){
			$fileupload = $this->request->getFile('doc_hasil');
			$validationRule = [
				'doc_hasil' => [
					'rules' => [
						'uploaded[doc_hasil]',
						'mime_in[doc_hasil,application/pdf]',
						'ext_in[doc_hasil,pdf]',
						'max_size[doc_hasil,10240]',
					],
				]
			];
			
			if (! $this->validate($validationRule)) {
				$this->session->setFlashdata('error', $this->validator->getErrors());
				return redirect()->back()->withInput();
			}
			
			$fileName = $fileupload->getRandomName();
			if ( $fileupload->isValid() && ! $fileupload->hasMoved()) {
				$fileupload->move(WRITEPATH . 'files/docupload/'.$id, $fileName);
				
				$docuploadfile = array(
					'doc_hasil' => $fileName,
				);
				$this->model->updateData('tbl_pelayanan', $docuploadfile, $idx);				
			}
		}
			
		$datastatus = [
			'id_pelayanan' => $id,
			'ket_status' => $keterangan,
			'datetime' => date("Y-m-d H:i:s"),
		];
		$this->model->insertData('tbl_status',$datastatus);
		
		return redirect()->to('/pelayanan/trproses');
	}
	
	public function tataruangproseskajian()
	{
		$dt_setting = $this->model->getAllData('tbl_setting');
		foreach ($dt_setting as $row) {
			$idk = $row->id_kabupaten;
		}
		
		$id = $this->request->uri->getSegment(3);
		$idx['id_pelayanan'] = $this->request->uri->getSegment(3);
		
		$dtpelayanan = $this->model->getDataPelayananTaru($id);
		foreach($dtpelayanan as $row){
			$kecx['id_kabupaten'] = $row->kab_pemohon;
			$desx['id_kecamatan'] = $row->kec_pemohon;
			$deslx['id_kecamatan'] = $row->kec_lokasi;
		}
		
		$data = [
			'title' => 'Proses Hasil Kajian',
			'open_pelayanan' => 'nav-item-expanded nav-item-open',
			'open_peltaru' => 'nav-item-expanded nav-item-open',
			'aktif_pelproses' => 'active',
			'header' => 'KKPR',
			'headertitle' => 'Proses Hasil Kajian',
			'dt_pelayanan' => $this->model->getDataPelayananTaru($id),
			'dtkabupaten'=>$this->model->getAllData('tbl_mkabupaten'),
			'dtkecamatan'=>$this->model->getSelectedData('tbl_mkecamatan', ['id_kabupaten' => $idk])->getResult(),
			'dtkecamatanpemohon'=>$this->model->getSelectedData('tbl_mkecamatan', ['id_kabupaten' => $kecx])->getResult(),
			'dtdesapemohon'=>$this->model->getSelectedData('tbl_mdesa', ['id_kecamatan' => $desx])->getResult(),
			'dtdesalokasi'=>$this->model->getSelectedData('tbl_mdesa', ['id_kecamatan' => $deslx])->getResult(),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/pelayanan/v_penataanruang_proseskajian');
		echo view('bo/pages/v_footer');
	}
	
	public function tataruangproseskajiandokumen()
	{
		$id = $this->request->getPost('id_pelayanan');
		$idx['id_pelayanan'] = $this->request->getPost('id_pelayanan');
		
		$jenislayanan = $this->request->getPost('jenis_layanan');
		$noreg = $this->request->getPost('no_registrasi');
		$nama = $this->request->getPost('nama_pemohon');
		$telp = $this->request->getPost('telp');

		$docupload = ['doc_fpr','doc_hasil'];
		foreach($docupload as $i){
			$fileupload = $this->request->getFile($i);
			if (!empty($fileupload)) {
				$validationRule = [
					$i => [
						'rules' => [
							'uploaded['.$i.']',
							'mime_in['.$i.',application/pdf]',
							'ext_in['.$i.',pdf]',
							'max_size['.$i.',10240]',
						],
					]
				];
				
				if (! $this->validate($validationRule)) {
					$this->session->setFlashdata('error', $this->validator->getErrors());
					return redirect()->back()->withInput();
				}
				
				$fileName = $fileupload->getRandomName();
				if ( $fileupload->isValid() && ! $fileupload->hasMoved()) {
					$fileupload->move(WRITEPATH . 'files/docupload/'.$id, $fileName);
					
					$docuploadfile[$i] = array(
						$i => $fileName,
					);
					$this->model->updateData('tbl_pelayanan', $docuploadfile[$i], $idx);				
				}
			} else {
				// No file was uploaded
			} 
		}
		
		$status = 6;
		$keterangan = 'Dokumen selesai dikaji';
		$ketnotif = 'Permohonan '.$jenislayanan.' anda nomor registrasi *'.$noreg.'* sudah *SELESAI DIKAJI*.' . PHP_EOL . 'Dokumen dapat diambil pada jam kerja di Ruang Pelayanan Bidang Tata Ruang Dinas Pekerjaan Umum dan Tata Ruang Kabupaten Indramayu.' . PHP_EOL . '' . PHP_EOL . 'Terima kasih.';
		$this->kirimnotifikasi($nama,$telp,$ketnotif);
		
		$data = [
			'tgl_selesai' => date('Y-m-d'),
			'status' => $status,
			'datetime_selesai' => date("Y-m-d H:i:s"),
			'updated_at' => date("Y-m-d H:i:s"),
		];
		$this->model->updateData('tbl_pelayanan', $data, $idx);
			
		$datastatus = [
			'id_pelayanan' => $id,
			'ket_status' => $keterangan,
			'datetime' => date("Y-m-d H:i:s"),
		];
		$this->model->insertData('tbl_status',$datastatus);
		
		return redirect()->to('/pelayanan/trselesai');
	}
	
	public function tataruangselesai()
	{
		$data = [
			'title' => 'Dokumen Selesai - Pelayanan Tata Ruang',
			'open_pelayanan' => 'nav-item-expanded nav-item-open',
			'open_peltaru' => 'nav-item-expanded nav-item-open',
			'aktif_pelselesai' => 'active',
			'header' => 'KKPR',
			'headertitle' => 'Dokumen Selesai',
			'dt_pelayanan' => $this->model->getAllPelayananTaruSelesai(),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/pelayanan/v_penataanruang_selesai');
		echo view('bo/pages/v_footer');
	}

	public function tataruanglihat()
	{
		$id = $this->request->uri->getSegment(3);
		$idx['id_pelayanan'] = $this->request->uri->getSegment(3);
		$data = [
			'title' => 'Lihat Pelayanan Tata Ruang',
			'open_pelayanan' => 'nav-item-expanded nav-item-open',
			'open_peltaru' => 'nav-item-expanded nav-item-open',
			'header' => 'KKPR',
			'headertitle' => 'Pelayanan Lihat',
			'dt_pelayanan' => $this->model->getDataPelayananTaru($id),
			'dt_status' => $this->model->getSelectedData('tbl_status',$idx)->getResult(),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/pelayanan/v_penataanruang_lihat');
		echo view('bo/pages/v_footer');
	}

	public function cek_nowhatsapp()
	{
		$setting = $this->model->getSelectedData('tbl_wagateway_server', ['aktif' => 1])->getResult();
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

	public function get_desa()
	{
		$idx['id_kecamatan'] = $this->request->getGet('id');
		$desa = $this->model->getSelectedData('tbl_mdesa', $idx)->getResult();
		echo json_encode($desa);
	}

	public function get_korlap()
	{
		$idx['id_korlap'] = $this->request->getPost('id');
		$korlap = $this->model->getSelectedData('tbl_korlap', $idx)->getResult();
		echo json_encode($korlap);
	}

	public function get_ceknik()
	{
		$id['ktp_jukir'] = $this->request->getPost('id');
		$nik = $this->model->getSelectedData('tbl_jukir', $id)->getResult();
		echo json_encode($nik);
	}

	public function get_cekuser()
	{
		$idx['username'] = $this->request->getGet('id');
		$user = $this->model->getSelectedData('tbl_user', $idx)->getResult();
		echo json_encode($user);
	}

	public function get_billing()
	{
		$dt_setting = $this->model->getAllData('tbl_setting');
		foreach ($dt_setting as $row) {
			$kode = $row->kode_wilayah . '' . $row->kode_opd;
		}
		$id = $this->request->getGet('id');
		$idx['id_zona'] = $this->request->getGet('id');
		$dt_zona =  $this->model->getSelectedData('tbl_zona', $idx)->getResult();
		foreach ($dt_zona as $row) {
			$idz = $row->kode_zona;
		}
		$billing = $this->model->getKodeBilling($id, $idz, $kode);
		echo $billing;
	}

	public function get_dataobjekretribusi()
	{
		$idx['id_or'] = $this->request->getGet('id');
		$dtor = $this->model->getSelectedData('tbl_objek_retribusi', $idx)->getResult();
		echo json_encode($dtor);
	}

	private function generate_kode()
	{
		$length = 14;
		$characters = '1234567890ABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$charactersLength = strlen($characters);
		$randomString = '';
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[rand(0, $charactersLength - 1)];
		}
		return $randomString;
	}

	private function kekata($x)
	{
		$x = abs($x);
		$angka = [
			"", "Satu", "Dua", "Tiga", "Empat", "Lima",
			"Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas"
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
	
	private function kirimnotifikasi($nama,$telp,$ketnotif)
	{
		$setting = $this->model->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		if (($telp != '') && ($telp != '-') && ($telp != '0')) {
			//API V1
			$message = '*DPUPR Kabupaten Indramayu*' . PHP_EOL . '' . PHP_EOL . ''.$ketnotif;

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
}
