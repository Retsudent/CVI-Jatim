<div class="card">
	<div class="card-header">
		<h5 class="mb-0">Formulir <?php echo $headertitle; ?></h5>
	</div>

	<div class="card-body border-top">
		<form action="<?= site_url('wisata/prosestambahoperator'); ?>" method="post" id="swaform">
			<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
			
			<legend class="fs-base fw-bold border-bottom pb-2 mb-3">Data Petugas</legend>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Wisata</label>
				<div class="col-lg-10">
					<select multiple="multiple" name="wisata[]" id="wisata[]" class="form-control form-control-select2" data-placeholder="Pilih wisata..." required>
						<option></option>
						<?php foreach($dt_wisata as $row){ ?>
						<option value="<?= $row->id_wisata;?>"><?= $row->nama_wisata;?></option>
						<?php } ?>
					</select>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Nama</label>
				<div class="col-lg-4">
					<input type="text" name="nama" id="nama" class="form-control" placeholder="Nama" required>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">NIK</label>
				<div class="col-lg-4">
					<input type="text" name="nik" id="nik" class="form-control" placeholder="NIK">
				</div>
			</div>
			
			<div id="cek_telp"></div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Alamat</label>
				<div class="col-lg-4">
					<textarea name="alamat" id="alamat" class="form-control" placeholder="Alamat"></textarea>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Telepon / WA</label>
				<div class="col-lg-4">
					<input type="tel" name="telp" id="telp" class="form-control" placeholder="Nomor telepon / whatsapp" required>
					<input type="hidden" id="telp_cek" name="telp_cek">
				</div>
			</div>
			
			<legend class="fs-base fw-bold border-bottom pb-2 mb-3">Data Akun</legend>
			
			<div id="info"></div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Hak Akses</label>
				<div class="col-lg-4">
					<select id="akses" name="akses" class="form-control form-control-select2" data-placeholder="Pilih hak akses..." required>
						<option></option>
						<?php foreach ($dt_akses as $row) { ?>
							<option value="<?= $row->id_akses; ?>"><?= $row->nama_akses; ?></option>
						<?php } ?>
					</select>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Username</label>
				<div class="col-lg-4">
					<input type="text" id="username" name="username" class="form-control" placeholder="Username" required>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Password</label>
				<div class="col-lg-4">
					<input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Ulangi Password</label>
				<div class="col-lg-4">
					<input type="password" id="password" name="password1" class="form-control" placeholder="Password" required>
				</div>
			</div>

			<div class="text-end">
				<button type="button" id="simpan" class="btn btn-primary" onclick="confirmsend()" >Kirim Formulir <i class="ph-paper-plane-tilt ms-2"></i></button>
			</div>
		</form>
	</div>
</div>

<script type="text/javascript">
	jQuery(function($) {
		$("#telp").keyup(function() {
			if ($("#telp").val().length > 9) {
				var telp = $("#telp").val();
				$.ajax({
					url: "<?php echo base_url('cronjob/cekwhatsapp'); ?>",
					type: 'GET',
					data: {
						'id': telp,
					},
					success: function(response) {
						var json = JSON.parse(response);
						if (json.data[0].status == "online") {
							$("#cek_telp").html("<div class='alert alert-success border-0 alert-dismissible fade show'>Nomor Whatsapp AKTIF.</div>");
							$("#telp_cek").val("1");
						} else if (json.data[0].status == "offline") {
							$("#cek_telp").html("<div class='alert alert-danger border-0 alert-dismissible fade show'>Nomor Whatsapp TIDAK AKTIF, harap gunakan nomor yang AKTIF.</div>");
							$("#telp_cek").val("0");
						} else {
							$("#cek_telp").html("");

						}
					}
				});
			};
		});
		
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
							$("#password").prop('disabled', false);
							$("#simpan").prop('disabled', false);
						} else {
							$("#info").html("<div class='alert alert-danger border-0 alert-dismissible fade show'>Username sudah terdaftar, Gunakan username lain.</div>");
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

<script>
function confirmsend() {
    Swal.fire({
        title: 'Anda yakin data sudah benar?',
        text: "",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            $('#swaform').submit();
        }
    })
}
</script>