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
			<table class="table datatable-piutangdetail table-bordered table-striped table-hover">
				<thead>
					<tr>
						<th></th>
						<th>Nama Lapak</th>
						<th>Nama Pedagang</th>
						<th>Kode Billing</th>
						<th>Tgl Tagihan</th>
						<th>Tagihan</th>
						<th>Tgl Jth Tempo</th>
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
						<td><?= number_to_currency($row->tagihan, 'IDR', 'id_ID', 0);?></td>
						<td><?php echo date("d F Y", strtotime($row->tgl_jth_tempo));?></td>
						<td class="text-center">
							<div class="d-inline-flex">
								<div class="dropdown">
									<a href="#" class="text-body" data-bs-toggle="dropdown">
										<i class="ph-list"></i>
									</a>

									<div class="dropdown-menu dropdown-menu-end">
										<a href="<?= site_url('retribusi/tagihanlihat/'.$row->idx); ?>" class="dropdown-item">
											<i class="ph-eye me-2"></i>
											Lihat Tagihan
										</a>
										
										<a href="<?= site_url('retribusi/tagihancetak/'.$row->idx); ?>" target="_blank" class="dropdown-item">
											<i class="ph-printer me-2"></i>
											Cetak Tagihan
										</a>
										
										<a href="<?= site_url('retribusi/tagihanedit?id='.$row->id_retribusi.'&idx='.$row->idx.'&rdr='.uri_string());?>" class="dropdown-item">
											<i class="ph-note-pencil me-2"></i>
											Edit Tagihan
										</a>
										
										<a href="<?= site_url('retribusi/tagihanproses?id='.$row->id_retribusi.'&idx='.$row->idx.'&rdr='.uri_string());?>" class="dropdown-item">
											<i class="ph-check-square-offset me-2"></i>
											Proses Lunas Tagihan
										</a>
										
										<a href="<?= site_url('retribusi/tagihanpending?id='.$row->id_retribusi.'&idx='.$row->idx.'&rdr='.uri_string());?>" class="dropdown-item" onclick="return confirm('Anda yakin akan mempending tagihan?')">
											<i class="ph-clock-clockwise me-2"></i>
											Pending Tagihan
										</a>
										
										<a href="<?= site_url('retribusi/tagihanhapus?id='.$row->id_retribusi.'&idx='.$row->idx.'&rdr='.uri_string());?>" class="dropdown-item">
											<i class="ph-trash me-2"></i>
											Hapus Tagihan
										</a>
									</div>
								</div>
							</div>
						</td>
					</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
</div>