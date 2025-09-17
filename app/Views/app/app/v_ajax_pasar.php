<?php if(!empty($dt_pasar)){ foreach($dt_pasar as $row){ ?>
<div class="row mt-2 mb-2">
	<div class="col-12">
		<a href="<?= site_url('appadmin/pedagang/'.$row->id_pasar);?>">
			<div class="stat-box" style="border: 2px solid #7B2CBF;">
				<div class="title" style="color: #10002B;">Data Pasar</div>
				<div class="row">
					<div class="col-10">
						<div class="value" style="color: #3C096C; font-size: 25px;"><?= $row->nama_pasar;?></div>
					</div>
					<div class="col">
						<img style="float: right;" src="<?= base_url('assets/app/img/svg/shop.svg');?>" alt="img" class="image-block imaged w36">
					</div>
				</div>
			</div>
		</a>
	</div>
</div>
<?php }} else { ?>
<div class="row mt-2">
	<div class="col-12">
		<div class="alert alert-danger">Data Tidak Ditemukan</div>
	</div>
</div>
<?php } ?>