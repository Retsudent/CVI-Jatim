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
			<?php 
			if(isset($group)){ if($group=='month'){ ?>
				<a href="<?= site_url('retribusi/penerimaanexport/'.$idpasar.'/year/'.$date); ?>" type="button" class="btn btn-success">
					<i class="ph-export me-2"></i>
					Export
				</a>
			<?php } else if($group=='date'){ ?>
				<a href="<?= site_url('retribusi/penerimaanexport/'.$idpasar.'/month/'.$date); ?>" type="button" class="btn btn-success">
					<i class="ph-export me-2"></i>
					Export
				</a>
			<?php }} else { ?>
				<a href="<?= site_url('retribusi/penerimaanexport/'.$idpasar); ?>" type="button" class="btn btn-success">
					<i class="ph-export me-2"></i>
					Export
				</a>
			<?php } ?>
		</div>
	</div>
	
	<div class="card-body">
		<div class="table-responsive">
			<table class="table datatable-penerimaanpasar table-bordered table-striped table-hover">
				<thead>
					<tr>
						<th></th>
						<th class="text-center"><?php if(isset($group)){ if($group=='month'){ echo 'Bulan'; } else if($group=='date'){ echo 'Tanggal';}} else { echo 'Tahun'; } ?></th>
						<th class="text-center">Penerimaan Retribusi</th>
						<th class="text-center">Transaksi</th>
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
						<td class="text-center">
							<?php 
							if(isset($group)){ 
								if($group=='month'){ 
									echo date('F Y',strtotime($row->tanggal));
								} else if($group=='date'){ 
									echo date('d F Y',strtotime($row->tanggal));
								}
							} else { echo date('Y',strtotime($row->tanggal)); } ?>
						</td>
						<td class="text-center"><?= number_to_currency($row->retribusi, 'IDR', 'id_ID', 0);?></td>
						<td class="text-center"><?= $row->transaksi;?></td>
						<td class="text-center">
							<div class="d-inline-flex">
							<?php if(isset($group)){ 
								if($group=='month'){ ?>
								<a href="<?= site_url('retribusi/penerimaandata/'.$row->id_pasar.'/month/date/'.$row->tanggal); ?>" class="text-body" data-bs-popup="tooltip" title="Lihat">
									<i class="ph-eye"></i>
								</a>
							<?php } else if($group=='date'){ ?>
								<a href="<?= site_url('retribusi/penerimaanlihat/'.$row->id_pasar.'/detail/'.$row->tanggal); ?>" class="text-body" data-bs-popup="tooltip" title="Lihat">
									<i class="ph-eye mx-1"></i>
								</a>
								<a href="#" class="text-body" data-bs-popup="tooltip" title="Lihat">
									<i class="ph-users-three"></i>
								</a>
							<?php }} else { ?>
								<a href="<?= site_url('retribusi/penerimaandata/'.$row->id_pasar.'/year/month/'.$row->tanggal); ?>" class="text-body" data-bs-popup="tooltip" title="Lihat">
									<i class="ph-eye"></i>
								</a>
							<?php } ?>
							</div>
						</td>
					</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
</div>