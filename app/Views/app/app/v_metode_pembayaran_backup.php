<?php foreach($dt_tiket as $row){ ?>
<div class="appHeader">
	<div class="pageTitle">
		
		<img src="<?= base_url('assets/app/img/logo.png');?>" alt="logo" class="logo">
	</div>
</div>

<div id="appCapsule">
	<div class="section wallet-card-section pt-2">
		<div class="wallet-card">
			<div class="row mt-2">
				<div class="col">
					<h4 class="title" style="float: left;">Rincian Pembayaran</h4>
				</div>
			</div>
			
			<div class="row">
				<div class="col-12">
					<div class="stat-box" style="border: 2px solid #7B2CBF;">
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
			
			<div class="inset mt-1 mb-2">
				<a href="<?= site_url('appadmin/prosesbayartunai/'.$row->idx_tiket);?>" onclick="confirmbayar(event)" class="btn mt-3 btn-warning btn-block"><ion-icon name="cash-outline" role="img" class="md hydrated" aria-label="add outline"></ion-icon>Bayar dengan Tunai</a>
				<a href="<?= site_url('appadmin/prosesbayarqris/'.$row->idx_tiket);?>" onclick="confirmbayarqris(event)" class="btn mt-3 btn-success btn-block"><ion-icon name="qr-code-outline" role="img" class="md hydrated" aria-label="add outline"></ion-icon>Bayar dengan QRIS</a>
			</div>
		</div>
	</div>
</div>
<?php } ?>


<script>
function confirmbayarqris(ev) {
	ev.preventDefault();
	var urlToRedirect = ev.currentTarget.getAttribute('href');
    Swal.fire({
        title: 'Anda yakin memproses pembayaran QRIS?',
        text: "",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = urlToRedirect;
        }
    })
}

function confirmbayar(ev) {
	ev.preventDefault();
	var urlToRedirect = ev.currentTarget.getAttribute('href');
    Swal.fire({
        title: 'Anda yakin memproses pembayaran tunai?',
        text: "",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = urlToRedirect;
        }
    })
}

</script>