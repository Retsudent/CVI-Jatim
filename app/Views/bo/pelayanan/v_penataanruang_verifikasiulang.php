<?php foreach($dt_pelayanan as $row){ ?>
<div class="content">			
	<div class="card border-top-3 border-top-danger border-bottom-3 border-bottom-danger rounded-0">		
		<div class="card-header bg-danger text-white header-elements-inline">
			<h6 class="card-title"><?= strtoupper($headertitle);?></h6>
		</div>
		
		<div class="card-body bg-white">
			<form action="<?= site_url('pelayanan/trprosesverifulang');?>" method="post">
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
					<label class="col-lg-3 col-form-label <?php if($row->catatan_nib!=''){ echo 'text-danger'; } ?>" for="catatan_nib">Nomor Induk Berusaha</label>
					<div class="col-lg-2">
						<a href="<?php echo site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_nib);?>" class="btn <?php if($row->catatan_nib!=''){ echo 'btn-danger'; } else { echo 'btn-success'; };?>" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
					</div>
					<div class="col-lg-7">
						<?php if($row->catatan_nib!=''){ ?>
						<div class="form-group-feedback form-group-feedback-right">
							<textarea rows="3" id="catatan_nib" name="catatan_nib" class="form-control border-danger"><?php echo $row->catatan_nib;?></textarea>
							<div class="form-control-feedback text-danger">
								<i class="icon-cancel-circle2"></i>
							</div>
						</div>
						<?php } else { ?>
						<div class="form-group-feedback form-group-feedback-right">
							<textarea rows="3" id="catatan_nib" name="catatan_nib" class="form-control border-success" readonly><?php echo $row->catatan_nib;?></textarea>
							<div class="form-control-feedback text-success">
								<i class="icon-checkmark-circle"></i>
							</div>
						</div>
						<?php } ?>
					</div>
				</div>
				
				<?php if($row->jenis_layanan==3){ ?>
				<div class="form-group row"> 
					<label class="col-lg-3 col-form-label <?php if($row->catatan_usahamicro!=''){ echo 'text-danger'; } ?>" for="catatan_usahamicro">Surat Pernyataan Usaha Micro atau Kecil Terkait Tata Ruang</label>
					<div class="col-lg-2">
						<a href="<?php echo site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_usahamicro);?>" class="btn <?php if($row->catatan_usahamicro!=''){ echo 'btn-danger'; } else { echo 'btn-success'; };?>" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
					</div>
					<div class="col-lg-7">
						<?php if($row->catatan_usahamicro!=''){ ?>
						<div class="form-group-feedback form-group-feedback-right">
							<textarea rows="3" id="catatan_usahamicro" name="catatan_usahamicro" class="form-control border-danger"><?php echo $row->catatan_usahamicro;?></textarea>
							<div class="form-control-feedback text-danger">
								<i class="icon-cancel-circle2"></i>
							</div>
						</div>
						<?php } else { ?>
						<div class="form-group-feedback form-group-feedback-right">
							<textarea rows="3" id="catatan_usahamicro" name="catatan_usahamicro" class="form-control border-success" readonly><?php echo $row->catatan_usahamicro;?></textarea>
							<div class="form-control-feedback text-success">
								<i class="icon-checkmark-circle"></i>
							</div>
						</div>
						<?php } ?>
					</div>
				</div>
				<?php } else if($row->jenis_layanan==4){ ?>
				<div class="form-group row"> 
					<label class="col-lg-3 col-form-label <?php if($row->catatan_kkpr!=''){ echo 'text-danger'; } ?>" for="catatan_kkpr">KKPR dari sistem OSS</label>
					<div class="col-lg-2">
						<a href="<?php echo site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_kkpr);?>" class="btn <?php if($row->catatan_kkpr!=''){ echo 'btn-danger'; } else { echo 'btn-success'; };?>" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
					</div>
					<div class="col-lg-7">
						<?php if($row->catatan_kkpr!=''){ ?>
						<div class="form-group-feedback form-group-feedback-right">
							<textarea rows="3" id="catatan_kkpr" name="catatan_kkpr" class="form-control border-danger"><?php echo $row->catatan_kkpr;?></textarea>
							<div class="form-control-feedback text-danger">
								<i class="icon-cancel-circle2"></i>
							</div>
						</div>
						<?php } else { ?>
						<div class="form-group-feedback form-group-feedback-right">
							<textarea rows="3" id="catatan_kkpr" name="catatan_kkpr" class="form-control border-success" readonly><?php echo $row->catatan_kkpr;?></textarea>
							<div class="form-control-feedback text-success">
								<i class="icon-checkmark-circle"></i>
							</div>
						</div>
						<?php } ?>
					</div>
				</div>
				
				<div class="form-group row"> 
					<label class="col-lg-3 col-form-label <?php if($row->catatan_kkprlain!=''){ echo 'text-danger'; } ?>" for="catatan_kkprlain">Dokumen Pendukung Penerbitan KKPR Otomatis</label>
					<div class="col-lg-2">
						<a href="<?php echo site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_kkprlain);?>" class="btn <?php if($row->catatan_kkprlain!=''){ echo 'btn-danger'; } else { echo 'btn-success'; };?>" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
					</div>
					<div class="col-lg-7">
						<?php if($row->catatan_kkprlain!=''){ ?>
						<div class="form-group-feedback form-group-feedback-right">
							<textarea rows="3" id="catatan_kkprlain" name="catatan_kkprlain" class="form-control border-danger"><?php echo $row->catatan_kkprlain;?></textarea>
							<div class="form-control-feedback text-danger">
								<i class="icon-cancel-circle2"></i>
							</div>
						</div>
						<?php } else { ?>
						<div class="form-group-feedback form-group-feedback-right">
							<textarea rows="3" id="catatan_kkprlain" name="catatan_kkprlain" class="form-control border-success" readonly><?php echo $row->catatan_kkprlain;?></textarea>
							<div class="form-control-feedback text-success">
								<i class="icon-checkmark-circle"></i>
							</div>
						</div>
						<?php } ?>
					</div>
				</div>
				<?php } ?>
				<div class="form-group row"> 
					<label class="col-lg-3 col-form-label <?php if($row->catatan_tanah!=''){ echo 'text-danger'; } ?>" for="catatan_tanah">Surat Kepemilikan Tanah</label>
					<div class="col-lg-2">
						<a href="<?php echo site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_tanah);?>" class="btn <?php if($row->catatan_tanah!=''){ echo 'btn-danger'; } else { echo 'btn-success'; };?>" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
					</div>
					<div class="col-lg-7">
						<?php if($row->catatan_tanah!=''){ ?>
						<div class="form-group-feedback form-group-feedback-right">
							<textarea rows="3" id="catatan_tanah" name="catatan_tanah" class="form-control border-danger"><?php echo $row->catatan_tanah;?></textarea>
							<div class="form-control-feedback text-danger">
								<i class="icon-cancel-circle2"></i>
							</div>
						</div>
						<?php } else { ?>
						<div class="form-group-feedback form-group-feedback-right">
							<textarea rows="3" id="catatan_tanah" name="catatan_tanah" class="form-control border-success" readonly><?php echo $row->catatan_tanah;?></textarea>
							<div class="form-control-feedback text-success">
								<i class="icon-checkmark-circle"></i>
							</div>
						</div>
						<?php } ?>
					</div>
				</div>
				
				<div class="form-group row"> 
					<label class="col-lg-3 col-form-label <?php if($row->catatan_fotolokasi!=''){ echo 'text-danger'; } ?>" for="catatan_fotolokasi">Koordinas Lokasi dan Foto Kondisi Eksisting</label>
					<div class="col-lg-2">
						<a href="<?php echo site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_fotolokasi);?>" class="btn <?php if($row->catatan_fotolokasi!=''){ echo 'btn-danger'; } else { echo 'btn-success'; };?>" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
					</div>
					<div class="col-lg-7">
						<?php if($row->catatan_fotolokasi!=''){ ?>
						<div class="form-group-feedback form-group-feedback-right">
							<textarea rows="3" id="catatan_fotolokasi" name="catatan_fotolokasi" class="form-control border-danger"><?php echo $row->catatan_fotolokasi;?></textarea>
							<div class="form-control-feedback text-danger">
								<i class="icon-cancel-circle2"></i>
							</div>
						</div>
						<?php } else { ?>
						<div class="form-group-feedback form-group-feedback-right">
							<textarea rows="3" id="catatan_fotolokasi" name="catatan_fotolokasi" class="form-control border-success" readonly><?php echo $row->catatan_fotolokasi;?></textarea>
							<div class="form-control-feedback text-success">
								<i class="icon-checkmark-circle"></i>
							</div>
						</div>
						<?php } ?>
					</div>
				</div>
				
				<div class="form-group row"> 
					<label class="col-lg-3 col-form-label <?php if($row->catatan_siteplan!=''){ echo 'text-danger'; } ?>" for="catatan_siteplan">Gambaran Rencana Tapak / Pembangunan Lahan</label>
					<div class="col-lg-2">
						<a href="<?php echo site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_siteplan);?>" class="btn <?php if($row->catatan_siteplan!=''){ echo 'btn-danger'; } else { echo 'btn-success'; };?>" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
					</div>
					<div class="col-lg-7">
						<?php if($row->catatan_siteplan!=''){ ?>
						<div class="form-group-feedback form-group-feedback-right">
							<textarea rows="3" id="catatan_siteplan" name="catatan_siteplan" class="form-control border-danger"><?php echo $row->catatan_siteplan;?></textarea>
							<div class="form-control-feedback text-danger">
								<i class="icon-cancel-circle2"></i>
							</div>
						</div>
						<?php } else { ?>
						<div class="form-group-feedback form-group-feedback-right">
							<textarea rows="3" id="catatan_siteplan" name="catatan_siteplan" class="form-control border-success" readonly><?php echo $row->catatan_siteplan;?></textarea>
							<div class="form-control-feedback text-success">
								<i class="icon-checkmark-circle"></i>
							</div>
						</div>
						<?php } ?>
					</div>
				</div>
				
				<div class="form-group row"> 
					<label class="col-lg-3 col-form-label <?php if($row->catatan_akta!=''){ echo 'text-danger'; } ?>" for="catatan_akta">Akta Pendirian Perusahaan</label>
					<div class="col-lg-2">
						<a href="<?php echo site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_akta);?>" class="btn <?php if($row->catatan_akta!=''){ echo 'btn-danger'; } else { echo 'btn-success'; };?>" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
					</div>
					<div class="col-lg-7">
						<?php if($row->catatan_akta!=''){ ?>
						<div class="form-group-feedback form-group-feedback-right">
							<textarea rows="3" id="catatan_akta" name="catatan_akta" class="form-control border-danger"><?php echo $row->catatan_akta;?></textarea>
							<div class="form-control-feedback text-danger">
								<i class="icon-cancel-circle2"></i>
							</div>
						</div>
						<?php } else { ?>
						<div class="form-group-feedback form-group-feedback-right">
							<textarea rows="3" id="catatan_akta" name="catatan_akta" class="form-control border-success" readonly><?php echo $row->catatan_akta;?></textarea>
							<div class="form-control-feedback text-success">
								<i class="icon-checkmark-circle"></i>
							</div>
						</div>
						<?php } ?>
					</div>
				</div>
				
				<legend class="text-uppercase font-size-sm font-weight-bold">STATUS VERIFIKASI</legend>
				

				
				<div class="form-group row">
					<label class="col-lg-3 col-form-label" for="status_verifikasi">Status Verifikasi  <span class="text-danger">*</span></label>
					<div class="col-lg-9">
						<select class="form-control select-search" id="status_verifikasi" name="status_verifikasi" data-placeholder="Pilih status verifikasi" required>
							<option></option>
							<option value="4">SETUJUI DOKUMEN</option>
							<option value="2">REVISI DOKUMEN</option>
						</select>
					</div>
				</div>
				
				<hr/>

				<div class="text-center mt-3">	
					<button type="submit" id="simpan" class="btn btn-danger btn-lg" onclick="return confirm('Anda yakin data sudah benar?')">Proses Verifikasi Ulang<i class="icon-checkmark3 ml-2"></i></button>
				</div>
			</form>
		</div>
	</div>
</div>
<?php } ?>