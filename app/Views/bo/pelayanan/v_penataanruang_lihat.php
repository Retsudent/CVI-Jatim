<?php foreach($dt_pelayanan as $row){ ?>
<div class="content">
	<div class="card border-top-3 border-top-danger border-bottom-3 border-bottom-danger rounded-0">
		<div class="card-header bg-danger text-white header-elements-inline">
			<h6 class="card-title">DATA PELAYANAN</h6>
		</div>

		<div class="card-body bg-white">			
			<div class="row">
				<div class="col-sm-6">
					<div class="table-responsive">
						<table class="table table-sm table-bordered">
							<tbody>
								<tr>
									<td class="bg-primary font-weight-semibold" colspan="2">DATA PERMOHONAN</td>
								</tr>
								<tr>
									<td class="font-weight-semibold">Jenis Pelayanan</td>
									<td><?= $row->nama_pelayanan;?></td>
								</tr>
								<tr>
									<td class="font-weight-semibold">No Registrasi</td>
									<td><?= $row->no_registrasi; ?></td>
								</tr>
								<tr>
									<td class="font-weight-semibold">Nama Pemohon</td>
									<td><?= $row->nama_pemohon; ?></td>
								</tr>

								<tr>
									<td class="font-weight-semibold">Alamat</td>
									<td><?= $row->alamat_lokasi; ?></td>
								</tr>

								<tr>
									<td class="font-weight-semibold">Telepon / Whatsapp</td>
									<td><?= $row->telp; ?></td>
								</tr>

								<tr>
									<td class="font-weight-semibold">Luas Lahan</td>
									<td><?= $row->luas_lahan; ?> m<sup>2</sup></td>
								</tr>

								<tr>
									<td class="font-weight-semibold">Luas Bangunan</td>
									<td><?= $row->luas_bangunan; ?> m<sup>2</sup></td>
								</tr>

								<tr>
									<td class="font-weight-semibold">Jumlah Lantai</td>
									<td><?= $row->jumlah_lantai; ?></td>
								</tr>

								<tr>
									<td class="font-weight-semibold">NIB</td>
									<td><?= $row->nib; ?></td>
								</tr>

								<tr>
									<td class="font-weight-semibold">KBLI</td>
									<td><?= $row->kbli;?></td>
								</tr>
								
								
							</tbody>
						</table>
					</div>
				</div>
				
				<div class="col-sm-6">
					<div class="table-responsive">
						<table class="table table-sm table-bordered">
							<tbody>
								<tr>
									<td class="bg-primary font-weight-semibold" colspan="2">DOKUMEN PERMOHONAN</td>
								</tr>
								
								<tr>
									<td class="font-weight-semibold">Nomor Induk Berusaha</td>
									<td class="text-center">
										<?php if($row->doc_nib!=''){ ?>
										<a href="<?= site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_nib);?>" class="btn btn-primary" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
										<?php } else { ?>
										Dokumen Tidak Ada
										<?php } ?>
									</td>
								</tr>
								<?php if($row->jenis_layanan==3){ ?>
								<tr>
									<td class="font-weight-semibold">Surat Pernyataan Usaha Micro atau Kecil Terkait Tata Ruang</td>
									<td class="text-center">
										<?php if($row->doc_usahamicro!=''){ ?>
										<a href="<?= site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_usahamicro);?>" class="btn btn-primary" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
										<?php } else { ?>
										Dokumen Tidak Ada
										<?php } ?>
									</td>
								</tr>
								<?php } else if($row->jenis_layanan==4){ ?>
								<tr>
									<td class="font-weight-semibold">KKPR dari sistem OSS</td>
									<td class="text-center">
										<?php if($row->doc_kkpr!=''){ ?>
										<a href="<?= site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_kkpr);?>" class="btn btn-primary" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
										<?php } else { ?>
										Dokumen Tidak Ada
										<?php } ?>
									</td>
								</tr>
								
								<tr>
									<td class="font-weight-semibold">Dokumen Pendukung Penerbitan KKPR Otomatis</td>
									<td class="text-center">
										<?php if($row->doc_kkprlain!=''){ ?>
										<a href="<?= site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_kkprlain);?>" class="btn btn-primary" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
										<?php } else { ?>
										Dokumen Tidak Ada
										<?php } ?>
									</td>
								</tr>
								<?php } ?>
								<tr>
									<td class="font-weight-semibold">Surat Kepemilikan Tanah</td>
									<td class="text-center">
										<?php if($row->doc_tanah!=''){ ?>
										<a href="<?= site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_tanah);?>" class="btn btn-primary" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
										<?php } else { ?>
										Dokumen Tidak Ada
										<?php } ?>
									</td>
								</tr>
								
								<tr>
									<td class="font-weight-semibold">Koordinat Lokasi dan Foto Kondisi Eksisting</td>
									<td class="text-center">
										<?php if($row->doc_fotolokasi!=''){ ?>
										<a href="<?= site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_fotolokasi);?>" class="btn btn-primary" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
										<?php } else { ?>
										Dokumen Tidak Ada
										<?php } ?>
									</td>
								</tr>
								
								<tr>
									<td class="font-weight-semibold">Gambaran Rencana Tapak / Pembangunan Lahan</td>
									<td class="text-center">
										<?php if($row->doc_siteplan!=''){ ?>
										<a href="<?= site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_siteplan);?>" class="btn btn-primary" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
										<?php } else { ?>
										Dokumen Tidak Ada
										<?php } ?>
									</td>
								</tr>
								
								<tr>
									<td class="font-weight-semibold">Akta Pendirian Perusahaan</td>
									<td class="text-center">
										<?php if($row->doc_akta!=''){ ?>
										<a href="<?= site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_akta);?>" class="btn btn-primary" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
										<?php } else { ?>
										Dokumen Tidak Ada
										<?php } ?>
									</td>
								</tr>
								
								<tr>
									<td class="font-weight-semibold">Surat Pernyataan Keaslian Dokumen</td>
									<td class="text-center">
										<?php if($row->doc_keaslian!=''){ ?>
										<a href="<?= site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_keaslian);?>" class="btn btn-primary" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
										<?php } else { ?>
										Dokumen Tidak Ada
										<?php } ?>
									</td>
								</tr>
								
								<?php if($row->doc_hasil!=''){ ?>
								<tr>
									<td class="font-weight-semibold">DOKUMEN HASIL KAJIAN</td>
									<td class="text-center">
										<a href="<?= site_url('pelayanan/lihatdokumen?id='.$row->id_pelayanan.'&doc='.$row->doc_hasil);?>" class="btn btn-primary" target="_blank" data-popup="tooltip" title="Lihat Dokumen"><i class="icon-search4 mr-2"></i>Lihat Dokumen</a>
									</td>
								</tr>
								<?php } ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<div class="card border-top-3 border-top-danger border-bottom-3 border-bottom-danger rounded-0">
		<div class="card-header bg-danger text-white header-elements-inline">
			<h6 class="card-title">STATUS PELAYANAN</h6>
		</div>

		<div class="card-body bg-white">			
			<div class="row">
				<div class="col-sm-6">
					<div class="table-responsive">
						<table class="table table-sm table-bordered">
							<tbody>	
								<tr>
									<td class="bg-primary font-weight-semibold" colspan="2">PROSES PELAYANAN</td>
								</tr>
								
								<tr>
									<td class="font-weight-semibold">Tanggal Registrasi</td>
									<td><?php if($row->datetime_registrasi!=''){ echo date("d F Y H:i:s", strtotime($row->datetime_registrasi)); }?></td>
								</tr>
								
								<tr>
									<td class="font-weight-semibold">Tanggal Verifikasi</td>
									<td><?php if($row->datetime_verifikasiawal!=''){ echo date("d F Y H:i:s", strtotime($row->datetime_verifikasiawal)); }?></td>
								</tr>
								
								<tr>
									<td class="font-weight-semibold">Tanggal Proses</td>
									<td><?php if($row->datetime_proses!=''){ echo date("d F Y H:i:s", strtotime($row->datetime_proses)); }?></td>
								</tr>
								
								<tr>
									<td class="font-weight-semibold">Tanggal Selesai</td>
									<td><?php if($row->datetime_selesai!=''){ echo date("d F Y H:i:s", strtotime($row->datetime_selesai)); }?></td>
								</tr>
								<!--
								<tr>
									<td class="font-weight-semibold">Tanggal Unduh Dokumen</td>
									<td><?php if($row->datetime_unduh!=''){ echo date("d F Y H:i:s", strtotime($row->datetime_unduh)); }?></td>
								</tr>
								-->
							</tbody>
						</table>
					</div>
				</div>
				
				<div class="col-sm-6">
					<div class="table-responsive">
						<table class="table table-sm table-bordered">
							<tbody>	
								<tr>
									<td class="bg-primary font-weight-semibold" colspan="2">TRACKING STATUS PELAYANAN</td>
								</tr>
								<tr>
									<td colspan="2">
										<?php  if(!empty($dt_status)){ ?>
										<div class="list-feed">
											<?php foreach($dt_status as $row){ ?>
											<div class="list-feed-item">
												<div class="text-muted"><?= strftime("%d %b %Y, %H:%M:%S", strtotime($row->datetime));?></div>
												<?= $row->ket_status;?>
											</div>
											<?php } ?>
										</div>
										<?php } else { ?>
										<div class="alert alert-danger border-0 alert-dismissible">
											<button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
											<span class="font-weight-semibold">Status tracking tidak ditemukan.
										</div>
										<?php } ?>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php } ?>