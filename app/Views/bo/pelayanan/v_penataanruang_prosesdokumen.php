<?php foreach($dt_pelayanan as $row){ ?>
<div class="content">			
	<div class="card border-top-3 border-top-primary border-bottom-3 border-bottom-primary rounded-0">		
		<div class="card-header bg-primary text-white header-elements-inline">
			<h6 class="card-title"><?= strtoupper($headertitle);?></h6>
		</div>
		
		<div class="card-body bg-white">
			<form action="<?= site_url('pelayanan/trprosesdokumenpelayanan');?>" method="post" enctype="multipart/form-data">
			<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<input type="hidden" name="id_pelayanan" value="<?php echo $row->id_pelayanan;?>">
				
				<legend class="text-uppercase font-size-sm font-weight-bold">DATA PERMOHONAN</legend>
						
				<div class="form-group row">
					<label class="col-lg-2 col-form-label text-right" for="jenis_layanan">Jenis Pelayanan <span class="text-danger">*</span></label>
					<div class="col-lg-10">
						<input type="text" class="form-control" name="jenis_layanan" id="jenis_layanan" value="<?= $row->nama_pelayanan;?>" required>
					</div>
				</div>
				
				<div class="form-group row">
					<label class="col-lg-2 col-form-label text-right" for="no_registrasi">Nomor Registrasi <span class="text-danger">*</span></label>
					<div class="col-lg-10">
						<input type="text" class="form-control" name="no_registrasi" id="no_registrasi" value="<?= $row->no_registrasi;?>" required>
					</div>
				</div>
				
				<div class="form-group row">
					<label class="col-lg-2 col-form-label text-right" for="nama_pemohon">Nama Pemohon <span class="text-danger">*</span></label>
					<div class="col-lg-10">
						<input type="text" class="form-control" name="nama_pemohon" id="nama_pemohon" value="<?= $row->nama_pemohon;?>" required>
					</div>
				</div>
				
				<div class="form-group row">
					<label class="col-lg-2 col-form-label text-right" for="alamat_pemohon">Alamat Pemohon <span class="text-danger">*</span></label>
					<div class="col-lg-4">
						<textarea class="form-control" name="alamat_pemohon" id="alamat_pemohon" placeholder="Alamat pemohon" required><?= $row->alamat_pemohon;?></textarea>
					</div>

					<label class="col-lg-2 col-form-label text-right" for="kab_pemohon">Kota / Kabupaten <span class="text-danger">*</span></label>
					<div class="col-lg-4">
						<select class="form-control select-search" id="kab_pemohon" name="kab_pemohon" data-placeholder="Pilih kota / kabupaten" required>
							<option></option>
							<?php foreach($dtkabupaten as $kab){ 
							if($row->kab_pemohon==$kab->id_kabupaten){?>
							<option value="<?= $kab->id_kabupaten;?>" selected><?= $kab->nama_kabupaten;?></option>
							<?php } else { ?>
							<option value="<?= $kab->id_kabupaten;?>"><?= $kab->nama_kabupaten;?></option>
							<?php }} ?>
						</select>
					</div>
				</div>
				
				<div class="form-group row">
					<label class="col-lg-2 col-form-label text-right" for="kec_pemohon">Kecamatan <span class="text-danger">*</span></label>
					<div class="col-lg-4">
						<select class="form-control select-search" id="kec_pemohon" name="kec_pemohon" data-placeholder="Pilih kecamatan" required>
							<option></option>
							<?php foreach($dtkecamatanpemohon as $kecp){ 
							if($row->kec_pemohon==$kecp->id_kecamatan){?>
							<option value="<?= $kecp->id_kecamatan;?>" selected><?= $kecp->nama_kecamatan;?></option>
							<?php } else { ?>
							<option value="<?= $kecp->id_kecamatan;?>"><?= $kecp->nama_kecamatan;?></option>
							<?php }} ?>
						</select>
					</div>
					
					<label class="col-lg-2 col-form-label text-right" for="desa_pemohon">Desa / Kelurahan<span class="text-danger">*</span></label>
					<div class="col-lg-4">
						<select class="form-control select-search" id="desa_pemohon" name="desa_pemohon" data-placeholder="Pilih desa / kelurahan" required>
							<option></option>
							<?php foreach($dtdesapemohon as $desp){ 
							if($row->desa_pemohon==$desp->id_desa){?>
							<option value="<?= $desp->id_desa;?>" selected><?= $desp->nama_desa;?></option>
							<?php } else { ?>
							<option value="<?= $desp->id_desa;?>"><?= $desp->nama_desa;?></option>
							<?php }} ?>
						</select>
					</div>
				</div>
				
				<div class="form-group row">
					<label class="col-lg-2 col-form-label text-right" for="alamat_lokasi">Alamat Lokasi Kegiatan<span class="text-danger">*</span></label>
					<div class="col-lg-4">
						<textarea class="form-control" name="alamat_lokasi" id="alamat_lokasi" placeholder="Alamat lokasi" required><?= $row->alamat_lokasi;?></textarea>
					</div>
					
					<label class="col-lg-2 col-form-label text-right" for="kec_lokasi">Kecamatan <span class="text-danger">*</span></label>
					<div class="col-lg-4">
						<select class="form-control select-search" id="kec_lokasi" name="kec_lokasi" data-placeholder="Pilih kecamatan" required>
							<option></option>
							<?php foreach($dtkecamatan as $kec){ 
							if($row->kec_lokasi==$kec->id_kecamatan){?>
							<option value="<?= $kec->id_kecamatan;?>" selected><?= $kec->nama_kecamatan;?></option>
							<?php } else { ?>
							<option value="<?= $kec->id_kecamatan;?>"><?= $kec->nama_kecamatan;?></option>
							<?php }} ?>
						</select>
					</div>
				</div>
				
				<div class="form-group row">
					<label class="col-lg-2 col-form-label text-right" for="desa_lokasi">Desa / Kelurahan<span class="text-danger">*</span></label>
					<div class="col-lg-4">
						<select class="form-control select-search" id="desa_lokasi" name="desa_lokasi" data-placeholder="Pilih desa / kelurahan" required>
							<option></option>
							<?php foreach($dtdesalokasi as $desl){ 
							if($row->desa_lokasi==$desl->id_desa){?>
							<option value="<?= $desl->id_desa;?>" selected><?= $desl->nama_desa;?></option>
							<?php } else { ?>
							<option value="<?= $desl->id_desa;?>"><?= $desl->nama_desa;?></option>
							<?php }} ?>
						</select>
					</div>
					
					<label class="col-lg-2 col-form-label text-right" for="telp">Telepon <span class="text-danger">*</span></label>
					<div class="col-lg-2">
						<input type="text" class="form-control" name="telp" id="telp" value="<?= $row->telp;?>" required>
					</div>
				</div>
				
				
				<div class="form-group row">
					<label class="col-lg-2 col-form-label text-right" for="email">Alamat Email <span class="text-danger">*</span></label>
					<div class="col-lg-4">
						<input type="text" class="form-control" name="email" id="email" value="<?= $row->email;?>" placeholder="Alamat email">
					</div>
					
					<label class="col-lg-2 col-form-label text-right" for="luas_lahan">Luas Lahan <span class="text-danger">*</span></label>
					<div class="col-lg-4">
						<div class="input-group">
							<input type="text" class="form-control" name="luas_lahan" id="luas_lahan" value="<?= $row->luas_lahan;?>" required>
							<span class="input-group-append">
								<span class="input-group-text bg-danger text-white">m<sup>2</sup></span>
							</span>
						</div>
					</div>
				</div>
				
				<div class="form-group row"> 
					<label class="col-lg-2 col-form-label text-right" for="luas_bangunan">Luas Bangunan <span class="text-danger">*</span></label>
					<div class="col-lg-4">
						<div class="input-group">
							<input type="text" class="form-control" name="luas_bangunan" id="luas_bangunan" value="<?= $row->luas_bangunan;?>" required>
							<span class="input-group-append">
								<span class="input-group-text bg-danger text-white">m<sup>2</sup></span>
							</span>
						</div>
					</div>
					
					<label class="col-lg-2 col-form-label text-right" for="jumlah_lantai">Jumlah Lantai <span class="text-danger">*</span></label>
					<div class="col-lg-4">
						<input type="text" class="form-control" name="jumlah_lantai" id="jumlah_lantai" value="<?= $row->jumlah_lantai;?>" required>
					</div>
				</div>
				
				<div class="form-group row"> 
					<label class="col-lg-2 col-form-label text-right" for="nib">NIB <span class="text-danger">*</span></label>
					<div class="col-lg-4">
						<input type="text" class="form-control" name="nib" id="nib" value="<?= $row->nib;?>" required>
					</div>
					
					<label class="col-lg-2 col-form-label text-right" for="kbli">KBLI <span class="text-danger">*</span></label>
					<div class="col-lg-4">
						<input type="text" class="form-control" name="kbli" id="kbli" value="<?= $row->kbli;?>" required>
					</div>
				</div>
				
				<legend class="text-uppercase font-size-sm font-weight-bold">DOKUMEN PERMOHONAN</legend>
				
				<div class="form-group row"> 
					<label class="col-lg-10 col-form-label <?php if($row->catatan_nib!=''){ echo 'text-danger'; } ?>" for="catatan_nib">Nomor Induk Berusaha</label>
					<div class="col-lg-2">
						<?php if($row->doc_nib!=''){ ?>
						<a href="<?= site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_nib);?>" class="btn btn-info" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
						<?php } else { ?>
						<a href="#" class="btn btn-danger"></i>Dokumen Tidak Ada</a>
						<?php } ?>
					</div>
				</div>
				<?php if($row->jenis_layanan==3){ ?>
				<div class="form-group row"> 
					<label class="col-lg-10 col-form-label <?php if($row->catatan_usahamicro!=''){ echo 'text-danger'; } ?>" for="catatan_usahamicro">Surat Pernyataan Usaha Micro atau Kecil Terkait Tata Ruang</label>
					<div class="col-lg-2">
						<?php if($row->doc_usahamicro!=''){ ?>
						<a href="<?= site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_usahamicro);?>" class="btn btn-info" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
						<?php } else { ?>
						<a href="#" class="btn btn-danger"></i>Dokumen Tidak Ada</a>
						<?php } ?>
					</div>
				</div>
				<?php } else if($row->jenis_layanan==4){ ?>
				<div class="form-group row"> 
					<label class="col-lg-10 col-form-label <?php if($row->catatan_kkpr!=''){ echo 'text-danger'; } ?>" for="catatan_kkpr">KKPR dari sistem OSS</label>
					<div class="col-lg-2">
						<?php if($row->doc_kkpr!=''){ ?>
						<a href="<?= site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_kkpr);?>" class="btn btn-info" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
						<?php } else { ?>
						<a href="#" class="btn btn-danger"></i>Dokumen Tidak Ada</a>
						<?php } ?>
					</div>
				</div>
				
				<div class="form-group row"> 
					<label class="col-lg-10 col-form-label <?php if($row->catatan_kkprlain!=''){ echo 'text-danger'; } ?>" for="catatan_kkprlain">Dokumen Pendukung Penerbitan KKPR Otomatis</label>
					<div class="col-lg-2">
						<?php if($row->doc_kkprlain!=''){ ?>
						<a href="<?= site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_kkprlain);?>" class="btn btn-info" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
						<?php } else { ?>
						<a href="#" class="btn btn-danger"></i>Dokumen Tidak Ada</a>
						<?php } ?>
					</div>
				</div>
				<?php } ?>
				<div class="form-group row"> 
					<label class="col-lg-10 col-form-label <?php if($row->catatan_tanah!=''){ echo 'text-danger'; } ?>" for="catatan_tanah">Surat Kepemilikan Tanah</label>
					<div class="col-lg-2">
						<?php if($row->doc_tanah!=''){ ?>
						<a href="<?= site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_tanah);?>" class="btn btn-info" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
						<?php } else { ?>
						<a href="#" class="btn btn-danger"></i>Dokumen Tidak Ada</a>
						<?php } ?>
					</div>
				</div>
				
				<div class="form-group row"> 
					<label class="col-lg-10 col-form-label <?php if($row->catatan_fotolokasi!=''){ echo 'text-danger'; } ?>" for="catatan_fotolokasi">Koordinat Lokasi dan Foto Kondisi Eksisting</label>
					<div class="col-lg-2">
						<?php if($row->doc_fotolokasi!=''){ ?>
						<a href="<?= site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_fotolokasi);?>" class="btn btn-info" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
						<?php } else { ?>
						<a href="#" class="btn btn-danger"></i>Dokumen Tidak Ada</a>
						<?php } ?>
					</div>
				</div>
				
				<div class="form-group row"> 
					<label class="col-lg-10 col-form-label <?php if($row->catatan_siteplan!=''){ echo 'text-danger'; } ?>" for="catatan_siteplan">Gambaran Rencana Tapak / Pembangunan Lahan</label>
					<div class="col-lg-2">
						<?php if($row->doc_siteplan!=''){ ?>
						<a href="<?= site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_siteplan);?>" class="btn btn-info" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
						<?php } else { ?>
						<a href="#" class="btn btn-danger"></i>Dokumen Tidak Ada</a>
						<?php } ?>
					</div>
				</div>
				
				<div class="form-group row"> 
					<label class="col-lg-10 col-form-label <?php if($row->catatan_akta!=''){ echo 'text-danger'; } ?>" for="catatan_akta">Akta Pendirian Perusahaan</label>
					<div class="col-lg-2">
						<?php if($row->doc_akta!=''){ ?>
						<a href="<?= site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_akta);?>" class="btn btn-info" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
						<?php } else { ?>
						<a href="#" class="btn btn-danger"></i>Dokumen Tidak Ada</a>
						<?php } ?>
					</div>
				</div>
				
				<div class="form-group row"> 
					<label class="col-lg-10 col-form-label <?php if($row->catatan_keaslian!=''){ echo 'text-danger'; } ?>" for="catatan_keaslian">keaslian Pendirian Perusahaan</label>
					<div class="col-lg-2">
						<?php if($row->doc_keaslian!=''){ ?>
						<a href="<?= site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_keaslian);?>" class="btn btn-info" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
						<?php } else { ?>
						<a href="#" class="btn btn-danger"></i>Dokumen Tidak Ada</a>
						<?php } ?>
					</div>
				</div>
				
				<legend class="text-uppercase font-size-sm font-weight-bold">HASIL KAJIAN</legend>
				
				<div class="form-group row">
					<label class="col-lg-3 col-form-label" for="hasil_kajian">Status Hasil Kajian <span class="text-danger">*</span></label>
					<div class="col-lg-9">
						<select class="form-control select-search" id="hasil_kajian" name="hasil_kajian" data-placeholder="Pilih status hasil kajian" required>
							<option></option>
							<option value="6">INPUT HASIL KAJIAN</option>
							<option value="5">PEMBAHASAN FPR</option>
						</select>
					</div>
				</div>
				
				<div id="form_hasil"></div>
				
				<hr/>

				<div class="text-center mt-3">	
					<button type="submit" id="simpan" class="btn btn-primary btn-lg" onclick="return confirm('Anda yakin data sudah benar?')">Proses Kajian<i class="icon-checkmark3 ml-2"></i></button>
				</div>
			</form>
		</div>
	</div>
</div>
<?php } ?>

<script type="text/javascript">
	jQuery(function($) {		
		$('#hasil_kajian').on('change',function(){
			var hk = $("#hasil_kajian").val();
			$('#form_hasil').empty();;
			
			$.ajax({
				url: "<?php echo base_url('pelayanan/get_formhasil'); ?>",
				type: 'GET',
				data: {
					'hk':hk,
				},
				success: function(data){
					$('#form_hasil').html(data);
				},
				failed: function(data){
					alert('Gagal mendapatkan data');
				}
			});
		});
	});
</script>