<div class="card">
	<div class="card-header">
		<h5 class="mb-0">Formulir <?php echo $headertitle; ?></h5>
	</div>

	<div class="card-body border-top">
		<form action="<?php echo site_url('master/prosestambahbanner'); ?>" method="post" enctype="multipart/form-data" id="swaform">
			<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Jenis</label>
				<div class="col-lg-4">
					<select name="jenis" id="jenis" class="form-control form-control-select2" data-placeholder="Pilih jenis banner..." required>
						<option></option>
						<option value="Slider">Slider</option>
						<option value="Header Promo">Header Promo</option>
						<option value="Footer Promo">Footer Promo</option>
						<option value="Video">Video</option>
					</select>
				</div>
			</div>
			
			<div class="row mb-3">				
				<label class="col-lg-2 col-form-label text-lg-end">Title</label>
				<div class="col-lg-10">
					<input type="text" name="title" id="title" class="form-control" placeholder="Title banner/ slider / video" required>
				</div>
			</div>
			
			<div class="row mb-3">				
				<label class="col-lg-2 col-form-label text-lg-end">Subtitle</label>
				<div class="col-lg-10">
					<input type="text" name="subtitle" id="subtitle" class="form-control" placeholder="Subtitle banner/ slider / video" required>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">File Banner</label>
				<div class="col-lg-10">
					<input type="file" name="filebanner" id="filebanner" class="file-input" required>
					<div class="form-text text-muted">Accepted formats: gif, png, jpg. Max file size 2Mb</div>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Link</label>
				<div class="col-lg-10">
					<input type="text" name="link" id="link" class="form-control" placeholder="Link url image / video">
				</div>
			</div>
			
			<div class="text-end">
				<button type="button" class="btn btn-primary" onclick="confirmsend()">Kirim Formulir <i class="ph-paper-plane-tilt ms-2"></i></button>
			</div>
		</form>
	</div>
</div>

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