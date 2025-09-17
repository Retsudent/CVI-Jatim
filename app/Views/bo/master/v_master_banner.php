<div class="card">		
	<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
		<h3 class="py-sm-3 mb-sm-auto"><?php echo strtoupper($headertitle);?></h3>
		<div class="ms-sm-auto my-sm-auto">
			<a href="<?= site_url('master/tambahbanner'); ?>">
			<button type="button" class="btn btn-primary">
				<i class="ph-file-plus me-2"></i>
				Tambah
			</button>
			</a>
		</div>
	</div>
	
	<div class="card-body">
		<div class="table-responsive">
			<table class="table datatable-master5 table-striped table-hover">
				<thead>
					<tr>
						<th class="text-center">No</th>
						<th class="text-center">Jenis</th>
						<th class="text-center">Title</th>
						<th class="text-center">Subtitle</th>
						<th class="text-center">Banner</th>
						<th class="text-center">Status</th>
						<th class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$no=1;
						foreach($dt_banner as $row){
					?>
					<tr>
						<td class="text-center"><?= $no++;?></td>
						<td><?= $row->jenis;?></td>
						<td><?= $row->title;?></td>
						<td><?= $row->subtitle;?></td>
						<td class="text-center">
							<?php if ($row->filebanner != '') { ?>
								<img class="card-img img-fluid" src="<?php echo site_url('master/filebanner/' . $row->filebanner); ?>" alt="">
							<?php } ?>
						</td>
						<td><?php if ($row->aktif == "1") { ?><span class="badge bg-primary">Aktif</span><?php } else { ?><span class="badge bg-danger">NonAktif</span><?php } ?></td>
						<td class="text-center">
							<div class="d-inline-flex">
								<a href="<?= site_url('master/editbanner/'.$row->id_banner); ?>"  class="text-body mx-1" data-bs-popup="tooltip" title="Edit">
									<i class="ph-pen"></i>
								</a>
								<a href="<?= site_url('master/hapusbanner/'.$row->id_banner); ?>" class="text-body" data-bs-popup="tooltip" title="Hapus" onclick="return confirm('Anda yakin akan menghapus data?')">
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