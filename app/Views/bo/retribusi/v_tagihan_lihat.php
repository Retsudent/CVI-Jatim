<?php foreach($dt_tagihan as $row){ 
	if($row->status_bayar==0){
		$bg = 'danger';
		$ket = 'TAGIHAN BELUM DIBAYAR';
	} else if($row->status_bayar==1){
		$bg = 'success';
		$ket = 'TAGIHAN LUNAS';
	} else if($row->status_bayar==2){
		$bg = 'warning';
		$ket = 'TAGIHAN PENDING';
	}
?>
<div class="card border-bottom border-bottom-width-3 border-bottom-<?= $bg;?> rounded-0">
	<div class="card-header bg-<?= $bg;?> text-white">
		<h6 class="mb-0">TAGIHAN RETRIBUSI <?= strtoupper($row->nama_lapak);?></h6>
	</div>

	<div class="card-body border-top">
	
		<div class="alert bg-<?= $bg;?> text-white alert-icon-start alert-dismissible fade show border-0 text-center">
			<span class="alert-icon bg-black bg-opacity-20">
				<i class="ph-x-circle"></i>
			</span>
			<?= $ket;?>
			<button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
		</div>
		
										
		<div class="row">
			<div class="col-sm-6">
				<div class="table-responsive">
					<table class="table table-xs table-bordered table-hover">
						<tr>
							<td colspan="2" class="fw-semibold">DATA WAJIB RETRIBUSI</td>
						</tr>
						<tr>
							<td class="fw-semibold">NAMA LAPAK</td>
							<td><?= $row->nama_lapak;?></td>
						</tr>
						<tr>
							<td class="fw-semibold">JUALAN</td>
							<td><?= $row->jualan;?></td>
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
					</table>
				</div>
			</div>
			
			<div class="col-sm-6">
				<div class="table-responsive">
					<table class="table table-xs table-bordered table-hover">
						<tr>
							<td colspan="2" class="fw-semibold">DATA WAJIB RETRIBUSI</td>
						</tr>
						<tr>
							<td class="fw-semibold">KODE BILLING</td>
							<td><?= $row->kode_billing;?></td>
						</tr>
						<tr>
							<td class="fw-semibold">TANGGAL TAGIHAN</td>
							<td><?= date("d F Y", strtotime($row->tgl_tagihan));?></td>
						</tr>
						<tr>
							<td class="fw-semibold">TAGIHAN RETRIBUSI</td>
							<td><?= number_to_currency($row->tagihan, 'IDR', 'id_ID', 0);?></td>
						</tr>
						<tr>
							<td class="fw-semibold">SURAT TAGIHAN</td>
							<td></td>
						</tr>
						<tr>
							<td class="fw-semibold">STATUS PEMBAYARAN</td>
							<td><?php if($row->status_bayar==0){ ?><span class="badge bg-danger bg-opacity-10 text-danger">BELUM</span><?php } else if($row->status_bayar==1){ ?><span class="badge bg-success bg-opacity-10 text-success">TERBAYAR</span> <?php } else if($row->status_bayar==2){ ?><span class="badge bg-warning bg-opacity-10 text-warning">PENDING</span> <?php }?></td>
						</tr>
						<?php if($row->status_bayar==1){ ?>
						<tr>
							<td class="fw-semibold">PEMBAYARAN RETRIBUSI</td>
							<td><?= number_to_currency($row->setoran, 'IDR', 'id_ID', 0);?></td>
						</tr>
						<tr>
							<td class="fw-semibold">TANGGAL BAYAR</td>
							<td><?= date("d F Y", strtotime($row->tgl_bayar));?></td>
						</tr>
						<tr>
							<td class="fw-semibold">NOMOR REFERENSI</td>
							<td><?= $row->no_reff;?></td>
						</tr>
						<tr>
							<td class="fw-semibold">KWITANSI PEMBAYARAN</td>
							<td></td>
						</tr>
						<?php } ?>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<?php } ?>