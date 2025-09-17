<?php

use App\Models\Model_app;

$this->model_app = new Model_app;

foreach ($dt_tiket as $row) {
	$id = $row->id_tiket; ?>
	<div class="card">
		<div class="card-header">
			<h5 class="mb-0">DATA TIKET</h5>
		</div>

		<div class="card-body border-top">
			<div class="text-center mb-3">
				<a href="<?= site_url('tiket/cetaketiket/' . $row->id_tiket . '/' . $row->idx_tiket); ?>">
					<button type="button" class="btn btn-warning btn-labeled btn-labeled-start btn-sm my-1">
						<span class="btn-labeled-icon bg-black bg-opacity-20">
							<i class="ph-printer ph-lg"></i>
						</span>
						Cetak E-Tiket
					</button>
				</a>

				<button type="button" onclick="ajax_print('<?= site_url('tiket/cetakTiketLangsung/' . $row->idx_tiket); ?>',this)" class="btn btn-success btn-labeled btn-labeled-start btn-sm my-1">
					<span class="btn-labeled-icon bg-black bg-opacity-20">
						<i class="ph-printer ph-lg"></i>
					</span>
					Cetak E-Tiket Langsung
				</button>

			</div>

			<div class="row">
				<div class="col-sm-6">
					<div class="table-responsive">
						<table class="table table-xs table-bordered">
							<tr>
								<td class="fw-semibold" colspan="2">DATA EVENT</td>
							</tr>
							<tr>
								<td class="fw-semibold">Nama Event</td>
								<td><?= $row->nama_wisata; ?></td>
							</tr>

							<tr>
								<td class="fw-semibold">Tanggal Tiket</td>
								<td><?= date('d F Y H:i:s', strtotime($row->datetime_tiket)); ?></td>
							</tr>

							<tr>
								<td class="fw-semibold">Tanggal Event</td>
								<td><?= date('d F Y', strtotime($row->tgl_event_mulai)); ?> - <?= date('d F Y', strtotime($row->tgl_event_selesai)); ?></td>
							</tr>

							<tr>
								<td class="fw-semibold">Nama</td>
								<td><?= $row->customer; ?></td>
							</tr>
							<tr>
								<td class="fw-semibold">Telp</td>
								<td><?= $row->no_whatsapp; ?></td>
							</tr>
							<tr>
								<td class="fw-semibold">Alamat</td>
								<td><?= $row->alamat; ?></td>
							</tr>
							<tr>
								<td class="fw-semibold">Nomor Plat Kendaraan</td>
								<td><?= $row->no_plat; ?></td>
							</tr>

							<tr>
								<td class="fw-semibold">Jumlah Orang Dewasa</td>
								<td><?= $row->jml_dewasa; ?></td>
							</tr>

							<tr>
								<td class="fw-semibold">Jumlah Anak Anak</td>
								<td><?= $row->jml_anak; ?></td>
							</tr>

							<tr>
								<td class="fw-semibold">Nomor Undian</td>
								<td><?= $row->undian; ?></td>
							</tr>



						</table>
					</div>
				</div>

				<div class="col-sm-6">
					<div class="table-responsive">
						<table class="table table-xs table-bordered">
							<tr>
								<td class="fw-semibold" colspan="2">QR EVENT</td>
							</tr>

							<tr>
								<td class="fw-semibold">Qrcode</td>
								<td class="text-center"><img src="<?= site_url('home/qrcode?jns=tiket&tgl=' . $row->tgl_tiket . '&name=' . $row->idx_tiket . '.png'); ?>"></td>
							</tr>

							<?php
							if (!empty($dt_tiketqris)) {
								foreach ($dt_tiketqris as $tkt) { ?>
									<tr>
										<td class="fw-semibold">Inovice Number</td>
										<td><?= $tkt->invoice_number; ?></td>
									</tr>
									<tr>
										<td class="fw-semibold">Customer Label</td>
										<td><?= $tkt->customerlabel; ?></td>
									</tr>
									<tr>
										<td class="fw-semibold">Terminal User</td>
										<td><?= $tkt->terminaluser; ?></td>
									</tr>
									<tr>
										<td class="fw-semibold">Core Reference</td>
										<td><?= $tkt->core_reference; ?></td>
									</tr>
									<tr>
										<td class="fw-semibold">Customer PAN</td>
										<td><?= $tkt->customerpan; ?></td>
									</tr>
									<tr>
										<td class="fw-semibold">PJSP</td>
										<td><?= $tkt->pjsp; ?></td>
									</tr>
									<tr>
										<td class="fw-semibold">PJSP</td>
										<td><?= $tkt->transactiondate; ?></td>
									</tr>
							<?php }
							} ?>
						</table>
					</div>
				</div>


			</div>
		</div>
	</div>
<?php } ?>


<script>
	function pc_print(data) {
		var socket = new WebSocket("ws://127.0.0.1:40213/");
		socket.bufferType = "arraybuffer";
		socket.onerror = function(error) {
			alert("Error");
		};
		socket.onopen = function() {
			socket.send(data);
			socket.close(1000, "Work complete");
		};
	}

	function android_print(data) {
		window.location.href = data;
	}

	// for php demo call
	function ajax_print(url, btn) {
		b = $(btn);
		b.attr('data-old', b.text());
		b.text('Wait');
		$.get(url, function(data) {
			var ua = navigator.userAgent.toLowerCase();
			var isAndroid = ua.indexOf("android") > -1; //&& ua.indexOf("mobile");
			if (isAndroid) {
				android_print(data);
				// window.location.href = '<?= site_url('appadmin/tiket'); ?>';
			} else {
				android_print(data);
			}
		}).fail(function() {
			Swal.fire({
				icon: "error",
				title: "Cetak Gagal",
				showConfirmButton: false,
				timer: 2000
			});
		}).always(function() {
			b.text(b.attr('data-old'));
		})
	}
</script>