<a href="<?php echo site_url('#');?>">
	<button type="button" class="btn btn-secondary btn-block mt-2">Unduh Rekap</button>
</a>
<div class="card mt-2">
	<div class="table-responsive">
		<table class="table">
			<thead>
				<tr>
					<th scope="col">Tanggal</th>
					<th scope="col">Keterangan</th>
					<th scope="col">Tanggal Bayar</th>
					<th scope="col" class="text-end">Nominal</th>
				</tr>
			</thead>
			<tbody>
			<?php foreach($dt_tagihan as $row){ 
					if($row->status_bayar==0){
						$textcol = 'danger';
						$text = 'Belum';
						$cetak = 'skrd';
 					} else if($row->status_bayar==1){
						$textcol = 'success';
						$text = 'Lunas';
						$cetak = 'kwitansi';
					} else if($row->status_bayar==2){
						$textcol = 'warning';
						$text = 'Pending';
						$cetak = 'skrd';
					} else if($row->status_bayar==3){
						$textcol = 'secondary';
						$text = 'Lunas Petugas';
						$cetak = 'skrd';
					}
				?>
				<tr>
					<td scope="row"><a href="<?= site_url('appadmin/cetak/'.$cetak.'/'.$row->idx);?>"><?= $row->tgl_tagihan;?></a></td>
					<td class="text-<?= $textcol;?>"><?= $text;?></td>
					<td><?= $row->tgl_bayar;?></td>
					<td class="text-end"><?php if($row->setoran!='') { echo number_to_currency($row->setoran, 'IDR', 'id_ID', 0); }?></td>
				</tr>
			<?php } ?>
			</tbody>
		</table>
	</div>
</div>