<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

/*
$routes->set404Override(static function () {
	$data=array(
		'title'=>'Error 404 Not Found',
	);
	echo view('bo/pages/v_auth_header',$data);
    echo view('bo/pages/v_error.php');
	echo view('bo/pages/v_auth_footer');
});
*/
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
// $routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
// BACKEND
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'authGuard']);
$routes->get('/loginbo', 'Auth::index');
$routes->post('/prosesloginbo', 'Auth::proseslogin');
$routes->get('/logout', 'Auth::logout');

// TIKET

$routes->group('/tiket', ['filter' => 'authGuard'], function ($routes) {
	$routes->get('', 'Tiket::index');
	$routes->post('tambahtiket', 'Tiket::tambahtiket');
	$routes->post('edittiket/(:segment)', 'Tiket::edittiket');
	$routes->get('get_tabletiket', 'Tiket::get_tabletiket');
	$routes->get('get_tabletiket/(:any)', 'Tiket::get_tabletiket');
	$routes->get('lihat/(:any)', 'Tiket::lihat');
	$routes->get('cetakTiketLangsung/(:segment)', 'Tiket::cetakTiketLangsung');
	$routes->get('cetaketiket/(:any)', 'Tiket::cetaketiket');
	$routes->get('pengunjung', 'Tiket::pengunjung');
	$routes->get('get_rekappengunjung', 'Tiket::get_rekappengunjung');
	$routes->get('get_tablepengunjung', 'Tiket::get_tablepengunjung');
	$routes->get('pendapatan', 'Tiket::pendapatan');
	$routes->get('get_rekappendapatan', 'Tiket::get_rekappendapatan');
});

// WISATA
$routes->group('/wisata', ['filter' => 'authGuard'], function ($routes) {
	$routes->get('', 'Wisata::index');
	$routes->get('tambah', 'Wisata::tambah');
	$routes->post('prosestambah', 'Wisata::prosestambah');
	$routes->get('lihat/(:any)', 'Wisata::lihat');
	$routes->get('edit/(:any)', 'Wisata::edit');
	$routes->post('prosesedit/(:any)', 'Wisata::prosesedit');
	$routes->get('hapus/(:any)', 'Wisata::hapus');
	$routes->get('hapusdeskripsi/(:any)', 'Wisata::hapusdeskripsi');
	$routes->get('operator', 'Wisata::operator');
	$routes->get('tambahoperator', 'Wisata::tambahoperator');
	$routes->post('prosestambahoperator', 'Wisata::prosestambahoperator');
	$routes->get('editoperator/(:any)', 'Wisata::editoperator');
	$routes->post('proseseditoperator/(:any)', 'Wisata::proseseditoperator');
	$routes->get('edituseroperator/(:any)', 'Wisata::edituseroperator');
	$routes->post('prosesedituseroperator/(:any)', 'Wisata::prosesedituseroperator');

	$routes->get('hapusoperator/(:any)', 'Wisata::hapusoperator');
	$routes->get('tambahpetugas/(:any)', 'Wisata::tambahpetugas');
	$routes->post('prosestambahpetugas/(:any)', 'Wisata::prosestambahpetugas');
	$routes->get('hapuspetugas', 'Wisata::hapuspetugas');
	//Del
	$routes->get('editpetugas/(:any)', 'Wisata::editpetugas');
	$routes->post('proseseditpetugas/(:any)', 'Wisata::proseseditpetugas');
	$routes->get('edituserpetugas/(:any)', 'Wisata::edituserpetugas');
	$routes->post('prosesedituserpetugas/(:any)', 'Wisata::prosesedituserpetugas');
	//Del
	$routes->get('tarif', 'Wisata::tarif');
	$routes->get('tambahtarif', 'Wisata::tambahtarif');
	$routes->post('prosestambahtarif', 'Wisata::prosestambahtarif');
	$routes->get('edittarif', 'Wisata::edittarif');
	$routes->post('prosesedittarif', 'Wisata::prosesedittarif');
	$routes->get('hapustarif', 'Wisata::hapustarif');
	$routes->post('tambahfoto', 'Wisata::tambahfoto');
	$routes->get('foto', 'Wisata::foto');
	$routes->get('statuswisata/(:any)', 'Wisata::statuswisata');
});

// LAPORAN

$routes->group('/laporan', ['filter' => 'authGuard'], function ($routes) {
	$routes->get('', 'Laporan::index');
	$routes->get('pengunjung', 'Laporan::pengunjung');
	$routes->get('get_rekappengunjung', 'Laporan::get_rekappengunjung');
	$routes->get('exportpengunjung', 'Laporan::exportpengunjung');
	$routes->get('get_tablepengunjung', 'Laporan:get_tablepengunjung');
	$routes->get('pendapatan', 'Laporan::pendapatan');
	$routes->get('get_rekappendapatan', 'Laporan::get_rekappendapatan');
	$routes->get('exportpendapatan', 'Laporan::exportpendapatan');
});

// API
$routes->group('api', ['namespace' => 'App\Controllers'], function ($routes) {
	$routes->get('', 'Api::index');
	$routes->post('paymentQr', 'Api::paymentQr');
});

// WEBHOOK
$routes->group('/webhook', function ($routes) {
	$routes->get('', 'Webhook::index');
	$routes->post('', 'Webhook::index');
});

// WA GATEWAY
$routes->group('/wagateway', ['filter' => 'authGuard'], function ($routes) {
	$routes->get('pesan', 'Wagateway::pesan');
	$routes->post('proseskirimpesan', 'Wagateway::proseskirimpesan');
	$routes->get('rekap', 'Wagateway::rekap');
	$routes->post('get_tablerekap', 'Wagateway::get_tablerekap');
	$routes->get('hapuspesan/(:any)', 'Wagateway::hapuspesan');
});

// MASTER
$routes->group('/master', ['filter' => 'authGuard'], function ($routes) {
	$routes->get('banner', 'Master::banner');
	$routes->get('tambahbanner', 'Master::tambahbanner');
	$routes->post('prosestambahbanner', 'Master::prosestambahbanner');
	$routes->get('editbanner/(:any)', 'Master::editbanner');
	$routes->post('proseseditbanner/(:any)', 'Master::proseseditbanner');
	$routes->get('hapusbanner/(:any)', 'Master::hapusbanner');
	$routes->get('filebanner/(:any)', 'Master::filebanner');

	$routes->get('kategori', 'Master::kategori');
	$routes->post('tambahkategori', 'Master::tambahkategori');
	$routes->post('editkategori/(:any)', 'Master::editkategori');
	$routes->get('hapuskategori/(:any)', 'Master::hapuskategori');

	$routes->get('jenis', 'Master::jenis');
	$routes->post('tambahjenis', 'Master::tambahjenis');
	$routes->post('editjenis/(:any)', 'Master::editjenis');
	$routes->get('hapusjenis/(:any)', 'Master::hapusjenis');

	$routes->get('administrator', 'Master::administrator');
	$routes->post('tambahadmin', 'Master::tambahadmin');
	$routes->post('editadmin/(:any)', 'Master::editadmin');
	$routes->get('hapusadmin/(:any)', 'Master::hapusadmin');

	$routes->get('operator', 'Master::operator');
	$routes->get('tambahoperator', 'Master::tambahoperator');
	$routes->post('prosestambahoperator', 'Master::prosestambahoperator');
	$routes->get('editoperator/(:any)', 'Master::editoperator');
	$routes->post('proseseditoperator/(:any)', 'Master::proseseditoperator');
	$routes->get('hapusoperator/(:any)', 'Master::hapusoperator');

	$routes->get('negara', 'Master::negara');
	$routes->post('tambahnegara', 'Master::tambahnegara');
	$routes->post('editnegara/(:any)', 'Master::editnegara');
	$routes->get('hapusnegara/(:any)', 'Master::hapusnegara');

	$routes->get('provinsi', 'Master::provinsi');
	$routes->post('tambahprovinsi', 'Master::tambahprovinsi');
	$routes->post('editprovinsi/(:any)', 'Master::editprovinsi');
	$routes->get('hapusprovinsi/(:any)', 'Master::hapusprovinsi');

	$routes->get('kabupaten', 'Master::kabupaten');
	$routes->post('tambahkabupaten', 'Master::tambahkabupaten');
	$routes->post('editkabupaten/(:any)', 'Master::editkabupaten');
	$routes->get('hapuskabupaten/(:any)', 'Master::hapuskabupaten');

	$routes->get('kecamatan', 'Master::kecamatan');
	$routes->post('tambahkecamatan', 'Master::tambahkecamatan');
	$routes->post('editkecamatan/(:any)', 'Master::editkecamatan');
	$routes->get('hapuskecamatan/(:any)', 'Master::hapuskecamatan');

	$routes->get('desa', 'Master::desa');
	$routes->post('tambahdesa', 'Master::tambahdesa');
	$routes->post('editdesa/(:any)', 'Master::editdesa');
	$routes->get('hapusdesa/(:any)', 'Master::hapusdesa');

	$routes->get('jenisor', 'Master::jenisor');
	$routes->post('tambahjenisor', 'Master::tambahjenisor');
	$routes->post('editjenisor/(:any)', 'Master::editjenisor');
	$routes->get('hapusjenisor/(:any)', 'Master::hapusjenisor');

	$routes->get('fasilitas', 'Master::fasilitas');
	$routes->post('tambahfasilitas', 'Master::tambahfasilitas');
	$routes->post('editfasilitas/(:any)', 'Master::editfasilitas');
	$routes->get('hapusfasilitas/(:any)', 'Master::hapusfasilitas');

	$routes->get('pejabat', 'Master::pejabat');
	$routes->post('tambahpejabat', 'Master::tambahpejabat');
	$routes->post('editpejabat/(:any)', 'Master::editpejabat');
	$routes->get('hapuspejabat/(:any)', 'Master::hapuspejabat');
	$routes->get('filettd/(:any)', 'Master::filettd');

	$routes->get('waserver', 'Master::waserver');
	$routes->post('tambahwaserver', 'Master::tambahwaserver');
	$routes->post('editwaserver/(:any)', 'Master::editwaserver');
	$routes->get('hapuswaserver/(:any)', 'Master::hapuswaserver');

	$routes->get('get_desa', 'Master::get_desa');
	$routes->get('get_jenis', 'Master::get_jenis');
	$routes->get('get_tarif', 'Master::get_tarif');
	$routes->get('get_cekusername', 'Master::get_cekusername');
	$routes->get('get_pedagang', 'Master::get_pedagang');
	$routes->get('get_datapedagang', 'Master::get_datapedagang');
	$routes->get('get_sisatagihanpedagang', 'Master::get_sisatagihanpedagang');
});

// SETTING

$routes->group('/setting', ['filter' => 'authGuard'], function ($routes) {
	$routes->get('', 'Setting::index');
	$routes->post('update/(:any)', 'Setting::update');
});

// USER
$routes->group('/user', ['filter' => 'authGuard'], function ($routes) {
	$routes->get('', 'User::index');
	$routes->get('profile', 'User::profile');
	$routes->post('editprofile/(:any)', 'User::editprofile');
	$routes->post('editkeamanan/(:any)', 'User::editkeamanan');
});

// APP
$routes->group('/apps', ['filter' => 'authGuardApp'], function ($routes) {
	$routes->get('', 'Apps::index');
	$routes->get('carabayar', 'Apps::carabayar');
	$routes->get('invoice', 'Apps::invoice');
	$routes->get('transaksi', 'Apps::transaksi');
	$routes->get('transaksidetail/(:any)', 'Apps::transaksidetail');
	$routes->get('profile', 'Apps::profile');
	$routes->post('prosesubahprofile', 'Apps::prosesubahprofile');
	$routes->post('prosesubahkeamanan', 'Apps::prosesubahkeamanan');
	$routes->get('cek_nowhatsapp', 'Apps::cek_nowhatsapp');
});

// APP ADMIN
$routes->group('/appadmin', ['filter' => 'authGuardApp'], function ($routes) {
	$routes->get('', 'Appadmin::index');
	$routes->get('foto', 'Appadmin::foto');
	$routes->get('splashscreen', 'Appadmin::splashscreen');
	$routes->get('tentang', 'Appadmin::tentang');
	$routes->get('otp', 'Appadmin::otp');
	$routes->get('rekap', 'Appadmin::rekap');
	$routes->get('tagihan', 'Appadmin::tagihan');
	$routes->get('tagihanpedagang', 'Appadmin::tagihanpedagang');
	$routes->get('get_tagihanpedagang', 'Appadmin::get_tagihanpedagang');
	$routes->get('metodepembayaran/(:any)', 'Appadmin::metodepembayaran');
	$routes->get('detailpembayaranqris/(:any)', 'Appadmin::detailpembayaranqris');
	$routes->get('detailpembayarantunai/(:any)', 'Appadmin::detailpembayarantunai');
	$routes->get('statuspembayaran/(:any)', 'Appadmin::statuspembayaran');
	$routes->get('prosesbayartunai/(:any)', 'Appadmin::prosesbayartunai');
	$routes->get('prosesbayarqris/(:any)', 'Appadmin::prosesbayarqris');
	$routes->get('qrcode', 'Appadmin::qrcode');

	$routes->get('cetakkwitansi/(:any)', 'Appadmin::cetakkwitansi');
	$routes->get('detailpembayaransebagian/(:any)', 'Appadmin::detailpembayaransebagian');
	$routes->post('prosespembayaransebagian/(:any)', 'Appadmin::prosespembayaransebagian');
	$routes->get('pembayaran', 'Appadmin::pembayaran');
	$routes->get('get_pembayaran', 'Appadmin::get_pembayaran');
	$routes->get('tambahtagihan', 'Appadmin::tambahtagihan');
	$routes->post('prosestambahtagihan', 'Appadmin::prosestambahtagihan');
	$routes->get('tagihantanggal', 'Appadmin::tagihantanggal');
	$routes->get('tagihanpending', 'Appadmin::tagihanpending');
	$routes->get('get_tagihanpending', 'Appadmin::get_tagihanpending');
	$routes->get('pendingpembayaran/(:any)', 'Appadmin::pendingpembayaran');
	$routes->get('aktivasitagihan/(:any)', 'Appadmin::aktivasitagihan');

	$routes->get('rekaptagihan/(:any)', 'Appadmin::rekaptagihan');
	$routes->post('prosesrekaptagihan', 'Appadmin::prosesrekaptagihan');
	$routes->get('cetak/(:any)', 'Appadmin::cetak');
	$routes->get('pasar', 'Appadmin::pasar');
	$routes->get('get_caripasar', 'Appadmin::get_caripasar');
	$routes->get('pedagang/(:any)', 'Appadmin::pedagang');
	$routes->get('get_caripedagang', 'Appadmin::get_caripedagang');
	$routes->get('lihatpedagang/(:any)', 'Appadmin::lihatpedagang');

	$routes->get('detailpembayaran', 'Appadmin::detailpembayaran');
	$routes->get('statuspembayaran', 'Appadmin::statuspembayaran');

	$routes->get('get_pedagang', 'Master::get_pedagang');
	$routes->get('get_datapedagang', 'Master::get_datapedagang');
	$routes->get('get_sisatagihanpedagang', 'Master::get_sisatagihanpedagang');

	//TIKET
	$routes->get('tiket', 'Appadmin::tiket');
	$routes->post('prosestiket', 'Appadmin::prosestiket');
	$routes->get('metodepembayaran', 'Appadmin::metodepembayaran');
	$routes->get('pengunjung', 'Appadmin::pengunjung');
	$routes->get('get_pengunjung', 'Appadmin::get_pengunjung');
	$routes->get('pendapatan', 'Appadmin::pendapatan');
	$routes->get('get_pendapatan', 'Appadmin::get_pendapatan');
	$routes->get('detailpembayaranqris', 'Appadmin::detailpembayaranqris');
	$routes->get('detailpembayarantunai', 'Appadmin::detailpembayarantunai');

	$routes->get('getDataThermal/(:segment)', 'Appadmin::getDataThermal');
});

$routes->group('/cetak', ['filter' => 'authGuardApp'], function ($routes) {
	$routes->get('kwitansitunai/(:any)', 'Cetak::kwitansitunai');
	$routes->get('qris/(:any)', 'Cetak::qris');
});


// HOME APP
$routes->group('/homeapp', function ($routes) {
	$routes->get('', 'Homeapp::index');
	$routes->get('splashscreen', 'Homeapp::splashscreen');
	$routes->get('login', 'Homeapp::login');
	$routes->post('loginapp', 'Homeapp::loginapp');
	$routes->get('logout', 'Homeapp::logout');
});

// LANDING PAGE (HOME)
$routes->get('/download/(:any)', 'Home::download');

$routes->group('home', function ($routes) {
	$routes->get('', 'Home::index');
	$routes->get('foto', 'Home::foto');
	$routes->get('banner/(:any)', 'Home::banner');
	$routes->get('lihat/(:any)', 'Home::lihat');
	$routes->get('checkout/(:any)', 'Home::checkout');
	$routes->post('prosescheckout/(:any)', 'Home::prosescheckout');
	$routes->get('verifyotp/(:any)', 'Home::verifyotp');
	$routes->post('prosesverifyotp/(:any)', 'Home::prosesverifyotp');
	$routes->get('checkoutbayar/(:any)', 'Home::checkoutbayar');
	$routes->get('qrcode', 'Home::qrcode');
	$routes->get('cekwhatsapp', 'Cronjob::cekwhatsapp');
	$routes->get('checkoutstatus/(:any)', 'Home::checkoutstatus');
	$routes->get('cekpembayaran', 'Home::cekpembayaran');
	$routes->get('cekhomestay', 'Home::cekhomestay');
	//tiket start
	$routes->get('tiket', 'Home::tiket');
	$routes->get('tiketlist', 'Home::tiketlist');
	$routes->get('tiketcekout', 'Home::tiketcekout');
	$routes->get('tiketotp', 'Home::tiketotp');
	$routes->get('tiketbayar', 'Home::tiketbayar');
	$routes->get('tiketsukses', 'Home::tiketsukses');
	//tiket end
	//homestay start
	$routes->get('homestay/(:any)', 'Home::homestay');
	$routes->get('homestaylist', 'Home::homestaylist');
	$routes->get('homestaycekout', 'Home::homestaycekout');
	$routes->get('homestayotp', 'Home::homestayotp');
	$routes->get('homestaybayar', 'Home::homestaybayar');
	$routes->get('homestaystatus', 'Home::homestaystatus');
	//homestay end
	//souvenir start
	$routes->get('souvenir', 'Home::souvenir');
	$routes->get('souvenirlist', 'Home::souvenirlist');
	$routes->get('souvenircekout', 'Home::souvenircekout');
	$routes->get('souvenirotp', 'Home::souvenirotp');
	$routes->get('souvenirbayar', 'Home::souvenirbayar');
	$routes->get('souvenirsukses', 'Home::souvenirsukses');
	//souvenir end
	//wisata start
	$routes->get('wisata', 'Home::wisata');
	$routes->get('wisatalist', 'Home::wisatalist');
	$routes->get('wisatacekout', 'Home::wisatacekout');
	$routes->get('wisataotp', 'Home::wisataotp');
	$routes->get('wisatabayar', 'Home::wisatabayar');
	$routes->get('wisatasukses', 'Home::wisatasukses');
	//wisata end
	$routes->get('tentang', 'Home::tentang');
	$routes->get('pelayananmobiledekstop', 'Home::pelayananmobiledekstop');
	$routes->post('prosespendaftaran', 'Home::prosespendaftaran');

	$routes->get('get_wisata', 'Home::get_wisata');
});

//CRONJOB
$routes->group('/cronjob', function ($routes) {
	$routes->get('cekwhatsappmassal', 'Cronjob::cekwhatsappmassal');
	$routes->get('cekwhatsapp', 'Cronjob::cekwhatsapp');
	$routes->get('kirimpesanblast', 'Cronjob::kirimpesanblast');
});

//PETA
$routes->get('/peta', 'Peta::index');

// AUTH USER
$routes->group('/authapp', function ($routes) {
	$routes->get('splash', 'AuthApp::splash');
	$routes->get('login', 'AuthApp::login');
	$routes->post('loginProcess', 'AuthApp::loginProcess');

	$routes->get('register', 'AuthApp::register');
	$routes->post('registerProcess', 'AuthApp::registerProcess');

	$routes->get('verification/(:segment)', 'AuthApp::verification');
	$routes->post('verificationProcess', 'AuthApp::verificationProcess');

	$routes->get('logout', 'AuthApp::logout');
});

// APP USER
$routes->get('/', 'Apps::index');
$routes->group('/appuser', function ($routes) {
	$routes->get('', 'Apps::index');
	$routes->get('lihat_event/(:segment)', 'Apps::lihat_event');
	$routes->get('lihat_merchandise/(:segment)', 'Apps::lihat_merchandise');
	$routes->get('lihat_campground/(:segment)', 'Apps::lihat_campground');
	$routes->get('checkout/(:segment)', 'Apps::checkout');
	$routes->post('prosescheckout/(:any)', 'Apps::prosescheckout');
	$routes->get('verifyotp/(:segment)', 'Apps::verifyotp');
	$routes->post('prosesverifyotp/(:segment)', 'Apps::prosesverifyotp');
	$routes->get('checkoutbayar/(:segment)', 'Apps::checkoutbayar');
	$routes->get('downloadQrcode/(:segment)', 'Apps::downloadQrcode');
	$routes->get('checkoutstatus/(:segment)', 'Apps::checkoutstatus');
	$routes->get('showQrCode/(:segment)', 'Apps::showQrCode');

	$routes->get('list', 'Apps::list');

	$routes->get('homestaylist', 'Apps::homestaylist');
	$routes->get('tiketlist', 'Apps::tiketlist');
	$routes->get('souvenirlist', 'Apps::souvenirlist');
	$routes->get('wisatalist', 'Apps::wisatalist');

	$routes->get('get_wisata', 'Apps::get_wisata');

	$routes->get('settingAccount', 'Apps::settingAccount');
	$routes->post('processSettingAccount', 'Apps::processSettingAccount');
});


/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
	require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
