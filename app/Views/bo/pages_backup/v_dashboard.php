<?php
	$this->model = new \App\Models\Model_app;
	
	$pelmasuk = $this->model->getCountPelMasuk();
	$pelproses = $this->model->getCountPelProses();
	$pelselesai = $this->model->getCountPelSelesai();
?>
	
<div class="content">
	<!--
	<div class="mb-3 pt-2">
		<h6 class="mb-0 font-weight-semibold">
			Pelayanan KKPR
		</h6>
		<span class="text-muted d-block">Permohonan KKPR Non Berusahan, Verifikasi Pernyataan Mandiri UMK OSS, Verifikasi KKPR Terbit Otomatis</span>
	</div>
	
	<div class="row">
		<div class="col-sm-6 col-xl-4">
			<div class="card card-body bg-slate has-bg-image">
				<div class="media">
					<div class="media-body">
						<h3 class="mb-0"><?= $pelmasuk;?></h3>
						<span class="text-uppercase font-size-xs">DOKUMEN MASUK</span>
					</div>

					<div class="ml-3 align-self-center">
						<i class="icon-file-upload icon-3x opacity-75"></i>
					</div>
				</div>
			</div>
		</div>

		<div class="col-sm-6 col-xl-4">
			<div class="card card-body bg-warning has-bg-image">
				<div class="media">
					<div class="media-body">
						<h3 class="mb-0"><?= $pelproses;?></h3>
						<span class="text-uppercase font-size-xs">DALAM PROSES</span>
					</div>

					<div class="ml-3 align-self-center">
						<i class="icon-file-download icon-3x opacity-75"></i>
					</div>
				</div>
			</div>
		</div>
		
		<div class="col-sm-6 col-xl-4">
			<div class="card card-body bg-success has-bg-image">
				<div class="media">
					<div class="media-body">
						<h3 class="mb-0"><?= $pelselesai;?></h3>
						<span class="text-uppercase font-size-xs">SELESAI</span>
					</div>

					<div class="ml-3 align-self-center">
						<i class="icon-file-text2 icon-3x opacity-75"></i>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<!--
	<div class="mb-3 pt-2">
		<h6 class="mb-0 font-weight-semibold">
			Pelayanan Reklame
		</h6>
		<span class="text-muted d-block">Permohonan Kajian Reklame</span>
	</div>
	
	<div class="row">
		<div class="col-sm-6 col-xl-4">
			<div class="card card-body bg-slate has-bg-image">
				<div class="media">
					<div class="media-body">
						<h3 class="mb-0"></h3>
						<span class="text-uppercase font-size-xs">DOKUMEN MASUK</span>
					</div>

					<div class="ml-3 align-self-center">
						<i class="icon-file-upload icon-3x opacity-75"></i>
					</div>
				</div>
			</div>
		</div>

		<div class="col-sm-6 col-xl-4">
			<div class="card card-body bg-warning has-bg-image">
				<div class="media">
					<div class="media-body">
						<h3 class="mb-0"></h3>
						<span class="text-uppercase font-size-xs">DALAM PROSES</span>
					</div>

					<div class="ml-3 align-self-center">
						<i class="icon-file-download icon-3x opacity-75"></i>
					</div>
				</div>
			</div>
		</div>
		
		<div class="col-sm-6 col-xl-4">
			<div class="card card-body bg-success has-bg-image">
				<div class="media">
					<div class="media-body">
						<h3 class="mb-0"></h3>
						<span class="text-uppercase font-size-xs">SELESAI</span>
					</div>

					<div class="ml-3 align-self-center">
						<i class="icon-file-text2 icon-3x opacity-75"></i>
					</div>
				</div>
			</div>
		</div>
	</div>
	-->
</div>