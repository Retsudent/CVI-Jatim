<?php

namespace App\Models;

use CodeIgniter\Model;

class Model_app extends Model
{
	// BACK OFFICE

	private function romawi($mn)
	{
		$n = intval($mn);
		$rom = '';
		$rom_num = array(
			'X'  => 10,
			'X'  => 10,
			'IX' => 9,
			'V'  => 5,
			'IV' => 4,
			'I'  => 1
		);
		foreach ($rom_num as $roman => $nomor) {
			$match = intval($n / $nomor);
			$rom .= str_repeat($roman, $match);
			$n = $n % $nomor;
		}
		return $rom;
	}

	public function getKodeBilling($opd, $kdor, $kdp, $idp)
	{
		$q = $this->db->query("SELECT MAX(RIGHT(kode_billing,4)) AS kd_max FROM tbl_pedagang where id_pasar='$idp'");
		$kd = "";
		if ($q->getNumRows() > 0) {
			foreach ($q->getResult() as $k) {
				$tmp = ((int)$k->kd_max) + 1;
				$kd = sprintf("%04s", $tmp);
			}
		} else {
			$kd = "0001";
		}
		return $opd . '' . date('y') . '' . $kdor . '' . $kdp . '' . $kd;
	}

	public function getNoKwitansi($tgl)
	{
		$dt = date('d', strtotime($tgl));
		$mn = $this->romawi(date('m', strtotime($tgl)));
		$yr = date('Y', strtotime($tgl));
		$q = $this->db->query("SELECT MAX(LEFT(no_kwitansi,3)) AS kd_max FROM tbl_retribusi WHERE tgl_bayar='$tgl'");
		$kd = "";
		if ($q->getNumRows() > 0) {
			foreach ($q->getResult() as $k) {
				$tmp = ((int)$k->kd_max) + 1;
				$kd = sprintf("%03s", $tmp);
			}
		} else {
			$kd = "001";
		}
		return $kd . '/' . $dt . '/' . $mn . '/KW/' . $yr;
	}

	public function getNoKwitansiTunai($tgl)
	{
		$dt = date('d', strtotime($tgl));
		$mn = $this->romawi(date('m', strtotime($tgl)));
		$yr = date('Y', strtotime($tgl));
		$q = $this->db->query("SELECT MAX(LEFT(no_kwitansi,3)) AS kd_max FROM tbl_retribusi WHERE tgl_bayar='$tgl'");
		$kd = "";
		if ($q->getNumRows() > 0) {
			foreach ($q->getResult() as $k) {
				$tmp = ((int)$k->kd_max) + 1;
				$kd = sprintf("%03s", $tmp);
			}
		} else {
			$kd = "001";
		}
		return $kd . '/' . $dt . '/' . $mn . '/TUNAI/' . $yr;
	}


	// DASHBOARD

	function getAllPendapatan()
	{
		return $this->db->query("SELECT sum(jumlah_tiket) as jumlah_tiket, sum(amount_tiket) as amount_tiket from tiket where status_bayar='1'")->getResult();
	}

	// TIKET



	// WISATA

	function getAllWisata()
	{
		return $this->db->query("SELECT * FROM wisata a inner join mkategori b
		ON a.id_kategori=b.id_kategori inner join mjenis c
		ON a.id_jenis=c.id_jenis order by created_at desc")->getResult();
	}

	function getAllWisataUser($id)
	{
		return $this->db->query("SELECT * FROM wisata a inner join mkategori b
		ON a.id_kategori=b.id_kategori inner join mjenis c
		ON a.id_jenis=c.id_jenis inner join wisata_user d
		ON a.id_wisata=d.id_wisata where id_user='$id' order by created_at desc")->getResult();
	}

	function getDataWisata($id)
	{
		return $this->db->query("SELECT * FROM wisata a inner join mkategori b
		ON a.id_kategori=b.id_kategori inner join mjenis c
		ON a.id_jenis=c.id_jenis where id_wisata='$id'")->getResult();
	}

	function getFasilitasWisata($id)
	{
		return $this->db->query("SELECT * FROM wisata_fasilitas a inner join mfasilitas b
		ON a.id_fasilitas=b.id_fasilitas where id_wisata='$id'")->getResult();
	}

	function getCekFasilitasWisata($id, $idf)
	{
		return $this->db->query("SELECT id_wisata_fasilitas FROM wisata_fasilitas where id_wisata='$id' and id_fasilitas='$idf'")->getNumRows();
	}

	function getDataPetugas($id)
	{
		return $this->db->query("SELECT * FROM petugas a inner join auth_user b
		ON a.id_user=b.id_user inner join auth_akses c
		ON b.akses=c.id_akses where a.id_user='$id'")->getResult();
	}


	function getPetugasWisata($id)
	{
		return $this->db->query("SELECT * FROM wisata_user a inner join petugas b 
		ON a.id_user=b.id_user inner join auth_user c
		ON a.id_user=c.id_user inner join auth_akses d
		ON c.akses=d.id_akses where a.id_wisata='$id'")->getResult();
	}

	function getDataPetugasWisata($id)
	{
		return $this->db->query("SELECT * FROM petugas a inner join auth_user b
		ON a.id_user=b.id_user where a.id_wisata='$id'")->getResult();
	}

	function getAllTarif()
	{
		return $this->db->query("SELECT * FROM wisata_tarif a inner join wisata b
		ON a.id_wisata=b.id_wisata order by nama_wisata")->getResult();
	}

	function getAllTarifUser($id)
	{
		return $this->db->query("SELECT * FROM wisata_tarif a inner join wisata b
		ON a.id_wisata=b.id_wisata inner join wisata_user c
		ON a.id_wisata=c.id_wisata where id_user='$id' order by nama_wisata")->getResult();
	}

	function getTarifWisata($id)
	{
		return $this->db->query("SELECT * FROM wisata_tarif a inner join wisata b
		ON a.id_wisata=b.id_wisata where a.id_wisata='$id'")->getResult();
	}

	function getTarifWisataStart($id)
	{
		return $this->db->query("SELECT nama_tarif, min(nominal_tarif) as nominal_tarif FROM wisata_tarif where id_wisata='$id'")->getResult();
	}

	function getSumDataTiket($id)
	{
		return $this->db->query("SELECT sum(total_tarif) as amount_tiket, sum(jml_tiket) as jml_tiket from tiket_detail where idx_tiket='$id'")->getResult();
	}

	function getTiket($id)
	{
		return $this->db->query("SELECT * FROM tiket a inner join wisata b
		ON a.id_wisata=b.id_wisata inner join mkategori c
		ON b.id_kategori=c.id_kategori inner join mjenis d
		ON b.id_jenis=d.id_jenis left join petugas e
		ON a.id_petugas=e.id_petugas where a.id_tiket='$id'")->getResult();
	}

	function getTiketDetail($id)
	{
		return $this->db->query("SELECT * FROM tiket_detail a inner join tiket b 
		ON a.idx_tiket=b.idx_tiket inner join wisata c
		ON b.id_wisata=c.id_wisata inner join mkategori d 
		ON c.id_kategori=d.id_kategori where a.idx_tiket='$id'")->getResult();
	}

	function getDataTiket($id)
	{
		return $this->db->query("SELECT * FROM tiket a inner join wisata b
		ON a.id_wisata=b.id_wisata where a.idx_tiket='$id'")->getResult();
	}

	function getDataTiketOnline($id)
	{
		return $this->db->query("SELECT * FROM tiket a inner join wisata b
		ON a.id_wisata=b.id_wisata where a.idx_tiket='$id'")->getResult();
	}

	function getDataTiketQris($id)
	{
		return $this->db->query("SELECT * FROM tiket a inner join wisata b
		ON a.id_wisata=b.id_wisata inner join tiket_qris c
		ON a.idx_tiket=c.idx_tiket where a.idx_tiket='$id'")->getResult();
	}

	function getDataTiketQrisOnline($id)
	{
		return $this->db->query("SELECT * FROM tiket a inner join wisata b
		ON a.id_wisata=b.id_wisata inner join tiket_qris c
		ON a.idx_tiket=c.idx_tiket inner join mkategori d
		ON b.id_kategori=d.id_kategori inner join mjenis e
		ON b.id_jenis=e.id_jenis where a.idx_tiket='$id' and otpverifystatus='1'")->getResult();
	}

	function getStatusBayar($id)
	{
		return $this->db->query("SELECT idx_tiket, status_bayar FROM tiket where idx_tiket='$id'")->getResult();
	}

	public function getBilling()
	{
		$q = $this->db->query("SELECT MAX(RIGHT(id_billing,4)) AS kd_max FROM tiket WHERE DATE(datetime_tiket)=CURDATE()");
		$kd = "";
		if ($q->getNumRows() > 0) {
			foreach ($q->getResult() as $k) {
				$tmp = ((int)$k->kd_max) + 1;
				$kd = sprintf("%04s", $tmp);
			}
		} else {
			$kd = "0001";
		}
		return '3519' . date("ymd") . '' . $kd;
	}

	function getAjaxPengunjung($id, $tgl)
	{
		return $this->db->query("SELECT * FROM tiket where id_wisata='$id' and tgl_bayar='$tgl' and status_bayar='1'")->getResult();
	}

	function getAjaxPengunjungTotal($id, $tgl)
	{
		return $this->db->query("SELECT sum(jumlah_tiket) as jumlah_tiket, sum(amount_tiket) as amount_tiket FROM tiket where id_wisata='$id' and tgl_bayar='$tgl' and status_bayar='1'")->getResult();
	}

	function getAjaxPendapatan($id, $tgl)
	{
		return $this->db->query("SELECT * FROM tiket where id_wisata='$id' and tgl_bayar='$tgl' and status_bayar='1'")->getResult();
	}

	function getAjaxPendapatanMetode($id, $tgl)
	{
		return $this->db->query("SELECT metode_bayar, sum(amount_tiket) as amount_tiket FROM tiket where id_wisata='$id' and tgl_bayar='$tgl' and status_bayar='1' group by metode_bayar")->getResult();
	}

	function getAjaxPendapatanTotal($id, $tgl)
	{
		return $this->db->query("SELECT sum(jumlah_tiket) as jumlah_tiket, sum(amount_tiket) as amount_tiket FROM tiket where id_wisata='$id' and tgl_bayar='$tgl' and status_bayar='1'")->getResult();
	}

	function getAllOperatorWisata()
	{
		return $this->db->query("SELECT a.id_user, nama_petugas, telp_petugas, username, nama_akses, (SELECT GROUP_CONCAT(nama_wisata ORDER BY nama_wisata ASC SEPARATOR ', ') from wisata_user aa inner join wisata bb on aa.id_wisata=bb.id_wisata where aa.id_user=a.id_user) as nama_wisata FROM petugas a inner join auth_user b
		ON a.id_user=b.id_user inner join auth_akses c
		ON b.akses=c.id_akses")->getResult();
	}

	function getDataOperator($id)
	{
		return $this->db->query("SELECT * FROM petugas a inner join auth_user b
		ON a.id_user=b.id_user inner join auth_akses c
		ON b.akses=c.id_akses where a.id_user='$id'")->getResult();
	}

	function getDataWisataUser($id)
	{
		return $this->db->query("SELECT a.id_wisata, nama_wisata FROM wisata_user a inner join wisata b
		ON a.id_wisata=b.id_wisata where a.id_user='$id'")->getResult();
	}

	function getCekOperatorWisata($idu, $idw)
	{
		return $this->db->query("SELECT id_wisata from wisata_user where id_user='$idu' and id_wisata='$idw'")->getNumRows();
	}

	// TIKET

	function getRekapPengunjung($wisata, $awal, $akhir)
	{
		return $this->db->query("SELECT nama_wisata, tgl_tiket, tgl_bayar, jenis_tiket, customer, telpcustomer, jumlah_tiket From tiket a inner join wisata b
		on a.id_wisata=b.id_wisata where a.id_wisata in ('$wisata') and status_bayar='1' and tgl_tiket between '$awal' and '$akhir'")->getResult();
	}

	function getRekapPengunjungTotal($wisata, $awal, $akhir)
	{
		return $this->db->query("SELECT sum(jumlah_tiket) as total_tiket From tiket a inner join wisata b
		on a.id_wisata=b.id_wisata where a.id_wisata in ('$wisata') and status_bayar='1' and tgl_tiket between '$awal' and '$akhir'")->getResult();
	}

	function getRekapPendapatan($wisata, $awal, $akhir)
	{
		return $this->db->query("SELECT id_billing, nama_wisata, tgl_tiket, tgl_bayar, jenis_tiket, no_trx, customer, telpcustomer, jumlah_tiket, amount_tiket, metode_bayar From tiket a inner join wisata b
		on a.id_wisata=b.id_wisata where a.id_wisata in ('$wisata') and status_bayar='1' and tgl_tiket between '$awal' and '$akhir'")->getResult();
	}

	function getRekapPendapatanTotal($wisata, $awal, $akhir)
	{
		return $this->db->query("SELECT sum(amount_tiket) as total_amount From tiket a inner join wisata b
		on a.id_wisata=b.id_wisata where a.id_wisata in ('$wisata') and status_bayar='1' and tgl_tiket between '$awal' and '$akhir'")->getResult();
	}

	function getRekapPendapatanMetode($wisata, $awal, $akhir)
	{
		return $this->db->query("SELECT metode_bayar, sum(amount_tiket) as total_amount From tiket a inner join wisata b
		on a.id_wisata=b.id_wisata where a.id_wisata in ('$wisata') and status_bayar='1' and tgl_tiket between '$awal' and '$akhir' group by metode_bayar")->getResult();
	}

	// APP DASHBOARD

	function getAppPengunjungHari()
	{
		return $this->db->query("SELECT sum(jumlah_tiket) as jumlah_tiket, sum(amount_tiket) as amount_tiket from tiket where status_bayar='1' and tgl_bayar=CURDATE()")->getResult();
	}

	function getAppPengunjungBulan()
	{
		return $this->db->query("SELECT sum(jumlah_tiket) as jumlah_tiket, sum(amount_tiket) as amount_tiket from tiket where status_bayar='1' and month(tgl_bayar)=month(CURDATE()) and year(tgl_bayar)=year(CURDATE())")->getResult();
	}

	function getAppPengunjungTahun()
	{
		return $this->db->query("SELECT sum(jumlah_tiket) as jumlah_tiket, sum(amount_tiket) as amount_tiket from tiket where status_bayar='1' and year(tgl_bayar)=year(CURDATE())")->getResult();
	}

	// HOME LANDING

	function getCekHomestay($id, $tgl)
	{
		return $this->db->query("SELECT count(id_tiket) as book from tiket_rincian a inner join tiket b 
		on a.idx_tiket=b.idx_tiket where id_wisata='$id' and date_tiket='$tgl' and active_tiket='1'")->getResult();
	}

	function getHomeWisata()
	{
		return $this->db->query("SELECT * from wisata where id_kategori='1' order by rand() LIMIT 5")->getResult();
	}

	function getHomeHomestay()
	{
		return $this->db->query("SELECT * from wisata where id_kategori='2' order by rand() LIMIT 5")->getResult();
	}

	function getHomePaketwisata()
	{
		return $this->db->query("SELECT * from wisata where id_kategori='3' order by rand() LIMIT 5")->getResult();
	}

	function getHomeSouvenir()
	{
		return $this->db->query("SELECT * from wisata where id_kategori='4' order by rand() LIMIT 5")->getResult();
	}

	function getHomeBanner()
	{
		return $this->db->query("SELECT * from mbanner where jenis='Slider' order by rand() LIMIT 3")->getResult();
	}

	function getHomeHeaderPromo()
	{
		return $this->db->query("SELECT * from mbanner where jenis='Header Promo' order by rand() LIMIT 3")->getResult();
	}

	function getHomeFooterPromo()
	{
		return $this->db->query("SELECT * from mbanner where jenis='Footer Promo' order by rand() LIMIT 2")->getResult();
	}

	function getHomeVideo()
	{
		return $this->db->query("SELECT * from mbanner where jenis='Video' order by rand() LIMIT 3")->getResult();
	}

	function getListWisata($id)
	{
		return $this->db->query("SELECT * from wisata where id_kategori='$id' order by rand()")->getResult();
	}
	function getListWisataPagination($sampai, $dari, $id)
	{
		return $this->db->query("SELECT * from wisata where id_kategori='$id' order by nama_wisata ASC LIMIT $dari, $sampai")->getResult();
	}
	function getJumlahListWisata($id)
	{
		return $this->db->query("SELECT * from wisata where id_kategori='$id' order by rand()")->getNumRows();
	}

	function getCariListWisata($search, $id)
	{
		return $this->db->query("SELECT * from wisata where id_kategori='$id' and nama_wisata like '%$search%' order by rand()")->getResult();
	}

	// PASAR

	function getAllPasar()
	{
		return $this->db->query("SELECT *,(select count(id_pedagang) from tbl_pedagang where id_pasar=a.id_pasar) as jml_pedagang
		FROM tbl_pasar a inner join tbl_mkecamatan b
		ON a.id_kecamatan=b.id_kecamatan inner join tbl_mdesa c
		ON a.id_desa=c.id_desa order by created_at desc")->getResult();
	}

	function getDataPasar($id)
	{
		return $this->db->query("SELECT *,(select count(id_pedagang) from tbl_pedagang where id_pasar=a.id_pasar) as jml_pedagang
		FROM tbl_pasar a inner join tbl_mkecamatan b
		ON a.id_kecamatan=b.id_kecamatan inner join tbl_mdesa c
		ON a.id_desa=c.id_desa where id_pasar='$id'")->getResult();
	}

	function getDataPedagangPasar($id)
	{
		return $this->db->query("SELECT * FROM tbl_pedagang a inner join tbl_pasar b
		ON a.id_pasar=b.id_pasar where a.id_pasar='$id'")->getResult();
	}



	function getAllPedagang()
	{
		return $this->db->query("SELECT * FROM tbl_pedagang a inner join tbl_pasar b
		ON a.id_pasar=b.id_pasar order by a.created_at desc")->getResult();
	}

	function getAllPedagangUser($id)
	{
		return $this->db->query("SELECT * FROM tbl_pedagang a inner join tbl_pasar b
		ON a.id_pasar=b.id_pasar where a.id_pasar='$id' order by a.created_at desc")->getResult();
	}

	function getDataPedagang($id)
	{
		return $this->db->query("SELECT * FROM tbl_pedagang a inner join tbl_pasar b
		ON a.id_pasar=b.id_pasar where a.id_pedagang='$id'")->getResult();
	}




	function getCekTelpOjbekRetribusi()
	{
		return $this->db->query("SELECT id_pedagang, telp_or, telp_cek FROM tbl_pedagang where telp_cek='0' order by rand() LIMIT 30")->getResult();
		//return $this->db->query("SELECT id_pedagang, telp_or, telp_cek FROM tbl_pedagang")->getResult();
	}

	function getAllOjbekRetribusi()
	{
		return $this->db->query("SELECT id_pedagang, id_user, jenis_or, nama_or, alamat_or, nama_kecamatan, nama_desa, nama_koordinator, kode_billing, telp_or, telp_cek, tarif, total_tarif, a.aktif 
		FROM tbl_pedagang a left join tbl_mkecamatan b
		ON a.id_kecamatan=b.id_kecamatan left join tbl_mdesa c
		ON a.id_desa=c.id_desa left join tbl_koordinator d
		ON a.id_koordinator=d.id_koordinator order by a.created_at desc")->getResult();
	}

	function getDataObjekRetribusi($id)
	{
		return $this->db->query("SELECT id_pedagang, id_user, jenis_or, nama_or, alamat_or, telp_or, telp_cek, a.id_kecamatan, nama_kecamatan, a.id_desa, nama_desa, 
		foto_lokasi, a.id_koordinator, nama_koordinator, lat, lng, a.id_jenis, kelas, jenis, a.id_kategori, nama_kategori, no_kategori, kode_billing, tarif, ritase, total_tarif, a.aktif 
		FROM tbl_pedagang a left join tbl_mkecamatan b
		ON a.id_kecamatan=b.id_kecamatan left join tbl_mdesa c
		ON a.id_desa=c.id_desa left join tbl_kategori d
		ON a.id_kategori=d.id_kategori left join tbl_jenis e
		ON a.id_jenis=e.id_jenis left join tbl_koordinator f
		ON a.id_koordinator=f.id_koordinator where id_pedagang='$id'")->getResult();
	}

	function getObjekRetribusiAkun($id)
	{
		return $this->db->query("SELECT * FROM tbl_pedagang a INNER JOIN auth_user b
		ON a.id_user=b.id_user where a.id_user='$id'")->getResult();
	}

	function getDataRetribusiOR($id)
	{
		return $this->db->query("SELECT * from tbl_retribusi a inner join tbl_pedagang b 
		on a.id_pedagang=b.id_pedagang where a.id_pedagang='$id' order by tgl_tagihan desc")->getResult();
	}

	function getAllKoordinator()
	{
		return $this->db->query("SELECT *,(select count(id_koordinator) from tbl_pedagang where id_koordinator=a.id_koordinator) as jml_or
		FROM tbl_koordinator a order by created_at desc")->getResult();
	}

	function getDataKoordinator($id)
	{
		return $this->db->query("SELECT *,(select count(id_koordinator) from tbl_pedagang where id_koordinator=a.id_koordinator) as jml_or
		FROM tbl_koordinator a where id_koordinator='$id'")->getResult();
	}

	function getObjekRetribusiKoordinator($id)
	{
		return $this->db->query("SELECT id_pedagang, id_user, nama_or, alamat_or, nama_kecamatan, nama_desa, nama_koordinator, kode_billing, tarif, a.aktif 
		FROM tbl_pedagang a left join tbl_mkecamatan b
		ON a.id_kecamatan=b.id_kecamatan left join tbl_mdesa c
		ON a.id_desa=c.id_desa left join tbl_koordinator d
		ON a.id_koordinator=d.id_koordinator where a.id_koordinator='$id' order by a.created_at desc")->getResult();
	}

	function getRekapObjekRetribusi($jns, $koor, $kec, $kel, $kat, $status, $telpcek)
	{
		return $this->db->query("SELECT * FROM tbl_pedagang a left join tbl_mkecamatan b
		ON a.id_kecamatan=b.id_kecamatan left join tbl_mdesa c
		ON a.id_desa=c.id_desa left join tbl_kategori d
		ON a.id_kategori=d.id_kategori left join tbl_jenis e
		ON a.id_jenis=e.id_jenis left join tbl_koordinator f
		ON a.id_koordinator=f.id_koordinator where a.jenis_or like '$jns' and a.id_koordinator like '$koor' and a.id_kecamatan like '$kec' and a.id_desa like '$kel' and a.id_kategori like '$kat' and a.aktif like '$status' and a.telp_cek like '$telpcek'")->getResult();
	}

	function getAllPetaOR()
	{
		return $this->db->query("SELECT * FROM tbl_pedagang a left join tbl_mkecamatan b
		ON a.id_kecamatan=b.id_kecamatan left join tbl_mdesa c
		ON a.id_desa=c.id_desa where lat not in ('','-')")->getResult();
	}

	function getFilterPetaOR($jns, $kec, $kel, $kat)
	{
		return $this->db->query("SELECT * FROM tbl_pedagang a left join tbl_mkecamatan b
		ON a.id_kecamatan=b.id_kecamatan left join tbl_mdesa c
		ON a.id_desa=c.id_desa where lat not in ('','-') and a.aktif='1' and a.jenis_or like '$jns' AND a.id_kecamatan like '$kec' and a.id_desa like '$kel' and a.id_kategori like '$kat'")->getResult();
	}

	// LAPORAN

	function getLapPendHarian($awal, $akhir, $jnsor, $koor, $kec, $kel, $kat)
	{
		return $this->db->query("SELECT jenis_or, nama_koordinator, nama_or, alamat_or, nama_kecamatan, nama_desa, nama_kategori, kode_billing, tgl_tagihan, setoran, tgl_bayar, no_reff FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang left join tbl_mkecamatan c
		ON b.id_kecamatan=c.id_kecamatan left join tbl_mdesa d
		ON b.id_desa=d.id_desa left join tbl_kategori e
		ON b.id_kategori=e.id_kategori left join tbl_koordinator f
		ON b.id_koordinator=f.id_koordinator where status_bayar='1' and tgl_bayar BETWEEN '$awal' and '$akhir' and a.jenis_tagihan like '$jnsor' and b.id_koordinator like '$koor' and b.id_kecamatan like '$kec' and b.id_desa like '$kel' and b.id_kategori like '$kat'")->getResult();
	}

	function getLapPendBulanan($awal, $akhir, $jnsor, $koor, $kec, $kel, $kat)
	{
		return $this->db->query("SELECT tgl_bayar, count(setoran) as transaksi, sum(setoran) as retribusi FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where status_bayar='1' and tgl_bayar BETWEEN '$awal' and '$akhir' and a.jenis_tagihan like '$jnsor' and b.id_koordinator like '$koor' and b.id_kecamatan like '$kec' and b.id_desa like '$kel' and b.id_kategori like '$kat' group by date(tgl_bayar)")->getResult();
	}

	function getLapPendTahunan($awal, $akhir, $jnsor, $koor, $kec, $kel, $kat)
	{
		return $this->db->query("SELECT tgl_bayar, count(setoran) as transaksi, sum(setoran) as retribusi FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where status_bayar='1' and tgl_bayar BETWEEN '$awal' and '$akhir' and a.jenis_tagihan like '$jnsor' and b.id_koordinator like '$koor' and b.id_kecamatan like '$kec' and b.id_desa like '$kel' and b.id_kategori like '$kat' group by month(tgl_bayar)")->getResult();
	}

	function getLapPendTotal($awal, $akhir, $jnsor, $koor, $kec, $kel, $kat)
	{
		return $this->db->query("SELECT count(setoran) as transaksi, sum(setoran) as retribusi FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where status_bayar='1' and tgl_bayar BETWEEN '$awal' and '$akhir' and a.jenis_tagihan like '$jnsor' and b.id_koordinator like '$koor' and b.id_kecamatan like '$kec' and b.id_desa like '$kel' and b.id_kategori like '$kat'")->getResult();
	}

	function getDataTahunRekap()
	{
		return $this->db->query("SELECT tgl_bayar FROM tbl_retribusi where tgl_bayar IS NOT NULL group by year(tgl_bayar)")->getResult();
	}

	function getLapRekapDataObjekRetribusi($id, $th)
	{
		return $this->db->query("SELECT id_pedagang, nama_or, kode_billing FROM tbl_pedagang where id_koordinator like '$id' and created_at <='$th'")->getResult();
	}

	function getLapRekapSetoran($id, $tglset)
	{
		return $this->db->query("SELECT sum(setoran) as setoran FROM tbl_retribusi where id_pedagang='$id' AND month(tgl_bayar)=month('$tglset') AND year(tgl_bayar)=year('$tglset')")->getResult();
	}

	function getLapRekapTagihanTotal($id, $tgl)
	{
		return $this->db->query("SELECT sum(tagihan) as tagihan FROM tbl_retribusi where id_pedagang='$id' AND year(tgl_tagihan)=year('$tgl')")->getResult();
	}

	function getLapRekapSetoranTotal($id, $tgl)
	{
		return $this->db->query("SELECT sum(setoran) as setoran FROM tbl_retribusi where id_pedagang='$id' AND year(tgl_bayar)=year('$tgl')")->getResult();
	}

	function getLapRekapTagihanTotalKoor($idk, $tgl)
	{
		return $this->db->query("SELECT sum(tagihan) as tagihan FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where b.id_koordinator='$idk' AND year(tgl_tagihan)=year('$tgl')")->getResult();
	}

	function getLapRekapSetoranTotalKoor($idk, $tgl)
	{
		return $this->db->query("SELECT sum(setoran) as setoran FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where b.id_koordinator='$idk' AND year(tgl_bayar)=year('$tgl')")->getResult();
	}

	function getLapRekapSetoranBulan($idk, $tglset)
	{
		return $this->db->query("SELECT sum(setoran) as setoran FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where b.id_koordinator='$idk' AND month(tgl_bayar)=month('$tglset') AND year(tgl_bayar)=year('$tglset')")->getResult();
	}

	function getLapTglRetribusiDesa($awal, $akhir, $kec, $rekap)
	{
		return $this->db->query("SELECT tgl_bayar, sum(setoran) as setoran FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where b.id_kecamatan like '$kec' AND tgl_bayar BETWEEN '$awal' and '$akhir' group by $rekap(tgl_bayar)");
	}

	function getLapSetoranDesa($tgl, $ids, $rekap)
	{
		return $this->db->query("SELECT sum(setoran) as setoran FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where a.tgl_bayar='$tgl' and b.id_desa='$ids' group by $rekap(tgl_bayar)")->getResult();
	}

	function getLapSetoranDesaTotal($awal, $akhir, $ids)
	{
		return $this->db->query("SELECT sum(setoran) as setoran_total FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where b.id_desa= '$ids' and tgl_bayar BETWEEN '$awal' and '$akhir'")->getResult();
	}

	function getLapSetoranDesaTgl($tgl, $idk, $rekap)
	{
		return $this->db->query("SELECT sum(setoran) as setoran FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where a.tgl_bayar='$tgl' and b.id_kecamatan like '$idk' group by $rekap(tgl_bayar)")->getResult();
	}

	function getLapSetoranDesaTglTotal($awal, $akhir, $idk)
	{
		return $this->db->query("SELECT sum(setoran) as setoran_total FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where b.id_kecamatan like '$idk' and tgl_bayar BETWEEN '$awal' and '$akhir'")->getResult();
	}

	// RETRIBUSI

	function getCekNotifikasi()
	{
		return $this->db->query("SELECT * FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where notifikasi_tagihan='0'")->getResult();
	}

	function getAllTagihan()
	{
		return $this->db->query("SELECT a.id_pasar, nama_pasar, count(id_retribusi) as jml_tagihan, 
		(SELECT count(id_retribusi) from tbl_retribusi a where status_bayar='1') as jml_setoran,
		sum(tagihan) as total_tagihan, 
		(Select sum(tagihan) from tbl_retribusi a where status_bayar='3' and id_pasar=b.id_pasar) as total_tunai, 
		(Select sum(setoran) from tbl_retribusi a where status_bayar='1' and id_pasar=b.id_pasar) as total_setoran 
		FROM tbl_retribusi a inner join tbl_pasar b on a.id_pasar=b.id_pasar group by a.id_pasar")->getResult();
	}

	function getAllTagihanUser($id)
	{
		return $this->db->query("SELECT a.id_pasar, nama_pasar, count(id_retribusi) as jml_tagihan, 
		(SELECT count(id_retribusi) from tbl_retribusi a where status_bayar='1') as jml_setoran,
		sum(tagihan) as total_tagihan, 
		(Select sum(tagihan) from tbl_retribusi a where status_bayar='3' and id_pasar=b.id_pasar) as total_tunai, 
		(Select sum(setoran) from tbl_retribusi a where status_bayar='1' and id_pasar=b.id_pasar) as total_setoran 
		FROM tbl_retribusi a inner join tbl_pasar b on a.id_pasar=b.id_pasar where a.id_pasar='$id'")->getResult();
	}

	function getAllTagihanPasar($id)
	{
		return $this->db->query("SELECT a.id_pasar, nama_pasar, tgl_tagihan, sum(tagihan) as total_tagihan, 
		(Select sum(tagihan) from tbl_retribusi where status_bayar='3' and id_pasar=a.id_pasar and month(tgl_tagihan)=month(a.tgl_tagihan) and year(tgl_tagihan)=year(a.tgl_tagihan)) as total_tunai, 
		(Select sum(setoran) from tbl_retribusi where status_bayar='1' and id_pasar=a.id_pasar and month(tgl_tagihan)=month(a.tgl_tagihan) and year(tgl_tagihan)=year(a.tgl_tagihan)) as total_setoran 
		FROM tbl_retribusi a inner join tbl_pasar b on a.id_pasar=b.id_pasar where a.id_pasar='$id' group by month(tgl_tagihan), year(tgl_tagihan) order by tgl_tagihan desc")->getResult();
	}

	function getAllTagihanBulan($id, $tgl)
	{
		return $this->db->query("SELECT a.id_pasar, nama_pasar, tgl_tagihan, sum(tagihan) as total_tagihan, 
		(Select sum(tagihan) from tbl_retribusi where status_bayar='3' and id_pasar=a.id_pasar and tgl_tagihan=a.tgl_tagihan) as total_tunai, 
		(Select sum(setoran) from tbl_retribusi where status_bayar='1' and id_pasar=a.id_pasar and tgl_tagihan=a.tgl_tagihan) as total_setoran 
		FROM tbl_retribusi a inner join tbl_pasar b on a.id_pasar=b.id_pasar where a.id_pasar='$id' and month(tgl_tagihan)=month('$tgl') and year(tgl_tagihan)=year('$tgl') group by tgl_tagihan order by tgl_tagihan desc")->getResult();
	}

	function getAllTagihanHari($id, $tgl)
	{
		return $this->db->query("SELECT * FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where a.id_pasar='$id' and tgl_tagihan='$tgl'")->getResult();
	}

	function getTagihanLihat($id)
	{
		return $this->db->query("SELECT * FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where idx='$id'")->getResult();
	}

	function getTagihanData($id)
	{
		return $this->db->query("SELECT * FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where id_retribusi='$id' and status_bayar!='1'")->getResult();
	}

	function getTagihanEdit($id)
	{
		return $this->db->query("SELECT * FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where idx='$id' and status_bayar in('0','2')")->getResult();
	}

	function getDataPedagangTagihan($id)
	{
		return $this->db->query("SELECT * FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where a.id_pedagang='$id' order by tgl_tagihan desc")->getResult();
	}

	function getCetakSKRD($id)
	{
		return $this->db->query("SELECT * FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang inner join tbl_pasar c
		ON a.id_pasar=c.id_pasar inner join tbl_pejabat d
		ON a.pjb_dokumen=d.id_pejabat where idx='$id'")->getResult();
	}

	function getCetakKwitansi($id)
	{
		return $this->db->query("SELECT * FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang inner join tbl_pasar c
		ON a.id_pasar=c.id_pasar inner join tbl_pejabat d
		ON a.pjb_dokumen=d.id_pejabat where idx='$id' and status_bayar='1'")->getResult();
	}


	function getAllPenerimaan()
	{
		return $this->db->query("SELECT a.id_pasar, nama_pasar, sum(setoran) as retribusi, count(id_retribusi) as transaksi FROM tbl_retribusi a inner join tbl_pasar b
		ON a.id_pasar=b.id_pasar where status_bayar='1' group by a.id_pasar")->getResult();
	}

	function getAllPenerimaanUser($id)
	{
		return $this->db->query("SELECT a.id_pasar, nama_pasar, sum(setoran) as retribusi, count(id_retribusi) as transaksi FROM tbl_retribusi a inner join tbl_pasar b
		ON a.id_pasar=b.id_pasar where a.id_pasar='$id' and status_bayar='1'")->getResult();
	}

	function getAllPenerimaanPasar($id)
	{
		return $this->db->query("SELECT id_pasar, tgl_bayar as tanggal, sum(setoran) as retribusi, count(id_retribusi) as transaksi FROM tbl_retribusi 
		where id_pasar='$id' and status_bayar='1' group by year(tgl_bayar)")->getResult();
	}

	function getPenerimaanData($id, $type, $group, $date)
	{
		return $this->db->query("SELECT id_pasar, tgl_bayar as tanggal, sum(setoran) as retribusi, count(tgl_bayar) as transaksi FROM tbl_retribusi 
		where id_pasar='$id' and $type(tgl_bayar)=$type('$date') and year(tgl_bayar)=year('$date') and status_bayar='1' group by $group(tgl_bayar)")->getResult();
	}

	function getPenerimaanLihat($id, $date)
	{
		return $this->db->query("SELECT id_retribusi, idx, nama_lapak, nama_pedagang, id_billing, ket_tagihan, tgl_jth_tempo, tgl_tagihan, tgl_bayar, setoran, no_reff, tgl_reff from tbl_retribusi a inner join tbl_pedagang b 
		on a.id_pedagang=b.id_pedagang where a.id_pasar='$id' and status_bayar='1' and date(tgl_bayar)='$date' order by tgl_reff")->getResult();
	}

	function getAllPiutang()
	{
		return $this->db->query("SELECT a.id_pasar, nama_pasar, sum(tagihan) as total_tagihan, count(tgl_tagihan) as jml_tagihan FROM tbl_retribusi a inner join tbl_pasar b
		ON a.id_pasar=b.id_pasar where status_bayar='0' group by a.id_pasar")->getResult();
	}

	function getAllPiutangUser($id)
	{
		return $this->db->query("SELECT a.id_pasar, nama_pasar, sum(tagihan) as total_tagihan, count(tgl_tagihan) as jml_tagihan FROM tbl_retribusi a inner join tbl_pasar b
		ON a.id_pasar=b.id_pasar where a.id_pasar='$id' and status_bayar='0'")->getResult();
	}

	function getAllPiutangPedagang($id)
	{
		return $this->db->query("SELECT a.id_pedagang, nama_lapak, nama_pedagang, id_billing, sum(tagihan) as tagihan, count(tagihan) as jml_tagihan, (select GROUP_CONCAT(ket_tagihan ORDER BY tgl_tagihan ASC SEPARATOR ', ') 
		from tbl_retribusi where id_billing = a.id_billing and status_bayar='0') as ket_tagihan from tbl_retribusi a inner join tbl_pedagang b 
		on a.id_pedagang=b.id_pedagang where a.id_pasar='$id' and status_bayar='0' group by id_billing order by rand()")->getResult();
	}

	function getAllPiutangPedagangData($id)
	{
		return $this->db->query("SELECT idx, id_retribusi, a.id_pedagang, nama_lapak, nama_pedagang, id_billing, tagihan, tgl_tagihan, tgl_jth_tempo from tbl_retribusi a inner join tbl_pedagang b 
		on a.id_pedagang=b.id_pedagang where a.id_pedagang='$id' and status_bayar='0' order by id_retribusi desc")->getResult();
	}

	function getAllPiutangPasar($id)
	{
		return $this->db->query("SELECT id_pasar, tgl_tagihan as tanggal, sum(tagihan) as tagihan, count(id_retribusi) as jml_tagihan FROM tbl_retribusi 
		where id_pasar='$id' and status_bayar='0' group by year(tgl_tagihan)")->getResult();
	}

	function getAllPiutangData($id, $type, $group, $date)
	{
		return $this->db->query("SELECT id_pasar, tgl_tagihan as tanggal, sum(tagihan) as tagihan, count(id_retribusi) as jml_tagihan FROM tbl_retribusi
		where id_pasar='$id' and $type(tgl_tagihan)=$type('$date') and year(tgl_tagihan)=year('$date') and status_bayar='0' group by $group(tgl_tagihan)")->getResult();
	}

	function getPiutangLihat($id, $date)
	{
		return $this->db->query("SELECT id_retribusi, idx, nama_lapak, nama_pedagang, id_billing, tagihan, ket_tagihan, tgl_jth_tempo, tgl_tagihan from tbl_retribusi a inner join tbl_pedagang b 
		on a.id_pedagang=b.id_pedagang where a.id_pasar='$id' and status_bayar='0' and date(tgl_tagihan)='$date' order by rand()")->getResult();
	}

	function getSisaTagihanPedagang($id)
	{
		return $this->db->query("SELECT sum(tagihan) as tagihan from tbl_retribusi where id_pedagang='$id' and status_bayar='0'")->getResult();
	}

	function getTglTagihan($id, $jns)
	{
		return $this->db->query("SELECT * FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where a.jenis_tagihan like '$jns' and month(tgl_tagihan)=month('$id') and year(tgl_tagihan)=year('$id') order by status_bayar asc")->getResult();
	}

	function getTglTagihanUser($id, $idu)
	{
		return $this->db->query("SELECT * FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where id_user='$idu' and month(tgl_tagihan)=month('$id') and year(tgl_tagihan)=year('$id') order by status_bayar asc")->getResult();
	}

	function getLihatDataTagihan($id)
	{
		return $this->db->query("SELECT * FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where a.idx='$id'")->getResult();
	}

	function getGenAllTagihan($idpsr)
	{
		return $this->db->query("SELECT * FROM tbl_pedagang where id_pasar='$idpsr' and kode_billing!='' and tarif !='' AND aktif='1'")->getResult();
		//return $this->db->query("SELECT * FROM tbl_pedagang where id_pasar='$idpsr' and kode_billing!='' and tarif !='' AND aktif='1' order by rand() LIMIT 10")->getResult();
	}

	function getGenTagihanOjbekRetribusi($jns)
	{
		return $this->db->query("SELECT id_pedagang, id_user, alamat_or, nama_kecamatan, nama_desa, nama_koordinator, kode_billing, telp_or, telp_cek, tarif, jenis_or, a.aktif 
		FROM tbl_pedagang a left join tbl_mkecamatan b
		ON a.id_kecamatan=b.id_kecamatan left join tbl_mdesa c
		ON a.id_desa=c.id_desa left join tbl_koordinator d
		ON a.id_koordinator=d.id_koordinator where jenis_or='$jns' order by a.created_at desc")->getResult();
	}

	function getCekTagihan($idpdg, $tgltagihan)
	{
		return $this->db->query("SELECT * from tbl_retribusi where id_pedagang='$idpdg' and tgl_tagihan='$tgltagihan'")->getNumRows();
	}



	function getCetakKwitansiApp($id)
	{
		return $this->db->query("SELECT * FROM tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang inner join tbl_pejabat c
		ON a.pjb_kwitansi=c.id_pejabat where a.idx='$id'")->getResult();
	}





	function getPenerimaanKoordinator($date)
	{
		return $this->db->query("SELECT id_koordinator, nama_koordinator, (SELECT sum(setoran) from tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where b.id_koordinator=x.id_koordinator and status_bayar='1' and tgl_bayar='$date') as total_setoran,  (SELECT count(setoran) from tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where b.id_koordinator=x.id_koordinator and status_bayar='1' and tgl_bayar='$date') as jml_setoran FROM tbl_koordinator x group by x.id_koordinator order by total_setoran desc")->getResult();
	}

	function getPenerimaanKoordinatorDetail($id, $date)
	{
		return $this->db->query("SELECT id_retribusi, idx, nama_or, alamat_or, id_billing, ket_tagihan, tgl_jth_tempo, tgl_bayar, setoran, no_reff, tgl_reff from tbl_retribusi a inner join tbl_pedagang b 
		on a.id_pedagang=b.id_pedagang where id_koordinator='$id' and status_bayar='1' and date(tgl_bayar)='$date' order by tgl_reff")->getResult();
	}

	function getPiutangData($type, $group, $date)
	{
		return $this->db->query("SELECT tgl_tagihan as tanggal, sum(tagihan) as total_tagihan, count(tgl_tagihan) as jml_tagihan FROM tbl_retribusi 
		where $type(tgl_tagihan)=$type('$date') and year(tgl_tagihan)=year('$date') and status_bayar='0' group by $group(tgl_tagihan)")->getResult();
	}

	function getPiutangDetail($date)
	{
		return $this->db->query("SELECT nama_or, alamat_or, id_billing, tgl_jth_tempo, tgl_tagihan, tagihan from tbl_retribusi a inner join tbl_pedagang b 
		on a.id_pedagang=b.id_pedagang where status_bayar='0' and date(tgl_tagihan)='$date'")->getResult();
	}

	function getPiutangObjekRetribusi()
	{
		return $this->db->query("SELECT nama_or, alamat_or, id_billing, sum(tagihan) as tagihan, nama_koordinator, (select GROUP_CONCAT(ket_tagihan ORDER BY tgl_tagihan ASC SEPARATOR ', ') 
		from tbl_retribusi where id_billing = a.id_billing and status_bayar='0') as bulan_tagihan from tbl_retribusi a inner join tbl_pedagang b 
		on a.id_pedagang=b.id_pedagang inner join tbl_koordinator c
		ON b.id_koordinator=c.id_koordinator where status_bayar='0' group by id_billing order by tagihan")->getResult();
	}

	function getPiutangObjekRetribusiDetail($id)
	{
		return $this->db->query("SELECT * from tbl_retribusi a inner join tbl_pedagang b 
		on a.id_pedagang=b.id_pedagang where id_billing='$id' and status_bayar='0' order by tgl_tagihan desc")->getResult();
	}

	function getExportAllPenerimaan($group)
	{
		return $this->db->query("SELECT tgl_bayar as tanggal, sum(setoran) as retribusi, count(tgl_bayar) as transaksi FROM tbl_retribusi 
		where status_bayar='1' group by $group(tgl_bayar)")->getResult();
	}

	function getExportPenerimaanData($type, $group, $query)
	{
		return $this->db->query("SELECT tgl_bayar as tanggal, sum(setoran) as retribusi, count(tgl_bayar) as transaksi FROM tbl_retribusi 
		where $type(tgl_bayar)=$type('$query') and year(tgl_bayar)=year('$query') and status_bayar='1' group by $group(tgl_bayar)")->getResult();
	}

	function getExportPenerimaanDetail($date)
	{
		return $this->db->query("SELECT nama_or, alamat_or, id_billing, tgl_tagihan, tgl_bayar, setoran, ket_tagihan, no_reff, tgl_reff from tbl_retribusi a inner join tbl_pedagang b 
		on a.id_pedagang=b.id_pedagang where status_bayar='1' and date(tgl_bayar)='$date' order by tgl_reff")->getResult();
	}

	function getExportAllPiutang($group)
	{
		return $this->db->query("SELECT tgl_tagihan as tanggal, sum(tagihan) as total_tagihan, count(tgl_tagihan) as jml_tagihan FROM tbl_retribusi 
		where status_bayar='0' group by $group(tgl_bayar)")->getResult();
	}

	function getExportPiutangData($type, $group, $date)
	{
		return $this->db->query("SELECT tgl_tagihan as tanggal, sum(tagihan) as total_tagihan, count(tgl_tagihan) as jml_tagihan FROM tbl_retribusi 
		where $type(tgl_tagihan)=$type('$date') and year(tgl_tagihan)=year('$date') and status_bayar='0' group by $group(tgl_tagihan)")->getResult();
	}

	function getNotifikasiPiutangOR()
	{
		return $this->db->query("SELECT a.id_pedagang, nama_or, alamat_or, telp_or, telp_cek, id_billing, sum(tagihan) as tagihan, 
		(select GROUP_CONCAT(ket_tagihan ORDER BY tgl_tagihan ASC SEPARATOR ', ') from tbl_retribusi where id_billing = a.id_billing and status_bayar='0') as bulan_tagihan 
		from tbl_retribusi a inner join tbl_pedagang b on a.id_pedagang=b.id_pedagang where status_bayar='0' group by id_billing order by tagihan")->getResult();
	}

	function getTunggakanDetail($billing)
	{
		return $this->db->query("SELECT idx, no_dokumen, tgl_tagihan, tgl_jth_tempo, ket_tagihan, tagihan from tbl_retribusi where id_billing='$billing' and status_bayar='0' order by tgl_tagihan asc")->getResult();
	}

	function getRetKoor()
	{
		return $this->db->query("SELECT b.id_koordinator, nama_koordinator, sum(tagihan) as total_tagihan, count(tgl_tagihan) as jml_tagihan FROM tbl_retribusi a inner join tbl_pedagang b 
		ON a.id_pedagang=b.id_pedagang left join tbl_koordinator c 
		ON b.id_koordinator=c.id_koordinator where status_bayar='0' group by b.id_koordinator")->getResult();
	}

	function getRetKoorLihat($id)
	{
		return $this->db->query("SELECT a.id_pedagang, b.id_koordinator, nama_or, alamat_or, id_billing, sum(tagihan) as total_tagihan, (select GROUP_CONCAT(ket_tagihan ORDER BY tgl_tagihan ASC SEPARATOR ', ') 
		from tbl_retribusi where id_billing = a.id_billing and status_bayar='0') as bulan_tagihan from tbl_retribusi a inner join tbl_pedagang b 
		on a.id_pedagang=b.id_pedagang where status_bayar='0' and b.id_koordinator='$id' group by a.id_pedagang")->getResult();
	}

	function getRetKoorOR($id)
	{
		return $this->db->query("SELECT * from tbl_retribusi a inner join tbl_pedagang b 
		on a.id_pedagang=b.id_pedagang where a.id_pedagang='$id' and status_bayar='0' order by tgl_tagihan asc")->getResult();
	}

	function getAllVerifikasiTagihanDesa($sts)
	{
		return $this->db->query("SELECT * from tbl_retribusi a inner join tbl_retribusi_desa b 
		ON a.idx=b.idx inner join  tbl_pedagang c
		on a.id_pedagang=c.id_pedagang where a.status_bayar='0' and b.status='$sts' order by tgl_tagihan asc")->getResult();
	}

	function getDataTagihanDesa($id)
	{
		return $this->db->query("SELECT * from tbl_retribusi a inner join tbl_retribusi_desa b 
		ON a.idx=b.idx inner join  tbl_pedagang c
		on a.id_pedagang=c.id_pedagang where a.idx='$id'")->getResult();
	}

	//SURAT TEGURAN

	function getAllSuratTegurans()
	{
		return $this->db->query("SELECT *, sum(tagihan) as tagihan from tbl_surat a inner join tbl_surat_teguran b 
		on a.id_surat=b.id_surat inner join tbl_pedagang c
		ON a.id_pedagang=c.id_pedagang group by a.id_surat order by a.created_at DESC")->getResult();
	}

	function getAllSuratTeguran()
	{
		return $this->db->query("SELECT * from tbl_surat a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang order by a.created_at DESC")->getResult();
	}

	function getCetakTeguran($id)
	{
		return $this->db->query("SELECT * from tbl_surat a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang inner join tbl_pejabat c
		ON a.id_pejabat=c.id_pejabat where id_surat='$id'")->getResult();
	}

	function getAllVerifikasiTeguran()
	{
		return $this->db->query("SELECT * from tbl_surat a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where status='0' order by a.created_at DESC")->getResult();
	}

	function getDataVerifikasiTeguran($id)
	{
		return $this->db->query("SELECT * from tbl_surat a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where id_surat='$id' and status='0'")->getResult();
	}

	function getResendSuratTeguran()
	{
		return $this->db->query("SELECT * from tbl_surat a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where status='3' order by a.created_at DESC")->getResult();
	}

	// DASHBOARD

	function getDashRetTagihan()
	{
		return $this->db->query("SELECT sum(tagihan) as retribusi from tbl_retribusi where status_bayar='0'")->getResult();
	}

	function getDashRetSetoran()
	{
		return $this->db->query("SELECT sum(setoran) as retribusi from tbl_retribusi where status_bayar='1' and year(tgl_bayar)=year(CURDATE())")->getResult();
	}

	function getDashRetLunas()
	{
		return $this->db->query("SELECT setoran from tbl_retribusi where status_bayar='1' and year(tgl_bayar)=year(CURDATE())")->getNumRows();
	}

	function getDashTagToday()
	{
		return $this->db->query("SELECT setoran from tbl_retribusi where status_bayar='1' and tgl_bayar=CURDATE()")->getNumRows();
	}

	function getDashRetToday()
	{
		return $this->db->query("SELECT sum(setoran) as retribusi from tbl_retribusi where status_bayar='1' and tgl_bayar=CURDATE()")->getResult();
	}

	function getDashBelumUser($id)
	{
		return $this->db->query("SELECT tagihan from tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where id_user='$id' and status_bayar='0'")->getNumRows();
	}

	function getDashLunasUser($id)
	{
		return $this->db->query("SELECT tagihan from tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where id_user='$id' and status_bayar='1'")->getNumRows();
	}

	function getDashRetTagihanUser($id)
	{
		return $this->db->query("SELECT sum(tagihan) as retribusi from tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where id_user='$id' and status_bayar='0'")->getResult();
	}

	function getDashRetSetoranUser($id)
	{
		return $this->db->query("SELECT sum(tagihan) as retribusi from tbl_retribusi a inner join tbl_pedagang b
		ON a.id_pedagang=b.id_pedagang where id_user='$id' and status_bayar='1'")->getResult();
	}

	function getGrafikRetribusiHarian()
	{
		return $this->db->query("SELECT tgl_bayar, sum(setoran) as total_setoran from tbl_retribusi
		WHERE status_bayar='1' AND tgl_bayar BETWEEN DATE_SUB(NOW(), INTERVAL 30 DAY) AND NOW() group by tgl_bayar")->getResult();
	}

	function getGrafikRetribusiTahun()
	{
		return $this->db->query("SELECT tgl_bayar, sum(setoran) as total_setoran from tbl_retribusi
		WHERE status_bayar='1' AND year(tgl_bayar)=year(curdate()) group by month(tgl_bayar)")->getResult();
	}

	// WHATSAPP
	function getPenerimaPesan($penerima)
	{
		return $this->db->query("SELECT telp_or FROM tbl_pedagang where telp_cek='1' AND id_pedagang like '$penerima'")->getResult();
	}

	function getAllNotif()
	{
		return $this->db->query("SELECT * FROM tbl_wagateway where date_create BETWEEN DATE_SUB(NOW(), INTERVAL 365 DAY) AND NOW() order by id_wagateway desc")->getResult();
	}

	function getDataNotif()
	{
		return $this->db->query("SELECT * FROM tbl_wagateway where status_pesan='0' order by id_wagateway asc LIMIT 20")->getResult();
	}

	// MASTER

	function getAllTargetRetribusi()
	{
		return $this->db->query("SELECT * FROM tbl_mtarget_retribusi a inner join tbl_pasar b
		ON a.id_pasar=b.id_pasar")->getResult();
	}

	function getAllWilKabupaten()
	{
		return $this->db->query("SELECT * FROM tbl_mprovinsi a inner join tbl_mkabupaten b
		ON a.id_provinsi=b.id_provinsi")->getResult();
	}

	function getAllWilKecamatan($idk)
	{
		return $this->db->query("SELECT * FROM tbl_mkabupaten a inner join tbl_mkecamatan b
		ON a.id_kabupaten=b.id_kabupaten where b.id_kabupaten='$idk'")->getResult();
	}

	function getAllWilDesa($idk)
	{
		return $this->db->query("SELECT * FROM tbl_mdesa a inner join tbl_mkecamatan b
		ON a.id_kecamatan=b.id_kecamatan inner join tbl_mkabupaten c
		ON b.id_kabupaten=c.id_kabupaten where b.id_kabupaten='$idk'")->getResult();
	}

	function getDataDesaRandom($idk)
	{
		return $this->db->query("SELECT nama_desa FROM tbl_mdesa a inner join tbl_mkecamatan b
		ON a.id_kecamatan=b.id_kecamatan inner join tbl_mkabupaten c
		ON b.id_kabupaten=c.id_kabupaten where b.id_kabupaten='$idk' order by rand() limit 1")->getResult();
	}

	function getAllBanner()
	{
		return $this->db->query("SELECT * FROM mbanner order by jenis")->getResult();
	}

	function getTtdSKRD($jbt)
	{
		return $this->db->query("SELECT * FROM tbl_pejabat where jabatan='$jbt' and aktif='1'")->getResult();
	}

	function getServerWa()
	{
		return $this->db->query("SELECT * FROM tbl_wagateway_server where aktif='1' order by rand() limit 1")->getResult();
	}

	function getAllOperator()
	{
		return $this->db->query("SELECT * FROM auth_user a inner join auth_akses b
		ON a.akses=b.id_akses where akses in ('2','3','4','5')")->getResult();
	}

	// CRUD DATA
	public function getAllData($table)
	{
		$db = db_connect();
		$builder = $db->table($table);
		return $builder->get()->getResult();
	}

	public function getSelectedData($table, $data)
	{
		$db = db_connect();
		$builder = $db->table($table);
		$query = $builder->getWhere($data);
		return $query;
		//return $query->getResult();
	}

	function updateData($table, $data, $field_key)
	{
		$db = db_connect();
		$builder = $db->table($table);
		$builder->where($field_key, $field_key);
		$builder->update($data);
	}

	function deleteData($table, $data)
	{
		$db = db_connect();
		$builder = $db->table($table);
		$builder->where($data);
		$builder->delete();
	}

	function deleteDataMulti($table, $data1, $data2)
	{
		$db = db_connect();
		$builder = $db->table($table);
		$builder->where($data1);
		$builder->where($data2);
		$builder->delete();
	}

	function insertData($table, $data)
	{
		$db = db_connect();
		$builder = $db->table($table);
		$builder->insert($data);
	}

	function manualQuery($q)
	{
		return $this->db->query($q);
	}

	function CountData($table)
	{
		$db = db_connect();
		$builder = $db->table($table);
		return $builder->countAll($table);
	}

	function CountWhere($table, $data)
	{
		$db = db_connect();
		$builder = $db->table($table);
		$result = $builder->where($data)->get();
		$numRows = $result->getNumRows();
		return $numRows;
	}
}
