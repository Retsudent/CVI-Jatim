
<div class="appHeader">
	<div class="pageTitle">
		
		<img src="<?php echo base_url('assets/app/img/logo.png');?>" alt="logo" class="logo">
	</div>
</div>
<!-- * App Header -->
<!-- App Capsule -->

<div id="appCapsule">
	<div class="section wallet-card-section pt-2">
		<?php 
			use App\Models\Model_app;
			$this->model_app = new Model_app;
	
			$idx['id_wisata'] = session()->get('id_wisata');
			$dtwisata = $this->model_app->getSelectedData('wisata',$idx)->getResult();
			foreach($dtwisata as $row){
				$id_wisata = $row->id_wisata;
				$nama_wisata = $row->nama_wisata;
				$foto_wisata = $row->fotowisata;
			}
			
			$dtfoto = $this->model_app->getSelectedData('wisata_foto',$idx)->getResult();
		?>
		<div class="wallet-card" style="padding: 10px 0px; background: #ffffff00;">
			<div class="row">
				<div class="col-9">
					<h4 style="color: #ffffff;">Hallo, <?= session()->get('nama'); ?></h4>
					<h3 style="color: #ffffff;">(<?= $nama_wisata; ?>)</h3>
					<p style="color: #ffffff;">
						<?php
						setlocale(LC_TIME, 'id_ID.utf8');
						$hariIni = new DateTime();
						echo strftime('%d %B %Y, %H:%M', $hariIni->getTimestamp());
						?>
					</p>
				</div>
				<div class="col-3">
					<img style="float: right;" src="<?php echo base_url('assets/app/img/sample/photo/hallo.png');?>" alt="img" class="image-block imaged w120">
				</div>
			</div>
		</div>
	</div>
	
	<!-- Slide -->
	<div class="section mb-0">
		<div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
			<div class="carousel-inner" style="border-top-left-radius: 15px; border-top-right-radius: 15px; border-bottom-right-radius: 15px; border-bottom-left-radius: 15px;" >
				<div class="carousel-item active" data-bs-interval="3800">
					<img src="<?= site_url('appadmin/foto?id='.$id_wisata.'&foto='.$foto_wisata);?>" class="d-block w-100" alt=""/>
				</div>
				<?php foreach($dtfoto as $row){ ?>
				<div class="carousel-item" data-bs-interval="3800">
					<img src="<?= site_url('appadmin/foto?id='.$row->id_wisata.'&foto='.$row->nama_foto);?>" class="d-block w-100" alt=""/>
				</div>
				<?php } ?>
			</div>
		</div>
	</div>
	<!-- * Slide -->
	
	<!-- Menu -->
	<div class="section wallet-card-bg mt-3" style="box-shadow: 0 0px 0px 0 rgba(0, 0, 0, 0.09);">
		<div class="wallet-card" style="border: 2px solid #00515E; padding: 20px 4px;">
			<div class="wallet-footer">
				<div class="item">
					<a href="<?php echo site_url('appadmin/tiket');?>">
						<div class="icon-wrapper shadow">
							<img style="filter: invert(100%) sepia(7%) saturate(0%) hue-rotate(158deg) brightness(108%) contrast(109%);" src="<?php echo base_url('assets/app/img/svg/linear/ticket.svg');?>" class="imaged w48"/>
						</div>
						<h4 class="strong" style="color: #10002B;">Tiket</h4>
					</a>
				</div>
				
				<div class="item">
					<a href="<?php echo site_url('appadmin/pengunjung');?>">
						<div class="icon-wrapper shadow">
							<img style="filter: invert(100%) sepia(7%) saturate(0%) hue-rotate(158deg) brightness(108%) contrast(109%);" src="<?php echo base_url('assets/app/img/svg/linear/people.svg');?>" class="imaged w48"/>
						</div>
						<h4 class="strong" style="color: #10002B;">Pengunjung</h4>
					</a>
				</div>
				
				<div class="item">
					<a href="<?php echo site_url('appadmin/pendapatan');?>">
						<div class="icon-wrapper shadow">
							<img src="<?php echo base_url('assets/app/img/svg/wallet-add-1.png');?>" class="imaged w48"/>
						</div>
						<h4 class="strong" style="color: #10002B;">Pendapatan</h4>
					</a>
				</div>
				
				<!--
				<div class="item">
					<a href="<?php echo site_url('webapp');?>">
						<div class="icon-wrapper shadow">
							<img src="<?php echo base_url('assets/app/img/svg/scan-barcode.png');?>" class="imaged w48"/>
						</div>
						<h4 class="strong" style="color: #10002B;">Barcode</h4>
					</a>
				</div>
				-->
			</div>
		</div>
	
		<!-- * Menu -->
		
		<?php 
			$dtpengunjunghari = $this->model_app->getAppPengunjungHari();
			$dtpengunjungbulan = $this->model_app->getAppPengunjungBulan();
			$dtpengunjungtahun = $this->model_app->getAppPengunjungTahun();
			
			foreach($dtpengunjunghari as $row){
				$pengunjunghari = $row->jumlah_tiket;
				$pendapatanhari = $row->amount_tiket;
			}
			
			foreach($dtpengunjungbulan as $row){
				$pengunjungbulan = $row->jumlah_tiket;
				$pendapatanbulan = $row->amount_tiket;
			}
			
			foreach($dtpengunjungtahun as $row){
				$pengunjungtahun = $row->jumlah_tiket;
				$pendapatantahun = $row->amount_tiket;
			}
		?>
		
		<!-- Stats -->
		<div class="row mt-2">
			<div class="col-6">
				<div class="stat-box" style="border: 2px solid #00515E;">
					<div class="title" style="color: #10002B;">Pengunjung Hari Ini</div>
					<div class="row">
						<div class="col">
							<div class="value" style="color: #00515E; font-size: 37px;"><?php if(!empty($pengunjunghari)){ echo $pengunjunghari; } else { echo '0'; };?></div>
						</div>
						<div class="col">
							<img style="float: right;" src="<?php echo base_url('assets/app/img/svg/linear/people.svg');?>" class="imaged w36"/>
						</div>
					</div>
				</div>
			</div>
			<div class="col-6">
				<div class="stat-box" style="border: 2px solid #00515E;">
					<div class="title" style="color: #10002B;">Pengunjung Bulan Ini</div>
					<div class="row">
						<div class="col">
							<div class="value" style="color: #00515E; font-size: 37px;"><?php if(!empty($pengunjungbulan)){ echo $pengunjungbulan; } else { echo '0'; };?></div>
						</div>
						<div class="col">
							<img style="float: right;" src="<?php echo base_url('assets/app/img/svg/linear/people.svg');?>" class="imaged w36"/>
						</div>
					</div>
				</div>
			</div>
		</div>
       
		
		<div class="row mt-2 mb-2">
			<div class="col-12">
				<div class="stat-box" style="border: 2px solid #00515E;">
					<div class="title" style="color: #10002B;">Pengunjung Tahun Ini</div>
					<div class="row">
						<div class="col">
							<div class="value" style="color: #00515E; font-size: 37px;"><?= $pengunjungtahun;?></div>
						</div>
						<div class="col">
							<img style="float: right;" src="<?php echo base_url('assets/app/img/svg/linear/people.svg');?>" class="image-block imaged w36"/>
						</div>
					</div>
				</div>
			</div>
		</div>
		 <!-- * Stats -->
		
		<div class="row mt-2 mb-2">
			<div class="col-12">
				<div class="stat-box" style="border: 2px solid #00515E;">
					<div class="title" style="color: #10002B;">Pendapatan Tiket Hari Ini</div>
					<div class="row">
						<div class="col">
							<div class="value" style="color: #00515E; font-size: 37px;"><?php if(!empty($pendapatanhari)){ echo number_to_currency($pendapatanhari, 'IDR', 'id_ID', 0); } else { echo number_to_currency(0, 'IDR', 'id_ID', 0); }?></div>
						</div>
						<div class="col">
							<img style="float: right;" src="<?php echo base_url('assets/app/img/svg/linear/money-tick.svg');?>" class="image-block imaged w36"/>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div class="row mt-2 mb-2">
			<div class="col-12">
				<div class="stat-box" style="border: 2px solid #00515E;">
					<div class="title" style="color: #10002B;">Pendapatan Tiket Bulan Ini</div>
					<div class="row">
						<div class="col">
							<div class="value" style="color: #00515E; font-size: 37px;"><?php if(!empty($pendapatanbulan)){ echo number_to_currency($pendapatanbulan, 'IDR', 'id_ID', 0); } else { echo number_to_currency(0, 'IDR', 'id_ID', 0); }?></div>
						</div>
						<div class="col">
							<img style="float: right;" src="<?php echo base_url('assets/app/img/svg/linear/money-tick.svg');?>" class="image-block imaged w36"/>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div class="row mt-2 mb-2">
			<div class="col-12">
				<div class="stat-box" style="border: 2px solid #00515E;">
					<div class="title" style="color: #10002B;">Pendapatan Tiket Tahun Ini</div>
					<div class="row">
						<div class="col">
							<div class="value" style="color: #00515E; font-size: 37px;"><?php if(!empty($pendapatantahun)){ echo number_to_currency($pendapatantahun, 'IDR', 'id_ID', 0); } else { echo number_to_currency(0, 'IDR', 'id_ID', 0); }?>
						</div>
						<div class="col">
							<img style="float: right;" src="<?php echo base_url('assets/app/img/svg/linear/money-tick.svg');?>" class="image-block imaged w36"/>
						</div>
					</div>
				</div>
			</div>
		</div>
        <!-- * Stats -->
		
	</div>
	</div>
</div>
