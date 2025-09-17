<?php if(!empty($dt_retribusi)){ foreach($dt_retribusi as $row){ ?>
<div class="row mt-2">
	<div class="col-12">
		<div class="stat-box" style="border: 2px solid #7B2CBF;">
			<div class="row">
				<div class="col-7">
					<ul class="list-unstyled">
						<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/barcode.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; <?= $row->no_kwitansi;?></h4></li>
						<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/shop.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; <?= $row->nama_lapak;?></h4></li>
						<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/user-square.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; <?= $row->nama_pedagang;?></h4></li>
						<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/location-mobile1.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; L3/B-1</h4></li>
						<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/card.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; <?= $row->id_billing;?></h4></li>
					</ul>
				</div>
				<div class="col-5 text-center">
					<ul class="list-unstyled text-center">
						<?php if($row->status_bayar==1){ ?>
						<span class="badge badge-success">Non Tunai</span>
						<?php } else if($row->status_bayar==3){ ?>
						<span class="badge badge-secondary">Tunai</span>
						<?php } ?>
						<li><div class="value text-center mt-3" style="color: #3C096C; font-size: 25px;"><?= number_to_currency($row->setoran, 'IDR', 'id_ID', 0);?></div></li>
						<a href="<?php echo site_url('appadmin/cetakkwitansi/'.$row->id_bayar);?>" class="btn btn-primary btn-block mt-2 btn-sm">Lihat</a>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div>
<?php }} else { ?>
<div class="row mt-2">
	<div class="col-12">
		<div class="alert alert-danger">Data Tidak Ditemukan</div>
	</div>
</div>
<?php } ?>