<?php

namespace App\Controllers;

use App\Models\Model_app;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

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

class Retribusi extends BaseController
{
	protected $session;
	protected $model;
	protected $request;
	protected $uuid;
	public function __construct()
	{
		$this->session = session();
		$this->model = new model_app;
		$this->request = \Config\Services::request();
		$this->uuid = new \Ramsey\Uuid\UuidFactory();
		
		helper(['form', 'url','number','secgetUri()ty_helper']);
	}
	
	public function tagihan()
	{
		$admin = session()->get('akses') == 1;
		$opdinas = session()->get('akses') == 2;
		$opadmpasar = session()->get('akses') == 3;
		$oppasar = session()->get('akses') == 4;
		$opview = session()->get('akses') == 5;

		$idp = $this->session->get('id_pasar');
		$idpx['id_pasar'] = $this->session->get('id_pasar');
		if ($admin || $opdinas || $opview) {
			$dt_tagihan = $this->model->getAllTagihan();
			$dt_pasar = $this->model->getAllData('tbl_pasar');
		} else if ($opadmpasar || $oppasar) {
			$dt_tagihan = $this->model->getAllTagihanUser($idp);
			$dt_pasar = $this->model->getSelectedData('tbl_pasar',$idpx)->getResult();
		}

		$data = [
			'title' => 'Tagihan Retribusi',
			'aktif_tagihan' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'collapse_retribusi' => 'show',
			'header' => 'Retribusi',
			'headertitle' => 'Tagihan Retribusi',
			'dt_tagihan' => $dt_tagihan,
			'dt_pasar' => $dt_pasar,
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_tagihan');
		echo view('bo/pages/v_footer');
	}
	
	public function tambahtagihan()
	{
		$admin = session()->get('akses') == 1;
		$opdinas = session()->get('akses') == 2;
		$opadmpasar = session()->get('akses') == 3;
		$oppasar = session()->get('akses') == 4;
		$opview = session()->get('akses') == 5;

		$idp = $this->session->get('id_pasar');
		$idpx['id_pasar'] = $this->session->get('id_pasar');
		if ($admin || $opdinas || $opview) {
			$dt_pasar = $this->model->getAllData('tbl_pasar');
		} else if ($opadmpasar || $oppasar) {
			$dt_pasar = $this->model->getSelectedData('tbl_pasar',$idpx)->getResult();
		}
		
		$data = [
			'title' => 'Tambah Tagihan Retribusi',
			'aktif_tagihan' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'collapse_retribusi' => 'show',
			'header' => 'Retribusi',
			'headertitle' => 'Tambah Tagihan Retribusi',
			'dt_pasar' => $dt_pasar,
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_tagihan_tambah');
		echo view('bo/pages/v_footer');
	}
	
	public function tagihanpasar()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_pasar'] = $this->request->getUri()->getSegment(3);
		
		$dt_pasar = $this->model->getSelectedData('tbl_pasar',$idx)->getResult();
		foreach($dt_pasar as $row){
			$nama_pasar = $row->nama_pasar;
		}
		
		$data = [
			'title' => 'Tagihan Retribusi Pasar '.$nama_pasar,
			'aktif_tagihan' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'collapse_retribusi' => 'show',
			'header' => 'Retribusi',
			'headertitle' => 'Tagihan Retribusi Pasar '.$nama_pasar,
			'dt_tagihan' => $this->model->getAllTagihanPasar($id),
			'dt_pasar' => $this->model->getAllData('tbl_pasar'),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_tagihanpasar');
		echo view('bo/pages/v_footer');
	}
	
	public function tagihanbulan()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_pasar'] = $this->request->getUri()->getSegment(3);
		$tgl = $this->request->getUri()->getSegment(4);
		$title = 'Bulan '.date('F Y',strtotime($tgl));
		
		$dt_pasar = $this->model->getSelectedData('tbl_pasar',$idx)->getResult();
		foreach($dt_pasar as $row){
			$nama_pasar = $row->nama_pasar;
		}
		
		$data = [
			'title' => 'Tagihan Retribusi Pasar '.$nama_pasar.' '.$title,
			'aktif_tagihan' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'collapse_retribusi' => 'show',
			'header' => 'Retribusi',
			'headertitle' => 'Tagihan Retribusi Pasar '.$nama_pasar.' '.$title,
			'dt_tagihan' => $this->model->getAllTagihanBulan($id, $tgl),
			'dt_pasar' => $this->model->getAllData('tbl_pasar'),
			'idpasar' => $id,
			'tgl' => $tgl,
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_tagihanbulan');
		echo view('bo/pages/v_footer');
	}
	
	public function tagihanhari()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_pasar'] = $this->request->getUri()->getSegment(3);
		$tgl = $this->request->getUri()->getSegment(4);
		$title = 'Tanggal '.date('d F Y',strtotime($tgl));

		$dt_pasar = $this->model->getSelectedData('tbl_pasar',$idx)->getResult();
		foreach($dt_pasar as $row){
			$nama_pasar = $row->nama_pasar;
		}
		
		$data = [
			'title' => 'Tagihan Retribusi Pasar '.$nama_pasar.' '.$title,
			'aktif_tagihan' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'collapse_retribusi' => 'show',
			'header' => 'Retribusi',
			'headertitle' => 'Tagihan Retribusi Pasar '.$nama_pasar.' '.$title,
			'dt_tagihan' => $this->model->getAllTagihanHari($id,$tgl),
			'dt_pasar' => $this->model->getAllData('tbl_pasar'),
			'idpasar' => $id,
			'tgl' => $tgl,
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_tagihanhari');
		echo view('bo/pages/v_footer');
	}
	
	public function tagihanlihat()
	{
		$id = $this->request->getUri()->getSegment(3);
		$data = [
			'title' => 'Lihat Tagihan Retribusi',
			'aktif_tagihan' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'collapse_retribusi' => 'show',
			'header' => 'Retribusi',
			'headertitle' => 'Lihat Tagihan',
			'dt_tagihan' => $this->model->getTagihanLihat($id),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_tagihan_lihat');
		echo view('bo/pages/v_footer');
	}
	
	public function tagihanedit()
	{
		if( session()->get('akses') == 1 || session()->get('akses') == 2){
			$id = $this->request->getGet('idx');
			$data = [
				'title' => 'Edit Tagihan Retribusi',
				'aktif_tagihan' => 'active',
				'open_retribusi' => 'nav-item-expanded nav-item-open',
				'collapse_retribusi' => 'show',
				'header' => 'Retribusi',
				'headertitle' => 'Edit Tagihan',
				'dt_tagihan' => $this->model->getTagihanEdit($id),
				'rdr' => $this->request->getGet('rdr'),
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/retribusi/v_tagihan_edit');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}
	
	public function tagihaneditproses()
	{
		$idx['idx'] = $this->request->getPost('idx');
		$rdr = $this->request->getGet('rdr');
		$data = [
			'tagihan' => $this->request->getPost('tagihan'),
		];
		$this->model->updateData('tbl_retribusi', $data, $idx);
		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Tagihan berhasil diubah", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to($rdr);
	}
	
	public function cetakskrd()
	{
		$id = $this->request->getUri()->getSegment(3);
		$data = [
			'title' => "Surat_Tagihan_" . $id . ".pdf",
			'dt_skrd' => $this->model->getCetakSKRD($id),
		];
		$this->response->setHeader('Content-Type', 'application/pdf');
		echo view('bo/retribusi/v_cetak_skrd', $data);
	}
	
	public function cetakkwitansi()
	{
		$id = $this->request->getUri()->getSegment(3);
		$data = [
			'title' => "Kwitansi_" . $id . ".pdf",
			'dt_kwitansi' => $this->model->getCetakKwitansi($id),
		];
		$this->response->setHeader('Content-Type', 'application/pdf');
		echo view('bo/retribusi/v_cetak_kwitansi', $data);
	}
	
	public function tagihanproses()
	{
		if( session()->get('akses') == 1 || session()->get('akses') == 2){
			$id = $this->request->getGet('id');
			$rdr = $this->request->getGet('rdr');
			$data = [
				'title' => 'Proses Tagihan Retribusi',
				'aktif_tagihan' => 'active',
				'open_retribusi' => 'nav-item-expanded nav-item-open',
				'collapse_retribusi' => 'show',
				'header' => 'Retribusi',
				'headertitle' => 'Proses Tagihan',
				'dt_tagihan' => $this->model->getTagihanData($id),
				'rdr' => $rdr,
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/retribusi/v_tagihan_proses');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function tagihanproseslunas()
	{
		$idx['idx'] = $this->request->getPost('idx');
		$rdr = $this->request->getGet('rdr');
		$tgl = $this->request->getPost('tgl_bayar');
		$kwitansi = $this->model->getNoKwitansi($tgl);
		$jbt = 'bendahara';
		$dt_ttd = $this->model->getTtdSKRD($jbt);
		foreach ($dt_ttd as $row) {
			$idttd = $row->id_pejabat;
		}
		
		echo $this->request->getPost('tgl_bayar');
		$data = [
			'setoran' => $this->request->getPost('setoran'),
			'tgl_bayar' => $this->request->getPost('tgl_bayar'),
			'status_bayar' => 1,
			'no_kwitansi' => $kwitansi,
			'pjb_kwitansi' => $idttd,
			'no_reff' => $this->request->getPost('no_reff'),
		];
		$this->model->updateData('tbl_retribusi', $data, $idx);
		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Tagihan berhasil diproses", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to($rdr);
	}
	
	public function tagihanpending()
	{
		if( session()->get('akses') == 1 || session()->get('akses') == 2){
			$idx['id_retribusi'] = $this->request->getGet('id');
			$rdr =$this->request->getGet('rdr');
			$data = [
				'status_bayar' => 2,
				'updated_at' => date('Y-m-d H:i:s'),
			];
			$this->model->updateData('tbl_retribusi', $data, $idx);
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Tagihan berhasil dipending", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to($rdr);
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}
	
	public function tagihanhapus()
	{
		if( session()->get('akses') == 1 || session()->get('akses') == 2){
			$id = $this->request->getGet('id');
			$rdr = $this->request->getGet('rdr');
			$data = [
				'title' => 'Proses Hapus Tagihan',
				'aktif_tagihan' => 'active',
				'open_retribusi' => 'nav-item-expanded nav-item-open',
				'collapse_retribusi' => 'show',
				'header' => 'Retribusi',
				'headertitle' => 'Hapus Tagihan',
				'dt_tagihan' => $this->model->getTagihanData($id),
				'dt_kethapus' => $this->model->getAllData('tbl_mket_hapus'),
				'rdr' => $rdr,
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/retribusi/v_tagihan_hapus');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function tagihanhapusproses()
	{
		$idx['idx'] = $this->request->getPost('idx');
		$rdr =$this->request->getGet('rdr');
		$verif = $this->request->getPost('verif_hapus');
		if(isset($verif)){
			$dttagihan = $this->model->getSelectedData('tbl_retribusi',$idx)->getResult();
			foreach($dttagihan as $row){
				$tagihan = [
					'idx' => $row->idx,
					'id_pasar' => $row->id_pasar,
					'id_pedagang' => $row->id_pedagang,
					'id_petugas' => $row->id_petugas,
					'id_billing' => $row->id_billing,
					'no_dokumen' => $row->no_dokumen,
					'pjb_dokumen' => $row->pjb_dokumen,
					'file_dokumen' => $row->file_dokumen,
					'no_kwitansi' => $row->no_kwitansi,
					'pjb_kwitansi' => $row->pjb_kwitansi,
					'file_kwitansi' => $row->file_kwitansi,
					'tgl_tagihan' => $row->tgl_tagihan,
					'ket_tagihan' => $row->ket_tagihan,
					'tgl_jth_tempo' => $row->tgl_jth_tempo,
					'tagihan' => $row->tagihan,
					'terbilang_tagihan' => $row->terbilang_tagihan,
					'setoran' => $row->setoran,
					'terbilang_setoran' => $row->terbilang_setoran,
					'tgl_bayar' => $row->tgl_bayar,
					'status_bayar' => $row->status_bayar,
					'ket_hapus' => $this->request->getPost('ket_hapus'),
					'no_reff' => $row->no_reff,
					'tgl_reff' => $row->tgl_reff,
					'kode_opd' => $row->kode_opd,
					'nama_opd' => $row->nama_opd,
					'updated_at' => date('Y-m-d H:i:s'),
				];
				$this->model->insertData('tbl_retribusi_hapus', $tagihan);
				
				$table = ['tbl_retribusi', 'tbl_pembayaran'];
				$this->model->deleteData($table, $idx);
			}
		} else {
			$data = [
				'tagihan' => 0,
				'ket_tagihan' => $this->request->getPost('ket_hapus'),
				'tgl_bayar' => date('Y-m-d'),
				'status_bayar' => 1,
				'updated_at' => date('Y-m-d H:i:s'),
			];
			$this->model->updateData('tbl_retribusi', $data, $idx);
		}
		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Tagihan berhasil dihapus", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to($rdr);
	}
	
	
	//PENERIMAAN
	public function penerimaan()
	{
		$admin = session()->get('akses') == 1;
		$opdinas = session()->get('akses') == 2;
		$opadmpasar = session()->get('akses') == 3;
		$oppasar = session()->get('akses') == 4;
		$opview = session()->get('akses') == 5;

		$idp = $this->session->get('id_pasar');
		$idpx['id_pasar'] = $this->session->get('id_pasar');
		if ($admin || $opdinas || $opview) {
			$dt_retribusi = $this->model->getAllPenerimaan();
		} else if ($opadmpasar || $oppasar) {
			$dt_retribusi = $this->model->getAllPenerimaanUser($idp);
		}
		
		$data = [
			'title' => 'Retribusi Pasar Terbayar',
			'aktif_penerimaan' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'collapse_retribusi' => 'show',
			'header' => 'Retribusi',
			'headertitle' => 'Penerimaan Retribusi Pasar',
			'dt_retribusi' => $dt_retribusi,
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_penerimaan');
		echo view('bo/pages/v_footer');
	}
	
	public function penerimaanpasar()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_pasar'] = $this->request->getUri()->getSegment(3);
		
		$dt_pasar = $this->model->getSelectedData('tbl_pasar',$idx)->getResult();
		foreach($dt_pasar as $row){
			$nama_pasar = $row->nama_pasar;
		}
		
		$data = [
			'title' => 'Penerimaan Retribusi Pasar '.$nama_pasar,
			'aktif_penerimaan' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'collapse_retribusi' => 'show',
			'header' => 'Retribusi',
			'headertitle' => 'Penerimaan Retribusi Pasar '.$nama_pasar,
			'dt_retribusi' => $this->model->getAllPenerimaanPasar($id),
			'idpasar' => $id,
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_penerimaan_pasar');
		echo view('bo/pages/v_footer');
	}
	
	public function penerimaandata()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_pasar'] = $this->request->getUri()->getSegment(3);
		$type = $this->request->getUri()->getSegment(4);
		$group = $this->request->getUri()->getSegment(5);
		$date = $this->request->getUri()->getSegment(6);
		
		$dt_pasar = $this->model->getSelectedData('tbl_pasar',$idx)->getResult();
		foreach($dt_pasar as $row){
			$nama_pasar = $row->nama_pasar;
		}
		
		if($group=='month'){
			$title = 'Tahun '.date('Y',strtotime($date));
		} else if($group=='date'){
			$title = 'Bulan '.date('F Y',strtotime($date));
		} else if($group=='detail'){
			$title = 'Tanggal '.date('d F Y',strtotime($date));
		} else {
			$title = '';
		}
		
		$data = [
			'title' => 'Penerimaan Retribusi Pasar '.$nama_pasar.' '.$title,
			'aktif_penerimaan' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'collapse_retribusi' => 'show',
			'header' => 'Retribusi',
			'headertitle' => 'Penerimaan Retribusi Pasar '.$nama_pasar.' '.$title,
			'dt_retribusi' => $this->model->getPenerimaanData($id, $type, $group, $date),
			'idpasar' => $id,
			'group' => $group,
			'date' => $date,
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_penerimaan_pasar');
		echo view('bo/pages/v_footer');
	}
	
	public function penerimaanlihat()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_pasar'] = $this->request->getUri()->getSegment(3);
		$group = $this->request->getUri()->getSegment(4);
		$date = $this->request->getUri()->getSegment(5);
		$idk = $this->request->getUri()->getSegment(6);
		
		$dt_pasar = $this->model->getSelectedData('tbl_pasar',$idx)->getResult();
		foreach($dt_pasar as $row){
			$nama_pasar = $row->nama_pasar;
		}
		
		if($group=='detail'){
			$title = 'Tanggal '.date('Y',strtotime($date));
			$dt_retribusi = $this->model->getPenerimaanLihat($id, $date);
		} else if($group=='koordinator'){
			if(isset($idk)){
				$dtkoordinator = $this->model->getSelectedData('tbl_koordinator',$idkx)->getResult();
			} else {
				$title = 'Tanggal '.date('F Y',strtotime($date));
			}
		}
		
		$data = [
			'title' => 'Penerimaan Retribusi Pasar '.$nama_pasar.' '.$title,
			'aktif_penerimaan' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'collapse_retribusi' => 'show',
			'header' => 'Retribusi',
			'headertitle' => 'Penerimaan Retribusi Pasar '.$nama_pasar.' '.$title,
			'dt_retribusi' => $dt_retribusi,
			'idpasar' => $id,
			'group' => $group,
			'date' => $date,
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_penerimaan_lihat');
		echo view('bo/pages/v_footer');
	}
	
	public function piutang()
	{
		$admin = session()->get('akses') == 1;
		$opdinas = session()->get('akses') == 2;
		$opadmpasar = session()->get('akses') == 3;
		$oppasar = session()->get('akses') == 4;
		$opview = session()->get('akses') == 5;

		$idp = $this->session->get('id_pasar');
		$idpx['id_pasar'] = $this->session->get('id_pasar');
		if ($admin || $opdinas || $opview) {
			$dt_piutang = $this->model->getAllPiutang();
		} else if ($opadmpasar || $oppasar) {
			$dt_piutang = $this->model->getAllPiutangUser($idp);
		}
		
		$data = [
			'title' => 'Retribusi Pasar Belum Terbayar',
			'aktif_piutang' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'collapse_retribusi' => 'show',
			'header' => 'Retribusi',
			'headertitle' => 'Retribusi Pasar Belum Terbayar',
			'dt_retribusi' => $dt_piutang,
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_piutang');
		echo view('bo/pages/v_footer');
	}
	
	public function piutangpedagang()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_pasar'] = $this->request->getUri()->getSegment(3);
		
		$dt_pasar = $this->model->getSelectedData('tbl_pasar',$idx)->getResult();
		foreach($dt_pasar as $row){
			$nama_pasar = $row->nama_pasar;
		}
		
		$data = [
			'title' => 'Retribusi Belum Terbayar Pedagang Pasar '.$nama_pasar,
			'aktif_piutang' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'collapse_retribusi' => 'show',
			'header' => 'Retribusi',
			'headertitle' => 'Retribusi Belum Terbayar Pedagang Pasar '.$nama_pasar,
			'dt_retribusi' => $this->model->getAllPiutangPedagang($id),
			'idpasar' => $id,
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_piutang_pedagang');
		echo view('bo/pages/v_footer');
	}
	
	public function piutangpedagangdata()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_pedagang'] = $this->request->getUri()->getSegment(3);
		
		$dt_pedagang = $this->model->getSelectedData('tbl_pedagang',$idx)->getResult();
		foreach($dt_pedagang as $row){
			$nama_lapak = $row->nama_lapak;
			$nama_pedagang = $row->nama_pedagang;
		}
		
		$data = [
			'title' => 'Retribusi Belum Terbayar Pedagang '.$nama_lapak.' - '.$nama_pedagang,
			'aktif_piutang' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'collapse_retribusi' => 'show',
			'header' => 'Retribusi',
			'headertitle' => 'Retribusi Belum Terbayar Pedagang '.$nama_lapak.' - '.$nama_pedagang,
			'dt_retribusi' => $this->model->getAllPiutangPedagangData($id),
			'idpdg' => $id,
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_piutang_pedagang_data');
		echo view('bo/pages/v_footer');
	}
	
	public function piutangtanggal()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_pasar'] = $this->request->getUri()->getSegment(3);
		
		$dt_pasar = $this->model->getSelectedData('tbl_pasar',$idx)->getResult();
		foreach($dt_pasar as $row){
			$nama_pasar = $row->nama_pasar;
		}
		
		$data = [
			'title' => 'Retribusi Belum Terbayar Pasar '.$nama_pasar,
			'aktif_piutang' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'collapse_retribusi' => 'show',
			'header' => 'Retribusi',
			'headertitle' => 'Retribusi Belum Terbayar Pasar '.$nama_pasar,
			'dt_retribusi' => $this->model->getAllPiutangPasar($id),
			'idpasar' => $id,
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_piutang_tanggal');
		echo view('bo/pages/v_footer');
	}
	
	public function piutangdata()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_pasar'] = $this->request->getUri()->getSegment(3);
		$type = $this->request->getUri()->getSegment(4);
		$group = $this->request->getUri()->getSegment(5);
		$date = $this->request->getUri()->getSegment(6);
		
		$dt_pasar = $this->model->getSelectedData('tbl_pasar',$idx)->getResult();
		foreach($dt_pasar as $row){
			$nama_pasar = $row->nama_pasar;
		}
		
		if($group=='month'){
			$title = 'Tahun '.date('Y',strtotime($date));
		} else if($group=='date'){
			$title = 'Bulan '.date('F Y',strtotime($date));
		} else if($group=='detail'){
			$title = 'Tanggal '.date('d F Y',strtotime($date));
		} else {
			$title = '';
		}
		
		$data = [
			'title' => 'Retribusi Belum Terbayar Pasar '.$nama_pasar.' '.$title,
			'aktif_piutang' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'collapse_retribusi' => 'show',
			'header' => 'Retribusi',
			'headertitle' => 'Retribusi Belum Terbayar Pasar '.$nama_pasar.' '.$title,
			'dt_retribusi' => $this->model->getAllPiutangData($id, $type, $group, $date),
			'idpasar' => $id,
			'group' => $group,
			'date' => $date,
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_piutang_tanggal');
		echo view('bo/pages/v_footer');
	}
	
	public function piutangdatalihat()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_pasar'] = $this->request->getUri()->getSegment(3);
		$group = $this->request->getUri()->getSegment(4);
		$date = $this->request->getUri()->getSegment(5);
		$idk = $this->request->getUri()->getSegment(6);
		
		$dt_pasar = $this->model->getSelectedData('tbl_pasar',$idx)->getResult();
		foreach($dt_pasar as $row){
			$nama_pasar = $row->nama_pasar;
		}

		$title = 'Tanggal '.date('d F Y',strtotime($date));
		$dt_retribusi = $this->model->getPiutangLihat($id, $date);
		
		$data = [
			'title' => 'Retribusi Belum Terbayar Pasar '.$nama_pasar.' '.$title,
			'aktif_piutang' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'collapse_retribusi' => 'show',
			'header' => 'Retribusi',
			'headertitle' => 'Retribusi Belum Terbayar '.$nama_pasar.' '.$title,
			'dt_retribusi' => $dt_retribusi,
			'idpasar' => $id,
			'group' => $group,
			'date' => $date,
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_piutang_tanggal_lihat');
		echo view('bo/pages/v_footer');
	}
	
	

	public function prosestambahtagihan()
	{
		$dt_setting = $this->model->getAllData('tbl_setting');
		foreach ($dt_setting as $row) {
			$kodeopd = $row->kode_opd;
			$namaopd = $row->nama_opd;
			$jbt = 'kadis';
			$stsnotif = $row->notifikasi;
		}
		$dt_ttd = $this->model->getTtdSKRD($jbt);
		foreach ($dt_ttd as $row) {
			$idttd = $row->id_pejabat;
		}
		
		$idpetugas = $this->session->get('id_user');
		$idpsr = $this->request->getPost('pasar');
		$idpsrx['id_pasar'] =  $this->request->getPost('pasar');
		$idpdg = $this->request->getPost('id_pedagang');
		$idpdgx['id_pedagang'] = $this->request->getPost('pedagang');
		$dtpedagang = $this->model->getSelectedData('tbl_pedagang', $idpdgx)->getResult();
		$tgldasartagihan = $this->request->getPost('tgl_tagihan');
		$jmltagihan = $this->request->getPost('jml_tagihan');
		
		foreach ($dtpedagang as $row) {
			$idpdg = $row->id_pedagang;
			$idpdgx['id_pedagang'] = $row->id_pedagang;
			$nama = $row->nama_pedagang;
			$alamat = $row->alamat_pedagang;
			$billing = $row->kode_billing;
			$tarif = $row->tarif;
			$telp = $row->telp_pedagang;
			$cektelp = $row->telp_cek;
		}
		
		$dtpasar = $this->model->getSelectedData('tbl_pasar',$idpsrx)->getResult();
		foreach($dtpasar as $rpsr){
			$pasar = $rpsr->nama_pasar;
		}
		
		$jml = $jmltagihan - 1;
		for($i = 0; $i <= $jml; $i++){
			$tgltagihan = date('Y-m-d', strtotime('+'.$i.' day',strtotime($tgldasartagihan)));
			
			$cektagihan = $this->model->getCekTagihan($idpdg, $tgltagihan);
			if ($cektagihan < 1) {
				$idx = str_replace("-", "", $this->uuid->uuid4());
				if ($cektelp == 1) {
					$notifikasi_tagihan = 1;
				} else {
					$notifikasi_tagihan = 0;
				}
				$tagihan[$i] = [
					'id_pasar' => $idpsr,
					'id_pedagang' => $idpdg,
					'id_petugas' => $idpetugas,
					'idx' => $idx,
					'id_billing' => $billing,
					'no_dokumen' => $this->model->getNoSKRD($tgltagihan,$idpsr,$pasar),
					'pjb_dokumen' => $idttd,
					'no_kwitansi' => '',
					'tgl_tagihan' => $tgltagihan,
					'ket_tagihan' => $tgltagihan,
					'tgl_jth_tempo' => $tgltagihan,
					'tagihan' => $tarif,
					'terbilang_tagihan' => $this->terbilang($tarif),
					'kode_opd' => $kodeopd,
					'nama_opd' => $namaopd,
					'notifikasi_tagihan' => $notifikasi_tagihan,
					'created_at' => date('Y-m-d H:i:s'),
				];
				$this->model->insertData('tbl_retribusi', $tagihan[$i]);
				
				$qrcode_data = base_url() . 'carabayar/' . $idx;
				//Generate QR Pembayaran
				$jnsqr = 'skrd';
				$this->generate_qrcode($jnsqr, $idx, $billing, $qrcode_data, $tgltagihan);
				
				$linktutorial = $qrcode_data;
				//Kirim notifikasi
				if ($cektelp == 1) {
					if ($stsnotif == 1){
						//kirim notifikasi
						//$this->kirimnotiftagihan($nama, $alamat, $telp, $billing, $tarif, $tglnotiftagihan, $tgljthtempo);
					}
				}
			}
		}
		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Tagihan berhasil dibuat", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to('retribusi/piutangpedagangdata/'.$idpdg);
	}

	public function generatetagihan()
	{
		$idpetugas = $this->session->get('id_user');
		$rdr = $this->request->getGet('rdr');

		$tgltagihan = $this->request->getPost('tgl');
		$tgljthtempo = $this->request->getPost('tgl');
		$tglnotiftagihan = strftime("%d %B %Y", strtotime($tgltagihan));
		$idpsr = $this->request->getPost('pasar');
		$idpsrx['id_pasar'] = $this->request->getPost('pasar');
		$dtpedagang = $this->model->getGenAllTagihan($idpsr);
		$dt_setting = $this->model->getAllData('tbl_setting');
		foreach ($dt_setting as $row) {
			$kodeopd = $row->kode_opd;
			$namaopd = $row->nama_opd;
			$jbt = 'kadis';
			$stsnotif = $row->notifikasi;
		}
		$dt_ttd = $this->model->getTtdSKRD($jbt);
		foreach ($dt_ttd as $row) {
			$idttd = $row->id_pejabat;
		}
		$dtpasar = $this->model->getSelectedData('tbl_pasar',$idpsrx)->getResult();
		foreach($dtpasar as $rpsr){
			$pasar = $rpsr->nama_pasar;
		}
		foreach ($dtpedagang as $row) {
			$idpdg = $row->id_pedagang;
			$idpdgx['id_pedagang'] = $row->id_pedagang;
			$nama = $row->nama_pedagang;
			$alamat = $row->alamat_pedagang;
			$billing = $row->kode_billing;
			$tarif = $row->tarif;
			$ket_tagihan = $tglnotiftagihan;
			$telp = $row->telp_pedagang;
			$cektelp = $row->telp_cek;
			
			$cektagihan = $this->model->getCekTagihan($idpdg, $tgltagihan);
			if ($cektagihan < 1) {
				$idx = str_replace("-", "", $this->uuid->uuid4());
				if ($cektelp == 1) {
					$notifikasi_tagihan = 1;
				} else {
					$notifikasi_tagihan = 0;
				}
				$tagihan = [
					'id_pasar' => $idpsr,
					'id_pedagang' => $idpdg,
					'id_petugas' => $idpetugas,
					'idx' => $idx,
					'id_billing' => $billing,
					'no_dokumen' => $this->model->getNoSKRD($tgltagihan,$idpsr,$pasar),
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
				$this->model->insertData('tbl_retribusi', $tagihan);
				
				$qrcode_data = base_url() . 'carabayar/' . $idx;
				//Generate QR Pembayaran
				$jnsqr = 'skrd';
				$this->generate_qrcode($jnsqr, $idx, $billing, $qrcode_data, $tgltagihan);
				
				$linktutorial = $qrcode_data;
				//Kirim notifikasi
				if ($cektelp == 1) {
					if ($stsnotif == 1){
						//kirim notifikasi
						//$this->kirimnotiftagihan($nama, $alamat, $telp, $billing, $tarif, $tglnotiftagihan, $tgljthtempo);
					}
				}
				
				/*
				//Generate Etiket PDF
				$filetagihan = "SKRD_" . $billing . "_" . $idx . ".pdf";
				$this->generatepdfskrd($idx, $billing, $tgltagihan);
				//Kirim pdf tagihan
				if ($cektelp == 1) {
					if ($stsnotif == 1){
						$this->kirimfiletagihan($idx, $telp, $filetagihan);
					}
				}
				*/
			}
			
		}
		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Tagihan berhasil dibuat", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to($rdr);
	}
	
	public function aktivasitagihan()
	{
		$idx['id_retribusi'] = $this->request->getGet('id');
		$rdr =$this->request->getGet('rdr');
		$data = [
			'status_bayar' => 0,
			'updated_at' => date('Y-m-d H:i:s'),
		];
		$this->model->updateData('tbl_retribusi', $data, $idx);
		$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Tagihan berhasil diaktifkan.", "success" );</script>');
		return redirect()->to($rdr);
	}
	
	

	

	

	public function cetakteguran()
	{
		$id = $this->request->getGet('id');
		$idx['id_surat'] = $this->request->getGet('id');
		$name = str_replace("-", "", $this->request->getGet('id'));
		$data = [
			'title' => "SURAT_TEGURAN_" . $name . ".pdf",
			'dt_surat' => $this->model->getCetakTeguran($id),
			'dt_suratdetail' => $this->model->getSelectedData('tbl_surat_teguran', $idx)->getResult(),
		];
		$this->response->setHeader('Content-Type', 'application/pdf');
		echo view('bo/retribusi/v_cetak_teguran', $data);
	}

	
	
	public function penerimaankoordinator()
	{
		$date = $this->request->getGet('date');
		$data = [
			'title' => 'Retribusi Persampahan Terbayar',
			'aktif_retsetoran' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'header' => 'Retribusi',
			'headertitle' => 'Penerimaan Retribusi Persampahan',
			'dt_koordinator' => $this->model->getPenerimaanKoordinator($date),
			'date' => $date,
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_penerimaan_koordinator');
		echo view('bo/pages/v_footer');
	}
	
	public function penerimaankoordinatordetail()
	{
		$id = $this->request->getGet('id');
		$idx['id_koordinator'] = $this->request->getGet('id');
		$date = $this->request->getGet('date');
		$dt_koordinator = $this->model->getSelectedData('tbl_koordinator', $idx)->getResult();
		foreach($dt_koordinator as $row){
			$nama_koordinator = $row->nama_koordinator;
		}
		$date = $this->request->getGet('date');
		$data = [
			'title' => 'Retribusi Persampahan Terbayar',
			'aktif_retsetoran' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'header' => 'Retribusi',
			'headertitle' => 'Penerimaan Retribusi Persampahan',
			'dt_retribusi' => $this->model->getPenerimaanKoordinatorDetail($id, $date),
			'date' => $date,
			'id' => $id,
			'nama_koordinator' => $nama_koordinator
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_penerimaan_koordinator_detail');
		echo view('bo/pages/v_footer');
	}

	public function piutangdetail()
	{
		$date = $this->request->getGet('date');
		$data = [
			'title' => 'Retribusi Persampahan Belum Terbayar',
			'aktif_retpiutang' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'header' => 'Retribusi',
			'headertitle' => 'Retribusi Persampahan Belum Terbayar',
			'dt_retribusi' => $this->model->getPiutangDetail($date),
			'tgl_tagihan' => $date,
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_piutang_detail');
		echo view('bo/pages/v_footer');
	}

	public function piutangor()
	{
		$data = [
			'title' => 'Objek Retribusi Belum Terbayar ',
			'aktif_retpiutang' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'header' => 'Retribusi',
			'headertitle' => 'Objek Retribusi Belum Terbayar',
			'dt_retribusi' => $this->model->getPiutangObjekRetribusi(),
			'dt_suratteguran' => $this->model->getAllSuratTeguran(),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_piutang_objekretribusi');
		echo view('bo/pages/v_footer');
	}

	public function piutangordetail()
	{
		$id = $this->request->getUri()->getSegment(3);
		$data = [
			'title' => 'Objek Retribusi Belum Terbayar ',
			'aktif_retpiutang' => 'active',
			'open_retribusi' => 'nav-item-expanded nav-item-open',
			'header' => 'Retribusi',
			'headertitle' => 'Objek Retribusi Belum Terbayar',
			'dt_retribusi' => $this->model->getPiutangObjekRetribusiDetail($id),
			'idbilling' => $id,
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/retribusi/v_piutang_objekretribusi_detail');
		echo view('bo/pages/v_footer');
	}


	// EXPORT EXCEL
	public function tagihanexport()
	{
		$jns = $this->request->getUri()->getSegment(3);
		$id = $this->request->getUri()->getSegment(4);
		$idx['id_pasar'] = $this->request->getUri()->getSegment(4);
		$tgl = $this->request->getUri()->getSegment(5);
		
		$dt_pasar = $this->model->getSelectedData('tbl_pasar',$idx)->getResult();
		foreach($dt_pasar as $row){
			$nama_pasar = $row->nama_pasar;
		}
		
		$spreadsheet = new Spreadsheet();
		$spreadsheet->getProperties()
			->setCreator("E-Pasar") // Creator
			->setTitle("Tagihan Retribusi Pasar");
		
		$sheet = $spreadsheet->getActiveSheet();
		
		$styleArray = [
			'alignment' => [
				'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
			],
			'font' => [
				'bold' => true,
			],
		];
		
		if($jns=='month'){
			$title = "Tagihan Retribusi Pasar ".$nama_pasar." Bulan " . date("F Y", strtotime($tgl));
			
			$dttagihan = $this->model->getAllTagihanBulan($id,$tgl);
			
			$sheet->mergeCells('A1:E1');
			$sheet->setCellValue('A1', 'DATA TAGIHAN RETRIBUSI PASAR '.strtoupper($nama_pasar).' BULAN ' . strtoupper(strftime("%B %Y", strtotime($tgl))));
			$sheet->getStyle('A1')->applyFromArray($styleArray);
			
			// SET HEADER
			$cols = ["A", "B", "C", "D", "E"];
			$val = ["NO", "TANGGAL", "TAGIHAN RETRIBUSI", "RETRIBUSI PENDING", "RETRIBUSI TERBAYAR"];
			
			for ($a = 0; $a < 5; $a++) {
				$sheet->setCellValue($cols[$a] . '4', $val[$a]);
				$sheet->getColumnDimension($cols[$a])->setAutoSize(true);

				$styleheader = [
					'alignment' => [
						'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
					],
					'borders' => [
						'allBorders' => [
							'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
						],
					],
					'font' => [
						'bold' => true,
					],
				];

				$sheet->getStyle($cols[$a] . '4')->applyFromArray($styleheader);
				$sheet->getStyle($cols[$a] . '4')->getAlignment()->setWrapText(true);
			}
			
			$baris  = 5;
			$no = 1;
			foreach ($dttagihan as $row) {
				$col = [
					$no++,
					date("d F Y", strtotime($row->tgl_tagihan)),
					$row->total_tagihan,
					$row->total_pending,
					$row->total_setoran,
				];

				$stylecontent = [
					'borders' => [
						'allBorders' => [
							'borderStyle' => Border::BORDER_DASHED
						]
					]
				];

				for ($a = 0; $a < 5; $a++) {
					$sheet->setCellValue($cols[$a] . $baris, $col[$a]);
					$sheet->getColumnDimension($cols[$a])->setAutoSize(true);
					$sheet->getStyle($cols[$a] . $baris)->applyFromArray($stylecontent);
					$sheet->getStyle('C'. $baris)->getNumberFormat()->setFormatCode('0');
					$sheet->getStyle('D'. $baris)->getNumberFormat()->setFormatCode('0');
					$sheet->getStyle('E'. $baris)->getNumberFormat()->setFormatCode('0');
				}

				$baris++;
			}
		} else if($jns=='date'){
			$title = "Tagihan Retribusi Pasar ".$nama_pasar." Tanggal " . date("d F Y", strtotime($tgl));
			
			$dttagihan = $this->model->getAllTagihanHari($id,$tgl);
			
			$sheet->mergeCells('A1:H1');
			$sheet->setCellValue('A1', 'DATA TAGIHAN RETRIBUSI PASAR '.strtoupper($nama_pasar).' TANGGAL ' . strtoupper(date("d F Y", strtotime($tgl))));
			$sheet->getStyle('A1')->applyFromArray($styleArray);
			
			// SET HEADER
			$cols = ["A", "B", "C", "D", "E", "F", "G", "H"];
			$val = ["NO", "NAMA LAPAK", "NAMA PEDAGANG", "KODE BILLING", "TAGIHAN RETRIBUSI", "STATUS BAYAR", "TANGGAL BAYAR", "NO REFF"];
			
			for ($a = 0; $a < 8; $a++) {
				$sheet->setCellValue($cols[$a] . '4', $val[$a]);
				$sheet->getColumnDimension($cols[$a])->setAutoSize(true);

				$styleheader = [
					'alignment' => [
						'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
					],
					'borders' => [
						'allBorders' => [
							'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
						],
					],
					'font' => [
						'bold' => true,
					],
				];

				$sheet->getStyle($cols[$a] . '4')->applyFromArray($styleheader);
				$sheet->getStyle($cols[$a] . '4')->getAlignment()->setWrapText(true);
			}
				
			$baris  = 5;
			$no = 1;
			foreach ($dttagihan as $row) {
				if ($row->status_bayar == 0) {
					$status_bayar = "Belum";
				} else if ($row->status_bayar == 1) {
					$status_bayar = "Lunas";
				} else if ($row->status_bayar == 2) {
					$status_bayar = "Pending";
				} else if ($row->status_bayar == 3) {
					$status_bayar = "Lunas Petugas";
				}

				$col = [
					$no++,
					$row->nama_lapak,
					$row->nama_pedagang,
					$row->kode_billing,
					$row->tagihan,
					$status_bayar,
					$row->tgl_bayar,
					$row->no_reff
				];

				$stylecontent = [
					'borders' => [
						'allBorders' => [
							'borderStyle' => Border::BORDER_DASHED
						]
					]
				];

				for ($a = 0; $a < 8; $a++) {
					$sheet->setCellValue($cols[$a] . $baris, $col[$a]);
					$sheet->getColumnDimension($cols[$a])->setAutoSize(true);
					$sheet->getStyle($cols[$a] . $baris)->applyFromArray($stylecontent);
					$sheet->getStyle('D'. $baris)->getNumberFormat()->setFormatCode('0');
					$sheet->getStyle('E'. $baris)->getNumberFormat()->setFormatCode('0');
					$sheet->getStyle('G'. $baris)->getNumberFormat()->setFormatCode('0');
				}
				$baris++;
			}
		}
		
		$spreadsheet->getActiveSheet()->setTitle('Tagihan Retribusi Pasar');
		
        $filename = $title.'-'.$this->uuid->uuid4();
		$writer = new Xlsx($spreadsheet);
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . basename($filename) .'"' );
		header('Cache-Control: max-age=0');
		$writer->save('php://output');
		exit;
	}

	public function penerimaanexport()
	{
		$id = $this->request->getUri()->setSilent()->getSegment(3);
		$idx['id_pasar'] = $this->request->getUri()->setSilent()->getSegment(3);
		$jns = $this->request->getUri()->setSilent()->getSegment(4);
		$tgl = $this->request->getUri()->setSilent()->getSegment(5);
		
		$dt_pasar = $this->model->getSelectedData('tbl_pasar',$idx)->getResult();
		foreach($dt_pasar as $row){
			$nama_pasar = strtoupper($row->nama_pasar);
		}
		
		$spreadsheet = new Spreadsheet();
		$spreadsheet->getProperties()
			->setCreator("E-Pasar") // Creator
			->setTitle("Penerimaan Retribusi Pasar");
		
		$sheet = $spreadsheet->getActiveSheet();
				
		if(!empty($id)){
			if(!empty($jns)){
				if($jns=='year'){
					$date = strtoupper(date("Y", strtotime($tgl)));
					$headertitle = 'PASAR '.$nama_pasar.' TAHUN '.$date;
					$headertabel = 'BULAN';
					$group = 'month';
					$dtpenerimaan = $this->model->getPenerimaanData($id, $jns, $group, $tgl);
				} else if($jns=='month'){
					$date = strtoupper(date("F Y", strtotime($tgl)));
					$headertitle = 'PASAR '.$nama_pasar.' BULAN '.$date;
					$headertabel = 'TANGGAL';
					$group = 'date';
					$dtpenerimaan = $this->model->getPenerimaanData($id, $jns, $group, $tgl);
				} else if($jns=='date'){
					$date = strtoupper(date("d F Y", strtotime($tgl)));
					$headertitle = 'PASAR '.$nama_pasar.' TANGGAL '.$date;
					$dtpenerimaan = $this->model->getPenerimaanLihat($id, $tgl);
				}
			} else {
				$headertitle = 'PASAR '.$nama_pasar.' TAHUN';
				$headertabel = 'BULAN';
				$dtpenerimaan = $this->model->getAllPenerimaanPasar($id);
			}
		} else {
			$headertitle = 'SEMUA PASAR';
			$headertabel = 'PASAR';
			$dtpenerimaan = $this->model->getAllPenerimaan();
		}
		
		if($jns=='date'){
			//Set header
			$styleArray = [
				'alignment' => [
					'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
				],
				'font' => [
					'bold' => true,
				],
			];
			$sheet->getStyle("A1:I1")->applyFromArray($styleArray);

			$sheet->mergeCells('A1:I1');
			$sheet->setCellValue('A1', 'PENERIMAAN RETRIBUSI ' . $headertitle);
			
			// SET HEADER
			$cols = ["A", "B", "C", "D", "E", "F", "G", "H", "I"];
			$val = ["NO", "NAMA LAPAK", "NAMA PEDAGANG", "KODE BILLING", "TGL TAGIHAN", "TGL BAYAR", "RETRIBUSI", "NO REFF", "TGL REFF"];

			for ($a = 0; $a < 9; $a++) {
				$sheet->setCellValue($cols[$a] . '4', $val[$a]);
				$sheet->getColumnDimension($cols[$a])->setAutoSize(true);

				$styleheader = [
					'alignment' => [
						'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
					],
					'borders' => [
						'allBorders' => [
							'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
						],
					],
					'font' => [
						'bold' => true,
					],
				];

				$sheet->getStyle($cols[$a] . '4')->applyFromArray($styleheader);
				$sheet->getStyle($cols[$a] . '4')->getAlignment()->setWrapText(true);
			}
			$baris  = 5;
			$no = 1;
			
			foreach ($dtpenerimaan as $row) {
				$col = [
					$no++,
					$row->nama_lapak,
					$row->nama_pedagang,
					$row->id_billing,
					$row->tgl_tagihan,
					$row->tgl_bayar,
					$row->setoran,
					$row->no_reff,
					$row->tgl_reff
				];

				$stylecontent = [
					'borders' => [
						'allBorders' => [
							'borderStyle' => Border::BORDER_DASHED
						]
					]
				];

				for ($a = 0; $a < 8; $a++) {
					$sheet->setCellValue($cols[$a] . $baris, $col[$a]);
					$sheet->getColumnDimension($cols[$a])->setAutoSize(true);
					$sheet->getStyle($cols[$a] . $baris)->applyFromArray($stylecontent);
					$sheet->getStyle('D'. $baris)->getNumberFormat()->setFormatCode('0');
					$sheet->getStyle('G'. $baris)->getNumberFormat()->setFormatCode('0');
					$sheet->getStyle('H'. $baris)->getNumberFormat()->setFormatCode('0');
				}
				$baris++;
			}
			
		} else {
			//Set header
			$styleArray = [
				'alignment' => [
					'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
				],
				'font' => [
					'bold' => true,
				],
			];
			$sheet->getStyle("A1:D1")->applyFromArray($styleArray);

			$sheet->mergeCells('A1:D1');
			$sheet->setCellValue('A1', 'PENERIMAAN RETRIBUSI ' . $headertitle);

			// Table header
			$cols = ["A", "B", "C", "D"];
			$val = ["NO", $headertabel, "PENERIMAAN RETRIBUSI", "JUMLAH TRANSAKSI"];

			for ($a = 0; $a < 4; $a++) {
				$sheet->setCellValue($cols[$a] . '4', $val[$a]);
				$sheet->getColumnDimension($cols[$a])->setAutoSize(true);

				$styleheader = [
					'alignment' => [
						'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
					],
					'borders' => [
						'allBorders' => [
							'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
						],
					],
					'font' => [
						'bold' => true,
					],
				];
				$sheet->getStyle($cols[$a] . '4')->applyFromArray($styleheader);
				$sheet->getStyle($cols[$a] . '4')->getAlignment()->setWrapText(true);
			}
			$baris  = 5;
			$no = 1;
			
			foreach ($dtpenerimaan as $row) {
				if(!empty($id)){
					if(!empty($jns)){
						if($jns=='year'){
							$coldata = strftime("%B %Y", strtotime($row->tanggal));
						} else if($jns=='month'){
							$coldata = strftime("%d %B %Y", strtotime($row->tanggal));
						} else if($jns=='date'){
							
						}
					} else {
						$coldata = strftime("%Y", strtotime($row->tanggal));
					}
				} else {
					$coldata = $row->nama_pasar;
				}

				$col = [
					$no++, 
					$coldata, 
					$row->retribusi, 
					$row->transaksi];
				$stylecontent = [
					'borders' => [
						'allBorders' => [
							'borderStyle' => Border::BORDER_DASHED
						]
					]
				];

				for ($a = 0; $a < 4; $a++) {
					$sheet->setCellValue($cols[$a] . $baris, $col[$a]);
					$sheet->getColumnDimension($cols[$a])->setAutoSize(true);
					$sheet->getStyle($cols[$a] . $baris)->applyFromArray($stylecontent);
					
				}
				$baris++;
			}
		}

		$spreadsheet->getActiveSheet()->setTitle('Penerimaan Retribusi');
		
		$filename = "PENERIMAAN RETRIBUSI " . $headertitle ."-".$this->uuid->uuid4();
		$writer = new Xlsx($spreadsheet);
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . basename($filename) .'"' );
		header('Cache-Control: max-age=0');
		$writer->save('php://output');
		exit;
	}

	public function exportpenerimaandetail()
	{
		$date = $this->request->getGet('date');
		$dtpenerimaan = $this->model->getExportPenerimaanDetail($date);

		$spreadsheet = new Spreadsheet();

		$spreadsheet->getProperties()
			->setCreator("DLH - SIRESIK") // Creator
			->setTitle("Penerimaan Retribusi Persampahan");

		$sheet = $spreadsheet->getActiveSheet();  //inisiasi get object
		$sheet->setTitle('Penerimaan Retribusi'); //sheet title

		$styleArray = [
			'alignment' => [
				'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
			],
			'font' => [
				'bold' => true,
			],
		];
		
		$sheet->mergeCells('A1:I1');
		$sheet->setCellValue('A1', 'PENERIMAAN RETRIBUSI PERSAMPAHAN TANGGAL ' . strtoupper(strftime("%d %B %Y", strtotime($date))));
		$sheet->getStyle("A1:I1")->applyFromArray($styleArray);
		
		// SET HEADER
		$cols = ["A", "B", "C", "D", "E", "F", "G", "H", "I"];
		$val = ["NO", "NAMA OBJEK RETRIBUSI", "ALAMAT", "KODE BILLING", "BULAN TAGIHAN", "TANGGAL BAYAR", "RETRIBUSI", "NO REFF", "TANGGAL REFF"];
		
		$styleheader = [
			'alignment' => [
				'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
			],
			'borders' => [
				'allBorders' => [
					'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
				],
			],
			'font' => [
				'bold' => true,
			],
		];
			
		for ($a = 0; $a < 9; $a++) {
			$sheet->setCellValue($cols[$a] . '4', $val[$a]);
			$sheet->getColumnDimension($cols[$a])->setAutoSize(true);
			$sheet->getStyle($cols[$a] . '4')->applyFromArray($styleheader);
			$sheet->getStyle($cols[$a] . '4')->getAlignment()->setWrapText(true);
		}
		
		$baris  = 5;
		$no = 1;
		
		$stylecontent = [
			'borders' => [
				'allBorders' => [
					'borderStyle' => Border::BORDER_DASHED
				]
			]
		];
		
		foreach ($dtpenerimaan as $row) {
			$col = [$no++, $row->nama_or, $row->alamat_or, $row->id_billing, $row->ket_tagihan, $row->tgl_bayar, $row->setoran, $row->no_reff, $row->tgl_reff];
			for ($a = 0; $a < 9; $a++) {
				$sheet->setCellValue($cols[$a] . $baris, $col[$a]);
				$sheet->getColumnDimension($cols[$a])->setAutoSize(true);
				$sheet->getStyle($cols[$a] . $baris)->applyFromArray($stylecontent);
				$sheet->getStyle('D'. $baris)->getNumberFormat()->setFormatCode('0');
				$sheet->getStyle('H'. $baris)->getNumberFormat()->setFormatCode('0');
			}
			$baris++;
		}
		
		$spreadsheet->setActiveSheetIndex(0);
		$spreadsheet->getActiveSheet()->setTitle('Penerimaan Retribusi');
		
		$filename = "Penerimaan Retribusi Persampahan Tanggal ". date('d F Y',strtotime($date));
		$writer = new Xlsx($spreadsheet);
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . basename($filename) .'"' );
		header('Cache-Control: max-age=0');
		$writer->save('php://output');
		exit;
	}
	
	public function exportpenerimaankoordinator()
	{
		$date = $this->request->getGet('date');
		$dtpenerimaan = $this->model->getPenerimaanKoordinator($date);

		$spreadsheet = new Spreadsheet();

		$spreadsheet->getProperties()
			->setCreator("DLH - SIRESIK") // Creator
			->setTitle("Penerimaan Retribusi Persampahan");

		$sheet = $spreadsheet->getActiveSheet();  //inisiasi get object
		$sheet->setTitle('Penerimaan Retribusi'); //sheet title
		
		//Warna header tabel
		$styleArray = [
			'alignment' => [
				'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
			],
			'font' => [
				'bold' => true,
			],
		];
		$sheet->getStyle("A1:D1")->applyFromArray($styleArray);

		$sheet->mergeCells('A1:D1');
		$sheet->setCellValue('A1', 'PENERIMAAN RETRIBUSI PERSAMPAHAN PER KOORDINATOR TANGGAL ' . strtoupper(date('d F Y',strtotime($date))));

		// Table header
		$cols = ["A", "B", "C", "D"];
		$val = ["NO", 'NAMA KOORDINATOR', "PENERIMAAN RETRIBUSI", "JUMLAH TRANSAKSI"];

		for ($a = 0; $a < 4; $a++) {
			$sheet->setCellValue($cols[$a] . '4', $val[$a]);
			$sheet->getColumnDimension($cols[$a])->setAutoSize(true);

			$styleheader = [
				'alignment' => [
					'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
				],
				'borders' => [
					'allBorders' => [
						'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
					],
				],
				'font' => [
					'bold' => true,
				],
			];
			$sheet->getStyle($cols[$a] . '4')->applyFromArray($styleheader);
			$sheet->getStyle($cols[$a] . '4')->getAlignment()->setWrapText(true);
		}
		$baris  = 5;
		$no = 1;
		
		$stylecontent = [
			'borders' => [
				'allBorders' => [
					'borderStyle' => Border::BORDER_DASHED
				]
			]
		];
			
		foreach ($dtpenerimaan as $row) {
			$col = [$no++, $row->nama_koordinator, $row->total_setoran, $row->jml_setoran];
			for ($a = 0; $a < 4; $a++) {
				$sheet->setCellValue($cols[$a] . $baris, $col[$a]);
				$sheet->getColumnDimension($cols[$a])->setAutoSize(true);
				$sheet->getStyle($cols[$a] . $baris)->applyFromArray($stylecontent);
				
			}
			$baris++;
		}
		
		$spreadsheet->setActiveSheetIndex(0);
		$spreadsheet->getActiveSheet()->setTitle('Penerimaan Retribusi');
		
		$filename = "Penerimaan Retribusi Per Koordinator Tanggal ".date('d F Y',strtotime($date));
		$writer = new Xlsx($spreadsheet);
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . basename($filename) .'"' );
		header('Cache-Control: max-age=0');
		$writer->save('php://output');
		exit;
	}
	
	public function exportpenerimaankoordinatordetail()
	{
		$date = $this->request->getGet('date');
		$id = $this->request->getGet('id');
		$idx['id_koordinator'] = $this->request->getGet('id');
		$dtpenerimaan = $this->model->getPenerimaanKoordinatorDetail($id, $date);
		
		$dt_koordinator = $this->model->getSelectedData('tbl_koordinator', $idx)->getResult();
		foreach($dt_koordinator as $row){
			$nama_koordinator = $row->nama_koordinator;
		}

		$spreadsheet = new Spreadsheet();

		$spreadsheet->getProperties()
			->setCreator("DLH - SIRESIK") // Creator
			->setTitle("Penerimaan Retribusi Persampahan");

		$sheet = $spreadsheet->getActiveSheet();  //inisiasi get object
		$sheet->setTitle('Penerimaan Retribusi'); //sheet title

		$styleArray = [
			'alignment' => [
				'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
			],
			'font' => [
				'bold' => true,
			],
		];
		
		$sheet->mergeCells('A1:I1');
		$sheet->setCellValue('A1', 'PENERIMAAN RETRIBUSI PERSAMPAHAN TANGGAL ' . strtoupper(strftime("%d %B %Y", strtotime($date))));
		$sheet->mergeCells('A2:I2');
		$sheet->setCellValue('A2', 'KOORDINATOR / MANDOR ' . strtoupper($nama_koordinator));
		$sheet->getStyle("A1:I2")->applyFromArray($styleArray);
		
		// SET HEADER
		$cols = ["A", "B", "C", "D", "E", "F", "G", "H", "I"];
		$val = ["NO", "NAMA OBJEK RETRIBUSI", "ALAMAT", "KODE BILLING", "BULAN TAGIHAN", "TANGGAL BAYAR", "RETRIBUSI", "NO REFF", "TANGGAL REFF"];
		
		$styleheader = [
			'alignment' => [
				'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
			],
			'borders' => [
				'allBorders' => [
					'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
				],
			],
			'font' => [
				'bold' => true,
			],
		];
			
		for ($a = 0; $a < 9; $a++) {
			$sheet->setCellValue($cols[$a] . '4', $val[$a]);
			$sheet->getColumnDimension($cols[$a])->setAutoSize(true);
			$sheet->getStyle($cols[$a] . '4')->applyFromArray($styleheader);
			$sheet->getStyle($cols[$a] . '4')->getAlignment()->setWrapText(true);
		}
		
		$baris  = 5;
		$no = 1;
		
		$stylecontent = [
			'borders' => [
				'allBorders' => [
					'borderStyle' => Border::BORDER_DASHED
				]
			]
		];
		
		foreach ($dtpenerimaan as $row) {
			$col = [$no++, $row->nama_or, $row->alamat_or, $row->id_billing, $row->ket_tagihan, $row->tgl_bayar, $row->setoran, $row->no_reff, $row->tgl_reff];
			for ($a = 0; $a < 9; $a++) {
				$sheet->setCellValue($cols[$a] . $baris, $col[$a]);
				$sheet->getColumnDimension($cols[$a])->setAutoSize(true);
				$sheet->getStyle($cols[$a] . $baris)->applyFromArray($stylecontent);
				$sheet->getStyle('D'. $baris)->getNumberFormat()->setFormatCode('0');
				$sheet->getStyle('H'. $baris)->getNumberFormat()->setFormatCode('0');
			}
			$baris++;
		}
		
		$spreadsheet->setActiveSheetIndex(0);
		$spreadsheet->getActiveSheet()->setTitle('Penerimaan Retribusi');
		
		$filename = "Penerimaan Retribusi Persampahan Koordinator ".$nama_koordinator." Tanggal ". date('d F Y',strtotime($date));
		$writer = new Xlsx($spreadsheet);
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . basename($filename) .'"' );
		header('Cache-Control: max-age=0');
		$writer->save('php://output');
		exit;
	}

	public function exportpiutang()
	{
		$type = $this->request->getGet('type');
		$group = $this->request->getGet('group');
		$query = $this->request->getGet('query');

		$spreadsheet = new Spreadsheet();
		
		$spreadsheet->getProperties()
			->setCreator("DLH - SIRESIK") // Creator
			->setTitle("Tagihan Retribusi Persampahan");

		$sheet = $spreadsheet->getActiveSheet();  //inisiasi get object
		$sheet->setTitle('Piutang Retribusi'); //sheet title

		//header tabel title
		if ($group == 'year') {
			$headertitle = 'SEMUA TAHUN';
			$headertabel = 'TAHUN';
			$date = '';
			$dtpiutang = $this->model->getExportAllPiutang($group);
		} else if ($group == 'month') {
			$headertitle = 'TAHUN';
			$headertabel = 'BULAN';
			$date = strtoupper(strftime("%Y", strtotime($query)));
			$dtpiutang = $this->model->getExportPiutangData($type, $group, $query);
		}
		
		$styleArray = [
			'alignment' => [
				'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
			],
			'font' => [
				'bold' => true,
			],
		];
		
		$sheet->mergeCells('A1:D1');
		$sheet->setCellValue('A1', 'PIUTANG RETRIBUSI PERSAMPAHAN ' . $headertitle . ' ' . $date);
		$sheet->getStyle('A1:D1')->applyFromArray($styleArray);

		$cols = ["A", "B", "C", "D"];
		$val = ["NO", $headertabel, "PIUTANG RETRIBUSI", "JUMLAH PIUTANG"];

		for ($a = 0; $a < 4; $a++) {
			$sheet->setCellValue($cols[$a] . '4', $val[$a]);
			$sheet->getColumnDimension($cols[$a])->setAutoSize(true);

			$styleheader = [
				'alignment' => [
					'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
				],
				'borders' => [
					'allBorders' => [
						'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
					],
				],
				'font' => [
					'bold' => true,
				],
			];
			
			$sheet->getStyle($cols[$a] . '4')->applyFromArray($styleheader);
			$sheet->getStyle($cols[$a] . '4')->getAlignment()->setWrapText(true);
		}
		$baris  = 5;
		$no = 1;
		foreach ($dtpiutang as $row) {
			if ($group == 'year') {
				$tanggal = strftime("%Y", strtotime($row->tanggal));
			} else if ($group == 'month') {
				$tanggal = strftime("%B %Y", strtotime($row->tanggal));
			}

			$col = [$no++, $tanggal, $row->total_tagihan, $row->jml_tagihan];
			
			$stylecontent = [
				'borders' => [
					'allBorders' => [
						'borderStyle' => Border::BORDER_DASHED
					]
				]
			];

			for ($a = 0; $a < 4; $a++) {
				$sheet->setCellValue($cols[$a] . $baris, $col[$a]);
				$sheet->getColumnDimension($cols[$a])->setAutoSize(true);
				$sheet->getStyle($cols[$a] . $baris)->applyFromArray($stylecontent);
			}
			$baris++;
		}

		$filename = "PIUTANG RETRIBUSI PERSAMPAHAN " . $headertitle . ' ' . $date."-".date("ymdhis");
		$writer = new Xlsx($spreadsheet);
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . basename($filename) .'"' );
		header('Cache-Control: max-age=0');
		$writer->save('php://output');
		exit;
	}

	public function exportpiutangdetail()
	{
		$date = $this->request->getGet('date');
		$dtpiutang = $this->model->getPiutangDetail($date);

		$spreadsheet = new Spreadsheet();
		
		$spreadsheet->getProperties()
			->setCreator("DLH - SIRESIK") // Creator
			->setTitle("Tagihan Retribusi Persampahan");

		$sheet = $spreadsheet->getActiveSheet();  //inisiasi get object
		$sheet->setTitle('Piutang Retribusi'); //sheet title
		
		$styleArray = [
			'alignment' => [
				'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
			],
			'font' => [
				'bold' => true,
			],
		];
		
		$sheet->mergeCells('A1:G1');
		$sheet->setCellValue('A1', 'PIUTANG RETRIBUSI PERSAMPAHAN BULAN ' . strftime("%B %Y", strtotime($date)));
		$sheet->getStyle('A1:G1')->applyFromArray($styleArray);

		$cols = ["A", "B", "C", "D", "E", "F", "G"];
		$val = ["NO", "NAMA OBJEK RETRIBUSI", "ALAMAT", "KODE BILLING", "TAGIHAN", "TGL TAGIHAN", "TGL JTH TEMPO"];

		for ($a = 0; $a < 7; $a++) {
			$sheet->setCellValue($cols[$a] . '4', $val[$a]);
			$sheet->getColumnDimension($cols[$a])->setAutoSize(true);

			$styleheader = [
				'alignment' => [
					'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
				],
				'borders' => [
					'allBorders' => [
						'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
					],
				],
				'font' => [
					'bold' => true,
				],
			];

			$sheet->getStyle($cols[$a] . '4')->applyFromArray($styleheader);
			$sheet->getStyle($cols[$a] . '4')->getAlignment()->setWrapText(true);
		}
		$baris  = 5;
		$no = 1;
		foreach ($dtpiutang as $row) {
			$col = [$no++, $row->nama_or, $row->alamat_or, $row->id_billing, $row->tagihan, $row->tgl_tagihan, $row->tgl_jth_tempo];

			$stylecontent = [
				'borders' => [
					'allBorders' => [
						'borderStyle' => Border::BORDER_DASHED
					]
				]
			];

			for ($a = 0; $a < 7; $a++) {
				$sheet->setCellValue($cols[$a] . $baris, $col[$a]);
				$sheet->getColumnDimension($cols[$a])->setAutoSize(true);
				$sheet->getStyle($cols[$a] . $baris)->applyFromArray($stylecontent);
				$sheet->getStyle('D'. $baris)->getNumberFormat()->setFormatCode('0');
			}
			$baris++;
		}
		
		$filename = "Piutang Retribusi Persampahan Bulan " . strftime("%B %Y", strtotime($date));
		$writer = new Xlsx($spreadsheet);
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . basename($filename) .'"' );
		header('Cache-Control: max-age=0');
		$writer->save('php://output');
		exit;
	}
	
	public function exportpiutangor()
	{
		$dtpiutang = $this->model->getPiutangObjekRetribusi();

		$spreadsheet = new Spreadsheet();
		
		$spreadsheet->getProperties()
			->setCreator("DLH - SIRESIK") // Creator
			->setTitle("Tagihan Retribusi Persampahan");

		$sheet = $spreadsheet->getActiveSheet();  //inisiasi get object
		$sheet->setTitle('Piutang Objek Retribusi'); //sheet title
		
		$styleArray = [
			'alignment' => [
				'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
			],
			'font' => [
				'bold' => true,
			],
		];
		
		$sheet->mergeCells('A1:G1');
		$sheet->setCellValue('A1', 'PIUTANG RETRIBUSI OBJEK PERSAMPAHAN');
		$sheet->getStyle('A1:G1')->applyFromArray($styleArray);

		$cols = ["A", "B", "C", "D", "E", "F", "G"];
		$val = ["NO", "NAMA OBJEK RETRIBUSI", "ALAMAT", "KODE BILLING", "KOORDINATOR", "TOTAL TAGIHAN", "KETERANGAN TAGIHAN"];

		for ($a = 0; $a < 7; $a++) {
			$sheet->setCellValue($cols[$a] . '4', $val[$a]);
			$sheet->getColumnDimension($cols[$a])->setAutoSize(true);

			$styleheader = [
				'alignment' => [
					'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
				],
				'borders' => [
					'allBorders' => [
						'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
					],
				],
				'font' => [
					'bold' => true,
				],
			];

			$sheet->getStyle($cols[$a] . '4')->applyFromArray($styleheader);
			$sheet->getStyle($cols[$a] . '4')->getAlignment()->setWrapText(true);
		}
		$baris  = 5;
		$no = 1;
		foreach ($dtpiutang as $row) {
			$col = [$no++, $row->nama_or, $row->alamat_or, $row->id_billing, $row->nama_koordinator, $row->tagihan, $row->bulan_tagihan];

			$stylecontent = [
				'borders' => [
					'allBorders' => [
						'borderStyle' => Border::BORDER_DASHED
					]
				]
			];

			for ($a = 0; $a < 7; $a++) {
				$sheet->setCellValue($cols[$a] . $baris, $col[$a]);
				$sheet->getColumnDimension($cols[$a])->setAutoSize(true);
				$sheet->getStyle($cols[$a] . $baris)->applyFromArray($stylecontent);
				$sheet->getStyle('D'. $baris)->getNumberFormat()->setFormatCode('0');
			}
			$baris++;
		}
		
		$filename = "Piutang Objek Retribusi Persampahan-".date("ymdhis");
		$writer = new Xlsx($spreadsheet);
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . basename($filename) .'"' );
		header('Cache-Control: max-age=0');
		$writer->save('php://output');
		exit;
	}
	
	public function exportkoordinator()
	{
		$dttagihan = $this->model->getRetKoor();

		$spreadsheet = new Spreadsheet();
		
		$spreadsheet->getProperties()
			->setCreator("DLH - SIRESIK") // Creator
			->setTitle("Tagihan Retribusi Persampahan");

		$sheet = $spreadsheet->getActiveSheet();  //inisiasi get object
		$sheet->setTitle('Retribusi Koordinator'); //sheet title
		
		$styleArray = [
			'alignment' => [
				'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
			],
			'font' => [
				'bold' => true,
			],
		];
		
		$sheet->mergeCells('A1:D1');
		$sheet->setCellValue('A1', 'TAGIHAN RETRIBUSI PER KOORDINATOR');
		$sheet->getStyle('A1:D1')->applyFromArray($styleArray);

		$cols = ["A", "B", "C", "D"];
		$val = ["NO", "NAMA KOORDINATOR", "TAGIHAN RETRIBUSI", "JUMLAH TAGIHAN"];

		for ($a = 0; $a < 4; $a++) {
			$sheet->setCellValue($cols[$a] . '4', $val[$a]);
			$sheet->getColumnDimension($cols[$a])->setAutoSize(true);

			$styleheader = [
				'alignment' => [
					'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
				],
				'borders' => [
					'allBorders' => [
						'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
					],
				],
				'font' => [
					'bold' => true,
				],
			];

			$sheet->getStyle($cols[$a] . '4')->applyFromArray($styleheader);
			$sheet->getStyle($cols[$a] . '4')->getAlignment()->setWrapText(true);
		}
		$baris  = 5;
		$no = 1;
		foreach ($dttagihan as $row) {
			$col = [$no++, $row->nama_koordinator, $row->total_tagihan, $row->jml_tagihan];

			$stylecontent = [
				'borders' => [
					'allBorders' => [
						'borderStyle' => Border::BORDER_DASHED
					]
				]
			];

			for ($a = 0; $a < 4; $a++) {
				$sheet->setCellValue($cols[$a] . $baris, $col[$a]);
				$sheet->getColumnDimension($cols[$a])->setAutoSize(true);
				$sheet->getStyle($cols[$a] . $baris)->applyFromArray($stylecontent);
				$sheet->getStyle('D'. $baris)->getNumberFormat()->setFormatCode('0');
			}
			$baris++;
		}
		
		$filename = "Tagihan Retribusi Per Koordinator-".date("ymdhis");
		$writer = new Xlsx($spreadsheet);
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . basename($filename) .'"' );
		header('Cache-Control: max-age=0');
		$writer->save('php://output');
		exit;
		
		/*
		//$writer->save($filename);
		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		$path = WRITEPATH . 'files/excel/'.$filename.'-'.date("ymdhis").'.xlsx';
		$writer->save($path);
		
		header("Content-Type: application/vnd.ms-excel");
		header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
		header('Expires: 0');
		header('Cache-Control: must-revalidate');
		header('Pragma: public');
		header('Content-Length:' . filesize($filename));
		flush();
		readfile($filename);
		*/
	}
	
	public function exportlihatkoordinator()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_koordinator'] = $this->request->getUri()->getSegment(3);
		
		$dttagihan = $this->model->getRetKoorLihat($id);
		
		$dtkoordinator = $this->model->getSelectedData('tbl_koordinator',$idx)->getResult();
		foreach($dtkoordinator as $koor){
			$nama_koordinator = $koor->nama_koordinator;
		}

		$spreadsheet = new Spreadsheet();
		
		$spreadsheet->getProperties()
			->setCreator("DLH - SIRESIK") // Creator
			->setTitle("Tagihan Retribusi Persampahan");

		$sheet = $spreadsheet->getActiveSheet();  //inisiasi get object
		$sheet->setTitle('Retribusi Koordinator'); //sheet title
		
		$styleArray = [
			'alignment' => [
				'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
			],
			'font' => [
				'bold' => true,
			],
		];
		
		$sheet->mergeCells('A1:F1');
		$sheet->setCellValue('A1', 'TAGIHAN RETRIBUSI KOORDINATOR '.strtoupper($nama_koordinator));
		$sheet->getStyle('A1:F1')->applyFromArray($styleArray);

		$cols = ["A", "B", "C", "D", "E", "F"];
		$val = ["NO", "NAMA OBJEK RETRIBUSI", "ALAMAT", "TOTAL TAGIHAN", "BULAN TAGIHAN", "KODE BILLING"];

		for ($a = 0; $a < 6; $a++) {
			$sheet->setCellValue($cols[$a] . '4', $val[$a]);
			$sheet->getColumnDimension($cols[$a])->setAutoSize(true);

			$styleheader = [
				'alignment' => [
					'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
				],
				'borders' => [
					'allBorders' => [
						'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
					],
				],
				'font' => [
					'bold' => true,
				],
			];

			$sheet->getStyle($cols[$a] . '4')->applyFromArray($styleheader);
			$sheet->getStyle($cols[$a] . '4')->getAlignment()->setWrapText(true);
		}
		$baris  = 5;
		$no = 1;
		foreach ($dttagihan as $row) {
			$col = [$no++, $row->nama_or, $row->alamat_or, $row->total_tagihan, $row->bulan_tagihan, $row->id_billing];

			$stylecontent = [
				'borders' => [
					'allBorders' => [
						'borderStyle' => Border::BORDER_DASHED
					]
				]
			];

			for ($a = 0; $a < 6; $a++) {
				$sheet->setCellValue($cols[$a] . $baris, $col[$a]);
				$sheet->getColumnDimension($cols[$a])->setAutoSize(true);
				$sheet->getStyle($cols[$a] . $baris)->applyFromArray($stylecontent);
				$sheet->getStyle('F'. $baris)->getNumberFormat()->setFormatCode('0');
			}
			$baris++;
		}
		
		$filename = "Tagihan Retribusi Koordinator ".$nama_koordinator;
		$writer = new Xlsx($spreadsheet);
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . basename($filename) .'"' );
		header('Cache-Control: max-age=0');
		$writer->save('php://output');
		exit;
	}

	public function notifikasipiutangor()
	{
		$dt_setting = $this->model->getAllData('tbl_setting');
		foreach ($dt_setting as $row) {
			$kodeopd = $row->kode_opd;
			$namaopd = $row->nama_opd;
			$jbt = 'kadis';
			$stsnotif = $row->notifikasi;
		}
		$dt_ttd = $this->model->getTtdSKRD($jbt);
		foreach ($dt_ttd as $row) {
			$idttd = $row->id_pejabat;
		}

		$dtpiutang = $this->model->getNotifikasiPiutangOR();
		foreach ($dtpiutang as $row) {
			$idsurat = str_replace("-", "", $this->uuid->uuid4());
			$idx = $idsurat;
			$tgl = date("Y-m-d");
			$tgltagihan = $tgl;
			$namaor = $row->nama_or;
			$alamator = $row->alamat_or;
			$telp = $row->telp_pedagang;
			$cektelp = $row->telp_cek;
			$billing = $row->id_billing;
			$tarif = $row->tagihan;
			$periodetunggakan = $row->bulan_tagihan;;
			$linktutorial = base_url() . 'teguran/' . $idsurat;
			if ($cektelp == 1) {
				if ($stsnotif == 1){
					$this->kirimnotifpiutangor($namaor,$alamator,$telp,$periodetunggakan,$billing,$tarif,$linksurat,$linktutorial);
				}
			}
			
			$qrcode_data = $linktutorial;
			$jnsqr = 'teguran';
			$this->generate_qrcode($jnsqr, $idx, $billing, $qrcode_data, $tgltagihan);

			$dtsurat = [
				'id_surat' => $idsurat,
				'id_pedagang' => $row->id_pedagang,
				'id_pejabat' => $idttd,
				'id_billing' => $billing,
				'no_surat' => $this->model->getNoTeguran($tgl),
				'tgl_surat' => $tgl,
				'jenis_surat' => 'teguran',
				'periodetunggakan' => $periodetunggakan,
				'total_tagihan' => $row->tagihan,
				'terbilang_tagihan' => $this->terbilang($row->tagihan),
				'created_at' => date('Y-m-d H:i:s'),
			];
			$this->model->insertData('tbl_surat', $dtsurat);
			$dttagihan = $this->model->getTunggakanDetail($billing);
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
				$this->model->insertData('tbl_surat_teguran', $dtsuratdetail);
			}
			//Generate PDF Teguran
			$this->generatepdfteguran($idx, $billing, $tgltagihan);
		}
		$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Notifikasi pengingat berhasil dibuat.", "success" );</script>');
		return redirect()->to('/retribusi/piutangor');
	}

	public function hapusteguran()
	{
		helper('secgetUri()ty_helper');
		$idx['id_surat'] = $this->request->getGet('id');
		$rdr = $this->request->getGet('rdr');
		$table = ['tbl_surat', 'tbl_surat_teguran'];
		$this->model->deleteData($table, $idx);
		$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Surat teguran berhasil dihapus.", "success" );</script>');
		return redirect()->to($rdr);
	}

	public function kirimulangnotifikasitagihan()
	{
		$jns = $this->request->getGet('jns');
		$rdr = $this->request->getGet('rdr');
		$dttagihan = $this->model->getCekNotifikasi();
		foreach ($dttagihan as $row) {
			$jenis_tagihan = $row->jenis_or;
			$idx = $row->idx;
			$idxx['idx'] =  $row->idx;
			$namaor = $row->nama_or;
			$alamator = $row->alamat_or;
			$billing = $row->kode_billing;
			$tglnotiftagihan = $row->ket_tagihan;
			$tgljthtempo = $row->tgl_jth_tempo;
			$telp = $row->telp_pedagang;
			$cektelp = $row->telp_cek;
			
			$tarif_retribusi = $row->tarif;
			$ritase = $row->ritase;
			$total_tarif = $row->total_tarif;
			if ($jenis_tagihan == 'Umum') {
				$tarif = $tarif_retribusi;
				$ket_tagihan = $tglnotiftagihan;
			} else if ($jenis_tagihan == 'Desa') {
				$tarif = $total_tarif;
				$ket_tagihan = $tglnotiftagihan . ' - ' . $row->ritase.' rit';
			}

			if ($cektelp == 1) {
				$notifikasi_tagihan = 1;
			} else {
				$notifikasi_tagihan = 0;
			}
			$tagihan = [
				'notifikasi_tagihan' => $notifikasi_tagihan,
				'updated_at' => date('Y-m-d H:i:s'),
			];
			$this->model->updateData('tbl_retribusi', $tagihan, $idxx);
			
			$filetagihan = "SKRD_" . $billing . "_" . $idx . ".pdf";
			if ($cektelp == 1) {
				if ($jenis_tagihan == 'Umum') {
					$this->kirimnotiftagihan($namaor, $alamator, $telp, $billing, $tarif, $tglnotiftagihan, $tgljthtempo);
					$this->kirimfiletagihan($idx, $telp, $filetagihan);
				} else if ($jenis_tagihan == 'Desa') {
					$linkkonfirmasi = base_url() . 'konfirmasitagihan/' . $idx;
					$this->kirimnotiftagihandesa($namaor, $alamator, $telp, $billing, $tarif, $ritase, $total_tarif, $ket_tagihan, $tgljthtempo, $linkkonfirmasi);
					$this->kirimfiletagihan($idx, $telp, $filetagihan);
				}
			}
		}
		$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Notifikasi berhasil dikirimkan ulang.", "success" );</script>');
		return redirect()->back();
	}

	public function resendnotiftagihan()
	{
		helper('secgetUri()ty_helper');

		$id = $this->request->getGet('id');
		$rdr = $this->request->getGet('rdr');
		$dttagihan = $this->model->getLihatDataTagihan($id);
		foreach ($dttagihan as $row) {
			$jenis_tagihan = $row->jenis_tagihan;
			$idx = $row->idx;
			$idxx['idx'] =  $row->idx;
			$namaor = $row->nama_or;
			$alamator = $row->alamat_or;
			$billing = $row->kode_billing;
			$tarif = $row->tarif;
			$ritase = $row->ritase;
			$tarif_retribusi = $row->tarif;
			$total_tarif = $row->total_tarif;
			$tglnotiftagihan = $row->ket_tagihan;
			$tgljthtempo = $row->tgl_jth_tempo;
			$telp = $row->telp_pedagang;
			$cektelp = $row->telp_cek;
	
			$retribusi = $row->setoran;
			$reff = $row->no_reff;
			
			if ($jenis_tagihan == 'Umum') {
				$tarif = $tarif_retribusi;
				$ket_tagihan = $tglnotiftagihan;
			} else if ($jenis_tagihan == 'Desa') {
				$tarif = $total_tarif;
				$ket_tagihan = $tglnotiftagihan . ' - ' . $row->ritase.' rit';
			}
			
			if ($row->status_bayar == 0) {
				$filetagihan = "SKRD_" . $billing . "_" . $idx . ".pdf";
				if ($cektelp == 1) {
					if ($jenis_tagihan == 'Umum') {
						$this->kirimnotiftagihan($namaor, $alamator, $telp, $billing, $tarif, $tglnotiftagihan, $tgljthtempo);
						$this->kirimfiletagihan($idx, $telp, $filetagihan);
					} else if ($jenis_tagihan == 'Desa') {
						$linkkonfirmasi = base_url() . 'konfirmasitagihan/' . $idx;
						$this->kirimnotiftagihandesa($namaor, $alamator, $telp, $billing, $tarif, $ritase, $total_tarif, $ket_tagihan, $tgljthtempo, $linkkonfirmasi);
						$this->kirimfiletagihan($idx, $telp, $filetagihan);
					}
				}
			} else if ($row->status_bayar == 1) {
				if ($cektelp == 1) {
					$this->kirimnotiflunas($namaor, $telp, $billing, $idx, $retribusi, $reff);
				}
			}
			
			
		}
		$this->session->setFlashdata('alert', '<script>swal( "Sukses", "Notifikasi berhasil dikirimkan ulang.", "success" );</script>');
		return redirect()->back();
	}

	private function kirimnotifpiutangor($namaor, $alamator, $telp, $periodetunggakan, $billing, $tarif, $linksurat, $linktutorial)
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
				'status_pesan' => 1,
				'date_create' => date('Y-m-d H:i:s'),
				'date_send' => date('Y-m-d H:i:s'),
			];
			$this->model->insertData('tbl_wagateway', $whatsapp);
		}
	}

	private function kirimnotiftagihan($nama, $alamat, $telp, $billing, $tarif, $tglnotiftagihan, $tgljthtempo)
	{
		$setting = $this->model->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		if (($telp != '') && ($telp != '-') && ($telp != '0')) {
			//API V1
			//$message = '*Dinas Lingkungan Hidup Kabupaten Tegal*' . PHP_EOL . '' . PHP_EOL . 'Pelanggan Yth. *' . $namaor . '*, ' . PHP_EOL . 'Kami informasikan bahwa tagihan Retribusi Persampahan anda sudah terbit sebagai berikut: ' . PHP_EOL . '' . PHP_EOL . 'Nomor Pelanggan : *' . $billing . '*' . PHP_EOL . 'Keterangan Periode Bayar : ' . $tglnotiftagihan . '' . PHP_EOL . 'Nama : ' . $namaor . '' . PHP_EOL . 'Alamat : ' . $alamator . '' . PHP_EOL . 'Total Tagihan : *Rp ' . number_format($tarif, 0, ",", ".") . '* ' . PHP_EOL . 'Tanggal Jatuh Tempo : *' . strftime("%d %B %Y", strtotime($tgljthtempo)) . '* ' . PHP_EOL . '' . PHP_EOL . 'Segera lakukan pembayaran tagihan retribusi anda melalui atm bank jateng / bank lain, internet banking, mobile banking, agen lakupandai, dan QRIS Bank Indonesia. ' . PHP_EOL . 'Surat tagihan dan cara pembayaran retribusi non tunai dapat diunduh pada lampiran pesan ini.' . PHP_EOL . '' . PHP_EOL . 'Terima kasih.' . PHP_EOL . '' . PHP_EOL . 'NB : _Abaikan pesan ini jika sudah melakukan pembayaran retribusi_';
			$message = '*Dinas Lingkungan Hidup Kabupaten Tegal*' . PHP_EOL . '' . PHP_EOL . 'Pelanggan Yth. *' . $namaor . '*, ' . PHP_EOL . 'Kami informasikan bahwa tagihan Retribusi Persampahan anda sudah terbit sebagai berikut: ' . PHP_EOL . '' . PHP_EOL . 'Nomor Pelanggan : *' . $billing . '*' . PHP_EOL . 'Keterangan Periode Bayar : ' . $tglnotiftagihan . '' . PHP_EOL . 'Nama : ' . $namaor . '' . PHP_EOL . 'Alamat : ' . $alamator . '' . PHP_EOL . 'Total Tagihan : *Rp ' . number_format($tarif, 0, ",", ".") . '* ' . PHP_EOL . 'Tanggal Jatuh Tempo : *' . strftime("%d %B %Y", strtotime($tgljthtempo)) . '* ' . PHP_EOL . '' . PHP_EOL . 'Segera lakukan pembayaran tagihan retribusi anda sebelum jatuh tempo.' . PHP_EOL . 'Surat tagihan dan cara pembayaran retribusi non tunai dapat diunduh pada lampiran pesan ini.' . PHP_EOL . 'Pembayaran retribusi dapat dilakukan menggunakan QRIS melalui link berikut : https://silansah.tegalkab.go.id/qris/'.$billing.'' . PHP_EOL . '' . PHP_EOL . 'Terima kasih.' . PHP_EOL . '' . PHP_EOL . 'NB : _Abaikan pesan ini jika sudah melakukan pembayaran retribusi_';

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
				'status_pesan' => 1,
				'date_create' => date('Y-m-d H:i:s'),
				'date_send' => date('Y-m-d H:i:s'),
			];
			$this->model->insertData('tbl_wagateway', $whatsapp);
		}
	}

	private function kirimnotiftagihandesa($namaor, $alamator, $telp, $billing, $tarif, $ritase, $total_tarif, $ket_rincian, $tgljthtempo, $linkkonfirmasi)
	{
		$setting = $this->model->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		if (($telp != '') && ($telp != '-') && ($telp != '0')) {
			//API V1
			//$message = '*Dinas Lingkungan Hidup Kabupaten Tegal*' . PHP_EOL . '' . PHP_EOL . 'Pelanggan Yth. *' . $namaor . '*, ' . PHP_EOL . 'Kami informasikan bahwa tagihan Retribusi Sampah anda sudah terbit sebagai berikut: ' . PHP_EOL . '' . PHP_EOL . 'Nomor Pelanggan : *' . $billing . '*' . PHP_EOL . 'Keterangan : ' . $ket_rincian . '' . PHP_EOL . 'Nama : ' . $namaor . '' . PHP_EOL . 'Alamat : ' . $alamator . '' . PHP_EOL . 'Tarif : *Rp ' . number_format($tarif, 0, ",", ".") . '* ' . PHP_EOL . 'Ritase : ' . $ritase . ' rit' . PHP_EOL . 'Total Tagihan : *Rp ' . number_format($total_tarif, 0, ",", ".") . '* ' . PHP_EOL . 'Tanggal Jatuh Tempo : *' . strftime("%d %B %Y", strtotime($tgljthtempo)) . '* ' . PHP_EOL . '' . PHP_EOL . 'Jika total tagihan tidak sesuai dengan jumlah ritase sampah yang diangkut. Silahkan melakukan konfirmasi pada halaman link dibawah ini : ' . PHP_EOL . $linkkonfirmasi . PHP_EOL . 'Atau menghubungi admin DLH melalui WhatsApp http://wa.me/085742913814' . PHP_EOL . '*Batas waktu konfirmasi paling lama pada akhir bulan setelah pemberitahuan ini diterima*' . PHP_EOL . '' . PHP_EOL . 'Segera lakukan pembayaran tagihan retribusi anda melalui atm bank jateng / bank lain, internet banking, mobile banking, agen lakupandai, dan QRIS Bank Indonesia. ' . PHP_EOL . 'Surat tagihan dan cara pembayaran retribusi non tunai dapat diunduh pada lampiran pesan ini.' . PHP_EOL . '' . PHP_EOL . 'Terima kasih.' . PHP_EOL . '' . PHP_EOL . 'NB : _Abaikan pesan ini jika sudah melakukan pembayaran retribusi_';
			$message = '*Dinas Lingkungan Hidup Kabupaten Tegal*' . PHP_EOL . '' . PHP_EOL . 'Pelanggan Yth. *' . $namaor . '*, ' . PHP_EOL . 'Kami informasikan bahwa tagihan Retribusi Sampah anda sudah terbit sebagai berikut: ' . PHP_EOL . '' . PHP_EOL . 'Nomor Pelanggan : *' . $billing . '*' . PHP_EOL . 'Keterangan : ' . $ket_rincian . '' . PHP_EOL . 'Nama : ' . $namaor . '' . PHP_EOL . 'Alamat : ' . $alamator . '' . PHP_EOL . 'Tarif : *Rp ' . number_format($tarif, 0, ",", ".") . '* ' . PHP_EOL . 'Ritase : ' . $ritase . ' rit' . PHP_EOL . 'Total Tagihan : *Rp ' . number_format($total_tarif, 0, ",", ".") . '* ' . PHP_EOL . 'Tanggal Jatuh Tempo : *' . strftime("%d %B %Y", strtotime($tgljthtempo)) . '* ' . PHP_EOL . '' . PHP_EOL . 'Jika total tagihan tidak sesuai dengan jumlah ritase sampah yang diangkut. Silahkan melakukan konfirmasi pada halaman link dibawah ini : ' . PHP_EOL . $linkkonfirmasi . PHP_EOL . 'Atau menghubungi admin DLH melalui WhatsApp http://wa.me/085742913814' . PHP_EOL . '*Batas waktu konfirmasi paling lama pada akhir bulan setelah pemberitahuan ini diterima*' . PHP_EOL . '' . PHP_EOL . 'Segera lakukan pembayaran tagihan retribusi anda sebelum jatuh tempo.' . PHP_EOL . 'Surat tagihan dan cara pembayaran retribusi non tunai dapat diunduh pada lampiran pesan ini.' . PHP_EOL . 'Pembayaran retribusi dapat dilakukan menggunakan QRIS melalui link berikut : https://silansah.tegalkab.go.id/qris/'.$billing.'' . PHP_EOL . '' . PHP_EOL . 'Terima kasih.' . PHP_EOL . '' . PHP_EOL . 'NB : _Abaikan pesan ini jika sudah melakukan pembayaran retribusi_';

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
				'status_pesan' => 1,
				'date_create' => date('Y-m-d H:i:s'),
				'date_send' => date('Y-m-d H:i:s'),
			];
			$this->model->insertData('tbl_wagateway', $whatsapp);
		}
	}

	private function kirimfiletagihan($idx, $telp, $filetagihan)
	{
		$setting = $this->model->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		if (($telp != '') && ($telp != '-')) {
			$curl = curl_init();
			$token = $api;
			$document = base_url() . 'download/skrd/'.$filetagihan;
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
					'status_pesan' => 1,
					'date_create' => date('Y-m-d H:i:s'),
					'date_send' => date('Y-m-d H:i:s'),
				];
				$this->model->insertData('tbl_wagateway', $whatsapp);
			}
		}
	}


	private function kirimnotiflunas($namaor, $telp, $billing, $idx, $retribusi, $reff)
	{
		$setting = $this->model->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		if (($telp != '') && ($telp != '-') && ($telp != '0')) {
			// API V1
			$message = '*Dinas Lingkungan Hidup Kabupaten Tegal*' . PHP_EOL . '' . PHP_EOL . 'Pelanggan Yth. *' . $namaor . '*, ' . PHP_EOL . 'Terima kasih telah melakukan pembayaran retribusi persampahan kode pelanggan *' . $billing . '*, total retribusi *Rp ' . number_format($retribusi, 0, ",", ".") . '* nomor referensi *' . $reff . '*. ' . PHP_EOL . '' . PHP_EOL . 'Terima kasih' . PHP_EOL . '' . PHP_EOL . 'Download kwitansi pembayaran : ' . $link;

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
				'status_pesan' => 1,
				'date_create' => date('Y-m-d H:i:s'),
				'date_send' => date('Y-m-d H:i:s'),
			];
			$this->model->insertData('tbl_wagateway', $whatsapp);
		}
	}

	private function generatepdfskrd($jenis_tagihan, $idx, $billing, $tgltagihan)
	{
		$idrx['idx'] = $idx;	
		$y = date('Y', strtotime($tgltagihan));
		$m = date('m', strtotime($tgltagihan));
		if (!is_dir(WRITEPATH . 'files/skrdpdf/' . $y . '/' . $m)) {
			mkdir(WRITEPATH . 'files/skrdpdf/' . $y . '/' . $m, 0755, true);
		}
		
		$title = "SKRD_" . $billing . "_" . $idx . ".pdf";
		$data = [
			'title' => $title,
			'dt_skrd' => $this->model->getCetakSKRDPublik($idx),
			'month' => $m,
			'year' => $y,
			'idx' => $idx,
		];
		
		//Simpan PDF
		$datapdf = [
			'file_dokumen' => $title,
		];
		$this->model->updateData('tbl_retribusi', $datapdf, $idrx);
		
		$this->response->setHeader('Content-Type', 'application/pdf');
		echo view('bo/retribusi/v_cetak_skrd_pdf', $data);
	}
	
	private function generatepdfteguran($idx, $billing, $tgltagihan)
	{
		$ids = $idx;
		$idsx['id_surat'] = $idx;
		
		$y = date('Y', strtotime($tgltagihan));
		$m = date('m', strtotime($tgltagihan));
		if (!is_dir(WRITEPATH . 'files/teguranpdf/' . $y . '/' . $m)) {
			mkdir(WRITEPATH . 'files/teguranpdf/' . $y . '/' . $m, 0755, true);
		}

		$title = "TEGURAN_" . $billing . "_" . $idx . ".pdf";
		$data = [
			'title' => $title,
			'dt_surat' => $this->model->getCetakTeguran($ids),
			'dt_suratdetail' => $this->model->getSelectedData('tbl_surat_teguran', $idsx)->getResult(),
			'month' => $m,
			'year' => $y,
			'idx' => $idx,
		];
		
		//Simpan PDF
		$datapdf = [
			'file_surat' => $title,
		];
		$this->model->updateData('tbl_surat', $datapdf, $idsx);
		
		$this->response->setHeader('Content-Type', 'application/pdf');
		echo view('bo/retribusi/v_cetak_teguran_pdf', $data);
	}

	private function generate_qrcode($jnsqr, $idx, $billing, $qrcode_data, $tgltagihan)
	{
		$y = date('Y',strtotime($tgltagihan));
		$m = date('m',strtotime($tgltagihan));
		if (!is_dir(WRITEPATH . 'files/'.$jnsqr.'/'.$y.'/'.$m)) {
			mkdir(WRITEPATH . './files/'.$jnsqr.'/'.$y.'/'.$m, 0755, TRUE);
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
        $logo = Logo::create( FCPATH .'assets/bo/images/logo-kota-pekalongan.png')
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
}
