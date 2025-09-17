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
			<a href="<?= site_url('retribusi/piutangexport'); ?>" type="button" class="btn btn-success">
				<i class="ph-export me-2"></i>
				Export
			</a>
		</div>
	</div>
	
	<div class="card-body">
		<div class="table-responsive">
			<table class="table datatable-penerimaanpasar table-bordered table-striped table-hover">
				<thead>
					<tr>
						<th></th>
						<th class="text-center">Nama Pasar</th>
						<th class="text-center">Tagihan Retribusi</th>
						<th class="text-center">Jumlah Tagihan</th>
						<th class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$no=1;
						foreach($dt_retribusi as $row){
					?>
					<tr>
						<td class="text-center"><?= $no++;?></td>
						<td><?= $row->nama_pasar;?></td>
						<td class="text-center"><?= number_to_currency($row->total_tagihan, 'IDR', 'id_ID', 0);?></td>
						<td class="text-center"><?= $row->jml_tagihan;?></td>
						<td class="text-center">
							<div class="d-inline-flex">
								<a href="<?= site_url('retribusi/piutangtanggal/'.$row->id_pasar); ?>" class="text-body" data-bs-popup="tooltip" title="Lihat Tanggal">
									<i class="ph-calendar mx-1"></i>
								</a>
								
								<a href="<?= site_url('retribusi/piutangpedagang/'.$row->id_pasar); ?>" class="text-body" data-bs-popup="tooltip" title="Lihat Pedagang">
									<i class="ph-users-three"></i>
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