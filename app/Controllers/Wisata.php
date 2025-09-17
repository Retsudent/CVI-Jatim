<?php

namespace App\Controllers;

use App\Models\Model_app;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Wisata extends BaseController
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
		$this->model = new Model_app;
		$this->request = \Config\Services::request();
		$this->uuid = new \Ramsey\Uuid\UuidFactory();

		$this->admin = session()->get('akses') == 1;
		$this->opdesa = session()->get('akses') == 2;
		$this->admwisata = session()->get('akses') == 3;
		$this->opwisata = session()->get('akses') == 4;

		helper(['form', 'url', 'number', 'security', 'filesystem']);
	}

	public function index()
	{
		$idu = $this->session->get('id_user');
		if ($this->admin || $this->opdesa || $this->admwisata || $this->opwisata) {
			if ($this->admin || $this->opdesa) {
				$dt_wisata = $this->model->getAllWisata();
			} else if ($this->admwisata || $this->opwisata) {
				$dt_wisata = $this->model->getAllWisataUser($idu);
			}
			$data = [
				'title' => 'Produk Wisata',
				'aktif_wisata' => 'active',
				'open_wisata' => 'nav-item-expanded nav-item-open',
				'collapse_wisata' => 'show',
				'header' => 'Wisata',
				'headertitle' => 'Produk Wisata',
				'dt_wisata' => $dt_wisata,
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/wisata/v_wisata');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function tambah()
	{
		if ($this->admin || $this->opdesa) {
			$data = [
				'title' => 'Tambah Wisata',
				'aktif_wisata' => 'active',
				'open_wisata' => 'nav-item-expanded nav-item-open',
				'collapse_wisata' => 'show',
				'header' => 'wisata',
				'headertitle' => 'Tambah wisata',
				'dt_kategori' => $this->model->getAllData('mkategori'),
				'dt_jenis' => $this->model->getAllData('mjenis'),
				'dt_fasilitas' => $this->model->getAllData('mfasilitas'),
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/wisata/v_wisata_tambah');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function prosestambah()
	{
		if ($this->admin || $this->opdesa) {
			$idwisata = str_replace("-", "", $this->uuid->uuid4());
			$idwisatax['id_wisata'] = $idwisata;
			$embedmaps = $this->request->getPost('embedmaps');
			if (!empty($embedmaps)) {
				$embed = base64_encode($embedmaps);
			} else {
				$embed = '';
			}
			$datawisata = [
				'id_wisata' => $idwisata,
				'id_kategori' => $this->request->getPost('kategori'),
				'id_jenis' => $this->request->getPost('jenis'),
				'tgl_mulai_pendaftaran' => $this->request->getPost('tgl_mulai_pendaftaran'),
				'tgl_akhir_pendaftaran' => $this->request->getPost('tgl_akhir_pendaftaran'),
				'tgl_event_mulai' => $this->request->getPost('tgl_event_mulai'),
				'tgl_event_selesai' => $this->request->getPost('tgl_event_selesai'),
				'nama_wisata' => $this->request->getPost('nama_wisata'),
				'deskripsi_wisata' => $this->request->getPost('deskripsi_wisata'),
				'cp_wisata' => $this->request->getPost('cp_wisata'),
				'email_wisata' => $this->request->getPost('email_wisata'),
				'operasional' => $this->request->getPost('operasional'),
				'lokasi_wisata' => $this->request->getPost('lokasi_wisata'),
				'embedmaps' => $embed,
				'merchantpan' => $this->request->getPost('merchantpan'),
				'merchanthashkey' => $this->request->getPost('merchanthashkey'),
				'terminaluser' => $this->request->getPost('terminaluser'),
				'storelabel' => $this->request->getPost('storelabel'),
				'created_at' => date("Y-m-d H:i:s"),
			];
			$this->model->insertData('wisata', $datawisata);

			if (!empty($this->request->getPost('fasilitas'))) {
				$length = count($this->request->getPost('fasilitas'));
				for ($i = 0; $i < $length; $i++) {
					$datafasilitas[$i] = array(
						'id_wisata' => $idwisata,
						'id_fasilitas' => $this->request->getPost('fasilitas')[$i],
					);
					$this->model->insertData('wisata_fasilitas', $datafasilitas[$i]);
				}
			}

			if (!empty($this->request->getPost('desk_label'))) {
				$lengthop = count($this->request->getPost('desk_label'));
				for ($i = 0; $i < $lengthop; $i++) {
					if (!empty($this->request->getPost('desk_label')[$i])) {
						$dataops[$i] = array(
							'id_wisata' => $idwisata,
							'desk_label' => $this->request->getPost('desk_label')[$i],
							'desk_keterangan' => $this->request->getPost('desk_keterangan')[$i],
						);
						$iddesk = $this->request->getPost('desk_id')[$i];
						$iddeskx['id_deskripsi'] = $this->request->getPost('desk_id')[$i];
						if (empty($iddesk)) {
							$this->model->insertData('wisata_deskripsi', $dataops[$i]);
						} else {
							$this->model->updateData('wisata_deskripsi', $dataops[$i], $iddeskx);
						}
					}
				}
			}

			if (!is_dir(WRITEPATH . 'files/img/' . $idwisata)) {
				mkdir(WRITEPATH . 'files/img/' . $idwisata, 0755, true);
			}

			$docupload = ['fotowisata', 'thumb_fotowisata'];
			foreach ($docupload as $i) {
				$fileupload = $this->request->getFile($i);
				if (!empty($fileupload)) {
					$validationRule = [
						$i => [
							'rules' => [
								'uploaded[' . $i . ']',
								'mime_in[' . $i . ',image/jpg,image/jpeg,image/bmp,image/png]',
								'is_image[' . $i . ']',
								'max_size[' . $i . ',2048]',
							],
						]
					];

					if (! $this->validate($validationRule)) {
						$this->session->setFlashdata('error', $this->validator->getErrors());
						return redirect()->back()->withInput();
					}

					$fileName = $fileupload->getRandomName();
					if ($fileupload->isValid() && ! $fileupload->hasMoved()) {
						$fileupload->move(WRITEPATH . 'files/img/' . $idwisata, $fileName);

						$docuploadfile[$i] = array(
							$i => $fileName,
						);
						$this->model->updateData('wisata', $docuploadfile[$i], $idwisatax);
					}
				} else {
					// No file was uploaded
				}
			}

			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil ditambahkan", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('wisata');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function edit()
	{
		if ($this->admin || $this->opdesa) {
			$id = $this->request->getUri()->getSegment(3);
			$idx['id_wisata'] = $this->request->getUri()->getSegment(3);
			$data = [
				'title' => 'Edit Wisata',
				'aktif_wisata' => 'active',
				'open_wisata' => 'nav-item-expanded nav-item-open',
				'collapse_wisata' => 'show',
				'header' => 'wisata',
				'headertitle' => 'Edit Wisata',
				'dt_fasilitas' => $this->model->getAllData('mfasilitas'),
				'dt_kategori' => $this->model->getAllData('mkategori'),
				'dt_jenis' => $this->model->getAllData('mjenis'),
				'dt_wisata' => $this->model->getDataWisata($id),
				'dt_fasilitaswisata' => $this->model->getFasilitasWisata($id),
				'dt_deskripsi' => $this->model->getSelectedData('wisata_deskripsi', $idx)->getResult(),
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/wisata/v_wisata_edit');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function foto()
	{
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

	public function prosesedit()
	{
		if ($this->admin || $this->opdesa) {
			$id =  $this->request->getPost('idx');
			$idx['id_wisata'] = $this->request->getPost('idx');
			$embedmaps = $this->request->getPost('embedmaps');
			if ($embedmaps != "") {
				$embed = base64_encode($embedmaps);
			} else {
				$row_wisata = $this->model->getSelectedData('wisata', $idx)->getRow();
				$embed = $row_wisata->embedmaps;
			}
			$datawisata = [
				'id_kategori' => $this->request->getPost('kategori'),
				'id_jenis' => $this->request->getPost('jenis'),
				'tgl_mulai_pendaftaran' => $this->request->getPost('tgl_mulai_pendaftaran'),
				'tgl_akhir_pendaftaran' => $this->request->getPost('tgl_akhir_pendaftaran'),
				'tgl_event_mulai' => $this->request->getPost('tgl_event_mulai'),
				'tgl_event_selesai' => $this->request->getPost('tgl_event_selesai'),
				'nama_wisata' => $this->request->getPost('nama_wisata'),
				'deskripsi_wisata' => $this->request->getPost('deskripsi_wisata'),
				'cp_wisata' => $this->request->getPost('cp_wisata'),
				'email_wisata' => $this->request->getPost('email_wisata'),
				'operasional' => $this->request->getPost('operasional'),
				'lokasi_wisata' => $this->request->getPost('lokasi_wisata'),
				'embedmaps' => $embed,
				'merchantpan' => $this->request->getPost('merchantpan'),
				'merchanthashkey' => $this->request->getPost('merchanthashkey'),
				'terminaluser' => $this->request->getPost('terminaluser'),
				'storelabel' => $this->request->getPost('storelabel'),
				'updated_at' => date("Y-m-d H:i:s"),
			];
			$this->model->updateData('wisata', $datawisata, $idx);

			if (!empty($this->request->getPost('fasilitas'))) {
				$length = count($this->request->getPost('fasilitas'));
				for ($i = 0; $i < $length; $i++) {
					$idf = $this->request->getPost('fasilitas')[$i];
					$cekfasilitas = $this->model->getCekFasilitasWisata($id, $idf);
					if ($cekfasilitas == 0) {
						$datafasilitas[$i] = array(
							'id_wisata' => $id,
							'id_fasilitas' => $this->request->getPost('fasilitas')[$i],
						);
						$this->model->insertData('wisata_fasilitas', $datafasilitas[$i]);
					}
				}
			}

			if (!empty($this->request->getPost('desk_label'))) {
				$lengthop = count($this->request->getPost('desk_label'));
				for ($i = 0; $i < $lengthop; $i++) {
					if (!empty($this->request->getPost('desk_label')[$i])) {
						$dataops[$i] = array(
							'id_wisata' => $id,
							'desk_label' => $this->request->getPost('desk_label')[$i],
							'desk_keterangan' => $this->request->getPost('desk_keterangan')[$i],
						);
						$iddesk = $this->request->getPost('desk_id')[$i];
						$iddeskx['id_deskripsi'] = $this->request->getPost('desk_id')[$i];
						if (empty($iddesk)) {
							$this->model->insertData('wisata_deskripsi', $dataops[$i]);
						} else {
							$this->model->updateData('wisata_deskripsi', $dataops[$i], $iddeskx);
						}
					}
				}
			}

			$docupload = ['fotowisata', 'thumb_fotowisata'];
			foreach ($docupload as $i) {
				$fileupload = $this->request->getFile($i);
				if (!empty($fileupload)) {
					$validationRule = [
						$i => [
							'rules' => [
								//'uploaded['.$i.']',
								'mime_in[' . $i . ',image/jpg,image/jpeg,image/bmp,image/png]',
								'is_image[' . $i . ']',
								'max_size[' . $i . ',2048]',
							],
						]
					];

					if (! $this->validate($validationRule)) {
						$this->session->setFlashdata('error', $this->validator->getErrors());
						return redirect()->back()->withInput();
					}

					$fileName = $fileupload->getRandomName();
					if ($fileupload->isValid() && ! $fileupload->hasMoved()) {
						$fileupload->move(WRITEPATH . 'files/img/' . $id, $fileName);

						$docuploadfile[$i] = array(
							$i => $fileName,
						);
						$this->model->updateData('wisata', $docuploadfile[$i], $idx);
					}
				} else {
					// No file was uploaded
				}
			}

			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil diubah", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('wisata');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function hapus()
	{
		if ($this->admin) {
			$idx['id_wisata'] = $this->request->getUri()->getSegment(3);
			$cekdata = $this->model->getSelectedData('tiket', $idx)->getNumRows();
			if ($cekdata == 0) {
				$this->model->deleteData('wisata', $idx);
				$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil dihapus", showConfirmButton: false, timer: 2000});;</script>');
			} else {
				$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Data wisata sudah digunakan, tidak dapat dihapus", showConfirmButton: false, timer: 2000});;</script>');
			}
			return redirect()->to('wisata');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function hapusdeskripsi()
	{
		if ($this->admin || $this->opdesa) {
			$id = $this->request->getUri()->getSegment(3);
			$idx['id_deskripsi'] = $this->request->getUri()->getSegment(3);
			$idr = $this->request->getUri()->getSegment(4);
			$this->model->deleteData('wisata_deskripsi', $idx);
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil dihapus", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('wisata/edit/' . $idr);
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function lihat()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_wisata'] = $this->request->getUri()->getSegment(3);
		$data = [
			'title' => 'Lihat Wisata',
			'aktif_wisata' => 'active',
			'open_wisata' => 'nav-item-expanded nav-item-open',
			'collapse_wisata' => 'show',
			'header' => 'wisata',
			'headertitle' => 'Lihat wisata',
			'dt_wisata' => $this->model->getDataWisata($id),
			'dt_petugas' => $this->model->getPetugasWisata($id),
			'dt_tarif' => $this->model->getTarifwisata($id),
			'dt_foto' => $this->model->getSelectedData('wisata_foto', $idx)->getResult(),
			'dt_fasilitas' => $this->model->getFasilitasWisata($id),
			'dt_deskripsi' => $this->model->getSelectedData('wisata_deskripsi', $idx)->getResult(),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/wisata/v_wisata_lihat');
		echo view('bo/pages/v_footer');
	}

	public function statuswisata()
	{
		if ($this->admin || $this->opdesa || $this->admwisata) {
			$id = $this->request->getUri()->getSegment(4);
			$idx['id_wisata'] = $this->request->getUri()->getSegment(4);
			$status = $this->request->getUri()->getSegment(3);
			$datawisata = [
				'aktif' => $status,
			];
			$this->model->updateData('wisata', $datawisata, $idx);
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Sukses", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('wisata/lihat/' . $id);
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function tambahfoto()
	{
		if ($this->admin || $this->opdesa || $this->admwisata) {
			$id = $this->request->getGet('id');
			$rdr = $this->request->getGet('rdr');

			$docupload = ['fotowisata'];
			foreach ($docupload as $i) {
				$fileupload = $this->request->getFile($i);
				if (!empty($fileupload)) {
					$validationRule = [
						$i => [
							'rules' => [
								'uploaded[' . $i . ']',
								'mime_in[' . $i . ',image/jpg,image/jpeg,image/bmp,image/png]',
								'is_image[' . $i . ']',
								'max_size[' . $i . ',2048]',
							],
						]
					];

					if (! $this->validate($validationRule)) {
						$this->session->setFlashdata('error', $this->validator->getErrors());
						return redirect()->back()->withInput();
					}

					$fileName = $fileupload->getRandomName();
					if ($fileupload->isValid() && ! $fileupload->hasMoved()) {
						$fileupload->move(WRITEPATH . 'files/img/' . $id, $fileName);

						$docuploadfile[$i] = array(
							'idx_foto' => str_replace("-", "", $this->uuid->uuid4()),
							'id_wisata' => $id,
							'nama_foto' => $fileName,
							//'size_foto' => $fileupload->getSizeByUnit(),
							//'format_foto' => $fileupload->guessExtension(),
						);
						$this->model->insertData('wisata_foto', $docuploadfile[$i]);
					}
				} else {
					// No file was uploaded
				}
			}

			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Foto berhasil ditambahkan", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to($rdr);
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function tambahpetugas()
	{
		if ($this->admin || $this->opdesa) {
			$id = $this->request->getUri()->getSegment(3);
			$idx['id_wisata'] = $this->request->getUri()->getSegment(3);
			$data = [
				'title' => 'Tambah Petugas',
				'aktif_wisata' => 'active',
				'open_wisata' => 'nav-item-expanded nav-item-open',
				'collapse_wisata' => 'show',
				'header' => 'wisata',
				'headertitle' => 'Tambah Petugas',
				'dt_wisata' => $this->model->getSelectedData('wisata', $idx)->getResult(),
				'dt_petugas' => $this->model->getAllOperatorWisata(),
				'idx' => $id,
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/wisata/v_petugas_tambah');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function prosestambahpetugas()
	{
		if ($this->admin || $this->opdesa) {
			$idw = $this->request->getPost('idx');
			$idwx['id_wisata'] = $this->request->getPost('idx');
			if (!empty($this->request->getPost('petugas'))) {
				$length = count($this->request->getPost('petugas'));
				for ($i = 0; $i < $length; $i++) {
					$idu = $this->request->getPost('petugas')[$i];
					$idux['id_user'] = $this->request->getPost('petugas')[$i];
					$this->model->deleteDataMulti('wisata_user', $idux, $idwx);
					$datauserwisata[$i] = array(
						'id_wisata' => $this->request->getPost('wisata'),
						'id_user' => $this->request->getPost('petugas')[$i],
					);
					$cekuserwisata = $this->model->getCekOperatorWisata($idu, $idw);
					if ($cekuserwisata == 0) {
						$this->model->insertData('wisata_user', $datauserwisata[$i]);
					}
				}
			}

			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil ditambahkan", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('wisata/lihat/' . $idw);
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function hapuspetugas()
	{
		if ($this->admin || $this->opdesa) {
			$rdr = $this->request->getGet('rdr');
			$idx['id_wisatauser'] = $this->request->getGet('id');
			$table = ['wisata_user'];
			$this->model->deleteData($table, $idx);

			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil dihapus", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to($rdr);
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function tarif()
	{
		$idu = $this->session->get('id_user');
		if ($this->admin || $this->opdesa) {
			$dt_tarif = $this->model->getAllTarif();
		} else if ($this->admwisata) {
			$dt_tarif = $this->model->getAllTarifUser($idu);
		}

		$data = [
			'title' => 'Data Tarif',
			'aktif_tariftiket' => 'active',
			'open_wisata' => 'nav-item-expanded nav-item-open',
			'collapse_wisata' => 'show',
			'header' => 'Wisata',
			'headertitle' => 'Data Tarif',
			'dt_tarif' => $dt_tarif,
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/wisata/v_tarif');
		echo view('bo/pages/v_footer');
	}

	public function tambahtarif()
	{
		if ($this->admin || $this->opdesa || $this->admwisata) {
			$idu = $this->session->get('id_user');
			if ($this->admin || $this->opdesa) {
				$dt_wisata = $this->model->getAllWisata();
			} else if ($this->admwisata || $this->opwisata) {
				$dt_wisata = $this->model->getAllWisataUser($idu);
			}

			$data = [
				'title' => 'Tambah Tarif',
				'aktif_tariftiket' => 'active',
				'open_wisata' => 'nav-item-expanded nav-item-open',
				'collapse_wisata' => 'show',
				'header' => 'wisata',
				'headertitle' => 'Tambah Tarif',
				'dt_wisata' => $dt_wisata,
				'rdr' => $this->request->getGet('rdr'),
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/wisata/v_tarif_tambah');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function prosestambahtarif()
	{
		$rdr = $this->request->getGet('rdr');
		$data = [
			'id_wisata' => $this->request->getPost('wisata'),
			'nama_tarif' => $this->request->getPost('nama_tarif'),
			'tarif' => $this->request->getPost('tarif'),
			'min_pax' => $this->request->getPost('min_pax'),
			'max_pax' => $this->request->getPost('max_pax'),
			'satuan_pax' => $this->request->getPost('satuan_pax'),
			'isdiskon' => $this->request->getPost('diskon'),
			'valdiskon' => $this->request->getPost('valdiskon'),
			'nominal_tarif' => $this->request->getPost('nominal_tarif'),
			'aktif' => 1,
		];
		$this->model->insertData('wisata_tarif', $data);
		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil ditambahkan", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to($rdr);
	}

	public function edittarif()
	{
		if ($this->admin || $this->opdesa || $this->admwisata) {
			$idwx['id_wisata'] = $this->request->getGet('idw');
			$idx['id_tarif'] = $this->request->getGet('id');
			$data = [
				'title' => 'Edit Tarif',
				'aktif_tariftiket' => 'active',
				'open_wisata' => 'nav-item-expanded nav-item-open',
				'collapse_wisata' => 'show',
				'header' => 'wisata',
				'headertitle' => 'Edit Tarif',
				'dt_wisata' => $this->model->getSelectedData('wisata', $idwx)->getResult(),
				'dt_tarif' => $this->model->getSelectedData('wisata_tarif', $idx)->getResult(),
				'rdr' => $this->request->getGet('rdr'),
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/wisata/v_tarif_edit');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function prosesedittarif()
	{
		$id = $this->request->getPost('idx');
		$idx['id_tarif'] = $this->request->getPost('idx');
		$rdr = $this->request->getGet('rdr');
		$data = [
			'nama_tarif' => $this->request->getPost('nama_tarif'),
			'tarif' => $this->request->getPost('tarif'),
			'min_pax' => $this->request->getPost('min_pax'),
			'max_pax' => $this->request->getPost('max_pax'),
			'satuan_pax' => $this->request->getPost('satuan_pax'),
			'isdiskon' => $this->request->getPost('diskon'),
			'valdiskon' => $this->request->getPost('valdiskon'),
			'nominal_tarif' => $this->request->getPost('nominal_tarif'),
		];
		$this->model->updateData('wisata_tarif', $data, $idx);
		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil diubah", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to($rdr);
	}


	public function hapustarif()
	{
		if ($this->admin || $this->opdesa || $this->admwisata) {
			$idx['id_tarif'] = $this->request->getGet('id');
			$rdr = $this->request->getGet('rdr');
			$this->model->deleteData('wisata_tarif', $idx);
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil dihapus", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to($rdr);
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function lihattarif()
	{
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_tarif'] = $this->request->getUri()->getSegment(3);
		$dttarif = $this->model->getDatatarif($id);

		$data = [
			'title' => 'Lihat tarif',
			'aktif_tarif' => 'active',
			'open_wisata' => 'nav-item-expanded nav-item-open',
			'collapse_wisata' => 'show',
			'header' => 'wisata',
			'headertitle' => 'Lihat tarif',
			'dt_tarif' => $dttarif,
			'dt_retribusi' => $this->model->getDatatarifTagihan($id),
		];
		echo view('bo/pages/v_header', $data);
		echo view('bo/wisata/v_tarif_lihat');
		echo view('bo/pages/v_footer');
	}

	public function operator()
	{
		$admin = $this->admin;
		$opdesa = $this->opdesa;
		$admwisata = $this->admwisata;
		$opwisata = $this->opwisata;

		if ($admin || $opdesa) {
			$id = $this->session->get('id_wisata');
			$idx['id_wisata'] = $this->session->get('id_wisata');
			if ($admin || $opdesa) {
				$dt_operator = $this->model->getAllOperatorWisata();
			}

			$data = [
				'title' => 'Data Operator Wisata',
				'aktif_operatorwisata' => 'active',
				'open_wisata' => 'nav-item-expanded nav-item-open',
				'collapse_wisata' => 'show',
				'header' => 'Wisata',
				'headertitle' => 'Data Operator Wisata',
				'dt_operator' => $dt_operator,
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/wisata/v_operator');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function tambahoperator()
	{
		if ($this->admin || $this->opdesa) {
			$data = [
				'title' => 'Tambah operator',
				'aktif_wisata' => 'active',
				'open_wisata' => 'nav-item-expanded nav-item-open',
				'collapse_wisata' => 'show',
				'header' => 'wisata',
				'headertitle' => 'Tambah operator',
				'dt_wisata' => $this->model->getAllData('wisata'),
				'dt_akses' => $this->model->getSelectedData('auth_akses', array('jenis_akses' => 'operator'))->getResult(),
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/wisata/v_operator_tambah');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function prosestambahoperator()
	{
		if ($this->admin || $this->opdesa) {
			$iduser = str_replace("-", "", $this->uuid->uuid4());
			$iduserx['id_user'] = $iduser;
			$dataoperator = [
				'id_petugas' => str_replace("-", "", $this->uuid->uuid4()),
				'id_user' => $iduser,
				'nik_petugas' => $this->request->getPost('nik'),
				'nama_petugas' => $this->request->getPost('nama'),
				'alamat_petugas' => $this->request->getPost('alamat'),
				'telp_petugas' => $this->request->getPost('telp'),
				'created_at' => date("Y-m-d H:i:s"),
				'aktif' => 1,
			];
			$datauser = [
				'id_user' => $iduser,
				'nama' => $this->request->getPost('nama'),
				'telp' => $this->request->getPost('telp'),
				'username' => $this->request->getPost('username'),
				'secret' => password_hash($this->request->getPost('password1'), PASSWORD_BCRYPT),
				'akses' => $this->request->getPost('akses'),
				'created_at' => date("Y-m-d H:i:s"),
			];
			$this->model->insertData('petugas', $dataoperator);
			$this->model->insertData('auth_user', $datauser);

			if (!empty($this->request->getPost('wisata'))) {
				$this->model->deleteData('wisata_user', $iduserx);
				$length = count($this->request->getPost('wisata'));
				for ($i = 0; $i < $length; $i++) {
					$idw = $this->request->getPost('wisata')[$i];
					$datauserwisata[$i] = array(
						'id_wisata' => $this->request->getPost('wisata')[$i],
						'id_user' => $iduser,
					);
					$cekuserwisata = $this->model->getCekOperatorWisata($iduser, $idw);
					if ($cekuserwisata == 0) {
						$this->model->insertData('wisata_user', $datauserwisata[$i]);
					}
				}
			}

			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil ditambahkan", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('wisata/operator');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function editoperator()
	{
		if ($this->admin || $this->opdesa) {
			$id = $this->request->getUri()->getSegment(3);
			$idx['id_user'] = $this->request->getUri()->getSegment(3);
			$data = [
				'title' => 'Edit Operator',
				'aktif_wisata' => 'active',
				'open_wisata' => 'nav-item-expanded nav-item-open',
				'collapse_wisata' => 'show',
				'header' => 'wisata',
				'headertitle' => 'Edit Operator',
				'dt_wisata' => $this->model->getAllData('wisata'),
				'dt_wisatauser' => $this->model->getDataWisataUser($id),
				'dt_akses' => $this->model->getSelectedData('auth_akses', array('jenis_akses' => 'operator'))->getResult(),
				'dt_operator' => $this->model->getDataOperator($id),
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/wisata/v_operator_edit');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function proseseditoperator()
	{
		$id = $this->request->getPost('idx');
		$idx['id_user'] = $this->request->getPost('idx');
		$dataoperator = [
			'nik_petugas' => $this->request->getPost('nik'),
			'nama_petugas' => $this->request->getPost('nama'),
			'alamat_petugas' => $this->request->getPost('alamat'),
			'telp_petugas' => $this->request->getPost('telp'),
			'updated_at' => date("Y-m-d H:i:s"),
		];
		$datauser = [
			'nama' => $this->request->getPost('nama'),
			'telp' => $this->request->getPost('telp'),
			'updated_at' => date("Y-m-d H:i:s"),
		];
		$this->model->updateData('petugas', $dataoperator, $idx);
		$this->model->updateData('auth_user', $datauser, $idx);

		if (!empty($this->request->getPost('wisata'))) {
			$this->model->deleteData('wisata_user', $idx);
			$length = count($this->request->getPost('wisata'));
			for ($i = 0; $i < $length; $i++) {
				$idw = $this->request->getPost('wisata')[$i];
				$datauserwisata[$i] = array(
					'id_wisata' => $this->request->getPost('wisata')[$i],
					'id_user' => $id,
				);
				$cekuserwisata = $this->model->getCekOperatorWisata($id, $idw);
				if ($cekuserwisata == 0) {
					$this->model->insertData('wisata_user', $datauserwisata[$i]);
				}
			}
		}
		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil diubah", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to('wisata/operator');
	}

	public function edituseroperator()
	{
		if ($this->admin || $this->opdesa) {
			$id = $this->request->getUri()->getSegment(3);
			$idx['id_user'] = $this->request->getUri()->getSegment(3);
			$data = [
				'title' => 'Edit User Operator',
				'aktif_operatorwisata' => 'active',
				'open_wisata' => 'nav-item-expanded nav-item-open',
				'collapse_wisata' => 'show',
				'header' => 'wisata',
				'headertitle' => 'Edit User Operator',
				'dt_akses' => $this->model->getSelectedData('auth_akses', array('jenis_akses' => 'operator'))->getResult(),
				'dt_operator' => $this->model->getDataOperator($id),
			];
			echo view('bo/pages/v_header', $data);
			echo view('bo/wisata/v_operator_edit_user');
			echo view('bo/pages/v_footer');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
	}

	public function prosesedituseroperator()
	{
		$idx['id_user'] = $this->request->getPost('idx');
		$idwisata = $this->request->getPost('wisata');
		$datauser = [
			'akses' => $this->request->getPost('akses'),
			'username' => $this->request->getPost('username'),
			'secret' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
			'updated_at' => date("Y-m-d H:i:s"),
		];
		$this->model->updateData('auth_user', $datauser, $idx);
		$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil diubah", showConfirmButton: false, timer: 2000});;</script>');
		return redirect()->to('wisata/operator');
	}

	public function hapusoperator()
	{
		if ($this->admin || $this->opdesa) {
			$idx['id_user'] = $this->request->getUri()->getSegment(3);
			$table = ['petugas', 'auth_user', 'wisata_user'];
			$this->model->deleteData($table, $idx);

			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "success", title: "Data berhasil dihapus", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('wisata/operator');
		} else {
			$this->session->setFlashdata('alert', '<script>Swal.fire({icon: "warning", title: "Anda tidak dapat mengakses menu ini", showConfirmButton: false, timer: 2000});;</script>');
			return redirect()->to('dashboard');
		}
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

	private function kirimnotifakun($type, $nama, $telp, $username, $password)
	{
		$setting = $this->model->getServerWa();
		foreach ($setting as $row) {
			$sender = $row->no_wa;
			$api = $row->api_wa;
			$server = $row->server_wa;
		}

		if (($telp != '') && ($telp != '-') && ($telp != '0')) {
			if ($type == 'add') {
				$typedata = 'dibuat';
			} else if ($type == 'edit') {
				$typedata = 'diperbarui';
			}
			$message = '*Dinas Lingkungan Hidup Kabupaten Tegal*' . PHP_EOL . '' . PHP_EOL . 'Pelanggan Yth. sdr/i *' . $nama . '*, ' . PHP_EOL . 'Akun Aplikasi Silansah (Sistem Retribusi Pelayanan Persampahan dan Kebersihan) anda telah ' . $typedata . ' dengan data berikut : ' . PHP_EOL . '' . PHP_EOL . 'Username : *' . $username . '*' . PHP_EOL . 'Password : *' . $password . '*' . PHP_EOL . '' . PHP_EOL . 'Harap simpan pesan ini serta jangan beritahukan username dan password anda kepada siapapun.' . PHP_EOL . '' . PHP_EOL . 'Terima kasih';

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
