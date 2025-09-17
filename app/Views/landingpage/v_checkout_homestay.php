<?php

use App\Models\Model_app;
use Carbon\Carbon;

$this->model_app = new Model_app;
$this->carbon = new Carbon;

foreach ($dt_wisata as $row) {
	$id_wisata = $row->id_wisata;
?>
	<div class="space-top space-extra-bottom">
		<div class="outer-wrap">
			<div class="container">
				<div class="row justify-content-end">
					<div class="col-md-12 col-lg-12 col-xl-12 cart_table">
						<form id="swaform" action="<?php echo base_url('home/prosescheckout/' . $row->id_kategori . '/' . $row->id_wisata); ?>" method="post">
							<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
							<input type="hidden" name="idx" id="idx" value="<?= $row->id_wisata; ?>">

							<h2 class="h4 summary-title">Detail Pesanan</h2>

							<table class="cart_totals">
								<tbody>
									<?php
									$no = 1;
									foreach ($dt_tarif as $trf) {
										$numb = $no++;
										if ($trf->max_pax == 0) {
											$max_pax = 1000;
										} else {
											$max_pax = $trf->max_pax;
										}
									?>

										<tr>
											<td>Nama <?= $row->nama_kategori; ?></td>
											<td><b><?= $row->nama_wisata; ?></b></td>
										</tr>
										<tr>
											<td>Tarif <?= $trf->nama_tarif; ?></td>
											<td><b><?= number_to_currency($trf->nominal_tarif, 'IDR', 'id_ID', 0); ?></b></td>
										</tr>
										<tr>
											<td>Tanggal Check-in</td>
											<td>
												<select class="form-select" id="tgl_checkin" name="tgl_checkin" required oninput="setCustomValidity('')" oninvalid="this.setCustomValidity('Data tidak boleh kosong')">
													<option value="" selected disabled hidden>Pilih tanggal check-in</option>
													<?php

													$dateop = $row->operasional;
													for ($i = $dateop; $i < 30 + $dateop; $i++) {
														$date = date('Y-m-d', strtotime('+' . $i . ' days'));
														$dateday = Carbon::parse($date)->locale('id');
														$dateday->settings(['formatFunction' => 'translatedFormat']);
														$hari = $dateday->format('l, j F Y');
													?>
														<option value="<?= $date; ?>"><?= $hari; ?></option>
													<?php } ?>
												</select>
											</td>
										</tr>

										<tr>
											<td>Tanggal Check-out</td>
											<td>
												<select class="form-select" id="tgl_checkout" name="tgl_checkout" required oninput="setCustomValidity('')" oninvalid="this.setCustomValidity('Data tidak boleh kosong')">
													<option value="" selected disabled hidden>Pilih tanggal check-out</option>
													<?php

													$dateop = $row->operasional + 1;
													for ($i = $dateop; $i < 30 + $dateop; $i++) {
														$date = date('Y-m-d', strtotime('+' . $i . ' days'));
														$dateday = Carbon::parse($date)->locale('id');
														$dateday->settings(['formatFunction' => 'translatedFormat']);
														$hari = $dateday->format('l, j F Y');
													?>
														<option value="<?= $date; ?>"><?= $hari; ?></option>
													<?php } ?>
												</select>
											</td>
										</tr>
										<input type="hidden" name="waktu_inap" id="waktu_inap" readonly />
										<input type="hidden" name="max_book" id="max_book" value="<?= $max_pax; ?>">

										<tr>
											<td>Kamar Tersedia</td>
											<td>
												<div id="avail_room"></div>
											<td>
										</tr>
										<tr>
											<td>Jumlah Kamar</td>
											<td data-title="<?= $trf->nama_tarif; ?>">
												<div class="quantity">
													<input type="hidden" name="price[]" id="price<?= $numb; ?>" value="<?= $trf->nominal_tarif; ?>" readonly />
													<button class="quantity-minus qut-btn btn-qty">
														<i class="far fa-minus"></i>
													</button>
													<input type="number" name="qty[]" id="qty<?= $numb; ?>" class="qty-input" value="0" min="<?= $trf->min_pax; ?>" max="<?= $max_pax; ?>" readonly />
													<button class="quantity-plus qut-btn btn-qty">
														<i class="far fa-plus"></i>
													</button>
													<input type="hidden" id="namatarif<?= $numb; ?>" name="namatarif[]" value="<?= $trf->nama_tarif; ?>">
													<input type="hidden" id="result<?= $numb; ?>" name="result[]" class="result">
												</div>
											</td>
										</tr>
									<?php } ?>
								</tbody>
								<tfoot>
									<tr class="order-total">
										<td>Order Total</td>
										<td data-title="Total">
											<input type="text" class="amount" type="number" name="total_result" id="total_result" required oninput="setCustomValidity('')" oninvalid="this.setCustomValidity('Data tidak boleh kosong')" readonly />
											<input type="hidden" class="amount" type="number" name="total_qty" id="total_qty" readonly />
										</td>
									</tr>
								</tfoot>
							</table>

							<div class="row ">
								<div class="col-lg-12">
									<h2 class="h4">Detail Pemesan</h2>
									<div class="row">
										<div id="cek_telp"></div>
										<div class="form-group">
											<label for="no_whatsapp" class="sr-only">Nomor WhatsApp</label>
											<input type="tel" class="form-control" placeholder="Nomor WhatsApp*" id="telp" name="telp" required oninput="setCustomValidity('')" oninvalid="this.setCustomValidity('Data tidak boleh kosong')">
										</div>

										<div class="form-group">
											<label for="nama" class="sr-only">Nama Lengkap Sesuai Identitas</label>
											<input type="text" class="form-control" placeholder="Nama Lengkap Sesuai Identitas*" id="nama" name="nama" required oninput="setCustomValidity('')" oninvalid="this.setCustomValidity('Data tidak boleh kosong')">
										</div>
										<div class="form-group">
											<label for="email" class="sr-only">Email</label>
											<input type="email" class="form-control" placeholder="Email*" id="email" name="email" required oninput="setCustomValidity('')" oninvalid="this.setCustomValidity('Data tidak boleh kosong')">
										</div>
									</div>
								</div>
							</div>


							<div class="woocommerce-checkout-payment">
								<h2 class="h4">Metode Pembayaran</h2>
								<ul class="wc_payment_methods payment_methods methods">
									<li class="wc_payment_method payment_method_bacs">
										<input id="payment_method_bacs" type="radio" class="input-radio" name="payment_method" value="bacs" checked="checked">
										<label for="payment_method_bacs">QRIS</label>
										<div class="payment_box payment_method_bacs" style="display: block;">
											<p>QRIS adalah standar kode QR nasional yang diluncurkan oleh Bank Indonesia dan Asosiasi Sistem Pembayaran Indonesia untuk mengintegrasikan seluruh metode pembayaran nontunai di Indonesia. QRIS dapat digunakan untuk semua metode pembayaran dengan pemindai kode QR.</p>
										</div>
									</li>
								</ul>
							</div>
							<button type="submit" class="vs-btn w-100 style4 mt-4" id="simpan">Bayar Sekarang</button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php } ?>

<script>
	$(document).ready(function($) {

		$('.btn-qty').click(function() {
			<?php
			$no = 1;
			foreach ($dt_tarif as $row) {
				$number = $no++; ?>
				var inap = parseFloat($('#waktu_inap').val());
				var price<?= $number; ?> = parseFloat($('#price<?= $number; ?>').val());
				var qty<?= $number; ?> = parseFloat($('#qty<?= $number; ?>').val());
				var total<?= $number; ?> = inap * price<?= $number; ?> * qty<?= $number; ?>;
				$('#result<?= $number; ?>').val(total<?= $number; ?>);
			<?php } ?>

			var sum_result = 0;
			$('.result').each(function() {
				sum_result += +$(this).val();
				$('#total_result').val(sum_result);
			})

			var sum_qty = 0;
			$('.qty-input').each(function() {
				sum_qty += +$(this).val();
				$('#total_qty').val(sum_qty);
			})

			var startDate = new Date($('#tgl_checkin').val());
			var endDate = new Date($('#tgl_checkout').val());

			if (startDate >= endDate) {
				Swal.fire({
					icon: "warning",
					title: "Tanggal check-out tidak boleh kurang dari tanggal check-in",
					showConfirmButton: false,
					timer: 3000
				});
				//endDate.focus();
			} else {
				if (startDate && endDate) {
					var timeDiff = endDate - startDate;
					var dayDiff = timeDiff / (1000 * 3600 * 24);
					$('#waktu_inap').val(dayDiff);
				} else {
					//$('#result').text("Please select both dates.");
				}
			}
		});
	});

	function confirmsend() {
		Swal.fire({
			title: 'Anda yakin data pesanan sudah benar?',
			text: "",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonText: 'Ya',
			cancelButtonText: 'Batal',
			reverseButtons: true
		}).then((result) => {
			if (result.isConfirmed) {
				$('#swaform').submit();
			}
		})
	}

	jQuery(function($) {
		$("#tgl_checkin").change(function() {
			var max = $("#max_book").val();
			var idw = $("#idx").val();
			var startDate = $('#tgl_checkin').val();
			$.ajax({
				url: "<?php echo base_url('home/cekhomestay'); ?>",
				type: 'GET',
				data: {
					'id': idw,
					'tgl': startDate,
				},
				success: function(data) {
					var json = JSON.parse(data);
					if (json == "") {

					} else {
						var avail = max - json[0].book;
						$("#avail_room").html("<b>" + avail + " Kamar<b>");
						$(".qty-input").attr("max", (avail));
						$(".qty-input").val("0");
						$("#total_result").val("0");
					}
				}
			});

			$("#tgl_checkout").prop('selectedIndex', 0);
		});

		$("#tgl_checkout").change(function() {
			var startDate = new Date($('#tgl_checkin').val());
			var endDate = new Date($('#tgl_checkout').val());

			if (startDate >= endDate) {
				Swal.fire({
					icon: "warning",
					title: "Tanggal check-out tidak boleh kurang dari tanggal check-in",
					showConfirmButton: false,
					timer: 3000
				});
				//endDate.focus();
			} else {
				if (startDate && endDate) {
					var timeDiff = endDate - startDate;
					var dayDiff = timeDiff / (1000 * 3600 * 24);
					$('#waktu_inap').val(dayDiff);
				} else {
					//$('#result').text("Please select both dates.");
				}
			}

		});

		$("#telp").keyup(function() {
			if ($("#telp").val().length > 8) {
				var telp = $("#telp").val();
				$.ajax({
					url: "<?php echo base_url('home/cekwhatsapp'); ?>",
					type: 'GET',
					data: {
						'id': telp,
					},
					success: function(response) {
						var json = JSON.parse(response);
						if (json.data[0].status == "online") {
							//$("#cek_telp").html("<div class='alert alert-success border-0 alert-dismissible fade show'>Nomor Whatsapp AKTIF.</div>");
							$("#cek_telp").html("");
							$("#telp_cek").val("1");
							$("#nama").prop('disabled', false);
							$("#email").prop('disabled', false);
							$("#simpan").prop('disabled', false);
						} else if (json.data[0].status == "offline") {
							$("#cek_telp").html("<div class='alert alert-danger border-0 alert-dismissible fade show'>Nomor Whatsapp TIDAK AKTIF, harap gunakan nomor yang AKTIF.</div>");
							$("#telp_cek").val("0");
							$("#nama").prop('disabled', true);
							$("#email").prop('disabled', true);
							$("#simpan").prop('disabled', true);
						} else {
							$("#cek_telp").html("");

						}
					}
				});
			};
		});
	});
</script>