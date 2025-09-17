<div class="card">
	<div class="card-header">
		<h5 class="mb-0">Formulir <?php echo $headertitle; ?></h5>
	</div>

	<?php foreach($dt_operator as $row){ ?>
	<div class="card-body border-top">
		<form action="<?php echo site_url('master/proseseditoperator/'.$row->id_user); ?>" method="post">
			<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
			<input type="hidden" name="idx" value="<?= $row->id_user; ?>">
			
			<legend class="fs-base fw-bold border-bottom pb-2 mb-3">Data Operator</legend>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Nama</label>
				<div class="col-lg-4">
					<input type="text" name="nama" id="nama" value="<?= $row->nama;?>" class="form-control" placeholder="Nama" required>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">No WhatsApp</label>
				<div class="col-lg-4">
					<input type="text" name="telp" id="telp" value="<?= $row->telp;?>" class="form-control" placeholder="No whatsapp" required>
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Email</label>
				<div class="col-lg-4">
					<input type="email" name="email" id="email" value="<?= $row->email;?>" class="form-control" placeholder="Alamat Email" required>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Hak Akses</label>
				<div class="col-lg-4">
					<select id="akses" name="akses" class="form-control form-control-select2" data-placeholder="Pilih hak akses..." required>
						<option></option>
						<?php foreach ($dt_akses as $aks) { 
							if($row->akses==$aks->id_akses){ ?>
							<option value="<?= $row->akses; ?>" selected><?= $aks->nama_akses; ?></option>
						<?php } else { ?>
							<option value="<?= $aks->id_akses; ?>"><?= $aks->nama_akses; ?></option>
						<?php }} ?>
					</select>
				</div>
			</div>
			
			<legend class="fs-base fw-bold border-bottom pb-2 mb-3">Data Akun</legend>
			
			<div id="info"></div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Username</label>
				<div class="col-lg-4">
					<input type="text" id="username" name="username" value="<?= $row->username;?>" class="form-control" placeholder="Username" required>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Password</label>
				<div class="col-lg-4">
					<input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
				</div>
			</div>
			

			<div class="text-end">
				<button type="submit" id="simpan" class="btn btn-primary" onclick="return confirm('Anda yakin data sudah benar?')">Kirim Formulir <i class="ph-paper-plane-tilt ms-2"></i></button>
			</div>
		</form>
	</div>
	<?php } ?>
</div>

<script type="text/javascript">
	jQuery(function($) {
		$("#username").keyup(function() {
			if ($("#username").val().length > 4) {
				var user = $("#username").val();

				$.ajax({
					url: "<?php echo base_url('master/get_cekusername'); ?>",
					type: 'GET',
					data: {
						'id': user,
					},
					
					success: function(response) {
						var obj = JSON.parse(response);
						if (obj == 0) {
							$("#info").html('');
							$("#nama").prop('disabled', false);
							$("#password").prop('disabled', false);
							$("#simpan").prop('disabled', false);
						} else {
							$("#info").html("<div class='alert alert-danger border-0 alert-dismissible fade show'>Username sudah terdaftar, Gunakan username lain.</div>");
							$("#nama").prop('disabled', true);
							$("#password").prop('disabled', true);
							$("#simpan").prop('disabled', true);
						}
					}
				});
			}
			return false;
		});
	});
</script>