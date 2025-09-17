<?php

use Mike42\Escpos\Printer;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\RawbtPrintConnector;
use Mike42\Escpos\CapabilityProfile;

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
	foreach($dt_tiket as $row){
		$items = array(
			new item("Merchant", $row->merchantname),
			new item("Total Bayar", number_to_currency($row->amount_tiket, 'IDR', 'id_ID', 0)),
			new item("Expired Date", date('H:i:s',strtotime($row->exp_billing))),
		);
		
		$connector = new RawbtPrintConnector();
			
		/* Print a "Hello world" receipt" */
		//$logo = EscposImage::load("escpos-php.png", false);
		$printer = new Printer($connector);
		/* Name of shop */
		$printer->setJustification(Printer::JUSTIFY_CENTER);
		$printer -> selectPrintMode(Printer::MODE_DOUBLE_WIDTH);
		//$printer -> graphics($logo);
		$printer -> setTextSize(1,1);
		$printer -> text("DESA WISATA KARE\n");
		$printer -> text($row->nama_wisata."\n");
		$printer -> feed();
		
		/* Items */
		$printer->setJustification(Printer::JUSTIFY_LEFT);
		$printer->setEmphasis(false);
		foreach ($items as $item) {
			$printer->text($item->getAsString(32)); // for 58mm Font A
		}
		$printer->setEmphasis(true);

		/* Footer */
		$printer -> feed();
		
		$printer2 = new Printer($connector); // dirty printer profile hack !!
		$printer2->setJustification(Printer::JUSTIFY_CENTER);
		$printer2->qrCode($row->qrvalue, Printer::QR_ECLEVEL_M, 6);
		$printer2->setJustification();
		$printer2->feed();
		/* Close printer */
		$printer -> pulse();
		$printer -> cut();
		$printer->close();
	}
} catch (Exception $e) {
    echo $e->getMessage();
} finally {
   
}

?>