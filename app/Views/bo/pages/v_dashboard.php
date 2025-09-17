<?php
	use App\Models\Model_app;
	$this->model_app = new Model_app;
	
	$wisata = $this->model_app->CountData('wisata');
	$pengunjung = $this->model_app->CountWhere('tiket',array('status_bayar'=>1));
	
	$dtpendapatan = $this->model_app->getAllPendapatan();
	
	foreach($dtpendapatan as $row){
		//$pengunjung = $row->jumlah_tiket;
		$pendapatan = $row->amount_tiket;
	}
?>
<div class="content">
	<div class="row">
		<div class="col-lg-4">
			<div class="card card-body">
				<div class="d-flex align-items-center">
					<i class="ph-flower-lotus ph-2x text-teal me-3"></i>

					<div class="flex-fill text-end">
						<h4 class="mb-0"><?= $wisata;?></h4>
						<span class="text-muted">Total Wisata</span>
					</div>
				</div>
			</div>
		</div>
								
		<div class="col-lg-4">
			<div class="card card-body">
				<div class="d-flex align-items-center">
					<i class="ph-users-three ph-2x text-yellow me-3"></i>

					<div class="flex-fill text-end">
						<h4 class="mb-0"><?= number_format($pengunjung, 0,'.',',');?></h4>
						<span class="text-muted">Total Pengunjung</span>
					</div>
				</div>
			</div>
		</div>
		
		<div class="col-lg-4">
			<div class="card card-body">
				<div class="d-flex align-items-center">
					<i class="ph-ticket ph-2x text-indigo me-3"></i>

					<div class="flex-fill text-end">
						<h4 class="mb-0"><?php if(!empty($pendapatan)){ echo number_to_currency($pendapatan, 'IDR', 'id_ID', 0); } else { echo number_to_currency(0, 'IDR', 'id_ID', 0); }?></h4>
						<span class="text-muted">Total Pendapatan</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
