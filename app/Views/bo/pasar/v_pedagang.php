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
			<a href="<?php echo site_url('pasar/tambahpedagang?rdr='.urlencode(uri_string()));?>">
			<button type="button" class="btn btn-primary">
				<i class="ph-file-plus me-2"></i>
				Tambah
			</button>
			</a>
		</div>
	</div>
	
	<div class="card-body">
		<div class="table-responsive">
			<table class="table datatable-pedagang table-striped table-hover">
				<thead>
					<tr>
						<th></th>
						<th>Pasar</th>
						<th>Kode Lapak</th>
						<th>Jenis Lapak</th>
						<th>Nama Lapak</th>
						<th>Nama Pedagang</th>
						<th>Jualan</th>
						<th>Tarif</th>
						<th class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$no=1;
						foreach($dt_pedagang as $row){
					?>
					<tr>
						<td class="text-center"><?= $no++;?></td>
						<td><?= $row->nama_pasar;?></td>
						<td><?= $row->kode_lapak;?></td>
						<td><?= $row->jenis_lapak;?></td>
						<td><?= $row->nama_lapak;?></td>
						<td><?= $row->nama_pedagang;?></td>
						<td><?= $row->jualan;?></td>
						<td><?= number_to_currency($row->tarif, 'IDR', 'id_ID', 0);?></td>
						<td class="text-center">
							<div class="d-inline-flex">
								<a href="<?= site_url('pasar/lihatpedagang/'.$row->id_pedagang); ?>" class="text-body" data-bs-popup="tooltip" title="Lihat">
									<i class="ph-eye"></i>
								</a>
								
								<a href="<?= site_url('pasar/editpedagang/'.$row->id_pedagang); ?>" class="text-body mx-1" data-bs-popup="tooltip" title="Edit">
									<i class="ph-pen"></i>
								</a>
								<a href="<?= site_url('pasar/hapuspedagang/'.$row->id_pedagang); ?>" class="text-body" data-bs-popup="tooltip" title="Hapus" onclick="return confirm('Anda yakin akan menghapus data?')">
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