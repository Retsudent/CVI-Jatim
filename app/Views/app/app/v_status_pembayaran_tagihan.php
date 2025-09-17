<?php foreach($dt_cetak as $row){ ?>
<div class="appHeader">
	<div class="pageTitle">
		<img src="<?php echo base_url('assets/app/img/logo.png');?>" alt="logo" class="logo">
	</div>
</div>

<div id="appCapsule">
	<div class="section wallet-card-section pt-2">
		<div class="wallet-card">
			<div class="transactions mt-2">
				<div class="item" style="background: #FBF6FE;">
					<div class="detail" >
						<img style="margin-left: -15px;" src="<?php echo base_url('assets/app/img/svg/shop.svg');?>" alt="img" class="image-block imaged w48">
						<div>
							<strong>Rincian Pembayaran</strong>
							<p><?= date('d F Y',strtotime($row->tgl_tagihan));?></p>
						</div>
					</div>
				</div>
			</div>
			
			<div class="row mt-3 mb-1">
				<div class="col-12">
					<div class="stat-box" style="border: 2px solid #7B2CBF;">
						<pre id="pre_print">
--------------------------------
     Tagihan Retribusi Pasar
--------------------------------

Pasar       : <?= $row->nama_pasar;?>

Nomor       : <?= $row->no_dokumen;?>

Billing     : <?= $row->id_billing;?>

Pedagang    : <?= $row->nama_pedagang;?>

Tgl Tagihan : <?= $row->tgl_tagihan;?>

Retribusi   : <?= number_to_currency($row->tagihan, 'IDR', 'id_ID', 0); ?>

Jatuh Tempo : <?= $row->tgl_jth_tempo;?>

********************************
     Scan Pembayaran QRIS
--------------------------------
<img src="<?php echo base_url('assets/app/img/sample/photo/qris_sample.gif');?>" alt="img" class="imaged w-75">
--------------------------------
    Segera lakukan pembayaran
--------------------------------
						</pre>
					</div>
				</div>
			</div>
			<button onclick="BtPrint(document.getElementById('pre_print').innerText)" class="btn mt-2 mb-1 btn-primary btn-block">Cetak Tagihan</a>
		</div>
	</div>
</div>
<?php } ?>

<script>
	function BtPrint(prn) {
		var S = "#Intent;scheme=rawbt;";
		var P = "package=ru.a402d.rawbtprinter;end;";
		var textEncoded = encodeURI(prn);
		window.location.href = "intent:" + textEncoded + S + P;
	}
</script>
