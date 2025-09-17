<?php foreach($dt_pedagang as $row){ ?>
<div class="card">
	<div class="card-header">
		<h5 class="mb-0">DATA PEDAGANG <?= strtoupper($row->nama_pedagang);?></h5>
	</div>

	<div class="card-body border-top">
		<div class="text-center mb-3">
			<a href="<?= site_url('pasar/editpedagang/'.$row->id_pedagang); ?>">
				<button type="button" class="btn btn-warning btn-labeled btn-labeled-start btn-sm">
					<span class="btn-labeled-icon bg-black bg-opacity-20">
						<i class="ph-pen ph-lg"></i>
					</span>
					Edit
				</button>
			</a>
			
			<a href="<?= site_url('pasar/hapuspedagang/'.$row->id_pedagang); ?>">
				<button type="button" class="btn btn-danger btn-labeled btn-labeled-start btn-sm">
					<span class="btn-labeled-icon bg-black bg-opacity-20">
						<i class="ph-trash ph-lg"></i>
					</span>
					Hapus
				</button>
			</a>
			
			<a href="<?= site_url('pasar/nonaktifpedagang/'.$row->id_pedagang); ?>">
				<button type="button" class="btn btn-secondary btn-labeled btn-labeled-start btn-sm">
					<span class="btn-labeled-icon bg-black bg-opacity-20">
						<i class="ph-prohibit ph-lg"></i>
					</span>
					Non Aktifkan
				</button>
			</a>
		</div>
		
		<div class="row">
			<div class="col-sm-6">
				<div class="table-responsive">
					<table class="table table-xs table-bordered">
						<tr>
							<td class="fw-semibold">NAMA LAPAK</td>
							<td><?= $row->nama_lapak;?></td>
						</tr>
						<tr>
							<td class="fw-semibold">JENIS LAPAK</td>
							<td><?= $row->jenis_lapak;?></td>
						</tr>
						<tr>
							<td class="fw-semibold">KODE LAPAK</td>
							<td><?= $row->kode_lapak;?></td>
						</tr>
						<tr>
							<td class="fw-semibold">JUALAN</td>
							<td><?= $row->jualan;?></td>
						</tr>
						<tr>
							<td class="fw-semibold">DASARAN</td>
							<td><?= $row->dasaran;?></td>
						</tr>
					</table>
				</div>
			</div>
			
			<div class="col-sm-6">
				<div class="table-responsive">
					<table class="table table-xs table-bordered">
						<tr>
							<td class="fw-semibold">KODE BILLING</td>
							<td><?= $row->kode_billing;?></td>
						</tr>
						<tr>
							<td class="fw-semibold">NAMA PEDAGANG</td>
							<td><?= $row->nama_pedagang;?></td>
						</tr>
						<tr>
							<td class="fw-semibold">ALAMAT PEDAGANG</td>
							<td><?= $row->alamat_pedagang;?></td>
						</tr>
						<tr>
							<td class="fw-semibold">TELP PEDAGANG</td>
							<td><?= $row->telp_pedagang;?></td>
						</tr>
						<tr>
							<td class="fw-semibold">TARIF RETRIBUSI</td>
							<td><?= $row->tarif;?></td>
						</tr>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="card">		
	<div class="card-header align-items-sm-center">
		<h5 class="mb-0">DATA RETRIBUSI PEDAGANG <?= strtoupper($row->nama_pedagang);?></h5>
	</div>
	
	<div class="card-body">
		<div class="table-responsive">
			<table class="table datatable-tagihanpedagang table-bordered table-striped table-hover">
				<thead>
					<tr>
						<th></th>
						<th>Kode Billing</th>
						<th>Retribusi</th>
						<th>Status Bayar</th>
						<th>Tgl Tagihan</th>
						<th>Tgl Bayar</th>
						<th>No Reff</th>
						<th>Tgl Reff</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$no=1;
						foreach($dt_retribusi as $row){
					?>
					<tr>
						<td class="text-center"><?= $no++;?></td>
						<td><?= $row->id_billing;?></td>
						<td><?= number_to_currency($row->tagihan, 'IDR', 'id_ID', 0);?></td>
						<td><?php if($row->status_bayar==0){ ?><span class="badge bg-danger bg-opacity-10 text-danger">BELUM</span><?php } else if($row->status_bayar==1){ ?><span class="badge bg-success bg-opacity-10 text-success">TERBAYAR</span> <?php } else if($row->status_bayar==2){ ?><span class="badge bg-warning bg-opacity-10 text-warning">PENDING</span> <?php } else if($row->status_bayar==3){ ?><span class="badge bg-info bg-opacity-10 text-info">LUNAS PETUGAS</span> <?php }?></td>
						<td><?php if($row->tgl_tagihan!=''){ echo date("d-m-Y", strtotime($row->tgl_tagihan)); } ?></td>
						<td><?php if($row->tgl_bayar!=''){ echo date("d-m-Y", strtotime($row->tgl_bayar)); } ?></td>
						<td><?= $row->no_reff;?></td>
						<td><?= $row->tgl_reff;?></td>
					</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<?php } ?>