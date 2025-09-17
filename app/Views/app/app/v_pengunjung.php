
<div class="appHeader">
	<div class="pageTitle">
		
		<img src="<?php echo base_url('assets/app/img/logo.png');?>" alt="logo" class="logo">
	</div>
</div>

<div id="appCapsule">
<?php
	use App\Models\Model_app;
	$this->model_app = new Model_app;
	
	$idx['id_wisata'] = session()->get('id_wisata');
	$dtwisata = $this->model_app->getSelectedData('wisata',$idx)->getResult();
	foreach($dtwisata as $row){
		$id_wisata = $row->id_wisata;
		$nama_wisata = $row->nama_wisata;
	}
			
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
	<!--
	<div class="section">
		<div class="section-title text-center">Rekap Pengunjung</div>

		<div class="row mt-2">
			<div class="col-6">
				<div class="stat-box" style="border: 2px solid #00515E;">
					<div class="title" style="color: #10002B;">Pengunjung Hari Ini</div>
					<div class="row">
						<div class="col">
							<div class="value" style="color: #00515E; font-size: 37px;"><?= $pengunjunghari;?></div>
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
							<div class="value" style="color: #00515E; font-size: 37px;"><?= $pengunjungbulan;?></div>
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
	</div>
	-->
	
	<div class="section">
		<div class="section-title text-center">Rekap Pengunjung</div>
		<input type="hidden" name="#" value="#">	
		<form action="#" method="post" id="search-form">
			<input type="hidden" id="wisata" name="wisata" value="<?= $id_wisata;?>">
			
			<div class="form-group boxed">
				<div class="input-wrapper">
					<input type="date" class="form-control" id="tanggal" value="<?= date('Y-m-d');?>"placeholder="Text Input">
				</div>
			</div>
		</form>
	</div>

	<div class="section mb-3">
		<div id="result_data"></div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function() {
		var id = $("#wisata").val();
		var tgl = $("#tanggal").val();
		$.ajax({
			url : "<?php echo base_url('appadmin/get_pengunjung'); ?>",
			type: 'GET',
			data: {
				'id':id,	
				'tgl':tgl,
			},
			beforeSend: function(s){
				$('#result_data').html('<div class="row mt-2"><div class="col-12"><div class="alert alert-warning">Please wait...</div></div></div>');
			},
			success: function(data){
				$('#result_data').html(data);
			},
			failed: function(data){
				alert('Gagal mendapatkan data');
			}
		});
	});
	jQuery(function($) {		
		$("#tanggal").change(function(e){
			var id = $("#wisata").val();
			var tgl = $("#tanggal").val();
			$.ajax({
				url : "<?php echo base_url('appadmin/get_pengunjung'); ?>",
				type: 'GET',
				data: {
					'id':id,
					'tgl':tgl,
				},
				beforeSend: function(s){
					$('#result_data').html('<div class="row mt-2"><div class="col-12"><div class="alert alert-warning">Please wait...</div></div></div>');
				},
				success: function(data){
					$('#result_data').html(data);
				},
				failed: function(data){
					alert('Gagal mendapatkan data');
				}
			});
		});
	});
</script>
