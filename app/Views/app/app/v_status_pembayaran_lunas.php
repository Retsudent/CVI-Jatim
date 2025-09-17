<?php foreach($dt_cetak as $row){ ?>
<div class="appHeader">
	<div class="pageTitle">
		<img src="<?php echo base_url('assets/app/img/logo.png');?>" alt="logo" class="logo">
	</div>
</div>

<div id="appCapsule">
	<div class="section wallet-card-section pt-2">
		<div class="wallet-card">
			
			<div class="text-center">
				<img src="<?php echo base_url('assets/app/img/sample/photo/sukses.png');?>" alt="img" class="imaged w-50">
			</div>
			
			<div class="transactions mt-2">
				<div class="item" style="background: #FBF6FE;">
					<div class="detail" >
						<img style="margin-left: -15px;" src="<?php echo base_url('assets/app/img/svg/money-tick.svg');?>" alt="img" class="image-block imaged w48">
						<div>
							<strong>Pembayaran Berhasil</strong>
							<p><?= date('d F Y',strtotime($row->tgl_bayar));?></p>
						</div>
					</div>
				</div>
			</div>
			
			<div class="row mt-3 mb-1">
				<div class="col-12">
					<div class="stat-box" style="border: 2px solid #7B2CBF;">
						<pre id="pre_print">
--------------------------------
Bukti Pembayaran Retribusi Pasar
--------------------------------

Pasar       : <?= $row->nama_pasar;?>

Nomor       : <?= $row->no_kwitansi;?>

Billing     : <?= $row->id_billing;?>

Pedagang    : <?= $row->nama_pedagang;?>

Tgl Tagihan : <?= $row->tgl_tagihan;?>

Retribusi   : <?php if($row->setoran!='') { echo number_to_currency($row->setoran, 'IDR', 'id_ID', 0); }?>

Tgl Bayar   : <?= $row->tgl_bayar;?>

No Reff     : <?= $row->no_reff;?>

********************************
						</pre>
					</div>
				</div>
			</div>
			<button onclick="BtPrint(document.getElementById('pre_print').innerText)" class="btn mt-2 mb-1 btn-primary btn-block">Cetak Kwitansi</a>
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
