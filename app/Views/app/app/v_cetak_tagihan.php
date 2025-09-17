<script src="<?php echo base_url('assets/app/js/jquery-3.6.0.min.js');?>"></script>
<script type="text/javascript">
jQuery(function($) {
	$(document).ready(function () { 
	  window.print(); 
	});
});

function printPage(){
	if(document.all){
		document.all.divButtons.style.visibility = 'hidden';
		window.print();
		document.all.divButtons.style.visibility = 'visible';
	}else{
		document.getElementById('divButtons').style.visibility = 'hidden';
		window.print();
		document.getElementById('divButtons').style.visibility = 'visible';
	}
}
</script>
<style>
@page { size: auto;  margin: 0mm; }
body { font-family:arial; font-size: 11;}
h2 {font-size:14; font-weight:bold;text-transform:uppercase; }
table.sample {
	border-style: none;
	border-color: gray;
	border-collapse: collapse;
	background-color: white;
	font-size: 12;
	font-family:Arial;
	width:75mm;
}
table.sample th {
	border-width: thin;
	padding: 3px;
	border-style: inset;
	border-color: black;
	background-color: white;
	-moz-border-radius: ;
}
table.sample td {
	background-color: white;
	vertical-align:top;
}
.tengah{
	text-align:center;
}
.induk td{
	font-weight:bold;
}
.kanan{
	text-align:right !important;
}
.kananbold{
	text-align:right !important;
	font-weight:bold;
}
thead tr td{
	text-align:center !important;
	vertical-align:middle !important;
	
}
.kiri{text-align:left;}
</style>
<title><?php echo $title;?></title>
<?php foreach($dt_cetak as $row){ ?>
<div>
	<table class="sample">	
		<tr class="tengah">
			<td colspan="3" style="font-size:14px;"><b>PASAR <?= strtoupper($row->nama_pasar);?></b></td>
		</tr>
		<tr class="tengah">
			<td colspan="3" style="font-size:14px;"><b>KOTA PEKALONGAN</b></td>
		</tr>
		<tr class="tengah">
			<td colspan="3">&nbsp;</td>
		</tr>
		<tr class="tengah">
			<td colspan="3" style="font-size:14px;"><b>TAGIHAN RETRIBUSI</b></td>
		</tr>
		
		<tr class="left">
			<td style="font-size:14px;">No Tagihan</td>
			<td>:</td>
			<td style="font-size:14px;"><b><?= $row->tagihan;?></b></td>
		</tr>
		<tr class="left">
			<td style="font-size:14px;">No Billing</td>
			<td>:</td>
			<td style="font-size:14px;"><b><?= $row->id_billing;?></b></td>
		</tr>
		
		<tr class="left">
			<td style="font-size:14px;">Nama Pedagang</td>
			<td>:</td>
			<td style="font-size:14px;"><?= $row->nama_pedagang;?></td>
		</tr>
		<tr class="left">
			<td style="font-size:14px;">Tanggal Tagihan</td>
			<td>:</td>
			<td style="font-size:14px;"><?= $row->tgl_tagihan;?></td>
		</tr>
		<tr class="left">
			<td style="font-size:14px;">Retribusi</td>
			<td>:</td>
			<td style="font-size:14px;"><?php if($row->tagihan!='') { echo number_to_currency($row->tagihan, 'IDR', 'id_ID', 0); }?></td>
		</tr>
		
		<tr class="tengah">
			<td colspan="3">&nbsp;</td>
		</tr>
		
		<tr class="tengah">
			<td colspan="3"><i>Segera lakukan pembayaran sebelum jatuh tempo</i></td>
		</tr>
	</table>
</div>
<?php } ?>

