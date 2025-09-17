<?php foreach ($dt_operator as $row) { ?>
	<div class="content">

		<div class="card border-top-3 border-top-primary border-bottom-3 border-bottom-primary rounded-0">
			<div class="card-header bg-primary text-white header-elements-inline">
				<h6 class="card-title">FORMULIR <?php echo strtoupper($headertitle); ?></h6>
			</div>

			<div class="card-body bg-white">
				<form action="<?php echo site_url('master/proseseditoperator/' . $row->id_user); ?>" method="post">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<legend class="text-uppercase font-size-sm font-weight-bold">DATA OPERATOR</legend>

					<div class="form-group row">
						<label class="col-lg-2 col-form-label" for="nama">Nama</label>
						<div class="col-lg-4">
							<input type="text" class="form-control" id="nama" name="nama" value="<?php echo $row->nama; ?>" placeholder="nama operator" required>
						</div>

						<label class="col-lg-2 col-form-label" for="alamat">Alamat Lengkap</label>
						<div class="col-lg-4">
							<textarea class="form-control" id="alamat" name="alamat" rows="2" placeholder="Alamat operator"><?php echo $row->alamat; ?></textarea>
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-2 col-form-label" for="telp">No Telp</label>
						<div class="col-lg-4">
							<input type="tel" class="form-control" id="telp" name="telp" value="<?php echo $row->telp; ?>" placeholder="No whatsapp">
						</div>

						<label class="col-lg-2 col-form-label" for="akses">Hak Akses</label>
						<div class="col-lg-4">
							<select class="form-control select-search" id="akses" name="akses" data-placeholder="Pilih hak akses" required>
								<option></option>
								<?php foreach ($dt_akses as $aks) {
									if ($aks->id_akses == $row->akses) { ?>
										<option value="<?php echo $row->akses; ?>" selected><?php echo $aks->nama_akses; ?></option>
									<?php } else { ?>
										<option value="<?php echo $aks->id_akses; ?>"><?php echo $aks->nama_akses; ?></option>
								<?php }
								} ?>
							</select>
						</div>
					</div>

					<legend class="text-uppercase font-size-sm font-weight-bold">DATA AKUN</legend>

					<div id="info"></div>

					<div class="form-group row">
						<label class="col-lg-2 col-form-label" for="username">Username</label>
						<div class="col-lg-4">
							<input type="text" class="form-control" id="username" name="username" value="<?php echo $row->username; ?>" placeholder="Username" required>
						</div>

						<label class="col-lg-2 col-form-label" for="password">Password</label>
						<div class="col-lg-4">
							<input type="password" class="form-control" id="password" name="password" placeholder="Password">
						</div>
					</div>

					<div class="text-center">
						<button type="submit" id="simpan" class="btn bg-primary"><i class="icon-enter mr-1"></i>Proses Edit</button>
					</div>
				</form>
			</div>
		</div>
	</div>
<?php } ?>
<script type="text/javascript">
	jQuery(function($) {
		$("#username").keyup(function() {
			if ($("#username").val().length > 4) {
				var user = $("#username").val();

				var post_data = {
					'user': user,
					'<?php echo csrf_token(); ?>': '<?php echo csrf_hash(); ?>'
				};

				$.ajax({
					type: "post",
					url: "<?php echo base_url('master/get_cekusername'); ?>",
					cache: false,
					data: post_data,
					success: function(response) {
						var obj = JSON.parse(response);
						if (obj == "") {
							$("#info").html('');
							$("#nama").prop('disabled', false);
							$("#password").prop('disabled', false);
							$("#simpan").prop('disabled', false);
						} else {
							$("#info").html('<div class="alert alert-danger">Username sudah terdaftar, Gunakan username lain.</div>');
							$("#nama").prop('disabled', true);
							$("#password").prop('disabled', true);
							$("#simpan").prop('disabled', true);
						}
					}
				});
			}
			return false;
		});
		
		$('#password').password({
			enterPass: 'Masukan kata sandi',
			shortPass: 'Kata sandi terlalu lemah',
			containsField: 'Kata sandi tidak boleh mengandung username',
			steps: {
				// Easily change the steps' expected score here
				13: 'Kata sandi tidak aman',
				33: 'Kata sandi lemah, tambahkan kombinasi huruf & angka',
				82: 'Kata sandi sedang, tambahkan karakter khusus',
				98: 'Kata sandi kuat',
			},
			showPercent: false,
			showText: true, // shows the text tips
			animate: true, // whether or not to animate the progress bar on input blur/focus
			animateSpeed: 'fast', // the above animation speed
			field: '#username', // select the match field (selector or jQuery instance) for better password checks
		}).on('password.score', function (e, score) {
			if (score > 98) {
				$("#simpan").prop('disabled', false);
            } else {
				$("#simpan").prop('disabled', true);
            }
		});
	});
</script>