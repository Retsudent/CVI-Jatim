<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title">REKAP PESAN WHATSAPP</h3>
		</div>
		
		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-wagateway table-bordered">
					<thead>
						<tr>
							<th class="text-center">No</th>
							<th class="text-center">Sender</th>
							<th class="text-center">Nomor WhatsApp</th>
							<th class="text-center">Pesan</th>
							<th class="text-center">Tanggal Pesan</th>
							<th class="text-center">Opsi</th>
						</tr>
					</thead>
					<tbody>
						<?php 
							$no=1;
							foreach($dt_wagateway as $row){
						?>
						<tr>
							<td class="text-center"><?php echo $no++;?></td>
							<td class="font-w600"><?php echo $row->sender;?></td>
							<td class="font-w600"><?php echo $row->phone;?></td>
							<td class="font-w600"><?php echo $row->message;?></td>
							<td class="font-w600"><?php echo $row->date_create;?></td>
							<td class="text-center">
								<div class="list-icons">
									<a href="<?php echo site_url('wagateway/hapuspesan/'.$row->id_wagateway);?>" class="list-icons-item text-danger-600" onclick="return confirm('Anda yakin akan menghapus pesan?')" title="Hapus pesan"><i class="icon-trash"></i></a>
								</div>
							</td>
						</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>