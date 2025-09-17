<div class="card">
	<div class="card-header">
		<h5 class="mb-0">Formulir <?php echo $headertitle; ?></h5>
	</div>

	<div class="card-body border-top">
		<form action="<?= site_url('wisata/prosestambahtarif?rdr='.$rdr); ?>" method="post" id="swaform">
			<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Wisata</label>
				<div class="col-lg-4">
					<select name="wisata" id="wisata" class="form-control form-control-select2" data-placeholder="Pilih wisata..." required>
						<option></option>
						<?php foreach($dt_wisata as $row){ ?>
						<option value="<?= $row->id_wisata;?>"><?= $row->nama_wisata;?></option>
						<?php } ?>
					</select>
				</div>

				<label class="col-lg-2 col-form-label text-lg-end">Nama Tarif/Produk</label>
				<div class="col-lg-4">
					<input type="text" name="nama_tarif" id="nama_tarif" class="form-control" placeholder="Nama Tarif/Produk" required>
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Minimal Pax</label>
				<div class="col-lg-4">
					<input type="number" name="min_pax" id="min_pax" class="form-control" placeholder="Minimal pax per hari" required>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Maksimal Pax</label>
				<div class="col-lg-4">
					<input type="number" name="max_pax" id="max_pax" class="form-control" placeholder="Maksimal pax per hari" required>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Satuan Pax</label>
				<div class="col-lg-4">
					<input type="text" name="satuan_pax" id="satuan_pax" class="form-control" placeholder="Satuan pax ex kamar / orang dll" required>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Dasar Tarif</label>
				<div class="col-lg-4">
					<input type="number" name="tarif" id="tarif" class="form-control" placeholder="Tarif" required>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Diskon</label>
				<div class="col-lg-4">
					<select name="diskon" id="diskon" class="form-control form-control-select2" data-placeholder="Pilih diskon..." required>
						<option></option>
						<option value="0">Tidak</option>
						<option value="1">Ya</option>
					</select>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Persentase Diskon</label>
				<div class="col-lg-4">
					<input type="number" name="valdiskon" id="valdiskon" value="0" class="form-control" placeholder="Persentase Diskon" required>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Nominal Tarif</label>
				<div class="col-lg-4">
					<input type="number" name="nominal_tarif" id="nominal_tarif" class="form-control" placeholder="Nominal Tarif" required>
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
		$("input").keyup(function(){
			var trf = parseFloat($('#tarif').val());
			var dsk = parseFloat($('#valdiskon').val());
			var trfdsk = trf * (dsk/100);
			var nomtrf = trf - trfdsk;
			$('#nominal_tarif').val(nomtrf);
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