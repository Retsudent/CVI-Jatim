
<div class="appHeader">
	<div class="pageTitle">
		
		<img src="<?php echo base_url('assets/app/img/logo.png');?>" alt="logo" class="logo">
	</div>
</div>
<!-- * App Header -->
<!-- App Capsule -->

<!-- * App Capsule -->
<script src="<?php echo base_url('assets/app/js/plugins/apexcharts/apexcharts.min.js'); ?>"></script>



<div id="appCapsule">
	<!-- Cek Data -->
	
	<div class="section mt-2 mb-2">
		<div class="card">
			<a href="<?php echo site_url('appadmin/tambahtagihan');?>">
			<button type="button" class="btn btn-primary btn-block">
				<ion-icon name="add-outline" role="img" class="md hydrated" aria-label="add outline"></ion-icon>
				Tambah Tagihan Retribusi
			</button>
			</a>
		</div>
	</div>
	
	<div class="section ">
	<div class="section-title">Cari Data Pedagang</div>
		<input type="hidden" name="#" value="#">	
		<form action="#" method="post" id="search-form">
			<div class="form-group searchbox">
				<input style="border: 1px solid #09186C; border-top-left-radius: 15px; border-top-right-radius: 15px; border-bottom-right-radius: 15px; border-bottom-left-radius: 15px;" 
					type="text" name="nama_pedagang" class="form-control" id="nama_pedagang" placeholder="Masukkan Nama Pedagang" type="submit" oninvalid="this.setCustomValidity('Data tidak boleh kosong')" oninput="setCustomValidity('')" required>
				<i class="input-icon">
					<ion-icon name="search-outline" role="img" class="md hydrated" aria-label="search outline"></ion-icon>
				</i>
			</div>
		</form>
    </div>
	<!-- * Cek Data -->
	
	<div class="section mt-2 mb-2">
		<div class="section-title">Cari Data Tagihan Pasar</div>
		<div class="card">
			<div class="card-body">
			
				<form>
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="select4b">Pilih Pasar</label>
							<select class="form-control custom-select" id="select4b">
								<option value="1">Select 1</option>
								<option value="2">Select 2</option>
								<option value="3">Select 3</option>
								<option value="4">Select 4</option>
							</select>
						</div>
					</div>
					
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="text4b">Tanggal Mulai</label>
							<input type="date" class="form-control" id="text4b" placeholder="Text Input">
						</div>
					</div>
					
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="text4b">Tanggal Selesai</label>
							<input type="date" class="form-control" id="text4b" placeholder="Text Input">
						</div>
					</div>
					<!-- // submit cari data bisa kearah link ini ya mas
					<button  type="submit" class="btn btn-primary btn-block mt-2">Cari</button>
					-->
					<a href="<?php echo site_url('appadmin/tagihan');?>">
					<button  type="button" class="btn btn-primary btn-block mt-2">Cari</button>
					</a>
					
				</form>
				
			</div>
		</div>
	</div>
	</div>
