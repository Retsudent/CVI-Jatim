
<div class="appHeader">
	<div class="pageTitle">
		
		<img src="<?php echo base_url('assets/app/img/logo.png');?>" alt="logo" class="logo">
	</div>
</div>

<div id="appCapsule">

	<div class="section">
		<div class="section-title text-center">Rekap Pendapatan</div>
	<!-- Stats -->
		
		<div class="row mt-1 mb-2">
			<div class="col-12">
				<div class="stat-box" style="border: 2px solid #00515E;">
					<div class="title" style="color: #10002B;">Pendapatan Hari Ini</div>
						<div class="row">
							<div class="col">
								<div class="value" style="color: #00515E; font-size: 37px;">75.000</div>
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
					<div class="title" style="color: #10002B;">Pendapatan Bulan Ini</div>
						<div class="row">
							<div class="col">
								<div class="value" style="color: #00515E; font-size: 37px;">1.250.000</div>
							</div>
							<div class="col">
								<img style="float: right;" src="<?php echo base_url('assets/app/img/svg/linear/money-tick.svg');?>" class="image-block imaged w36"/>
							</div>
						</div>
				</div>
			</div>
		</div>
		
		<div class="row mt-2 mb-3">
			<div class="col-12">
				<div class="stat-box" style="border: 2px solid #00515E;">
					<div class="title" style="color: #10002B;">Pendapatan Tahun Ini</div>
						<div class="row">
							<div class="col">
								<div class="value" style="color: #00515E; font-size: 37px;">13.450.000</div>
							</div>
							<div class="col">
								<img style="float: right;" src="<?php echo base_url('assets/app/img/svg/linear/money-tick.svg');?>" class="image-block imaged w36"/>
							</div>
						</div>
				</div>
			</div>
		</div>
		<!-- * Stats -->
		
		<button type="button" class="btn btn-primary btn-block" data-bs-toggle="modal" data-bs-target="#DialogForm">Cetak Rekap</button>
		
		<div class="section-title text-center mt-2">Rincian Pendapatan Hari Ini<br>
		25 Juni 2024
		</div>
		 
		<div class="card mt-1 mb-2">
			<div class="table-responsive">
				<table class="table text-center">
					<thead>
						<tr>
							<th scope="col">Kode</th>
							<th scope="col">Dewasa</th>
							<th scope="col">Anak</th>
							<th scope="col">Total</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>X25V15</td>
							<td>2</td>
							<td>2</td>
							<td>30.000</td>
						</tr>
						<tr>
							<td>Y12A57</td>
							<td>2</td>
							<td>1</td>
							<td>25.000</td>
						</tr>
						<tr>
							<td>A5H414</td>
							<td>2</td>
							<td>0</td>
							<td>20.000</td>
						</tr>
						<tr>
							<th>TOTAL</th>
							<td><b>6</b></td>
							<td><b>3</b></td>
							<td><b>75.000</b></td>
						</tr>
						
					</tbody>
				</table>
			</div>
		</div>
		
		<!-- Dialog Form -->
		<div class="modal fade dialogbox" id="DialogForm" data-bs-backdrop="static" tabindex="-1" role="dialog">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title">Notifikasi</h5>
						</div>
						<div class="modal-body">
							Apakah anda yakin untuk mencetak dengan menggunakan kertas thermal ?
						</div>
					<div class="modal-footer">
						<div class="btn-inline">
							<button type="button" class="btn btn-text-secondary"
								data-bs-dismiss="modal">Batal</button>
							<button type="button" class="btn btn-text-primary"
								data-bs-dismiss="modal">Cetak</button>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- * Dialog Form -->
	</div>
	
	
</div>
