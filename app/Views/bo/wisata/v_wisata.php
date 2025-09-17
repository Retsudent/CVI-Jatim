<?php
$admin = session()->get('akses') == 1;
$opdesa = session()->get('akses') == 2;
$opwisata = session()->get('akses') == 3;
?>

<div class="card">
	<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
		<h3 class="py-sm-3 mb-sm-auto"><?php echo strtoupper($headertitle); ?></h3>
		<div class="ms-sm-auto my-sm-auto">
			<a href="<?php echo site_url('wisata/tambah?rdr=' . urlencode(uri_string())); ?>">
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
						<th></th>
						<th>Kategori</th>
						<th>Jenis</th>
						<th>Nama Wisata</th>
						<th>CP Wisata</th>
						<th>Tutup</th>
						<th class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$no = 1;
					foreach ($dt_wisata as $row) {
					?>
						<tr>
							<td class="text-center"><?= $no++; ?></td>
							<td><?= $row->nama_kategori; ?></td>
							<td><?= $row->nama_jenis; ?></td>
							<td><?= $row->nama_wisata; ?></td>
							<td><?= $row->cp_wisata; ?></td>
							<td><?php if ($row->aktif == 0) { ?>
									<span class="badge bg-danger bg-opacity-10 text-danger">TUTUP</span>
								<?php } else if ($row->aktif == 1) { ?>
									<span class="badge bg-success bg-opacity-10 text-success">BUKA</span>
								<?php } ?>
							</td>
							<td class="text-center">
								<div class="d-inline-flex">
									<a href="<?= site_url('wisata/lihat/' . $row->id_wisata); ?>" class="text-body" data-bs-popup="tooltip" title="Lihat">
										<i class="ph-eye"></i>
									</a>

									<a href="<?= site_url('wisata/edit/' . $row->id_wisata); ?>" class="text-body mx-1" data-bs-popup="tooltip" title="Edit">
										<i class="ph-pen"></i>
									</a>
									<a href="<?= site_url('wisata/hapus/' . $row->id_wisata); ?>" class="text-body" data-bs-popup="tooltip" title="Hapus" onclick="return confirm('Anda yakin akan menghapus data?')">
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