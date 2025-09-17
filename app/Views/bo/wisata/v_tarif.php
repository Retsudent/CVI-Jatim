<?php 
	$admin = session()->get('akses') == 1;
	$operator1 = session()->get('akses') == 2;
	$operator2 = session()->get('akses') == 3;
	$operator3 = session()->get('akses') == 4;
	$operator4 = session()->get('akses') == 5;
?>
	
<div class="card">		
	<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
		<h3 class="py-sm-3 mb-sm-auto"><?php echo strtoupper($headertitle);?></h3>
		<div class="ms-sm-auto my-sm-auto">
			<a href="<?php echo site_url('wisata/tambahtarif?rdr='.urlencode(uri_string()));?>">
			<button type="button" class="btn btn-primary">
				<i class="ph-file-plus me-2"></i>
				Tambah
			</button>
			</a>
		</div>
	</div>
	
	<div class="card-body">
		<div class="table-responsive">
			<table class="table datatable-master7 table-striped table-hover">
				<thead>
					<tr>
						<th></th>
						<th>Nama Wisata</th>
						<th>Nama Tarif/Produk</th>
						<th>Tersedia</th>
						<th>Tarif</th>
						<th>Diskon</th>
						<th>Nominal Tarif</th>
						<th class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$no=1;
						foreach($dt_tarif as $row){
					?>
					<tr>
						<td class="text-center"><?= $no++;?></td>
						<td><?= $row->nama_wisata;?></td>
						<td><?= $row->nama_tarif;?></td>
						<td><?= $row->max_pax.' '.$row->satuan_pax;?></td>
						<td><?= number_to_currency($row->tarif, 'IDR', 'id_ID', 0);?></td>
						<td>
							<?php if($row->isdiskon==0){
								echo 'Tidak';
							} else {
								echo 'Ya ('.$row->valdiskon.'%)';
							} ?>
						</td>
						<td><?= number_to_currency($row->nominal_tarif, 'IDR', 'id_ID', 0);?></td>
						<td class="text-center">
							<div class="d-inline-flex">
								<a href="<?= site_url('wisata/edittarif?idw='.$row->id_wisata.'&id='.$row->id_tarif.'&rdr='.urlencode(uri_string()));?>" class="text-body mx-1" data-bs-popup="tooltip" title="Edit">
									<i class="ph-pen"></i>
								</a>
								<a href="<?= site_url('wisata/hapustarif?id='.$row->id_tarif.'&rdr='.urlencode(uri_string()));?>" class="text-body" data-bs-popup="tooltip" title="Hapus" onclick="confirmdelete(event)">
									<i class="ph-trash"></i>
								</a>
							</div>
						</td>
					</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
</div>