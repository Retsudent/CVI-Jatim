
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
	?>	
	<div class="section">
		<div class="section-title text-center">Rekap Pendapatan</div>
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
			url : "<?php echo base_url('appadmin/get_pendapatan'); ?>",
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
				url : "<?php echo base_url('appadmin/get_pendapatan'); ?>",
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