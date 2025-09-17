<?php

$doc_root = $_SERVER['DOCUMENT_ROOT'];

$fpdf = new \FPDF("P", "mm", array(210, 330));
$fpdf->SetAutoPageBreak(false);
$fpdf->SetMargins(10,10,10); 
$fpdf->SetTitle($title);
$fpdf->AliasNbPages();
$fpdf->AddPage();
$fpdf->Image('assets/landingpage/img/inv_kare.jpg',0,0,210,0,'JPG');

foreach($dt_tiket as $row){			
	$fpdf->setFont('Arial','B',12);
	$fpdf->Ln(11.7);
	$fpdf->cell(45,5);
	$fpdf->cell(145,5,$row->id_billing,0,0,'L');
	$fpdf->Ln(7.5);
	$fpdf->cell(45,5);
	$fpdf->cell(145,5,date('d-m-Y',strtotime($row->tgl_bayar)),0,0,'L');
	$fpdf->Ln(7.5);
	$fpdf->cell(45,5);
	$fpdf->cell(145,5,date('d-m-Y',strtotime($row->tgl_tiket)),0,0,'L');
	$fpdf->Ln(40);
	$fpdf->setFont('Arial','',12);
	$fpdf->cell(70,5,$row->customer,0,0,'L');
	$fpdf->cell(80,5,$row->emailcustomer,0,0,'L');
	$fpdf->cell(60,5,$row->telpcustomer,0,0,'L');
	$fpdf->Ln(44);
	$fpdf->cell(48,5,date('d-m-Y H:i:s',strtotime($row->datetime_bayar)),0,0,'C');
	$fpdf->cell(46.5,5);
	$fpdf->cell(70,5,$row->metode_bayar,0,0,'L');
	$fpdf->Ln(21);
}

$no = 1;
foreach($dt_tiketdetail as $row){			
	$fpdf->setFont('Arial','',12);
	$fpdf->SetWidths(array(10,35,95,10,30));
	$fpdf->SetAligns(array('L','L','L','C','R'));
	$fpdf->Row(array($no++,$row->nama_kategori,$row->nama_wisata.' - '.$row->nama_tiket,$row->jml_tiket,number_format($row->total_tarif, 0, ",", ".")));
}
	
foreach($dt_tiket as $row){			
	$fpdf->setFont('Arial','B',24);
	$fpdf->SetXY(155, 205);
	$fpdf->cell(30, 10, number_format($row->amount_tiket, 0, ",", "."), 0, 0, 'L');
}

$fpdf->Output("F", WRITEPATH . 'files/invoicepdf/' . $year . '/' . $month . '/' . $title);
