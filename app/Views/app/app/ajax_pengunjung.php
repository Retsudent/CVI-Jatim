<?php if(!empty($dt_pengunjung)){  ?>
<div class="section mt-2">
	 <button type="button" class="btn btn-primary btn-block" data-bs-toggle="modal" data-bs-target="#DialogForm">Cetak Rekap</button>

	 <div class="card mt-2 mb-2">
		<div class="table-responsive">
			<table class="table text-center">
				<thead>
					<tr>
						<th scope="col">Kode</th>
						<th scope="col">Pengunjung</th>
						<th scope="col">Pendapatan</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($dt_pengunjung as $row){ ?>
					<tr>
						<td><?= $row->id_billing;?></td>
						<td><?= $row->jumlah_tiket;?></td>
						<td><?= number_to_currency($row->amount_tiket, 'IDR', 'id_ID', 0);?></td>
					</tr>
					<?php } ?>
					<?php foreach($dt_pengunjungtotal as $row){ ?>
					<tr>
						<th>TOTAL</th>
						<th><b><?= $row->jumlah_tiket;?></b></th>
						<th><b><?= number_to_currency($row->amount_tiket, 'IDR', 'id_ID', 0);?></b></th>
					</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>

	<div class="modal fade dialogbox" id="DialogForm" data-bs-backdrop="static" tabindex="-1" role="dialog">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">Notifikasi</h5>
					</div>
					<div class="modal-body">
						Apakah anda yakin untuk mencetak dengan menggunakan kertas thermal ?
					</div>
				<div class="modal-footer">
					<div class="btn-inline">
						<button type="button" class="btn btn-text-secondary"
							data-bs-dismiss="modal">Batal</button>
						<button type="button" class="btn btn-text-primary"
							data-bs-dismiss="modal">Cetak</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php } else { ?>
<div class="row mt-2">
	<div class="col-12">
		<div class="alert alert-danger">Data Tidak Ditemukan</div>
	</div>
</div>
<?php } ?>