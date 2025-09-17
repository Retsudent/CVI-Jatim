<?php

use Mike42\Escpos\Printer;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\RawbtPrintConnector;
use Mike42\Escpos\CapabilityProfile;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

class Item
{
	private $name;
	private $price;
	private $dollarSign;

	public function __construct($name = '', $price = '', $dollarSign = false)
	{
		$this->name = $name;
		$this->price = $price;
		$this->dollarSign = $dollarSign;
	}

	public function getAsString($width = 48)
	{
		$rightCols = 18;
		$leftCols = $width - $rightCols;
		if ($this->dollarSign) {
			$leftCols = $leftCols / 2 - $rightCols / 2;
		}
		$left = str_pad($this->name, $leftCols);

		$sign = ($this->dollarSign ? 'Rp ' : '');
		$right = str_pad($sign . $this->price, $rightCols, ' ', STR_PAD_LEFT);
		return "$left$right\n";
	}

	public function __toString()
	{
		return $this->getAsString();
	}
}

try {
	foreach ($dt_tiket as $row) {
		$profile = CapabilityProfile::load("POS-5890");
		$connector = new RawbtPrintConnector();
		$printer = new Printer($connector, $profile);

		$printer->setJustification(Printer::JUSTIFY_CENTER);
		$printer->selectPrintMode(Printer::MODE_DOUBLE_WIDTH); // Setara dengan font besar tebal
		$printer->text("CVI WIROTAMAN\n");

		$printer->selectPrintMode(); // Normal
		$printer->text($row->nama_wisata . "\n");

		$printer->selectPrintMode(Printer::MODE_DOUBLE_WIDTH); // Kembali ke besar
		$printer->feed(1);
		$printer->text($row->undian . "\n");
		$printer->text($row->no_plat . "\n");

		$imagePath = WRITEPATH . 'files/tiket/' . date('Y', strtotime($row->tgl_tiket)) . '/' . date('m', strtotime($row->tgl_tiket)) . '/' .  $row->idx_tiket . '.png';

		if (file_exists($imagePath)) {
			$image = EscposImage::load($imagePath, false);
			if ($profile->getSupportsGraphics()) {
				$printer->graphics($image);
			}
			if ($profile->getSupportsBitImageRaster() && !$profile->getSupportsGraphics()) {
				$printer->bitImage($image);
			}
		}

		$printer->pulse();
		$printer->cut();
		$printer->close();
	}
} catch (Exception $e) {
	echo $e->getMessage();
} finally {
}
