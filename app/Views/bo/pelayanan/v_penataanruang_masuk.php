<?php 
	$admin = session()->get('akses') == 1;
	$operator1 = session()->get('akses') == 2;
	$operator2 = session()->get('akses') == 3;
	$operator3 = session()->get('akses') == 4;
	$operator4 = session()->get('akses') == 5;
?>
	
<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title"><?= strtoupper($headertitle);?></h3>
			<?php if($admin||$operator1){ ?>
			<div class="header-elements">
				<a href="<?= site_url('pelayanan/tambahtr?rdr='.urlencode(uri_string()));?>">
					<button type="button" class="btn btn-info"><i class="icon-file-plus mr-2"></i> Tambah Pelayanan</button>
				</a>
			</div>
			<?php } ?>
		</div>
		
		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-taru table-bordered">
					<thead>
						<tr>
							<th class="text-center"></th>
							<th class="text-center">JENIS LAYANAN</th>
							<th class="text-center">NO REGISTRASI</th>
							<th class="text-center">PEMOHON</th>
							<th class="text-center">ALAMAT</th>
							<th class="text-center">TELP</th>
							<th class="text-center">TANGGAL</th>
							<th class="text-center">STATUS</th>
							<th class="text-center">OPSI</th>
						</tr>
					</thead>
					<tbody>
						<?php 
							$no=1;
							foreach($dt_pelayanan as $row){
						?>
						<tr>
							<td class="text-center"><?= $no++;?></td>
							<td class="font-w600"><?= $row->nama_pelayanan;?></td>
							<td class="d-sm-table-cell"><?= $row->no_registrasi;?></td>
							<td class="d-sm-table-cell"><?= $row->nama_pemohon;?></td>
							<td class="d-sm-table-cell"><?= $row->alamat_lokasi;?></td>
							<td class="d-sm-table-cell"><?= $row->telp;?></td>
							<td class="d-sm-table-cell"><?= date("d F Y", strtotime($row->tgl_registrasi));?></td>
							<td class="text-center">
								<?php if($row->status==1) { ?><span class="badge badge-warning">VERIFIKASI<br/>DOKUMEN</span>
								<?php } else if($row->status==2) { ?><span class="badge badge-danger">REVISI<br/>DOKUMEN</span>
								<?php } else if($row->status==3) { ?><span class="badge badge-primary">VERIFIKASI ULANG<br/>DOKUMEN</span>
								<?php } ?>
							</td>
							<td class="text-center">
								<div class="list-icons">
									<a href="<?= site_url('pelayanan/trlihat/'.$row->id_pelayanan);?>" class="list-icons-item text-success-600" data-popup="tooltip" title="Lihat"><i class="icon-search4"></i></a>
									<?php if($row->status==1){ ?>
									<a href="<?php echo site_url('pelayanan/trverifawal/'.$row->id_pelayanan);?>" class="list-icons-item text-warning-600" data-popup="tooltip" title="Verifikasi"><i class="icon-enter2"></i></a>
									<?php } else if($row->status==2) { ?>
									<a href="<?php echo site_url('pelayanan/trrevisidokumen/'.$row->id_pelayanan);?>" class="list-icons-item text-warning-600" data-popup="tooltip" title="Upload Revisi"><i class="icon-file-upload"></i></a>
									<?php } else if($row->status==3) { ?>
									<a href="<?php echo site_url('pelayanan/trverifulang/'.$row->id_pelayanan);?>" class="list-icons-item text-warning-600" data-popup="tooltip" title="Verifikasi Ulang"><i class="icon-enter2"></i></a>
									<?php } ?>
								</div>
							</td>
						</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>