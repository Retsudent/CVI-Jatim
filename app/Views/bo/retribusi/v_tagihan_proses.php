<?php if(!empty($dt_tagihan)){
foreach ($dt_tagihan as $row){ ?>
		
<div class="card">
	<div class="card-header">
		<h5 class="mb-0">Formulir <?= $headertitle; ?> - <?= $row->nama_lapak;?></h5>
	</div>

	<div class="card-body border-top">
		<form action="<?= site_url('retribusi/tagihanproses?id='.$row->idx.'&rdr='.$rdr); ?>" method="post">
			<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
			<input type="hidden" name="idx" value="<?= $row->idx;?>">
			<div class="row mb-3">
				<label class="col-lg-3 col-form-label text-lg-end">Nama Lapak</label>
				<div class="col-lg-3">
					<input type="text" value="<?= $row->nama_lapak;?>" class="form-control" readonly>
				</div>
				
				<label class="col-lg-3 col-form-label text-lg-end">Nama Pedagang</label>
				<div class="col-lg-3">
					<input type="text" value="<?= $row->nama_pedagang;?>" class="form-control" readonly>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-3 col-form-label text-lg-end">Tanggal Tagihan</label>
				<div class="col-lg-3">
					<input type="text" value="<?= $row->tgl_tagihan;?>" class="form-control" readonly>
				</div>
				
				<label class="col-lg-3 col-form-label text-lg-end">Kode Billing</label>
				<div class="col-lg-3">
					<input type="text" value="<?= $row->id_billing;?>" class="form-control" readonly>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-3 col-form-label text-lg-end">Tagihan</label>
				<div class="col-lg-9">
					<input type="text" value="<?= $row->tagihan;?>" class="form-control" readonly>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-3 col-form-label text-lg-end">Tanggal Pembayaran</label>
				<div class="col-lg-9">
					<input type="text" name="tgl_bayar" value="<?= date('Y-m-d');?>" class="form-control daterange-single" class="form-control" readonly>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-3 col-form-label text-lg-end">Pembayaran Retribusi</label>
				<div class="col-lg-9">
					<input type="text" name="setoran" value="<?= $row->tagihan;?>" class="form-control" placeholder="Pemmbayaran retribusi">
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-3 col-form-label text-lg-end">Nomor Referensi</label>
				<div class="col-lg-9">
					<input type="text" name="no_reff" class="form-control" placeholder="Nomor Referensi" autofocus>
					<div class="form-text text-muted">*No reff pada CMS Bank Jateng</div>
				</div>
			</div>

			<div class="text-end">
				<button type="submit" class="btn btn-primary" onclick="return confirm('Anda yakin data sudah benar?')">Kirim Formulir <i class="ph-paper-plane-tilt ms-2"></i></button>
			</div>
		</form>
	</div>
</div>
	
<?php }} else { ?>
<div class="alert alert-danger alert-icon-start alert-dismissible fade show">
	<span class="alert-icon bg-danger text-white">
		<i class="ph-x-circle"></i>
	</span>
	<span class="fw-semibold">Maaf!</span> Data Tidak Ditemukan.
	<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php } ?>


<script type="text/javascript">
	jQuery(function($) {
		$("#kecamatan").on("select2:select", function(e) {
			var kec = $("#kecamatan").val();
			$.ajax({
				url: "<?= base_url('master/get_desa'); ?>",
				type: 'GET',
				data: {
					'id': kec,
				},
				success: function(data) {
					// alert();
					console.log(data);
					// $('#makul_id').html(data);
					$("#desa").html("");
					$("#desa").append(
						"<option></option>"
					);
					$.each(JSON.parse(data), function(key, i) {
						console.log(this.id);
						$("#desa").append(
							"<option value=" + this.id_desa + ">" + this.nama_desa + "</option>"
						);
					});
				},
				failed: function(data) {
					alert('Gagal mendapatkan desa!');
				}
			});
		});
	});
</script>