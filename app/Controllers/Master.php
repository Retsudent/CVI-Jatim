<?php 

namespace App\Controllers;

use App\Models\Model_app;
class Master extends BaseController {
	protected $session;
	protected $model;
	protected $request;
	protected $uuid;
	public function __construct(){
		$this->session = session();
		$this->model = new Model_app;
		$this->request = \Config\Services::request();
		$this->uuid = new \Ramsey\Uuid\UuidFactory();
		
		helper(['number']);
	}
	
	public function banner(){
		$data=array(
			'title'=>'Banner',
			'aktif_banner'=>'active',
			'open_master'=>'nav-item-expanded nav-item-open',
			'collapse_master' => 'show',
			'header'=>'Master',
			'headertitle'=>'Banner Aplikasi',
			'dt_banner'=>$this->model->getAllBanner(),
		);
		echo view('bo/pages/v_header',$data);
		echo view('bo/master/v_master_banner');
		echo view('bo/pages/v_footer');
	}
	
	public function tambahbanner(){
		$data=array(
			'title'=>'Tambah Banner',
			'aktif_banner'=>'active',
			'open_master'=>'nav-item-expanded nav-item-open',
			'collapse_master' => 'show',
			'header'=>'Master',
			'headertitle'=>'Tambah Banner Aplikasi',
		);
		echo view('bo/pages/v_header',$data);
		echo view('bo/master/v_master_banner_tambah');
		echo view('bo/pages/v_footer');
	}
	
	public function prosestambahbanner(){
		$id = str_replace("-", "", $this->uuid->uuid4());
		$idx['id_banner'] = $id;
		
		$link = $this->request->getPost('link');
		if(!empty($link)){
			$linkvideo = base64_encode($link);
		} else {
			$linkvideo = '';
		}
			
		$data=array(
			'id_banner'=>$id,
			'jenis'=>$this->request->getPost('jenis'),
			'title'=>$this->request->getPost('title'),
			'subtitle'=>$this->request->getPost('subtitle'),
			'link'=>$linkvideo,
		);
		$this->model->insertData('mbanner',$data);
		
		if (!is_dir(WRITEPATH . 'files/imgbanner')) {
			mkdir(WRITEPATH . 'files/imgbanner', 0755, true);
		}
		
		$docupload = ['filebanner'];
		foreach($docupload as $i){
			$fileupload = $this->request->getFile($i);
			if (!empty($fileupload)) {
				$validationRule = [
					$i => [
						'rules' => [
							'uploaded['.$i.']',
							'mime_in['.$i.',image/jpg,image/jpeg,image/bmp,image/png]',
							'is_image['.$i.']',
							'max_size['.$i.',2048]',
						],
					]
				];
				
				if (! $this->validate($validationRule)) {
					$this->session->setFlashdata('error', $this->validator->getErrors());
					return redirect()->back()->withInput();
				}
				
				$fileName = $fileupload->getRandomName();
				if ( $fileupload->isValid() && ! $fileupload->hasMoved()) {
					$fileupload->move(WRITEPATH . 'files/imgbanner', $fileName);
					
					$imguploadfile[$i] = array(
						'filebanner' => $fileName,
						//'sizefile' => $fileupload->getSizeByUnit(),
						//'formatfile' => $fileupload->guessExtension(),
					);
					$this->model->updateData('mbanner', $imguploadfile[$i], $idx);				
				}
			} else {
				// No file was uploaded
			} 
		}
			
		return redirect()->to('master/banner');
	}
	
	public function editbanner(){
		$idx['id_banner'] = $this->request->getUri()->getSegment(3);
		$data=array(
			'title'=>'Edit Banner',
			'aktif_banner'=>'active',
			'open_master'=>'nav-item-expanded nav-item-open',
			'collapse_master' => 'show',
			'header'=>'Master',
			'headertitle'=>'Edit Banner Aplikasi',
			'dt_banner'=>$this->model->getSelectedData('mbanner',$idx)->getResult(),
		);
		echo view('bo/pages/v_header',$data);
		echo view('bo/master/v_master_banner_edit');
		echo view('bo/pages/v_footer');
	}
	
	public function proseseditbanner(){
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_banner'] = $this->request->getUri()->getSegment(3);
		
		$link = $this->request->getPost('link');
		if(!empty($link)){
			$linkvideo = base64_encode($link);
		} else {
			$linkvideo = '';
		}
			
		$data=array(
			'jenis'=>$this->request->getPost('jenis'),
			'title'=>$this->request->getPost('title'),
			'subtitle'=>$this->request->getPost('subtitle'),
			'link'=>$linkvideo,
		);
		$this->model->updateData('mbanner',$data,$idx);
		
		if (!is_dir(WRITEPATH . 'files/imgbanner')) {
			mkdir(WRITEPATH . 'files/imgbanner', 0755, true);
		}
		
		$docupload = ['filebanner'];
		foreach($docupload as $i){
			$fileupload = $this->request->getFile($i);
			if (!empty($fileupload)) {
				$validationRule = [
					$i => [
						'rules' => [
							//'uploaded['.$i.']',
							'mime_in['.$i.',image/jpg,image/jpeg,image/bmp,image/png]',
							'is_image['.$i.']',
							'max_size['.$i.',2048]',
						],
					]
				];
				
				if (! $this->validate($validationRule)) {
					$this->session->setFlashdata('error', $this->validator->getErrors());
					return redirect()->back()->withInput();
				}
				
				$fileName = $fileupload->getRandomName();
				if ( $fileupload->isValid() && ! $fileupload->hasMoved()) {
					$fileupload->move(WRITEPATH . 'files/imgbanner', $fileName);
					
					$imguploadfile[$i] = array(
						'filebanner' => $fileName,
						//'sizefile' => $fileupload->getSizeByUnit(),
						//'formatfile' => $fileupload->guessExtension(),
					);
					$this->model->updateData('mbanner', $imguploadfile[$i], $idx);				
				}
			} else {
				// No file was uploaded
			} 
		}
			
		return redirect()->to('master/banner');
	}
	
	public function hapusbanner(){
		$idx['id_banner'] = $this->request->getUri()->getSegment(3);
        $this->model->deleteData('mbanner',$idx);
        return redirect()->to('master/banner');
	}
	
	public function filebanner()
	{
		helper("filesystem");
		$path = WRITEPATH . 'files/imgbanner/';
		$filename = $this->request->getUri()->getSegment(3);

		$fullpath = $path . $filename;
		$file = new \CodeIgniter\Files\File($fullpath, true);
		$binary = readfile($fullpath);
		return $this->response
			->setHeader('Content-Type', $file->getMimeType())
			->setHeader('Content-disposition', 'inline; filename="' . $file->getBasename() . '"')
			->setStatusCode(200)
			->setBody($binary);
	}
	
	public function tarifretribusi(){
		$data=array(
			'title'=>'Tarif Retribusi',
			'aktif_tarifretribusi'=>'active',
			'open_master'=>'nav-item-expanded nav-item-open',
			'collapse_master' => 'show',
			'open_tarifretribusi'=>'nav-item-expanded nav-item-open',
			'collapse_tarifretribusi' => 'show',
			'header'=>'Master',
			'headertitle'=>'Tarif Retribusi',
			'dt_tarifretribusi'=>$this->model->getAllData('tbl_mtarif_retribusi'),
		);
		echo view('bo/pages/v_header',$data);
		echo view('bo/master/v_master_tarif_retribusi');
		echo view('bo/pages/v_footer');
	}
	
	public function tambahtarifretribusi(){
		$data=array(
			'jenis'=>$this->request->getPost('jenis'),
			'satuan'=>$this->request->getPost('satuan'),
			'mtarif_retribusi'=>$this->request->getPost('tarif'),
		);
		$this->model->insertData('tbl_mtarif_retribusi',$data);
		return redirect()->to('master/tarifretribusi');
	}
	
	public function edittarifretribusi(){
		$idx['id_tarif'] = $this->request->getUri()->getSegment(3);
		$data=array(
			'jenis'=>$this->request->getPost('jenis'),
			'satuan'=>$this->request->getPost('satuan'),
			'mtarif_retribusi'=>$this->request->getPost('tarif'),
		);
		$this->model->updateData('tbl_mtarif_retribusi',$data,$idx);
		return redirect()->to('master/tarifretribusi');
	}
	
	public function hapustarifretribusi(){
		$idx['id_tarif'] = $this->request->getUri()->getSegment(3);
        $this->model->deleteData('tbl_mtarif_retribusi',$idx);
        return redirect()->to('master/tarifretribusi');
	}
	
	public function kategori(){
		$data=array(
			'title'=>'Master Kategori',
			'aktif_kategoriwisata'=>'active',
			'open_master'=>'nav-item-expanded nav-item-open',
			'collapse_master' => 'show',
			'open_mprodukwisata'=>'nav-item-expanded nav-item-open',
			'collapse_mprodukwisata' => 'show',
			'header'=>'Master',
			'headertitle'=>'Kategori',
			'dt_kategori'=>$this->model->getAllData('mkategori'),
		);
		echo view('bo/pages/v_header',$data);
		echo view('bo/master/v_master_kategori');
		echo view('bo/pages/v_footer');
	}
	
	public function tambahkategori(){
		$data=array(
			'nama_kategori'=>$this->request->getPost('nama_kategori'),
		);
		$this->model->insertData('mkategori',$data);
		return redirect()->to('master/kategori');
	}
	
	public function editkategori(){
		$idx['id_kategori'] = $this->request->getUri()->getSegment(3);
		$data=array(
			'nama_kategori'=>$this->request->getPost('nama_kategori'),
		);
		$this->model->updateData('mkategori',$data,$idx);
		return redirect()->to('master/kategori');
	}
	
	public function hapuskategori(){
		$idx['id_kategori'] = $this->request->getUri()->getSegment(3);
        $this->model->deleteData('mkategori',$idx);
        return redirect()->to('master/kategori');
	}
	
	public function jenis(){
		$data=array(
			'title'=>'Master Jenis',
			'aktif_jeniswisata'=>'active',
			'open_master'=>'nav-item-expanded nav-item-open',
			'collapse_master' => 'show',
			'open_mprodukwisata'=>'nav-item-expanded nav-item-open',
			'collapse_mprodukwisata' => 'show',
			'header'=>'Master',
			'headertitle'=>'Jenis',
			'dt_jenis'=>$this->model->getAllData('mjenis'),
		);
		echo view('bo/pages/v_header',$data);
		echo view('bo/master/v_master_jenis');
		echo view('bo/pages/v_footer');
	}
	
	public function tambahjenis(){
		$data=array(
			'nama_jenis'=>$this->request->getPost('nama_jenis'),
		);
		$this->model->insertData('mjenis',$data);
		return redirect()->to('master/jenis');
	}
	
	public function editjenis(){
		$idx['id_jenis'] = $this->request->getUri()->getSegment(3);
		$data=array(
			'nama_jenis'=>$this->request->getPost('nama_jenis'),
		);
		$this->model->updateData('mjenis',$data,$idx);
		return redirect()->to('master/jenis');
	}
	
	public function hapusjenis(){
		$idx['id_jenis'] = $this->request->getUri()->getSegment(3);
        $this->model->deleteData('mjenis',$idx);
        return redirect()->to('master/jenis');
	}
	
	public function administrator(){
		$data=array(
			'title'=>'Administrator Sistem Pembayaran Desa Wisata Kare',
			'open_master'=>'nav-item-expanded nav-item-open',
			'collapse_master' => 'show',
			'open_user'=>'nav-item-expanded nav-item-open',
			'collapse_user' => 'show',
			'aktif_administrator'=>'active',
			'header'=>'Master',
			'headertitle'=>'Administrator',
			'dt_admin'=>$this->model->getSelectedData('auth_user',array('akses'=>1))->getResult(),
		);
		echo view('bo/pages/v_header',$data);
		echo view('bo/master/v_master_administrator');
		echo view('bo/pages/v_footer');
	}
	
	public function tambahadmin(){
		$user=array(
			'id_user'=>str_replace("-", "", $this->uuid->uuid4()),
			'username'=>$this->request->getPost('username'),
			'secret'=>password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
			'nama'=>$this->request->getPost('nama'),
			'telp'=>$this->request->getPost('telp'),
			'email'=>$this->request->getPost('email'),
			'akses'=>1,
		);
		$this->model->insertData('auth_user',$user);
		return redirect()->to('master/administrator');
	}
	
	public function editadmin(){
		$idx['id_user'] = $this->request->getUri()->getSegment(3);
		$user=array(
			'username'=>$this->request->getPost('username'),
			'secret'=>password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
			'nama'=>$this->request->getPost('nama'),
			'telp'=>$this->request->getPost('telp'),
			'email'=>$this->request->getPost('email'),
			'updated_at'=>date('Y-m-d H:i:s'),
		);
		$this->model->updateData('auth_user',$user,$idx);
		return redirect()->to('master/administrator');
	}
	
	public function hapusadmin(){
		$idx['id_user'] = $this->request->getUri()->getSegment(3);
        $this->model->deleteData('auth_user',$idx);
        return redirect()->to('master/administrator');
	}
	
	public function operator(){
		$data=array(
			'title'=>'Operator Sistem Pembayaran Desa Wisata Kare',
			'open_master'=>'nav-item-expanded nav-item-open',
			'collapse_master' => 'show',
			'open_user'=>'nav-item-expanded nav-item-open',
			'collapse_user' => 'show',
			'aktif_operator'=>'active',
			'header'=>'Master',
			'headertitle'=>'Operator',
			'dt_operator'=>$this->model->getAllOperator(),
			'dt_akses'=>$this->model->getAllData('auth_akses'),
		);
		echo view('bo/pages/v_header',$data);
		echo view('bo/master/v_master_operator');
		echo view('bo/pages/v_footer');
	}
	
	public function tambahoperator(){
		$data=array(
			'title'=>'Tambah Operator Sistem Pembayaran Desa Wisata Kare',
			'open_master'=>'nav-item-expanded nav-item-open',
			'collapse_master' => 'show',
			'open_user'=>'nav-item-expanded nav-item-open',
			'collapse_user' => 'show',
			'aktif_operator'=>'active',
			'header'=>'Master',
			'headertitle'=>'Tambah Operator',
			'dt_akses'=>$this->model->getAllData('auth_akses'),
		);
		echo view('bo/pages/v_header',$data);
		echo view('bo/master/v_master_operator_tambah');
		echo view('bo/pages/v_footer');
	}
	
	public function prosestambahoperator(){
		$user=array(
			'id_user'=>str_replace("-", "", $this->uuid->uuid4()),
			'username'=>$this->request->getPost('username'),
			'secret'=>password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
			'nama'=>$this->request->getPost('nama'),
			'telp'=>$this->request->getPost('telp'),
			'email'=>$this->request->getPost('email'),
			'akses'=>$this->request->getPost('akses'),
		);
		$this->model->insertData('auth_user',$user);
		return redirect()->to('master/operator');
	}
	
	public function editoperator(){
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_user'] = $this->request->getUri()->getSegment(3);
		$data=array(
			'title'=>'Edit Operator Sistem Pembayaran Desa Wisata Kare',
			'open_master'=>'nav-item-expanded nav-item-open',
			'collapse_master' => 'show',
			'open_user'=>'nav-item-expanded nav-item-open',
			'collapse_user' => 'show',
			'aktif_operator'=>'active',
			'header'=>'Master',
			'headertitle'=>'Edit Operator',
			'dt_operator'=>$this->model->getSelectedData('auth_user',$idx)->getResult(),
			'dt_akses'=>$this->model->getAllData('auth_akses'),
		);
		echo view('bo/pages/v_header',$data);
		echo view('bo/master/v_master_operator_edit');
		echo view('bo/pages/v_footer');
	}
	
	public function proseseditoperator(){
		$idx['id_user'] = $this->request->getPost('idx');
		$user=array(
			'username'=>$this->request->getPost('username'),
			'secret'=>password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
			'nama'=>$this->request->getPost('nama'),
			'telp'=>$this->request->getPost('telp'),
			'email'=>$this->request->getPost('email'),
			'akses'=>$this->request->getPost('akses'),
		);
		$this->model->updateData('auth_user',$user,$idx);
		return redirect()->to('master/operator');
	}
	
	public function hapusoperator(){
		$idx['id_user'] = $this->request->getUri()->getSegment(3);
        $this->model->deleteData('auth_user',$idx);
       return redirect()->to('master/operator');
	}
	
	public function petugas(){
		$data=array(
			'title'=>'Petugas Koordinator',
			'open_master'=>'nav-item-expanded nav-item-open',
			'open_user'=>'nav-item-expanded nav-item-open',
			'aktif_petugas'=>'active',
			'header'=>'Master',
			'headertitle'=>'Petugas Koordinator',
			'dt_petugas'=>$this->model->getSelectedData('auth_user',array('akses'=>3))->getResult(),
		);
		echo view('bo/pages/v_header',$data);
		echo view('bo/master/v_master_petugas');
		echo view('bo/pages/v_footer');
	}
	
	public function tambahpetugas(){
		$user=array(
			'id_user'=>round(microtime(true) * 1000),
			'username'=>$this->request->getPost('username'),
			'secret'=>password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
			'nama'=>$this->request->getPost('nama'),
			'telp'=>$this->request->getPost('telp'),
			'email'=>$this->request->getPost('email'),
			'akses'=>2,
		);
		$this->model->insertData('auth_user',$user);
		return redirect()->to('master/petugas');
	}
	
	public function editpetugas(){
		$idx['id_user'] = $this->request->getUri()->getSegment(3);
		$user=array(
			'username'=>$this->request->getPost('username'),
			'password'=>password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
			'nama'=>$this->request->getPost('nama'),
			'telp'=>$this->request->getPost('telp'),
			'email'=>$this->request->getPost('email'),
			'akses'=>2,
		);
		$this->model->updateData('auth_user',$user,$idx);
		return redirect()->to('master/petugas');
	}
	
	public function hapuspetugas(){
		$idx['id_user'] = $this->request->getUri()->getSegment(3);
        $this->model->deleteData('auth_user',$idx);
       return redirect()->to('master/petugas');
	}
	
	public function negara(){
		$data=array(
			'title'=>'Master Negara',
			'aktif_negara'=>'active',
			'open_wilayah'=>'nav-item-expanded nav-item-open',
			'collapse_wilayah' => 'show',
			'open_master'=>'nav-item-expanded nav-item-open',
			'collapse_master' => 'show',
			'header'=>'Master',
			'headertitle'=>'Data negara',
			'dt_negara'=>$this->model->getAllData('tbl_negara'),
		);
		echo view('bo/pages/v_header',$data);
		echo view('bo/master/v_master_negara');
		echo view('bo/pages/v_footer');
	}
	
	public function tambahnegara(){
		$data=array(
			'nama_negara'=>$this->request->getPost('negara'),
		);
		$this->model->insertData('tbl_negara',$data);
		return redirect()->to('master/negara');
	}
	
	public function editnegara(){
		$idx['id_negara'] = $this->request->getUri()->getSegment(3);
		$data=array(
			'nama_negara'=>$this->request->getPost('negara'),
		);
		$this->model->updateData('tbl_negara',$data,$idx);
		return redirect()->to('master/negara');
	}
	
	public function hapusnegara(){
		$idx['id_negara'] = $this->request->getUri()->getSegment(3);
        $this->model->deleteData('tbl_negara',$idx);
        return redirect()->to('master/negara');
	}
	
	public function provinsi(){
		$data=array(
			'title'=>'Master Provinsi',
			'aktif_provinsi'=>'active',
			'open_wilayah'=>'nav-item-expanded nav-item-open',
			'collapse_wilayah' => 'show',
			'open_master'=>'nav-item-expanded nav-item-open',
			'collapse_master' => 'show',
			'header'=>'Master',
			'headertitle'=>'Data Provinsi',
			'dt_provinsi'=>$this->model->getAllData('tbl_mprovinsi'),
		);
		echo view('bo/pages/v_header',$data);
		echo view('bo/master/v_master_provinsi');
		echo view('bo/pages/v_footer');
	}
	
	public function tambahprovinsi(){
		$data=array(
			'nama_provinsi'=>$this->request->getPost('provinsi'),
		);
		$this->model->insertData('tbl_mprovinsi',$data);
		return redirect()->to('master/provinsi');
	}
	
	public function editprovinsi(){
		$idx['id_provinsi'] = $this->request->getUri()->getSegment(3);
		$data=array(
			'nama_provinsi'=>$this->request->getPost('provinsi'),
		);
		$this->model->updateData('tbl_provinsi',$data,$idx);
		return redirect()->to('master/provinsi');
	}
	
	public function hapusprovinsi(){
		$idx['id_provinsi'] = $this->request->getUri()->getSegment(3);
        $this->model->deleteData('tbl_provinsi',$idx);
        return redirect()->to('master/provinsi');
	}
	
	public function kabupaten(){
		$data=array(
			'title'=>'Master Kabupaten',
			'aktif_kabupaten'=>'active',
			'open_wilayah'=>'nav-item-expanded nav-item-open',
			'collapse_wilayah' => 'show',
			'open_master'=>'nav-item-expanded nav-item-open',
			'collapse_master' => 'show',
			'header'=>'Master',
			'headertitle'=>'Data kabupaten',
			'dt_provinsi'=>$this->model->getAllData('tbl_mprovinsi'),
			'dt_kabupaten'=>$this->model->getAllWilKabupaten(),
		);
		echo view('bo/pages/v_header',$data);
		echo view('bo/master/v_master_kabupaten');
		echo view('bo/pages/v_footer');
	}
	
	public function tambahkabupaten(){
		$data=array(
			'id_provinsi'=>$this->request->getPost('provinsi'),
			'nama_kabupaten'=>$this->request->getPost('kabupaten'),
		);
		$this->model->insertData('tbl_mkabupaten',$data);
		return redirect()->to('master/kabupaten');
	}
	
	public function editkabupaten(){
		$idx['id_kabupaten'] = $this->request->getUri()->getSegment(3);
		$data=array(
			'id_provinsi'=>$this->request->getPost('provinsi'),
			'nama_kabupaten'=>$this->request->getPost('kabupaten'),
		);
		$this->model->updateData('tbl_mkabupaten',$data,$idx);
		return redirect()->to('master/kabupaten');
	}
	
	public function hapuskabupaten(){
		$idx['id_kabupaten'] = $this->request->getUri()->getSegment(3);
        $this->model->deleteData('tbl_kabupaten',$idx);
        return redirect()->to('master/kabupaten');
	}
	
	public function kecamatan(){
		$dt_setting = $this->model->getAllData('tbl_setting');
		foreach($dt_setting as $row){
			$idk = $row->id_kabupaten;
		}
		$data=array(
			'title'=>'Master Kecamatan',
			'aktif_kecamatan'=>'active',
			'open_wilayah'=>'nav-item-expanded nav-item-open',
			'collapse_wilayah' => 'show',
			'open_master'=>'nav-item-expanded nav-item-open',
			'collapse_master' => 'show',
			'header'=>'Master',
			'headertitle'=>'Data kecamatan',
			'dt_kabupaten'=>$this->model->getSelectedData('tbl_mkabupaten',array('id_kabupaten'=>$idk))->getResult(),
			'dt_kecamatan'=>$this->model->getAllWilKecamatan($idk),
		);
		echo view('bo/pages/v_header',$data);
		echo view('bo/master/v_master_kecamatan');
		echo view('bo/pages/v_footer');
	}
	
	public function tambahkecamatan(){
		$data=array(
			'id_kabupaten'=>$this->request->getPost('kabupaten'),
			'nama_kecamatan'=>$this->request->getPost('kecamatan'),
		);
		$this->model->insertData('tbl_mkecamatan',$data);
		return redirect()->to('master/kecamatan');
	}
	
	public function editkecamatan(){
		$idx['id_kecamatan'] = $this->request->getUri()->getSegment(3);
		$data=array(
			'id_kabupaten'=>$this->request->getPost('kabupaten'),
			'nama_kecamatan'=>$this->request->getPost('kecamatan'),
		);
		$this->model->updateData('tbl_mkecamatan',$data,$idx);
		return redirect()->to('master/kecamatan');
	}
	
	public function hapuskecamatan(){
		$idx['id_kecamatan'] = $this->request->getUri()->getSegment(3);
        $this->model->deleteData('tbl_mkecamatan',$idx);
        return redirect()->to('master/kecamatan');
	}
	
	public function desa(){
		$dt_setting = $this->model->getAllData('tbl_setting');
		foreach($dt_setting as $row){
			$idk = $row->id_kabupaten;
		}
		$data=array(
			'title'=>'Master Kelurahan',
			'aktif_desa'=>'active',
			'open_wilayah'=>'nav-item-expanded nav-item-open',
			'collapse_wilayah' => 'show',
			'open_master'=>'nav-item-expanded nav-item-open',
			'collapse_master' => 'show',
			'header'=>'Master',
			'headertitle'=>'Data Kelurahan',
			'dt_kecamatan'=>$this->model->getSelectedData('tbl_mkecamatan',array('id_kabupaten'=>$idk))->getResult(),
			'dt_desa'=>$this->model->getAllWildesa($idk),
		);
		echo view('bo/pages/v_header',$data);
		echo view('bo/master/v_master_desa');
		echo view('bo/pages/v_footer');
	}
	
	public function tambahdesa(){
		$data=array(
			'id_kabupaten'=>$this->request->getPost('kabupaten'),
			'nama_desa'=>$this->request->getPost('desa'),
		);
		$this->model->insertData('tbl_mdesa',$data);
		return redirect()->to('master/desa');
	}
	
	public function editdesa(){
		$idx['id_desa'] = $this->request->getUri()->getSegment(3);
		$data=array(
			'id_kabupaten'=>$this->request->getPost('kabupaten'),
			'nama_desa'=>$this->request->getPost('desa'),
		);
		$this->model->updateData('tbl_mdesa',$data,$idx);
		return redirect()->to('master/desa');
	}
	
	public function hapusdesa(){
		$idx['id_desa'] = $this->request->getUri()->getSegment(3);
        $this->model->deleteData('tbl_mdesa',$idx);
        return redirect()->to('master/desa');
	}
	
	public function fasilitas(){
		$data=array(
			'title'=>'Master Fasilitas',
			'aktif_fasilitas'=>'active',
			'open_master'=>'nav-item-expanded nav-item-open',
			'collapse_master' => 'show',
			'header'=>'Master',
			'headertitle'=>'Fasilitas',
			'dt_fasilitas'=>$this->model->getAllData('mfasilitas'),
		);
		echo view('bo/pages/v_header',$data);
		echo view('bo/master/v_master_fasilitas');
		echo view('bo/pages/v_footer');
	}
	
	public function tambahfasilitas(){
		$data=array(
			'nama_fasilitas'=>$this->request->getPost('nama_fasilitas'),
			'icon'=>$this->request->getPost('icon'),
			'created_at'=>date('Y-m-d H:i:s'),
		);
		$this->model->insertData('mfasilitas',$data);
		return redirect()->to('master/fasilitas');
	}
	
	public function editfasilitas(){
		$idx['id_fasilitas'] = $this->request->getUri()->getSegment(3);
		$data=array(
			'nama_fasilitas'=>$this->request->getPost('nama_fasilitas'),
			'icon'=>$this->request->getPost('icon'),
			'updated_at'=>date('Y-m-d H:i:s'),
		);
		$this->model->updateData('mfasilitas',$data,$idx);
		return redirect()->to('master/fasilitas');
	}
	
	public function hapusfasilitas(){
		$idx['id_fasilitas'] = $this->request->getUri()->getSegment(3);
        $this->model->deleteData('mfasilitas',$idx);
        return redirect()->to('master/fasilitas');
	}
	
	
	public function pejabat(){
		$data=array(
			'title'=>'Data Pejabat',
			'open_master'=>'nav-item-expanded nav-item-open',
			'collapse_master' => 'show',
			'aktif_pejabat'=>'active',
			'header'=>'Master',
			'headertitle'=>'Data Pejabat',
			'dt_pejabat'=>$this->model->getAllData('tbl_pejabat'),
		);
		echo view('bo/pages/v_header',$data);
		echo view('bo/master/v_master_pejabat');
		echo view('bo/pages/v_footer');
	}
	
	public function tambahpejabat(){
		$data=array(
			'nip'=>$this->request->getPost('nip'),
			'nama_pejabat'=>$this->request->getPost('nama_pejabat'),
			'pangkat'=>$this->request->getPost('pangkat'),
			'jabatan'=>$this->request->getPost('jabatan'),
		);
		$this->model->insertData('tbl_pejabat',$data);
		return redirect()->to('master/pejabat');
	}
	
	public function editpejabat(){
		$id = $this->request->getUri()->getSegment(3);
		$idx['id_pejabat'] = $this->request->getUri()->getSegment(3);
		$data=array(
			'nip'=>$this->request->getPost('nip'),
			'nama_pejabat'=>$this->request->getPost('nama_pejabat'),
			'pangkat'=>$this->request->getPost('pangkat'),
			'jabatan'=>$this->request->getPost('jabatan'),
			'aktif'=>$this->request->getPost('status'),
		);
		$this->model->updateData('tbl_pejabat',$data,$idx);		
		
		if (!is_dir(WRITEPATH . 'files/ttd')) {
			mkdir(WRITEPATH . 'files/ttd', 0777, true);
		}
		
		$validationRule = [
			'file_ttd' => [
				'rules' => [
					'uploaded[file_ttd]',
					'is_image[file_ttd]',
					'mime_in[file_ttd,image/jpg,image/jpeg,image/bmp,image/png]',
					'max_size[file_ttd,10240]',
				],
			],
		];
		
		if (! $this->validate($validationRule)) {
			$this->session->setFlashdata('error', $this->validator->getErrors());
			return redirect()->back()->withInput();
		}

		$fileupload = $this->request->getFile('file_ttd');
		$fileName = $fileupload->getRandomName();
		
		if ( $fileupload->isValid() && ! $fileupload->hasMoved()) {
			$fileupload->move(WRITEPATH . 'files/ttd', $fileName);
			$filettd = array(
				'ttd' => $fileName,
				'ttd_format' => $fileupload->getClientExtension(),
			);
			$this->model->updateData('tbl_pejabat',$filettd,$idx);
		}
		
		return redirect()->to('master/pejabat');
	}
	
	public function filettd()
	{
		helper("filesystem");
		$path = WRITEPATH . 'files/ttd/';
		$filename = $this->request->getUri()->getSegment(3);

		$fullpath = $path . $filename;
		$file = new \CodeIgniter\Files\File($fullpath, true);
		$binary = readfile($fullpath);
		return $this->response
			->setHeader('Content-Type', $file->getMimeType())
			->setHeader('Content-disposition', 'inline; filename="' . $file->getBasename() . '"')
			->setStatusCode(200)
			->setBody($binary);
	}
	
	public function hapuspejabat(){
		$idx['id_pejabat'] = $this->request->getUri()->getSegment(3);
        $this->model->deleteData('tbl_pejabat',$idx);
        return redirect()->to('master/pejabat');
	}
	
	public function waserver(){
		$data=array(
			'title'=>'Master Server WhatsApp',
			'aktif_waserver'=>'active',
			'open_master'=>'nav-item-expanded nav-item-open',
			'collapse_master' => 'show',
			'header'=>'Master',
			'headertitle'=>'Data Server WhatsApp',
			'dt_waserver'=>$this->model->getAllData('tbl_wagateway_server'),
		);
		echo view('bo/pages/v_header',$data);
		echo view('bo/master/v_master_waserver');
		echo view('bo/pages/v_footer');
	}
	
	public function tambahwaserver(){
		$data=array(
			'server_wa'=>$this->request->getPost('server_wa'),
			'no_wa'=>$this->request->getPost('no_wa'),
			'api_wa'=>$this->request->getPost('api_wa'),
			'no_wa'=>$this->request->getPost('no_wa'),
			'aktif'=>1,
		);
		$this->model->insertData('tbl_wagateway_server',$data);
		return redirect()->to('master/waserver');
	}
	
	public function editwaserver(){
		$idx['id_server'] = $this->request->getUri()->getSegment(3);
		$data=array(
			'server_wa'=>$this->request->getPost('server_wa'),
			'no_wa'=>$this->request->getPost('no_wa'),
			'api_wa'=>$this->request->getPost('api_wa'),
			'aktif'=>$this->request->getPost('status'),
		);
		$this->model->updateData('tbl_wagateway_server',$data,$idx);
		return redirect()->to('master/waserver');
	}
	
	public function hapuswaserver(){
		$idx['id_server'] = $this->request->getUri()->getSegment(3);
        $this->model->deleteData('tbl_wagateway_server',$idx);
        return redirect()->to('master/waserver');
	}
	
	public function get_kecamatan(){
		$idx['id_kabupaten'] = $this->request->getGet('id');
		$kecamatan = $this->model->getSelectedData('tbl_mkecamatan',$idx)->getResult();
		echo json_encode($kecamatan);
	}
	
	public function get_desa(){
		$idx['id_kecamatan'] = $this->request->getGet('id');
		$desa = $this->model->getSelectedData('tbl_mdesa',$idx)->getResult();
		echo json_encode($desa);
	}
	
	public function get_jenis(){
		$idx['id_kategori'] = $this->request->getGet('id');
		$kategori = $this->model->getSelectedData('tbl_jenis',$idx)->getResult();
		echo json_encode($kategori);
	}
	
	public function get_tarif(){
		$idx['id_jenis'] = $this->request->getGet('id');
		$jenis = $this->model->getSelectedData('tbl_jenis',$idx)->getResult();
		echo json_encode($jenis);
	}
	
	public function get_cekusername(){
		$idx['username'] = $this->request->getGet('id');
		$user = $this->model->getSelectedData('auth_user',$idx)->getNumRows();
		echo json_encode($user);
	}
	
	public function get_pedagang(){
		$idx['id_pasar'] = $this->request->getGet('id');
		$pedagang = $this->model->getSelectedData('tbl_pedagang',$idx)->getResult();
		echo json_encode($pedagang);
	}
	
	public function get_datapedagang(){
		$idx['id_pedagang'] = $this->request->getGet('id');
		$pedagang = $this->model->getSelectedData('tbl_pedagang',$idx)->getResult();
		echo json_encode($pedagang);
	}
	
	public function get_sisatagihanpedagang(){
		$id = $this->request->getGet('id');
		$tagihan = $this->model->getSisaTagihanPedagang($id);
		echo json_encode($tagihan);
	}
}