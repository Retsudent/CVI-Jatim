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
			<a href="<?= site_url('retribusi/tambahtagihan');?>" type="button" id="payment" class="btn btn-secondary">
				<i class="ph-file-plus me-2"></i>
				Tambah Tagihan
			</a>
			
			<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#generate">
				<i class="ph-arrows-clockwise me-2"></i>
				Generate Tagihan
			</button>
		</div>
	</div>
	
	<div class="card-body">
		<div class="table-responsive">
			<table class="table datatable-tagihanpasar table-bordered table-striped table-hover">
				<thead>
					<tr>
						<th></th>
						<th>Nama Pasar</th>
						<th>Tagihan Retribusi</th>
						<th>Retribusi Tunai</th>
						<th>Retribusi Terbayar</th>
						<th class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$no=1;
						foreach($dt_tagihan as $row){
					?>
					<tr>
						<td class="text-center"><?= $no++;?></td>
						<td><?= $row->nama_pasar;?></td>
						<td><?php if($row->total_tagihan!='') { echo number_to_currency($row->total_tagihan, 'IDR', 'id_ID', 0); }?></td>
						<td><?php if($row->total_tunai!='') { echo number_to_currency($row->total_tunai, 'IDR', 'id_ID', 0); }?></td>
						<td><?php if($row->total_setoran!='') { echo number_to_currency($row->total_setoran, 'IDR', 'id_ID', 0); }?></td>
						<td class="text-center">
							<div class="d-inline-flex">
								<a href="<?= site_url('retribusi/tagihanpasar/'.$row->id_pasar); ?>" class="text-body" data-bs-popup="tooltip" title="Lihat">
									<i class="ph-eye"></i>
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

<div id="generate" class="modal fade" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					<i class="ph-arrows-clockwise me-2"></i>
					Generate Tagihan
				</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			
			<form action="<?= site_url('retribusi/generatetagihan?rdr='.uri_string());?>" class="form-horizontal" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-body">
					<div class="alert alert-info alert-icon-start alert-dismissible">
						<span class="alert-icon bg-info text-white">
							<i class="ph-info"></i>
						</span>
						<span class="fw-semibold">Perhatian!</span> Tagihan hanya dapat digenerate satu kali sehari
						<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
					</div>
						
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Tanggal Tagihan</label>
						<div class="col-sm-9">
							<div class="input-group">
								<span class="input-group-text">
									<i class="ph-calendar"></i>
								</span>
								<input type="text" name="tgl" class="form-control daterange-single" placeholder="Pick a date" required>
							</div>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-lg-3 col-form-label text-lg-end">Pasar</label>
						<div class="col-lg-9">
							<select name="pasar" id="pasar" class="form-control form-control-select2" data-placeholder="Pilih pasar..." required>
								<option></option>
								<?php foreach($dt_pasar as $row){ ?>
								<option value="<?= $row->id_pasar;?>"><?= $row->nama_pasar;?></option>
								<?php } ?>
							</select>
						</div>
					</div>
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-link" data-bs-dismiss="modal">Tutup</button>
					<button type="submit" class="btn btn-primary">Proses</button>
				</div>
			</form>
		</div>
	</div>
</div>