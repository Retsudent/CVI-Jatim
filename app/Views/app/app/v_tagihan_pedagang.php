<div class="appHeader">
	<div class="pageTitle">	
		<img src="<?php echo base_url('assets/app/img/logo.png');?>" alt="logo" class="logo">
	</div>
</div>


<div id="appCapsule">
	<!-- Cek Data -->
	<div class="section ">
		<div class="section-title">Cari Pedagang Pasar <?= $nama_pasar;?></div>
		<input type="hidden" name="#" value="#">	
		<form action="#" method="post" id="search-form">
			<div class="form-group searchbox">
				<input type="hidden" id="pasar" name="pasar" value="<?= $id;?>">
				<input style="border: 1px solid #09186C; border-top-left-radius: 15px; border-top-right-radius: 15px; border-bottom-right-radius: 15px; border-bottom-left-radius: 15px;" 
					type="text" name="cari" class="form-control" id="cari" placeholder="Masukkan Nama Toko/Kios" type="submit" oninvalid="this.setCustomValidity('Data tidak boleh kosong')" oninput="setCustomValidity('')" required>
				<i class="input-icon">
					<ion-icon name="search-outline" role="img" class="md hydrated" aria-label="search outline"></ion-icon>
				</i>
			</div>
		</form>
    </div>
	<!-- * Cek Data -->
	
	<div class="section mb-3">
		<div id="result_data"></div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function() {
		var idp = $("#pasar").val();
		var id = $("#cari").val();
		$.ajax({
			url : "<?php echo base_url('appadmin/get_tagihanpedagang'); ?>",
			type: 'GET',
			data: {
				'idp':idp,	
				'id':id,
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
		$("#cari").keyup(function(){
			var idp = $("#pasar").val();
			var id = $("#cari").val();
			$.ajax({
				url : "<?php echo base_url('appadmin/get_tagihanpedagang'); ?>",
				type: 'GET',
				data: {
					'idp':idp,	
					'id':id,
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
