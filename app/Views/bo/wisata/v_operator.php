<div class="card">		
	<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
		<h3 class="py-sm-3 mb-sm-auto"><?= strtoupper($headertitle);?></h3>
		<div class="ms-sm-auto my-sm-auto">
			<a href="<?= site_url('wisata/tambahoperator'); ?>">
			<button type="button" class="btn btn-primary">
				<i class="ph-file-plus me-2"></i>
				Tambah
			</button>
			</a>
		</div>
	</div>
	
	<div class="card-body">
		<div class="table-responsive">
			<table class="table datatable-master6 table-striped table-hover">
				<thead>
					<tr>
						<th class="text-center">No</th>
						<th class="text-center">Nama</th>
						<th class="text-center">Telp</th>
						<th class="text-center">Username</th>
						<th class="text-center">Akses</th>
						<th class="text-center">Wisata</th>
						<th class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$no=1;
						foreach($dt_operator as $row){
					?>
					<tr>
						<td class="text-center"><?= $no++;?></td>
						<td><?= $row->nama_petugas;?></td>
						<td><?= $row->telp_petugas;?></td>
						<td><?= $row->username;?></td>
						<td><?= $row->nama_akses;?></td>
						<td><?php
							$dtwisata = explode(',', $row->nama_wisata);
							foreach($dtwisata as $wisata){
								echo $wisata.'<br/>';
							}
						?>
						</td>
						<td class="text-center">
							<div class="d-inline-flex">
								<a href="<?= site_url('wisata/editoperator/'.$row->id_user); ?>" class="text-body" data-bs-popup="tooltip" title="Edit">
									<i class="ph-pen"></i>
								</a>
								<a href="<?= site_url('wisata/edituseroperator/'.$row->id_user); ?>" class="text-body mx-1" data-bs-popup="tooltip" title="Edit User">
									<i class="ph-lock"></i>
								</a>
								<a href="<?= site_url('wisata/hapusoperator/'.$row->id_user); ?>" class="text-body" data-bs-popup="tooltip" title="Hapus" onclick="return confirm('Anda yakin akan menghapus data?')">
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