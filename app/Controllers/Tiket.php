<?php

namespace App\Controllers;

use App\Models\Model_app;
use Hermawan\DataTables\DataTable;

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

class Tiket extends BaseController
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

		helper(['form', 'url', 'number', 'security']);
	}

	public function index()
	{
		if (session()->get('akses') == 1 || session()->get('akses') == 2 || session()->get('akses') == 3) {
			$id = $this->request->getGet('kat');
			$idx['id_kategori'] = $id;
			$dtkat = $this->model->getSelectedData('mkategori', $idx)->getResult();
			if (!empty($dtkat)) {
				foreach ($dtkat as $row) {
					$namakat = $row->nama_kategori;
					$kat = str_replace(' ', '', $namakat);
					$activekat = strtolower($kat);
				}
			} else {
				$namakat = 'Semua';
				$activekat = '';
			}
			$data = [
				'title' => 'Data Tiket ' . $namakat,
				'aktif_tiket' . $activekat => 'active',
				'open_tiket' => 'nav-item-expanded nav-item-open',
				'collapse_tiket' => 'show',
				'open_subtiket' => 'nav-item-expanded nav-item-open',
				'collapse_subtiket' => 'show',
				'header' => 'Tiket',
				'headertitle' => 'Data Tiket ' . $namakat,
				'id' => $id,
				'dt_wisata' => $this->model->getSelectedData('wisata', ['aktif' => 1, 'id_kategori' => 1])->getResult(),
				'dt_tiket' => $this->model->getAllData('tiket'),
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/tiket/v_tiket');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function tambahtiket()
	{
		$idx = str_replace("-", "", $this->uuid->uuid4());
		$idx_wisata = $this->request->getPost('idx_wisata');
		foreach ($this->model->getTarifwisata($idx_wisata) as $row_tarif) {
			$nama_tarif = $row_tarif->nama_tarif;
			$id_tarif = $row_tarif->id_tarif;
		}

		$row_tarif = $this->model->getSelectedData('wisata_tarif', ['id_tarif' => $id_tarif, 'aktif' => 1])->getRow();

		$tgltiket = date('Y-m-d');
		$tgltiketout = date('Y-m-d');

		$jml = (int)$this->request->getPost('jml_dewasa') + (int)$this->request->getPost('jml_anak');
		$result = $jml * $row_tarif->tarif;

		$tiketdetail = array(
			'idx_tiket' => $idx,
			'nama_tiket' => $nama_tarif,
			'tarif' => $row_tarif->tarif,
			'jml_tiket' => $jml,
			'total_tarif' => $result,
		);
		$this->model->insertData('tiket_detail', $tiketdetail);

		$tiketrincian = array(
			'idx_tiket' => $idx,
			'idx' => str_replace("-", "", $this->uuid->uuid4()),
			'name' => $nama_tarif,
			'amount' => $row_tarif->tarif,
			'created_tiket' => date('Y-m-d H:i:s'),
		);
		$this->model->insertData('tiket_rincian', $tiketrincian);

		$insertTiket = [
			'idx_tiket' => $idx,
			'id_wisata' => $idx_wisata,
			'id_petugas' => '',
			'jenis_tiket' => 'Offline',
			'customer' => $this->request->getPost('nama_lengkap'),
			'telpcustomer' => $this->request->getPost('no_whatsapp'),
			'emailcustomer' => '',
			'nama_sapaan' => $this->request->getPost('nama_sapaan'),
			'alamat' => $this->request->getPost('alamat'),
			'no_whatsapp' => $this->request->getPost('no_whatsapp'),
			'no_plat' => $this->request->getPost('no_plat'),
			'jml_dewasa' => $this->request->getPost('jml_dewasa'),
			'jml_anak' => $this->request->getPost('jml_anak'),
			'undian' => $this->generate_undian(),
			'amount_tiket' => $result,
			'jumlah_tiket' => $jml,
			'tgl_tiket' => $tgltiket,
			'tgl_tiketout' => $tgltiketout,
			'datetime_tiket' => date('Y-m-d H:i:s'),
			'status_bayar' => 1,
			'created_at' => date('Y-m-d H:i:s'),
		];

		$this->model->insertData('tiket', $insertTiket);

		$jnsqr = 'tiket';
		$qrcode_data = base_url() . 'appuser/showQrCode/' . $insertTiket['idx_tiket'];
		$this->generate_qrcode($idx, $jnsqr, $qrcode_data, $insertTiket['undian'], $tgltiket, $this->request->getPost('no_plat'));

		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: Data berhasil di tambah", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to('tiket');
	}

	public function edittiket()
	{
		$idx['idx_tiket'] = $this->request->getPost('idx_tiket');
		$idx_wisata = $this->request->getPost('idx_wisata');
		foreach ($this->model->getTarifwisata($idx_wisata) as $row_tarif) {
			$nama_tarif = $row_tarif->nama_tarif;
			$id_tarif = $row_tarif->id_tarif;
		}

		$row_tarif = $this->model->getSelectedData('wisata_tarif', ['id_tarif' => $id_tarif, 'aktif' => 1])->getRow();

		$tgltiket = date('Y-m-d');
		$tgltiketout = date('Y-m-d');

		$jml = (int)$this->request->getPost('jml_dewasa') + (int)$this->request->getPost('jml_anak');
		$result = $jml * $row_tarif->tarif;

		$tiketdetail = array(
			'nama_tiket' => $nama_tarif,
			'tarif' => $row_tarif->tarif,
			'jml_tiket' => $jml,
			'total_tarif' => $result,
		);
		$this->model->updateData('tiket_detail', $tiketdetail, $idx);

		$tiketrincian = array(
			'name' => $nama_tarif,
			'amount' => $row_tarif->tarif,
			'created_tiket' => date('Y-m-d H:i:s'),
		);
		$this->model->updateData('tiket_rincian', $tiketrincian, $idx);

		$insertTiket = [
			'id_wisata' => $idx_wisata,
			'id_petugas' => '',
			'jenis_tiket' => 'Offline',
			'customer' => $this->request->getPost('nama_lengkap'),
			'telpcustomer' => $this->request->getPost('no_whatsapp'),
			'emailcustomer' => '',
			'nama_sapaan' => $this->request->getPost('nama_sapaan'),
			'alamat' => $this->request->getPost('alamat'),
			'no_whatsapp' => $this->request->getPost('no_whatsapp'),
			'no_plat' => $this->request->getPost('no_plat'),
			'jml_dewasa' => $this->request->getPost('jml_dewasa'),
			'jml_anak' => $this->request->getPost('jml_anak'),
			'undian' => $this->generate_undian(),
			'amount_tiket' => $result,
			'jumlah_tiket' => $jml,
			'tgl_tiket' => $tgltiket,
			'tgl_tiketout' => $tgltiketout,
			'datetime_tiket' => date('Y-m-d H:i:s'),
			'status_bayar' => 1,
			'created_at' => date('Y-m-d H:i:s'),
		];

		$this->model->updateData('tiket', $insertTiket, $idx);

		$jnsqr = 'tiket';
		$qrcode_data = base_url() . 'appuser/showQrCode/' . $idx['idx_tiket'];
		$this->generate_qrcode($idx['idx_tiket'], $jnsqr, $qrcode_data, $insertTiket['undian'], $tgltiket, $this->request->getPost('no_plat'));

		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: Data berhasil di tambah", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to('tiket');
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

	public function get_tabletiket()
	{
		$idk = $this->request->getUri()->getSegment(3);
		$db = db_connect();
		$builder = $db->table('tiket')
			->select('id_tiket, tgl_tiket, wisata.nama_wisata, tiket.customer, tiket.nama_sapaan, tiket.no_plat, SUM(tiket.jml_dewasa + tiket.jml_anak) AS jml_orang, tiket.telpcustomer')
			->join('wisata', 'tiket.id_wisata = wisata.id_wisata')
			->where('status_bayar', 1)
			->like('id_kategori', $idk, 'both')
			->groupBy('id_tiket');

		return DataTable::of($builder)
			->postQuery(function ($builder) {
				$builder->orderBy('id_tiket', 'desc');
			})
			->setSearchableColumns(['tgl_tiket', 'wisata.nama_wisata', 'tiket.customer', 'tiket.nama_sapaan', 'tiket.no_plat'])
			->add('action', function ($row) {
				$html = '<div class="d-inline-flex">';
				$html .= '<a href="tiket/lihat/' . $row->id_tiket . '" class="text-body" data-bs-popup="tooltip" title="Lihat"><i class="ph-eye"></i></a>';

				if ($row->customer == '-') {
					$html .= '&nbsp;<a href="#" data-bs-toggle="modal" data-bs-target="#edit-' . $row->id_tiket . '" class="text-body text-warning" data-bs-popup="tooltip" title="Edit"><i class="ph-pencil"></i></a>';
				}

				$html .= '</div>';
				return $html;
			})
			->format('tgl_tiket', function ($value, $meta) {
				return date('d-m-Y', strtotime($value));
			})
			->format('amount_tiket', function ($value, $meta) {
				return number_to_currency($value, 'IDR', 'id_ID', 0);
			})
			->hide('id_tiket')
			->addNumbering()
			->toJson();
	}

	public function pengunjung()
	{
		$idu = $this->session->get('id_user');
		if (session()->get('akses') == 1 || session()->get('akses') == 2 || session()->get('akses') == 3) {
			if ($this->admin || $this->opdesa) {
				$dt_wisata = $this->model->getAllWisata();
			} else if ($this->admwisata || $this->opwisata) {
				$dt_wisata = $this->model->getAllWisataUser($idu);
			}
			$data = [
				'title' => 'Data Pengunjung',
				'aktif_pengunjung' => 'active',
				'open_tiket' => 'nav-item-expanded nav-item-open',
				'collapse_tiket' => 'show',
				'header' => 'Tiket',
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
		if (session()->get('akses') == 1 || session()->get('akses') == 2 || session()->get('akses') == 3) {
			$wisata = implode("','", $this->request->getGet('wisata'));
			$awal = $this->request->getGet('awal');
			$akhir = $this->request->getGet('akhir');
			$data = [
				'dt_rekappengunjung' => $this->model->getRekapPengunjung($wisata, $awal, $akhir),
			];
			echo view('bo/tiket/v_ajax_rekappengunjung', $data);
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function pendapatan()
	{
		$idu = $this->session->get('id_user');
		if (session()->get('akses') == 1 || session()->get('akses') == 2 || session()->get('akses') == 3) {
			if ($this->admin || $this->opdesa) {
				$dt_wisata = $this->model->getAllWisata();
			} else if ($this->admwisata || $this->opwisata) {
				$dt_wisata = $this->model->getAllWisataUser($idu);
			}
			$data = [
				'title' => 'Data Pendapatan',
				'aktif_pendapatan' => 'active',
				'open_tiket' => 'nav-item-expanded nav-item-open',
				'collapse_tiket' => 'show',
				'header' => 'Tiket',
				'headertitle' => 'Data Pendapatan',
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

	public function get_rekappendapatan()
	{
		if (session()->get('akses') == 1 || session()->get('akses') == 2 || session()->get('akses') == 3) {
			$wisata = implode("','", $this->request->getGet('wisata'));
			$awal = $this->request->getGet('awal');
			$akhir = $this->request->getGet('akhir');
			$data = [
				'dt_rekappendapatan' => $this->model->getRekapPendapatan($wisata, $awal, $akhir),
			];
			echo view('bo/tiket/v_ajax_rekappendapatan', $data);
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function pengunjungbackup()
	{
		if (session()->get('akses') == 1 || session()->get('akses') == 2 || session()->get('akses') == 3) {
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
			->filter(function ($builder, $request) {
				if ($request->tanggal)
					$builder->where('tgl_tiket', $request->tanggal);
			})
			->postQuery(function ($builder) {
				$builder->orderBy('id_tiket', 'desc');
			})
			->setSearchableColumns(['tgl_tiket', 'id_billing', 'nama_wisata'])
			->format('tgl_tiket', function ($value, $meta) {
				return date('d-m-Y', strtotime($value));
			})
			->hide('id_tiket')
			->addNumbering()
			->toJson();
	}

	public function lihat()
	{
		if (session()->get('akses') == 1 || session()->get('akses') == 2 || session()->get('akses') == 3) {
			$id = $this->request->getUri()->getSegment(3);
			$idx['id_tiket'] = $this->request->getUri()->getSegment(3);
			$dt_tiket = $this->model->getSelectedData('tiket', $idx)->getResult();
			foreach ($dt_tiket as $row) {
				$idxx['idx_tiket'] = $row->idx_tiket;
			}
			$data = [
				'title' => 'Data Tiket',
				'aktif_tiket' => 'active',
				'open_tiket' => 'nav-item-expanded nav-item-open',
				'collapse_tiket' => 'show',
				'header' => 'Tiket',
				'headertitle' => 'Data Tiket',
				'dt_tiket' => $this->model->getTiket($id),
				'dt_tiketdetail' => $this->model->getSelectedData('tiket_detail', $idxx)->getResult(),
				'dt_tiketrinci' => $this->model->getSelectedData('tiket_rincian', $idxx)->getResult(),
				'dt_tiketqris' => $this->model->getSelectedData('tiket_qris', $idxx)->getResult(),
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/tiket/v_tiket_lihat');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function cetakTiketLangsung()
	{
		$id = $this->request->getUri()->getSegment(3);

		$datatiket = array(
			'dt_tiket' => $this->model->getDataTiket($id),
		);
		echo view('app/cetak/cetak_kwitansi', $datatiket);
	}

	public function cetaketiket()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx = $this->request->getUri()->getSegment(4);
		$data = [
			'title' => "E-Tiket_" . $idx . ".pdf",
			'dt_tiket' => $this->model->getTiket($id),
			'dt_tiketdetail' => $this->model->getTiketDetail($idx),
		];
		$this->response->setHeader('Content-Type', 'application/pdf');
		echo view('bo/tiket/v_cetak_tiket', $data);
	}
}
