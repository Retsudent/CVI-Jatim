<?php

namespace App\Controllers;

use App\Models\Model_app;
use Hermawan\DataTables\DataTable;;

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

class Laporan extends BaseController
{
	protected $session;
	protected $model;
	protected $request;
	protected $uuid;
	protected $admin;
	protected $opdesa;
	protected $admwisata;
	protected $opwisata;
	public function __construct()
	{
		$this->session = session();
		$this->model = new model_app;
		$this->request = \Config\Services::request();
		$this->uuid = new \Ramsey\Uuid\UuidFactory();
		
		$this->admin = session()->get('akses') == 1;
		$this->opdesa = session()->get('akses') == 2;
		$this->admwisata = session()->get('akses') == 3;
		$this->opwisata = session()->get('akses') == 4;
		
		helper(['form', 'url','number','security']);
	}
	
	public function index()
	{
		
	}

	public function pengunjung()
	{
		$idu = $this->session->get('id_user');
		if( session()->get('akses') == 1 || session()->get('akses') == 2 || session()->get('akses') == 3){
			if($this->admin || $this->opdesa){
				$dt_wisata = $this->model->getAllWisata();
			} else if($this->admwisata || $this->opwisata){
				$dt_wisata = $this->model->getAllWisataUser($idu);
			}
			$data = [
				'title' => 'Data Pengunjung',
				'aktif_pengunjung' => 'active',
				'open_laporan' => 'nav-item-expanded nav-item-open',
				'collapse_laporan' => 'show',
				'header' => 'Laporan',
				'headertitle' => 'Data Pengunjung',
				'dt_wisata' => $dt_wisata,
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/tiket/v_pengunjung');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function get_rekappengunjung()
	{
		if( session()->get('akses') == 1 || session()->get('akses') == 2 || session()->get('akses') == 3){
			$wisata = implode("','", $this->request->getGet('wisata'));
			$awal = $this->request->getGet('awal');
			$akhir = $this->request->getGet('akhir');
			$data = [
				'dt_rekappengunjung' => $this->model->getRekapPengunjung($wisata,$awal,$akhir),
				'dt_rekappengunjungtotal' => $this->model->getRekapPengunjungTotal($wisata,$awal,$akhir),
				'wisata' => base64_encode($wisata),
				'awal' => $awal,
				'akhir' => $akhir,
			];
			echo view('bo/tiket/v_ajax_rekappengunjung', $data);
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}
	
	public function exportpengunjung()
	{
		$wisata = base64_decode($this->request->getGet('wisata'));
		$awal = $this->request->getGet('awal');
		$akhir = $this->request->getGet('akhir');
		$dt_rekappengunjung = $this->model->getRekapPengunjung($wisata,$awal,$akhir);
		
		$spreadsheet = new Spreadsheet();
		$spreadsheet->getProperties()
			->setCreator("Desa Wisata Kare") // Creator
			->setTitle("Rekap Pengunjung");
		
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('Rekap Pengunjung'); //sheet title
		
		$styleArray = [
			'alignment' => [
				'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
			],
			'font' => [
				'bold' => true,
			],
		];

		$sheet->mergeCells('A1:G1');
		$sheet->setCellValue('A1', 'REKAP PENGUJUNG WISATA TANGGAL '.$awal.' - '.$akhir);
		$sheet->getStyle('A1:G1')->applyFromArray($styleArray);

		//table header
		$cols = ["A", "B", "C", "D", "E", "F", "G"];

		$val = ["NO", "NAMA WISATA", "TGL TIKET", "JENIS TIKET", "CUSTOMER", "TELP", "JUMLAH TIKET"];

		for ($a = 0; $a < 7; $a++) {
			$sheet->setCellValue($cols[$a] . '3', $val[$a]);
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

			$sheet->getStyle($cols[$a] . '3')->applyFromArray($styleheader);
			$sheet->getStyle($cols[$a] . '3')->getAlignment()->setWrapText(true);
		}
		$baris  = 4;
		$no = 1;
		foreach ($dt_rekappengunjung as $row) {
			$col = [$no++, $row->nama_wisata, $row->tgl_tiket, $row->jenis_tiket, $row->customer, $row->telpcustomer, $row->jumlah_tiket];

			$stylecontent = [
				'borders' => [
					'allBorders' => [
						//'borderStyle' => Border::BORDER_DASHED
						'borderStyle' => Border::BORDER_THIN
					]
				]
			];

			for ($a = 0; $a < 7; $a++) {
				$sheet->setCellValue($cols[$a] . $baris, $col[$a]);
				$sheet->getColumnDimension($cols[$a])->setAutoSize(true);
				$sheet->getStyle($cols[$a] . $baris)->applyFromArray($stylecontent);
				$sheet->getStyle('G'. $baris)->getNumberFormat()->setFormatCode('0');
			}
			$baris++;
		}
		
		$dt_rekappengunjungtotal = $this->model->getRekapPengunjungTotal($wisata,$awal,$akhir);
		
		foreach ($dt_rekappengunjungtotal as $row) {
			$sheet->mergeCells('A' . $baris . ':F' . $baris);
			$sheet->setCellValue("A" . $baris, "TOTAL PENGUNJUNG");
			$sheet->setCellValue("G" . $baris, $row->total_tiket);

			$stylefooter = [
				'alignment' => [
					'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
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
			
			$sheet->getStyle('A' . $baris . ':G' . $baris)->applyFromArray($stylefooter);
		}

		$filename = 'Rekap Pengunjung Wisata Tanggal '.$awal.' - '.$akhir.'.xlsx';
		$writer = new Xlsx($spreadsheet);
		$writer->save($filename);
	
		header("Content-Type: application/vnd.ms-excel");
		header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
		header('Expires: 0');
		header('Cache-Control: must-revalidate');
		header('Pragma: public');
		header('Content-Length:' . filesize($filename));
		flush();
		readfile($filename);
		exit;
	}

	public function pendapatan()
	{
		$idu = $this->session->get('id_user');
		if( session()->get('akses') == 1 || session()->get('akses') == 2 || session()->get('akses') == 3){
			if($this->admin || $this->opdesa){
				$dt_wisata = $this->model->getAllWisata();
			} else if($this->admwisata || $this->opwisata){
				$dt_wisata = $this->model->getAllWisataUser($idu);
			}
			$data = [
				'title' => 'Data Pendapatan',
				'aktif_pendapatan' => 'active',
				'open_laporan' => 'nav-item-expanded nav-item-open',
				'collapse_laporan' => 'show',
				'header' => 'Laporan',
				'headertitle' => 'Data Pendapatan',
				'dt_wisata' => $dt_wisata,
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/tiket/v_pendapatan');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function get_rekappendapatan(){
		if( session()->get('akses') == 1 || session()->get('akses') == 2 || session()->get('akses') == 3){
			$wisata = implode("','", $this->request->getGet('wisata'));
			$awal = $this->request->getGet('awal');
			$akhir = $this->request->getGet('akhir');
			$data = [
				'dt_rekappendapatan' => $this->model->getRekapPendapatan($wisata,$awal,$akhir),
				'dt_rekappendapatantotal' => $this->model->getRekapPendapatanTotal($wisata,$awal,$akhir),
				'dt_rekappendapatanmetode' => $this->model->getRekapPendapatanMetode($wisata,$awal,$akhir),
				'wisata' => base64_encode($wisata),
				'awal' => $awal,
				'akhir' => $akhir,
			];
			echo view('bo/tiket/v_ajax_rekappendapatan', $data);
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}
	
	public function exportpendapatan()
	{
		$wisata = base64_decode($this->request->getGet('wisata'));
		$awal = $this->request->getGet('awal');
		$akhir = $this->request->getGet('akhir');
		$dt_rekappendapatan = $this->model->getRekapPendapatan($wisata,$awal,$akhir);
		
		$spreadsheet = new Spreadsheet();
		$spreadsheet->getProperties()
			->setCreator("Desa Wisata Kare") // Creator
			->setTitle("Rekap Pendapatan");
		
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('Rekap Pendapatan'); //sheet title
		
		$styleArray = [
			'alignment' => [
				'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
			],
			'font' => [
				'bold' => true,
			],
		];

		$sheet->mergeCells('A1:H1');
		$sheet->setCellValue('A1', 'REKAP PENDAPATAN WISATA TANGGAL '.$awal.' - '.$akhir);
		$sheet->getStyle('A1:H1')->applyFromArray($styleArray);

		//table header
		$cols = ["A", "B", "C", "D", "E", "F", "G", "H"];

		$val = ["NO", "NO TRANSAKSI", "NAMA WISATA", "JENIS TIKET", "CUSTOMER", "TGL BAYAR", "METODE BAYAR", "NOMINAL"];

		for ($a = 0; $a < 8; $a++) {
			$sheet->setCellValue($cols[$a] . '3', $val[$a]);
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

			$sheet->getStyle($cols[$a] . '3')->applyFromArray($styleheader);
			$sheet->getStyle($cols[$a] . '3')->getAlignment()->setWrapText(true);
		}
		$baris  = 4;
		$no = 1;
		foreach ($dt_rekappendapatan as $row) {
			$col = [$no++, $row->id_billing, $row->nama_wisata, $row->jenis_tiket, $row->customer, $row->tgl_tiket, $row->metode_bayar, $row->amount_tiket];

			$stylecontent = [
				'borders' => [
					'allBorders' => [
						//'borderStyle' => Border::BORDER_DASHED
						'borderStyle' => Border::BORDER_THIN
					]
				]
			];

			for ($a = 0; $a < 8; $a++) {
				$sheet->setCellValue($cols[$a] . $baris, $col[$a]);
				$sheet->getColumnDimension($cols[$a])->setAutoSize(true);
				$sheet->getStyle($cols[$a] . $baris)->applyFromArray($stylecontent);
				$sheet->getStyle('B'. $baris)->getNumberFormat()->setFormatCode('0');
				$sheet->getStyle('H'. $baris)->getNumberFormat()->setFormatCode('0');
			}
			$baris++;
		}
		
		$dt_rekappendapatantotal = $this->model->getRekapPendapatanTotal($wisata,$awal,$akhir);
		foreach ($dt_rekappendapatantotal as $row) {
			$sheet->mergeCells('A' . $baris . ':G' . $baris);
			$sheet->setCellValue("A" . $baris, "TOTAL PENDAPATAN");
			$sheet->setCellValue("H" . $baris, $row->total_amount);

			$stylefooter = [
				'alignment' => [
					'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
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
			
			$sheet->getStyle('A' . $baris . ':H' . $baris)->applyFromArray($stylefooter);
		}
		
		$barisfooter = $baris+1;
		$dt_rekappendapatanmetode = $this->model->getRekapPendapatanMetode($wisata,$awal,$akhir);
		foreach ($dt_rekappendapatanmetode as $row) {
			$sheet->mergeCells('A' . $barisfooter . ':G' . $barisfooter);
			$sheet->setCellValue("A" . $barisfooter, "TOTAL PENDAPATAN ".strtoupper($row->metode_bayar));
			$sheet->setCellValue("H" . $barisfooter, $row->total_amount);

			$stylefooter = [
				'alignment' => [
					'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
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
			
			$sheet->getStyle('A' . $barisfooter . ':H' . $barisfooter)->applyFromArray($stylefooter);
			$barisfooter++;
		}

		$filename = 'Rekap Pendapatan Wisata Tanggal '.$awal.' - '.$akhir.'.xlsx';
		$writer = new Xlsx($spreadsheet);
		$writer->save($filename);
	
		header("Content-Type: application/vnd.ms-excel");
		header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
		header('Expires: 0');
		header('Cache-Control: must-revalidate');
		header('Pragma: public');
		header('Content-Length:' . filesize($filename));
		flush();
		readfile($filename);
		exit;
	}

	public function pengunjungbackup()
	{
		if( session()->get('akses') == 1 || session()->get('akses') == 2 || session()->get('akses') == 3){
			$data = [
				'title' => 'Rekap Pengunjung',
				'aktif_pengunjung' => 'active',
				'open_tiket' => 'nav-item-expanded nav-item-open',
				'collapse_tiket' => 'show',
				'header' => 'Tiket',
				'headertitle' => 'Rekap Pengunjung',
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/tiket/v_pengunjung_backup');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function get_tablepengunjungbackup()
    {
		$idk = $this->request->getUri()->getSegment(3);
		$db = db_connect();
		$builder = $db->table('tiket')
                  ->select('id_tiket, tgl_tiket, wisata.nama_wisata, id_billing, jumlah_tiket')
                  ->join('wisata', 'tiket.id_wisata = wisata.id_wisata')
				  ->where('status_bayar', 1);
		return DataTable::of($builder)
		->filter(function($builder, $request) {
			if($request->tanggal)
				$builder->where('tgl_tiket', $request->tanggal);
		})
		->postQuery(function($builder){
			$builder->orderBy('id_tiket', 'desc');
		})
		->setSearchableColumns(['tgl_tiket', 'id_billing', 'nama_wisata'])
		->format('tgl_tiket', function($value, $meta){
			return date('d-m-Y',strtotime($value));
		})
		->hide('id_tiket')
		->addNumbering()
		->toJson();
    }
}
