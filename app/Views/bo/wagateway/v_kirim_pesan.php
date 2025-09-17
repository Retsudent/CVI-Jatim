<div class="content">
	<div class="card border-top-3 border-top-primary border-bottom-3 border-bottom-primary rounded-0">
		<div class="card-header bg-primary text-white header-elements-inline">
			<h6 class="card-title">Formulir <?php echo $headertitle; ?></h6>
		</div>

		<div class="card-body bg-white">
			<form action="<?php echo site_url('wagateway/proseskirimpesan'); ?>" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">

				<div class="row">
					<div class="col-sm-12">
						<div class="form-group row">
							<label class="col-lg-2 col-form-label" for="penerima">Penerima</label>
							<div class="col-lg-10">
								<input type="text" class="form-control" name="penerima" id="penerima" placeholder="Nomor WhatsApp" required>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-2 col-form-label" for="pesan">Pesan</label>
							<div class="col-lg-10">
								<textarea class="form-control" id="pesan" name="pesan" rows="4" placeholder="Pesan WhatsApp"></textarea>
							</div>
						</div>

						<div class="text-center">
							<button type="submit" class="btn bg-primary" onclick="return confirm('Anda yakin akan mengirimkan pesan blast?')"><i class="icon-enter mr-1"></i>Proses Kirim Pesan</button>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>