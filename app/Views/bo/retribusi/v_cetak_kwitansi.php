<?php
class PDF extends FPDF
{
	function header(){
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
	}
	
	function Content($dt_kwitansi){
		foreach($dt_kwitansi as $row){			
			$this->setFont('Arial','BU',12);
			$this->cell(190,5,'TANDA BUKTI PENERIMAAN',0,0,'C');
			$this->setFont('Arial','',12);
			$this->Ln();
			$this->cell(190,5,'No. : '.$row->no_kwitansi,0,0,'C');
			$this->Ln(10);
			$this->cell(80,6,'Telah Diterima Pembayaran Non Tunai',0,0,'L');
			$this->cell(5,6,':',0,0,'C');
			$this->cell(110,6,'Rp '.number_format($row->setoran, 0, ",", "."),0,0,'L');
			$this->Ln();
			$this->cell(80,6);
			$this->cell(5,6);
			$this->Multicell(110,6,'('.$this->terbilang($row->setoran).' Rupiah)',0,'J');
			$this->cell(80,6,'Kode Billing',0,0,'L');
			$this->cell(5,6,':',0,0,'C');
			$this->cell(110,6,$row->id_billing,0,0,'L');
			$this->Ln();
			$this->cell(80,6,'Tanggal Pembayaran',0,0,'L');
			$this->cell(5,6,':',0,0,'C');
			$this->cell(110,6,strftime("%d %B %Y",strtotime($row->tgl_bayar)),0,0,'L');
			$this->Ln();
			$this->cell(80,6,'Nomor Referensi Pembayaran',0,0,'L');
			$this->cell(5,6,':',0,0,'C');
			$this->cell(110,6,$row->no_reff.' / '.$row->tgl_reff,0,0,'L');
			$this->Ln();
			$this->cell(80,6,'Dari Nama Pemohon',0,0,'L');
			$this->cell(5,6,':',0,0,'C');
			$this->Multicell(110,6,$row->nama_pedagang.' - '.$row->nama_lapak,0,'J');
			$this->cell(80,6,'Alamat Pemohon',0,0,'L');
			$this->cell(5,6,':',0,0,'C');
			$this->Multicell(110,6,$row->alamat_pedagang,0,'J');
			$this->cell(80,6,'Sebagai Pembayaran',0,0,'L');
			$this->cell(5,6,':',0,0,'C');
			$this->Multicell(110,6,'Retribusi Pasar '.$row->nama_pasar.' Tanggal '.date('d F Y',strtotime($row->tgl_tagihan)),0,'J');
			$this->Ln(10);
			$this->cell(110,6);
			$this->cell(70,6,'Slawi, '.strftime("%d %B %Y",strtotime($row->tgl_bayar)),0,0,'C');
			$this->Ln();
			$this->cell(110,6);
			$this->cell(70,6,'Bendahara Penerimaan',0,0,'C');
			$this->Ln();
			$ttd = WRITEPATH . 'files/ttd/' . $row->ttd;
			$this->cell(110,5);
			//$this->Cell(70,30, $this->Image($ttd, $this->GetX(), $this->GetY(), 40), 0, 0, 'C', false );
			$this->Cell(70,30, 'ttd.', 0, 0, 'C');
			$this->Ln();
			$this->cell(110,6);
			$this->cell(70,6,'('.$row->nama_pejabat.')',0,0,'C');
			$this->Ln();
			$this->cell(110,6);
			$this->cell(70,6,'NIP. '.$row->nip,0,0,'C');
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

$this->fpdf = new \PDF("P","mm",array(210,330));
$this->fpdf->SetMargins(10,10,10); 
$this->fpdf->SetAutoPageBreak(false);
$this->fpdf->SetTitle($title);
$this->fpdf->AliasNbPages();
$this->fpdf->AddPage();
$this->fpdf->Content($dt_kwitansi);
$this->fpdf->Output("I",$title);
