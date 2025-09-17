	<!-- Formulir Pendaftaran -->
	<div class="section mt-3 mb-3">
		<div class="card bg-info" style="border: 1px solid #CA191A;" >
			
			<div class="card-body bg-white" style="border-top-left-radius: 10px; border-top-right-radius: 10px; border-bottom-right-radius: 10px; border-bottom-left-radius: 10px;">
				<form action="<?= site_url('home/prosespendaftaran');?>" method="POST" enctype="multipart/form-data">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="select">Pilih Jenis Layanan</label>
							<select class="form-control custom-select" id="jenis_layanan" name="jenis_layanan" required>
								<option disabled>Pilih Jenis Kegiatan</option>
								<option value="Permohonan KKPR Non Berusaha">Permohonan KKPR Non Berusaha</option>
								<option value="Verifikasi Pernyataan Mandiri UMK OSS">Verifikasi Pernyataan Mandiri UMK OSS</option>
								<option value="Verifikasi KKPR Terbit Otomatis">Verifikasi KKPR Terbit Otomatis</option>
							</select>
						</div>
					</div>
					
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="text4b">Nama Pemohon</label>
							<input type="text" class="form-control" id="nama_pemohon" name="nama_pemohon" placeholder="Nama Pemohon" required>
							<i class="clear-input">
								<ion-icon name="close-circle"></ion-icon>
							</i>
						</div>
					</div>
					
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="textarea4b">Alamat Lokasi</label>
							<textarea id="alamat_lokasi" name="alamat_lokasi" rows="2" class="form-control" placeholder="Alamat Lokasi" required></textarea>
							<i class="clear-input">
								<ion-icon name="close-circle"></ion-icon>
							</i>
						</div>
					</div>
					
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="telp">Nomor Whatsapp</label>
							<input type="number" class="form-control" id="telp" name="telp" value="#" placeholder="Nomor Whatsapp" required oninvalid="this.setCustomValidity('Data tidak boleh kosong')" oninput="setCustomValidity('')">
						</div>
					</div>
					
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="text4b">Luas Lahan</label>
							<input type="number" class="form-control" id="luas_lahan" name="luas_lahan" placeholder="Luas Lahan" required>
							<i class="clear-input">
								<ion-icon name="close-circle"></ion-icon>
							</i>
						</div>
					</div>
					
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="text4b">Luas Bangunan</label>
							<input type="number" class="form-control" id="luas_bangunan" name="luas_bangunan" placeholder="Luas Bangunan" required>
							<i class="clear-input">
								<ion-icon name="close-circle"></ion-icon>
							</i>
						</div>
					</div>
					
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="text4b">Jumlah Lantai</label>
							<input type="number" class="form-control" id="jumlah_lantai" name="jumlah_lantai" placeholder="Jumlah Lantai" required>
							<i class="clear-input">
								<ion-icon name="close-circle"></ion-icon>
							</i>
						</div>
					</div>
					
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="text4b">Nomor NIB</label>
							<input type="number" class="form-control" id="nib" name="nib" placeholder="Nomor NIB" required>
							<i class="clear-input">
								<ion-icon name="close-circle"></ion-icon>
							</i>
						</div>
					</div>
					
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="text4b">Nomor KBLI</label>
							<input type="number" class="form-control" id="kbli" name="kbli" placeholder="Nomor KBLI" required>
							<i class="clear-input">
								<ion-icon name="close-circle"></ion-icon>
							</i>
						</div>
					</div>
					
					<div class="form-group basic">
						<div class="custom-file-upload" id="fileUpload1">
							<input type="file" id="doc_nib" name="doc_nib" accept=".pdf" required>
							<label for="doc_nib">
								<span>
									<strong>
										<ion-icon name="arrow-up-circle-outline"></ion-icon>
										<i>Unggah Dokumen Nomor Induk Berusaha (NIB) dari sistem OSS</i>
									</strong>
								</span>
							</label>
						</div>
					</div>
					
					<div class="form-group basic">
						<div class="custom-file-upload" id="fileUpload2">
							<input type="file" id="doc_usahamicro" name="doc_usahamicro" accept=".pdf" required>
							<label for="doc_usahamicro">
								<span>
									<strong>
										<ion-icon name="arrow-up-circle-outline"></ion-icon>
										<i>Unggah Surat Pernyataan Usaha Mikro atau Usaha Kecil Terkait Tata Ruang Dari Sistem OSS</i>
									</strong>
								</span>
							</label>
						</div>
					</div>
					
					<div class="form-group basic">
						<div class="custom-file-upload" id="fileUpload3">
							<input type="file" id="doc_tanah" name="doc_tanah" accept=".pdf" required>
							<label for="doc_tanah">
								<span>
									<strong>
										<ion-icon name="arrow-up-circle-outline"></ion-icon>
										<i>Unggah Surat Kepemilikan tanah / sewa</i>
									</strong>
								</span>
							</label>
						</div>
					</div>
					
					<div class="form-group basic">
						<div class="custom-file-upload" id="fileUpload4">
							<input type="file" id="doc_fotolokasi" name="doc_fotolokasi" accept=".pdf" required>
							<label for="doc_fotolokasi">
								<span>
									<strong>
										<ion-icon name="arrow-up-circle-outline"></ion-icon>
										<i>Unggah Koordinat Lokasi dan Foto Kondisi Eksisting Lokasi</i>
									</strong>
								</span>
							</label>
						</div>
					</div>
					
					<div class="form-group basic">
						<div class="custom-file-upload" id="fileUpload5">
							<input type="file" id="doc_siteplan" name="doc_siteplan" accept=".pdf" required>
							<label for="doc_siteplan">
								<span>
									<strong>
										<ion-icon name="arrow-up-circle-outline"></ion-icon>
										<i>Unggah Gambaran Rencana Tapak / Pembangunan Lahan</i>
									</strong>
								</span>
							</label>
						</div>
					</div>
					
					<div class="form-group basic">
						<div class="custom-file-upload" id="fileUpload6">
							<input type="file" id="doc_akta" name="doc_akta" accept=".pdf">
							<label for="doc_akta">
								<span>
									<strong>
										<ion-icon name="arrow-up-circle-outline"></ion-icon>
										<i>Unggah Akta Pendirian Perusahaan/Badan Hukum</i>
									</strong>
								</span>
							</label>
						</div>
					</div>
					
					<div class="form-check mb-3">
						<input class="form-check-input" id="checkedCheckbox" name="pernyataan" type="checkbox" required>
						<label class="form-check-label text-muted fw-normal justify" for="checkedCheckbox" >Dengan ini saya menyatakan bahwa data yang saya isi ini adalah benar.</label>
					</div>
					
					<button class="btn btn-primary btn-block btn-l mb-2 mt-1" onclick="return confirm('Anda yakin data sudah benar?')" type="submit">PROSES DAFTAR</button>
					
				</form>
			</div>
		</div>
	</div>
	<!-- * Formulir Pendaftaran -->

   
