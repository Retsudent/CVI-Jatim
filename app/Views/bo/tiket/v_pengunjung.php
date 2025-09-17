<div class="card">		
	<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
		<h3 class="py-sm-3 mb-sm-auto"><?php echo strtoupper($headertitle);?></h3>
	</div>
	
	<div class="card-body">
		<form action="<?php echo site_url('laporan/get_rekappengunjung'); ?>" method="get" id="search-form">
			<div class="row">
				<div class="col-lg-5">
					<select multiple="multiple" name="wisata[]" id="wisata[]" class="form-control form-control-select2" data-placeholder="Pilih wisata..." required>
						<option></option>
						<?php foreach($dt_wisata as $row){ ?>
						<option value="<?= $row->id_wisata;?>"><?= $row->nama_wisata;?></option>
						<?php } ?>
					</select>
				</div>
				<div class="col-lg-5">
					<div class="input-group datepicker-range">
						<input type="text" name="awal" id="awal" class="form-control" placeholder="From">
						<input type="text" name="akhir" id="akhir" class="form-control" placeholder="To">
					</div>
				</div>
				<div class="col-lg-2">
					<button type="submit" class="btn btn-primary">
						<i class="ph-file-search me-2"></i>
						Proses
					</button>
				</div>
			</div>
		</form>

		<div id="formcari"></div>
	</div>
</div>

<script>
$('#search-form').submit(function(e) {
	e.preventDefault();
	$.ajax({
		type: $(this).attr('method'),
		url: $(this).attr('action'),
		data: $(this).serialize(),
		success: function(data) {
			$('#formcari').html(data)
		}
	});
});
</script>