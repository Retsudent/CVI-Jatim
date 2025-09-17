<?php 
	$admin = session()->get('akses') == 1;
	$operator1 = session()->get('akses') == 2;
	$operator2 = session()->get('akses') == 3;
	$operator3 = session()->get('akses') == 4;
	$operator4 = session()->get('akses') == 5;
?>
	
<div class="card">		
	<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
		<h5 class="py-sm-3 mb-sm-auto"><?php echo strtoupper($headertitle);?></h5>
		<div class="ms-sm-auto my-sm-auto">
			<a href="<?= site_url('retribusi/penerimaanexport/'.$idpasar.'/date/'.$date); ?>" type="button" class="btn btn-success">
				<i class="ph-export me-2"></i>
				Export
			</a>
		</div>
	</div>
	
	<div class="card-body">
		<div class="table-responsive">
			<table class="table datatable-penerimaandetail table-bordered table-striped table-hover">
				<thead>
					<tr>
						<th></th>
						<th>Nama Lapak</th>
						<th>Nama Pedagang</th>
						<th>Kode Billing</th>
						<th>Tgl Tagihan</th>
						<th>Tgl Bayar</th>
						<th>Retribusi</th>
						<th>No Reff</th>
						<th>Tgl Reff</th>
						<th class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$no=1;
						foreach($dt_retribusi as $row){
					?>
					<tr>
						<td><?= $no++;?></td>
						<td><?= $row->nama_lapak;?></td>
						<td><?= $row->nama_pedagang;?></td>
						<td><?= $row->id_billing;?></td>
						<td><?php echo date("d F Y", strtotime($row->tgl_tagihan));?></td>
						<td><?php echo date("d F Y", strtotime($row->tgl_bayar));?></td>
						<td><?= number_to_currency($row->setoran, 'IDR', 'id_ID', 0);?></td>
						<td><?= $row->no_reff;?></td>
						<td><?= $row->tgl_reff;?></td>
						<td class="text-center">
							<div class="d-inline-flex">
								<a href="<?= site_url('retribusi/tagihankwitansi/'.$row->idx); ?>" target="_blank" class="dropdown-item">
									<i class="ph-money"></i>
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