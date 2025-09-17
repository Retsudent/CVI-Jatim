<?php
class PDF extends \FPDF
{	
	function Cetak($dt_skrd){
		foreach($dt_skrd as $row){
			$this->setFont('Times','B',15);
			$this->setFillColor(255,255,255);
			$this->cell(20,0);
			$this->cell(160,7,'PEMERINTAH KOTA PEKALONGAN',0,0,'C');
			$this->ln();
			$this->setFont('Times','B',16);
			$this->cell(20,0);
			$this->cell(160,7,'DINAS PERDAGANGAN KOPERASI DAN UKM',0,0,'C');
			$this->ln();
			$this->setFont('Times','',11);
			$this->cell(20,0);
			$this->cell(160,6,'Jl. Majapahit No.9, Podosugih, Kec. Pekalongan Bar., Kota Pekalongan, Jawa Tengah 51111',0,0,'C');
			$this->ln();
			$this->SetLineWidth(0.7);
			$this->Line(200,35,10,35);
			$this->SetLineWidth(0.5);
			$this->Line(200,36,10,36);
			$this->Image('assets/bo/images/logo-kota-pekalongan.png',10,10,20,0,'PNG');
			$this->ln(10);
		
			$this->setFont('Times','B',12);
			$this->cell(190,5,'SURAT TAGIHAN RETRIBUSI',0,0,'C');
			$this->SetLineWidth(0.3);
			$this->Line(75,45,135,45);
			$this->ln();
			$this->setFont('Times','',12);
			$this->cell(190,5,'Nomor : '.$row->no_dokumen,0,0,'C');
			$this->ln(10);
			$this->cell(55,7,'Nama Retribusi',0,0,'L');
			$this->cell(5,7,':',0,0,'L');
			$this->cell(130,7,'Retribusi Pasar '.$row->nama_pasar,0,0,'L');
			$this->ln();
			$this->cell(55,7,'Nama Lapak',0,0,'L');
			$this->cell(5,7,':',0,0,'L');
			$this->cell(130,7,$row->nama_lapak,0,0,'L');
			$this->ln();
			$this->cell(55,7,'Nama Pedagang',0,0,'L');
			$this->cell(5,7,':',0,0,'L');
			$this->cell(130,7,$row->nama_pedagang,0,0,'L');
			$this->ln();
			$this->cell(55,7,'Alamat Pedagang',0,0,'L');
			$this->cell(5,7,':',0,0,'L');
			$this->Multicell(130,7,$row->alamat_pedagang,0,'J');
			$this->cell(55,7,'Tanggal Penetapan',0,0,'L');
			$this->cell(5,7,':',0,0,'L');
			$this->cell(130,7,strftime("%d %B %Y",strtotime($row->tgl_tagihan)),0,0,'L');
			$this->ln();
			$this->cell(55,7,'Tanggal Jatuh Tempo',0,0,'L');
			$this->cell(5,7,':',0,0,'L');
			$this->cell(130,7,strftime("%d %B %Y",strtotime($row->tgl_jth_tempo)),0,0,'L');	
			$this->ln(10);
			$this->cell(50,10,'KODE REKENING',1,0,'C');
			$this->cell(105,10,'NAMA RETRIBUSI',1,0,'C');
			$this->cell(35,10,'JUMLAH',1,0,'C');
			$this->ln();
			$this->cell(50,12,'','LRB',0,'C');
			$this->cell(105,12,'Retribusi Persampahan','LB',0,'C');
			$this->cell(10,12,'Rp.','LB',0,'C');
			$this->cell(25,12,number_format($row->tagihan, 0, ",", "."),'RB',0,'R');
			$this->ln();
			$this->cell(60,7,'','L',0,'L');
			$this->cell(95,7,'Sanksi Administrasi',0,0,'R');
			$this->cell(10,7,'Rp.','L',0,'C');
			$this->cell(25,7,number_format('0', 0, ",", "."),'R',0,'R');
			$this->ln();
			$this->setFont('Times','B',12);
			$this->cell(60,7,'','LB',0,'L');
			$this->cell(95,7,'Total Keseluruhan','B',0,'R');
			$this->cell(10,7,'Rp.','LB',0,'C');
			$this->cell(25,7,number_format($row->tagihan, 0, ",", "."),'RB',0,'R');
			$this->setFont('Times','',12);
			$this->ln();
			$this->cell(190,7,'Terbilang : '.$this->terbilang($row->tagihan).' Rupiah',1,0,'L');
			$this->ln();
			$this->setFont('Times','B',14);
			$this->cell(190,12,'Kode Pembayaran : '.$row->id_billing,1,0,'C');
			$this->setFont('Times','',12);
			$this->ln();
			$this->setFont('Times','B',12);
			$this->cell(190,10,'PERHATIAN :',0,0,'L');
			$this->setFont('Times','',12);
			$this->ln();
			$this->setFont('Times','',10);
			$this->cell(5,5,'1.',0,0,'C');
			$this->Multicell(180,5,'Pembayaran retribusi dapat dilakukan menggunakan semua channel pembayaran Bank Jateng, ATM Bank lain, atau menggunakan metode pembayaran QRIS.',0,'J');
			$this->cell(5,5,'2.',0,0,'C');
			$this->Multicell(180,5,'Pembayaran QRIS menerima semua uang elektronik yang beredar, seperti : OVO, Gopay, Dana, Shopepay, LinkAja, dll.',0,'J');
			$this->cell(5,5,'3.',0,0,'C');
			$this->Multicell(180,5,'Tata cara pembayaran silahkan SCAN KODE QR dibawah ini.',0,'J');
			$this->Ln(5);
			$this->setFont('Times','',12);
			$this->cell(110,0);
			$this->cell(50,5,'Pekalongan, '.strftime("%d %B %Y",strtotime($row->tgl_tagihan)),0,0,'C');
			$this->Image(WRITEPATH . 'files/skrd/'.date("Y",strtotime($row->tgl_tagihan)).'/'.date("m",strtotime($row->tgl_tagihan)).'/'.$row->id_billing.'_'.$row->idx.'.png',10,215,40,0,'PNG');
		
			$this->Ln();
			$this->setFont('Times','B',12);
			$this->cell(110,0);
			$this->Cell(50,5,'KEPALA DINAS PERDAGANGAN KOPERASI & UKM',0,0,'C');
			$this->Ln();
			$this->cell(110,0);
			$this->Cell(50,5,'KOTA PEKALONGAN',0,0,'C');
			$this->Ln();
			$this->setFont('Times','',12);
			$this->cell(110,0);
			$this->Cell(50,5,'',0,0,'C');
			$this->Ln();
			$this->setFont('Times','',12);
			$this->cell(110,0);
			$this->Cell(50,5,'',0,0,'C');
			$this->Ln(-5);
			$ttd = WRITEPATH . 'files/ttd/' . $row->ttd;
			$this->cell(110,0);
			//$this->Cell(50,30, $this->Image($ttd, $this->GetX(), $this->GetY(), 40), 0, 0, 'C', false );
			$this->Cell(50,30, 'ttd.', 0, 0, 'C');
			$this->Ln();
			$this->setFont('Times','BU',12);
			$this->cell(110,0);
			$this->Cell(50,5,$row->nama_pejabat,0,0,'C');
			$this->Ln();
			$this->setFont('Times','',12);
			$this->cell(110,0);
			$this->Cell(50,5,$row->pangkat,0,0,'C');
			$this->Ln();
			$this->setFont('Times','',12);
			$this->cell(110,0);
			$this->Cell(50,5,'NIP. '.$row->nip,0,0,'C');
		}
	}
	
	function Cetak1($dt_skrd){
		foreach($dt_skrd as $row){
			$this->setFont('Times','BU',15);
			$this->cell(190,5,'TATA CARA PEMBAYARAN RETRIBUSI PASAR NON TUNAI',0,0,'C');
			//$this->SetLineWidth(0.3);
			//$this->Line(62,64,148,64);
			$this->setFont('Times','',12);
			$this->ln(15);
			$this->setFont('Times','BU',14);
			$this->Cell(50,10,'TELLER BANK',0,0,'L');
			$this->Ln();
			$this->setFont('Times','B',12);
			$this->Cell(50,8,'TELLER BANK JATENG',0,0,'L');
			$this->Ln();
			$this->setFont('Times','',12);
			$this->Cell(5,6,'1.',0,0,'L');
			$this->Multicell(185,7,'Kunjungi kantor cabang Bank Jateng terdekat',0,'J');
			$this->Cell(5,6,'2.',0,0,'L');
			$this->Multicell(185,7,'Tunjukan kode pembayaran '.$row->kode_billing.' yang tertera di SKRD kepada teller',0,'J');
			$this->Cell(5,6,'3.',0,0,'L');
			$this->Multicell(185,7,'Lakukan pembayaran sesuai dengan nominal retribusi yang tertera pada SKRD',0,'J');
			$this->setFont('Times','B',12);
			$this->Cell(50,8,'TELLER BANK LAIN',0,0,'L');
			$this->Ln();
			$this->setFont('Times','',12);
			$this->Cell(5,6,'1.',0,0,'L');
			$this->Multicell(185,7,'Kunjungi kantor cabang Bank terdekat',0,'J');
			$this->Cell(5,6,'2.',0,0,'L');
			$this->Multicell(185,7,'Lakukan transaksi antar bank lain dengan nomor rekening tujuan (Kode Bank Jateng + 73 + Kode Pembayaran) / (11373'.$row->kode_billing.')',0,'J');
			$this->Cell(5,6,'3.',0,0,'L');
			$this->Multicell(185,7,'Lakukan pembayaran sesuai dengan nominal retribusi yang tertera pada SKRD Rp'.number_format($row->tagihan, 0, ",", ".").' (nominal harus sama persis dengan nilai SKRD tidak boleh lebih maupun kurang)',0,'J');
			$this->Ln();
			
			$this->setFont('Times','BU',14);
			$this->Cell(50,10,'TRANSFER ATM',0,0,'L');
			$this->Ln();
			$this->setFont('Times','B',12);
			$this->Cell(50,8,'ATM BANK JATENG',0,0,'L');
			$this->setFont('Times','',12);
			$this->Ln();
			$this->Cell(5,6,'1.',0,0,'L');
			$this->Multicell(185,6,'Masukan kartu ATM Bank Jateng dan input PIN',0,'J');
			$this->Cell(5,6,'2.',0,0,'L');
			$this->Multicell(185,6,'Pilih menu PEMBAYARAN',0,'J');
			$this->Cell(5,6,'3.',0,0,'L');
			$this->Multicell(185,6,'Pilih menu PAJAK/RETRIBUSI',0,'J');
			$this->Cell(5,6,'4.',0,0,'L');
			$this->Multicell(185,6,'Pilih menu RETRIBUSI DAERAH',0,'J');
			$this->Cell(5,6,'5.',0,0,'L');
			$this->Multicell(185,6,'Masukan kode pembayaran '.$row->kode_billing.' yang tertera pada SKRD',0,'J');
			$this->Cell(5,6,'6.',0,0,'L');
			$this->Multicell(185,6,'Jika kode pembayan benar maka akan tampil data dan konfirmasi pembayaran',0,'J');
			$this->Cell(5,6,'7.',0,0,'L');
			$this->Multicell(185,6,'Lakukan pembayaran retribusi',0,'J');
			$this->setFont('Times','B',12);
			$this->Cell(50,8,'ATM BANK LAIN',0,0,'L');
			$this->setFont('Times','',12);
			$this->Ln();
			$this->Cell(5,6,'1.',0,0,'L');
			$this->Multicell(185,6,'Masukan kartu ATM dan input PIN',0,'J');
			$this->Cell(5,6,'2.',0,0,'L');
			$this->Multicell(185,6,'Pilih menu TRANSAKSI LAINNYA -> TRANSFER -> KE BANK LAIN',0,'J');
			$this->Cell(5,6,'3.',0,0,'L');
			$this->Multicell(185,6,'Masukan 113 (kode bank Jateng) sebagai kode bank',0,'J');
			$this->Cell(5,6,'4.',0,0,'L');
			$this->Multicell(185,6,'Masukan kode pembayaran / nomor rekening (73 + Kode Pembayaran) / (73'.$row->kode_billing.') yang tertera pada SKRD',0,'J');
			$this->Cell(5,6,'5.',0,0,'L');
			$this->Multicell(185,6,'Masukan jumlah transfer sesuai dengan nominal retribusi yang tertera pada SKRD (nominal harus sama persis dengan nilai SKRD tidak boleh lebih maupun kurang)',0,'J');
			$this->Ln();
			
			$this->setFont('Times','BU',14);
			$this->Cell(50,10,'INTERNET BANKING',0,0,'L');
			$this->Ln();
			$this->setFont('Times','B',12);
			$this->Cell(50,8,'INTERNET BANKING BANK JATENG',0,0,'L');
			$this->setFont('Times','',12);
			$this->Ln();
			$this->Cell(5,6,'1.',0,0,'L');
			$this->Multicell(185,6,'Login ke Internet Banking Bank Jateng',0,'J');
			$this->Cell(5,6,'2.',0,0,'L');
			$this->Multicell(185,6,'Pilih menu PEMBAYARAN',0,'J');
			$this->Cell(5,6,'3.',0,0,'L');
			$this->Multicell(185,6,'Pilih menu PAJAK/RETRIBUSI',0,'J');
			$this->Cell(5,6,'4.',0,0,'L');
			$this->Multicell(185,6,'Pilih menu RETRIBUSI DAERAH',0,'J');
			$this->Cell(5,6,'5.',0,0,'L');
			$this->Multicell(185,6,'Masukan ID Billing Pajak / kode pembayaran ('.$row->kode_billing.') yang tertera pada SKRD',0,'J');
			$this->Cell(5,6,'6.',0,0,'L');
			$this->Multicell(185,6,'Jika kode pembayan benar maka akan tampil data dan konfirmasi pembayaran',0,'J');
			$this->Cell(5,6,'7.',0,0,'L');
			$this->Multicell(185,6,'Lakukan pembayaran retribusi',0,'J');
			$this->Ln();
			$this->setFont('Times','B',12);
			$this->Cell(50,8,'INTERNET BANKING BANK LAIN',0,0,'L');
			$this->setFont('Times','',12);
			$this->Ln();
			$this->Cell(5,6,'1.',0,0,'L');
			$this->Multicell(185,6,'Login ke Internet / Mobile Banking Anda yang tergabung pada jaringan (ATM Bersama, Prima, Link)',0,'J');
			$this->Cell(5,6,'2.',0,0,'L');
			$this->Multicell(185,6,'Pilih menu Transfer',0,'J');
			$this->Cell(5,6,'3.',0,0,'L');
			$this->Multicell(185,6,'Pilih Bank Jateng / Masukan kode bank 113 (Kode Bank Jateng) sebagai kode bank',0,'J');
			$this->Cell(5,6,'4.',0,0,'L');
			$this->Multicell(185,6,'Masukan kode pembayaran / nomor rekening (73 + Kode Pembayaran) / (73'.$row->kode_billing.') yang tertera pada SKRD',0,'J');
			$this->Cell(5,6,'5.',0,0,'L');
			$this->Multicell(185,6,'Masukan jumlah transfer sesuai dengan nominal retribusi yang tertera pada SKRD (nominal harus sama persis dengan nilai SKRD tidak boleh lebih maupun kurang)',0,'J');
			$this->Ln();
			
			$this->setFont('Times','BU',14);
			$this->Cell(50,10,'MOBILE BANKING',0,0,'L');
			$this->Ln();
			$this->setFont('Times','B',12);
			$this->Cell(50,8,'MOBILE BANKING BANK JATENG',0,0,'L');
			$this->setFont('Times','',12);
			$this->Ln();
			$this->Cell(5,6,'1.',0,0,'L');
			$this->Multicell(185,6,'Login ke Internet / Mobile Banking Bank Jateng',0,'J');
			$this->Cell(5,6,'2.',0,0,'L');
			$this->Multicell(185,6,'Pilih menu PEMBAYARAN',0,'J');
			$this->Cell(5,6,'3.',0,0,'L');
			$this->Multicell(185,6,'Pilih menu PAJAK/RETRIBUSI',0,'J');
			$this->Cell(5,6,'4.',0,0,'L');
			$this->Multicell(185,6,'Pilih menu RETRIBUSI DAERAH',0,'J');
			$this->Cell(5,6,'5.',0,0,'L');
			$this->Multicell(185,6,'Masukan ID Billing Pajak / kode pembayaran ('.$row->kode_billing.') yang tertera pada SKRD',0,'J');
			$this->Cell(5,6,'6.',0,0,'L');
			$this->Multicell(185,6,'Jika kode pembayan benar maka akan tampil data dan konfirmasi pembayaran',0,'J');
			$this->Cell(5,6,'7.',0,0,'L');
			$this->Multicell(185,6,'Lakukan pembayaran retribusi',0,'J');
			$this->Ln();
			$this->setFont('Times','B',12);
			$this->Cell(50,8,'MOBILE BANKING BANK LAIN',0,0,'L');
			$this->setFont('Times','',12);
			$this->Ln();
			$this->Cell(5,6,'1.',0,0,'L');
			$this->Multicell(185,6,'Login ke Internet / Mobile Banking Anda yang tergabung pada jaringan (ATM Bersama, Prima, Link)',0,'J');
			$this->Cell(5,6,'2.',0,0,'L');
			$this->Multicell(185,6,'Pilih menu Transfer',0,'J');
			$this->Cell(5,6,'3.',0,0,'L');
			$this->Multicell(185,6,'Pilih Bank Jateng / Masukan kode bank 113 (Kode Bank Jateng) sebagai kode bank',0,'J');
			$this->Cell(5,6,'4.',0,0,'L');
			$this->Multicell(185,6,'Masukan kode pembayaran / nomor rekening (73 + Kode Pembayaran) / (73'.$row->kode_billing.') yang tertera pada SKRD',0,'J');
			$this->Cell(5,6,'5.',0,0,'L');
			$this->Multicell(185,6,'Masukan jumlah transfer sesuai dengan nominal retribusi yang tertera pada SKRD (nominal harus sama persis dengan nilai SKRD tidak boleh lebih maupun kurang)',0,'J');
		
			$this->Ln();
			$this->setFont('Times','BU',14);
			$this->Cell(50,8,'QRIS BANK JATENG',0,0,'L');
			$this->setFont('Times','',12);
			$this->Ln();
			$this->Cell(5,6,'1.',0,0,'L');
			$this->Multicell(165,6,'Buka aplikasi BIMA QRIS Bank Jateng melalui browser website dengan alamat https://bimaqris.bankjateng.co.id ',0,'J');
			$this->Cell(5,6,'2.',0,0,'L');
			$this->Multicell(165,6,'Masukan kode pembayaran pada kolom enter id billing (73 + Kode Pembayaran) / (73'.$row->kode_billing.') yang tertera pada SKRD lalu pilih / klik menu proses',0,'J');
			$this->Cell(5,6,'3.',0,0,'L');
			$this->Multicell(165,6,'Lakukan scan pembayaran menggunakan dompet digital QRIS Bank Indonesia.',0,'J');
		}
	}
	
	private function kekata($x) {
		$x = abs($x);
		$angka = array("", "Satu", "Dua", "Tiga", "Empat", "Lima",
		"Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
		$temp = "";
		if ($x <12) {
			$temp = " ". $angka[$x];
		} else if ($x <20) {
			$temp = $this->kekata($x - 10). " Belas";
		} else if ($x <100) {
			$temp = $this->kekata($x/10)." Puluh". $this->kekata($x % 10);
		} else if ($x <200) {
			$temp = " Seratus" . $this->kekata($x - 100);
		} else if ($x <1000) {
			$temp = $this->kekata($x/100) . " Ratus" . $this->kekata($x % 100);
		} else if ($x <2000) {
			$temp = " Seribu" . $this->kekata($x - 1000);
		} else if ($x <1000000) {
			$temp = $this->kekata($x/1000) . " Ribu" . $this->kekata($x % 1000);
		} else if ($x <1000000000) {
			$temp = $this->kekata($x/1000000) . " Juta" . $this->kekata($x % 1000000);
		} else if ($x <1000000000000) {
			$temp = $this->kekata($x/1000000000) . " Milyar" . $this->kekata(fmod($x,1000000000));
		} else if ($x <1000000000000000) {
			$temp = $this->kekata($x/1000000000000) . " Trilyun" . $this->kekata(fmod($x,1000000000000));
		}      
			return $temp;
	}
	
	private function terbilang($x, $style=4) {
		if($x<0) {
			$hasil = "minus ". trim($this->kekata($x));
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

$this->fpdf = new PDF("P","mm",array(210,330));
$this->fpdf->SetAutoPageBreak(true,20);
$this->fpdf->SetMargins(10,10,10); 
$this->fpdf->SetTitle($title);
$this->fpdf->AliasNbPages();
$this->fpdf->AddPage();
$this->fpdf->Cetak($dt_skrd);
$this->fpdf->AddPage();
$this->fpdf->Cetak1($dt_skrd);
$this->fpdf->Output("I",$title);
?>