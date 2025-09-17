<div class="card">
	<div class="card-header">
		<h5 class="mb-0">Formulir <?php echo $headertitle; ?></h5>
	</div>

	<div class="card-body border-top">
		<form action="<?= site_url('wisata/prosestambahpetugas/'.$idx); ?>" method="post" id="swaform">
			<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
			<input type="hidden" name="idx" value="<?= $idx; ?>">
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Wisata</label>
				<div class="col-lg-10">
					<select name="wisata" id="wisata" class="form-control form-control-select2" data-placeholder="Pilih wisata..." required>
						<option></option>
						<?php foreach($dt_wisata as $row){ ?>
						<option value="<?= $row->id_wisata;?>" selected><?= $row->nama_wisata;?></option>
						<?php } ?>
					</select>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Petugas</label>
				<div class="col-lg-10">
					<select multiple="multiple" name="petugas[]" id="petugas[]" class="form-control form-control-select2" data-placeholder="Pilih petugas..." required>
						<option></option>
						<?php foreach($dt_petugas as $row){ ?>
						<option value="<?= $row->id_user;?>"><?= $row->nama_petugas;?> - <?= $row->nama_akses;?></option>
						<?php } ?>
					</select>
				</div>
			</div>
			
			<div class="text-end">
				<button type="button" id="simpan" class="btn btn-primary" onclick="confirmsend()" >Kirim Formulir <i class="ph-paper-plane-tilt ms-2"></i></button>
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