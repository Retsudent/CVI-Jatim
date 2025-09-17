<?php foreach($dt_pasar as $row){ ?>
<div class="card">
	<div class="card-header">
		<h5 class="mb-0">DATA PASAR <?= strtoupper($row->nama_pasar);?></h5>
	</div>

	<div class="card-body border-top">
		<div class="text-center mb-3">
			<a href="<?= site_url('pasar/edit/'.$row->id_pasar); ?>">
				<button type="button" class="btn btn-warning btn-labeled btn-labeled-start btn-sm">
					<span class="btn-labeled-icon bg-black bg-opacity-20">
						<i class="ph-pen ph-lg"></i>
					</span>
					Edit
				</button>
			</a>
			
			<a href="<?= site_url('pasar/edit/'.$row->id_pasar); ?>">
				<button type="button" class="btn btn-danger btn-labeled btn-labeled-start btn-sm">
					<span class="btn-labeled-icon bg-black bg-opacity-20">
						<i class="ph-trash ph-lg"></i>
					</span>
					Hapus
				</button>
			</a>
		</div>
		
		<div class="row">
			<div class="col-sm-6">
				<div class="table-responsive">
					<table class="table table-xs table-bordered">
						<tr>
							<td class="fw-semibold">NAMA PASAR</td>
							<td><?= $row->nama_pasar;?></td>
						</tr>
						<tr>
							<td class="fw-semibold">KODE PASAR</td>
							<td><?= $row->kode_pasar;?></td>
						</tr>
						<tr>
							<td class="fw-semibold">ALAMAT</td>
							<td><?= $row->alamat_pasar;?></td>
						</tr>
					</table>
				</div>
			</div>
			
			<div class="col-sm-6">
				<div class="table-responsive">
					<table class="table table-xs table-bordered">
						<tr>
							<td class="fw-semibold">KECAMATAN</td>
							<td><?= $row->nama_kecamatan;?></td>
						</tr>
						<tr>
							<td class="fw-semibold">KELURAHAN</td>
							<td><?= $row->nama_desa;?></td>
						</tr>
						<tr>
							<td class="fw-semibold">JUMLAH PEDAGANG</td>
							<td></td>
						</tr>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="card">		
	<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
		<h5 class="py-sm-3 mb-sm-auto">DATA PETUGAS PASAR <?= strtoupper($row->nama_pasar);?></h5>
		<div class="ms-sm-auto my-sm-auto">
			<a href="<?php echo site_url('pasar/tambahpetugas/'.$row->id_pasar);?>">
			<button type="button" class="btn btn-primary">
				<i class="ph-file-plus me-2"></i>
				Tambah
			</button>
			</a>
		</div>
	</div>
	
	<table class="table datatable-petugaspasar">
		<thead>
			<tr>
				<th></th>
				<th>Nama</th>
				<th>NIP</th>
				<th>Telp</th>
				<th>Akses</th>
				<th class="text-center">Aksi</th>
			</tr>
		</thead>
		<tbody>
			<?php 
				$no=1;
				foreach($dt_petugas as $row){
			?>
			<tr>
				<td class="text-center"><?= $no++;?></td>
				<td><?= $row->nama_koor;?></td>
				<td><?= $row->nip_koor;?></td>
				<td><?= $row->telp_koor;?></td>
				<td><?= $row->nama_akses;?></td>
				<td class="text-center">
					<div class="d-inline-flex">
						<a href="<?= site_url('pasar/editpetugas/'.$row->id_user); ?>" class="text-body" data-bs-popup="tooltip" title="Edit">
							<i class="ph-pen"></i>
						</a>
						<a href="<?= site_url('pasar/edituserpetugas/'.$row->id_user); ?>" class="text-body mx-1" data-bs-popup="tooltip" title="Edit User">
							<i class="ph-lock"></i>
						</a>
						<a href="<?= site_url('pasar/hapuspetugas?idx='.$row->id_user.'&rdr='.urlencode(uri_string())); ?>" class="text-body" data-bs-popup="tooltip" title="Hapus" onclick="return confirm('Anda yakin akan menghapus data?')">
							<i class="ph-trash"></i>
						</a>
					</div>
				</td>
			</tr>
			<?php } ?>
		</tbody>
	</table>
</div>

<div class="card">		
	<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
		<h5 class="py-sm-3 mb-sm-auto">DATA PEDAGANG PASAR <?= strtoupper($row->nama_pasar);?></h5>
		<div class="ms-sm-auto my-sm-auto">
			<a href="<?php echo site_url('pasar/tambahpedagang?rdr='.urlencode(uri_string()));?>">
			<button type="button" class="btn btn-primary">
				<i class="ph-file-plus me-2"></i>
				Tambah
			</button>
			</a>
		</div>
	</div>
	
	<table class="table datatable-pedagang">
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
				<td><?= $row->tarif;?></td>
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

<?php } ?>