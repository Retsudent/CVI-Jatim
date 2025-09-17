<?php foreach($dt_tiket as $row){ ?>
<div class="appHeader">
	<div class="pageTitle">
		<img src="<?php echo base_url('assets/app/img/logo.png');?>" alt="logo" class="logo">
	</div>
</div>

<div id="appCapsule">
	<div class="section wallet-card-section pt-2">
		<div class="wallet-card">
			<button onclick="ajax_print('<?= site_url('cetak/kwitansitunai/'.$row->idx_tiket);?>',this)" class="btn mt-2 mb-1 btn-primary btn-block">Cetak Tiket</button>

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
						<div class="row text-center">
							<div class="col">
								<ul class="list-unstyled">
									<li><h3>&nbsp; Bukti Pembayaran</h3></li>
								</ul>
							</div>
						</div>
						<hr/>
						<div class="row">
							<div class="col-3">
								<label class="label" >Petugas</label>
							</div>
							<div class="col-1">
								<label class="label" >:</label>
							</div>
							<div class="col-8">
								<label class="label" ><?= $row->nama_petugas;?></label>
							</div>
						</div>
						<div class="row">
							<div class="col-3">
								<label class="label" >Tanggal</label>
							</div>
							<div class="col-1">
								<label class="label" >:</label>
							</div>
							<div class="col-8">
								<label class="label" ><?= date('d F Y H:i:s',strtotime($row->datetime_tiket));?></label>
							</div>
						</div>
						<?php foreach($dt_tiketrinci as $tkt){ ?>
						<div class="row">
							<div class="col-3">
								<label class="label" ><?= $tkt->nama_tiket;?></label>
							</div>
							<div class="col-1">
								<label class="label" >:</label>
							</div>
							<div class="col-8">
								<label class="label" ><?= $tkt->jml_tiket;?> X <?= number_to_currency($tkt->tarif, 'IDR', 'id_ID', 0);?> = <?= number_to_currency($tkt->total_tarif, 'IDR', 'id_ID', 0);?></label>
							</div>
						</div>
						<?php } ?>

						<div class="row">
							<div class="col-3">
								<h3>Total</h3>
							</div>
							<div class="col-1">
								<h3>:</h3>
							</div>
							<div class="col-8">
								<h3><?= number_to_currency($row->amount_tiket, 'IDR', 'id_ID', 0);?></h3>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php } ?>

<script>
	function pc_print(data){
		var socket = new WebSocket("ws://127.0.0.1:40213/");
                socket.bufferType = "arraybuffer";
                socket.onerror = function(error) {
			  alert("Error");
		};			
		socket.onopen = function() {
			socket.send(data);
			socket.close(1000, "Work complete");
		};
	}		
	function android_print(data){
		window.location.href = data;  
	}

     // for php demo call
	function ajax_print(url, btn) {
		b = $(btn);
		b.attr('data-old', b.text());
		b.text('Wait');
		$.get(url, function (data) {
			var ua = navigator.userAgent.toLowerCase();
			var isAndroid = ua.indexOf("android") > -1; //&& ua.indexOf("mobile");
			if(isAndroid) {
				android_print(data);
				window.location.href = '<?= site_url('appadmin/tiket');?>';
			} else {
				pc_print(data);
			}
		}).fail(function () {
			Swal.fire({icon: "error", title: "Cetak Gagal", showConfirmButton: false, timer: 2000});
		}).always(function () {
			b.text(b.attr('data-old'));
		})
	}
</script>
