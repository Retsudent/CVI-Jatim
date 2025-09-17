<div class="content d-flex justify-content-center align-items-center">

	<form class="form-validate flex-fill" action="<?php echo site_url('qregister');?>" method="post" >
		<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
		<div class="row">
			<div class="col-lg-6 offset-lg-3">
				<div class="card mb-0">
					<div class="card-body">
						<div class="text-center mb-3">
							<i class="icon-paypal icon-2x text-primary border-primary border-3 rounded-round p-3 mb-3 mt-1"></i>
							<h5 class="mb-0">DATA JURU PARKIR</h5>
							<span class="d-block text-muted">DINAS PERHUBUNGAN KABUPATEN PEMALANG</span>
						</div>
						<?php foreach($dt_jukir as $row){ ?>
						<div class="table-responsive">
							<table class="table table-bordered">
								<tbody>
									<tr>
										<td class="font-weight-semibold">KODE BILLING</td>
										<td><?php echo $row->id_billing;?></td>
									</tr>
									
									<tr>
										<td class="font-weight-semibold">NAMA JUKIR</td>
										<td><?php echo $row->nama_jukir;?></td>
									</tr>
									
									<tr>
										<td class="font-weight-semibold">LOKASI PARKIR</td>
										<td><?php echo $row->lokasi_parkir;?></td>
									</tr>
									
									<tr>
										<td class="font-weight-semibold">JAM KERJA</td>
										<td><?php echo $row->jam_kerja;?></td>
									</tr>
									
									<tr>
										<td class="font-weight-semibold">NOMOR SPT</td>
										<td><?php echo $row->spt_jukir;?></td>
									</tr>
									
									<tr>
										<td class="font-weight-semibold">TANGGAL SPT</td>
										<td><?php echo strftime("%d %B %Y", strtotime($row->tgl_mulai_spt));?> - <?php echo strftime("%d %B %Y", strtotime($row->tgl_akhir_spt));?></td>
									</tr>
									
									<tr>
										<td class="font-weight-semibold">KOORDINATOR LAPANGAN</td>
										<td><?php echo $row->nama_korlap;?></td>
									</tr>
								
								</tbody>
							</table>
						</div>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
</div>


			