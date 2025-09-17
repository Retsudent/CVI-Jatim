<div class="content">
	<div class="row">
		<div class="col-lg-12">
			<div class="card border-top-3 border-top-primary border-bottom-3 border-bottom-primary rounded-0">		
				<?php echo $peta['html'];?>
			</div>
		</div>
		
		<!--
		<div class="col-lg-3">
			<div class="card border-top-3 border-top-primary border-bottom-3 border-bottom-primary rounded-0">		
				<div class="card-header bg-primary text-white header-elements-inline">
					<h6 class="card-title">FILTER PETA</h6>
				</div>
				
				<div class="card-body bg-white">
					<form role="form" action="<?php echo site_url('halte/fpeta');?>" method="post">
					<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
					<div class="form-group row">
						<select class="form-control select-search" id="status" name="status" data-placeholder="Pilih status halte">
							<option></option>
							<option value="EKSISTING">EKSISTING</option>
							<option value="KEBUTUHAN">KEBUTUHAN</option>
							<option value="TERMINAL">TERMINAL</option>
						</select>
					</div>
					<div class="form-group row">
						<select class="form-control select-search" id="jalan" name="jalan" data-placeholder="Pilih nama jalan">
							<option></option>
							<?php foreach($dt_jalan as $row){?>
							<option value="<?php echo $row->id_jalan;?>"><?php echo $row->nama_jalan;?></option>
							<?php } ?>
						</select>
					</div>
					
					<div class="form-group row">
						<select class="form-control select-search" id="trayek" name="trayek" data-placeholder="Pilih trayek">
							<option></option>
							<?php foreach($dt_trayek as $row){?>
							<option value="<?php echo $row->nama_trayek;?>"><?php echo $row->nama_trayek;?></option>
							<?php } ?>
						</select>
					</div>
					
					<div class="text-center">
						<button type="submit" class="btn btn-labeled btn-labeled-right bg-primary">Filter Peta <b><i class="icon-search4"></i></b></button>
					</div>
				</div>
			</div>
		</div>
		-->
	</div>
</div>