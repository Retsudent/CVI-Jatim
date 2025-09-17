<?php foreach($dt_retribusi as $row){ ?>
<div class="appHeader">
	<div class="pageTitle">
		
		<img src="<?= base_url('assets/app/img/logo.png');?>" alt="logo" class="logo">
	</div>
</div>


<div id="appCapsule">
	<!-- Wallet Card -->
	<div class="section wallet-card-section pt-2">
		<div class="wallet-card">
			<div class="transactions mt-2">
				<div class="item" style="background: #FBF6FE;">
					<div class="detail" >
						<img style="margin-left: -15px;" src="<?php echo base_url('assets/app/img/svg/shop.svg');?>" alt="img" class="image-block imaged w48">
						<div>
							<strong>Total Pembayaran Per Tanggal</strong>
							<p><?= date('d F Y',strtotime($row->tgl_tagihan));?></p>
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-12">
					<div class="stat-box" style="border: 2px solid #7B2CBF;">
						<div class="row">
							<div class="col-7">
								<ul class="list-unstyled">
									<li><img style="float: left;" src="<?= base_url('assets/app/img/svg/shop.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; <?= $row->nama_pedagang;?></h4></li>
									<li><img style="float: left;" src="<?= base_url('assets/app/img/svg/location-mobile1.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; Pasar <?= $row->nama_pasar;?> L3/B-1</h4></li>
									<li><img style="float: left;" src="<?= base_url('assets/app/img/svg/card.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; <?= $row->id_billing;?></h4></li>
								</ul>
							</div>
							<div class="col-5 text-center">
								<ul class="list-unstyled text-center">
									<li><div class="value text-center mt-5" style="color: #3C096C; font-size: 25px;"><?= number_to_currency($row->tagihan, 'IDR', 'id_ID', 0);?></div></li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
			
			<div class="row mt-2">
				<div class="col">
					<h4 class="title" style="float: left;">Pilih Pembayaran</h4>
				</div>
			</div>
			
			<form action="<?= site_url('appadmin/prosespembayaransebagian/'.$row->id_pedagang); ?>" method="post" id="swaForm">
				<input type="hidden" name="idx" value="<?= $row->id_pedagang; ?>">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="row">
					<div class="col-12">
						<div class="stat-box" style="border: 2px solid #7B2CBF;">
							<div class="input-list">
								<?php foreach($dt_tagihan as $tag){ ?>
								<div class="form-check">
									<input type="checkbox" name="tgl_tagihan[]" value="<?= $tag->id_retribusi;?>" class="form-check-input" id="check<?= $tag->id_retribusi;?>">
									<label class="form-check-label" for="check<?= $tag->id_retribusi;?>"><?= date('d F Y',strtotime($tag->tgl_tagihan)).' - '.number_to_currency($tag->tagihan, 'IDR', 'id_ID', 0);?> </label>
								</div>
								<?php } ?>
							</div>
						</div>
					</div> 
				</div>
				
				<button  type="button" onclick="confirmbayar()" class="btn mt-2 mb-1 btn-primary btn-block">Proses Pembayaran</button>
			</form>
		</div>
	</div>
   
</div>
<?php } ?>

<script>
function confirmbayar() {
    Swal.fire({
        title: 'Anda yakin memproses pembayaran?',
        text: "",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            $('#swaForm').submit();
        }
    })
}
</script>