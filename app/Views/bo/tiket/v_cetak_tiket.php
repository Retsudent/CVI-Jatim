<?php
class PDF extends FPDF
{
	public $widths;
	public $aligns;
	function SetWidths($w)
	{
		//Set the array of column widths
		$this->widths = $w;
	}

	function SetAligns($a)
	{
		//Set the array of column alignments
		$this->aligns = $a;
	}

	function RowHeader($data)
	{
		//Calculate the height of the row
		$nb = 0;
		for ($i = 0; $i < count($data); $i++)
			$nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
		$h = 4 * $nb;
		//Issue a page break first if needed
		$this->CheckPageBreak($h);
		//Draw the cells of the row
		for ($i = 0; $i < count($data); $i++) {
			$w = $this->widths[$i];
			$a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';
			//Save the current position
			$x = $this->GetX();
			$y = $this->GetY();
			//Draw the border
			// $this->Rect($x, $y, $w, $h);
			//Print the text
			$this->MultiCell($w, 3.5, $data[$i], 0, $a);
			//Put the position to the right of the cell
			$this->SetXY($x + $w, $y);
		}
		//Go to the next line
		$this->Ln($h);
	}


	function Content($dt_tiket)
	{
		foreach ($dt_tiket as $row) {
			$this->setFont('Arial', 'B', 12);
			$this->SetWidths(array(45));
			$this->SetAligns(array('C'));
			$this->RowHeader(array('CVI WIROTAMAN'));
			$this->setFont('Arial', '', 9);
			$this->RowHeader(array($row->nama_wisata));
			$this->Image(WRITEPATH . 'files/tiket/' . date('Y', strtotime($row->tgl_tiket)) . '/' . date('m', strtotime($row->tgl_tiket)) . '/' .  $row->idx_tiket . '.png', 0, 17, 45, 0, 'PNG');
		}
	}
}

$this->fpdf = new PDF("P", "mm", array(45, 70));
$this->fpdf->SetAutoPageBreak(false);
$this->fpdf->SetMargins(0, 3, -1);
$this->fpdf->SetTitle($title);
$this->fpdf->AliasNbPages();
$this->fpdf->AddPage();
$this->fpdf->Content($dt_tiket);
$this->fpdf->Output("I", $title);
