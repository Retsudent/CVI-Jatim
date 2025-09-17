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
			<a href="<?= site_url('retribusi/tagihanexport/date/'.$idpasar.'/'.$tgl); ?>" type="button" class="btn btn-success">
				<i class="ph-export me-2"></i>
				Export
			</a>
		</div>
	</div>
	
	<div class="card-body">
		<div class="table-responsive">
			<table class="table datatable-tagihanhari table-bordered table-striped table-hover">
				<thead>
					<tr>
						<th></th>
						<th>Nama Lapak</th>
						<th>Nama Pedagang</th>
						<th>Kode Billing</th>
						<th>Tagihan</th>
						<th>Status Bayar</th>
						<th>Tgl Bayar</th>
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
						<td><?= $row->nama_lapak;?></td>
						<td><?= $row->nama_pedagang;?></td>
						<td><?= $row->id_billing;?></td>
						<td><?= number_to_currency($row->tagihan, 'IDR', 'id_ID', 0);?></td>
						<td><?php if($row->status_bayar==0){ ?><span class="badge bg-danger bg-opacity-10 text-danger">BELUM</span><?php } else if($row->status_bayar==1){ ?><span class="badge bg-success bg-opacity-10 text-success">TERBAYAR</span> <?php } else if($row->status_bayar==2){ ?><span class="badge bg-warning bg-opacity-10 text-warning">PENDING</span> <?php } else if($row->status_bayar==3){ ?><span class="badge bg-info bg-opacity-10 text-info">LUNAS PETUGAS</span> <?php }?></td>
						<td><?php if($row->tgl_bayar!=''){ echo date("d F Y", strtotime($row->tgl_bayar)); } ?></td>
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
										
										<?php if($row->status_bayar==1){ ?>
										<a href="<?= site_url('retribusi/tagihankwitansi/'.$row->idx); ?>" target="_blank" class="dropdown-item">
											<i class="ph-money me-2"></i>
											Cetak Kwitansi
										</a>
										<?php } ?>
										
										<?php if($row->status_bayar!=1){ ?>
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
										<?php } ?>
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