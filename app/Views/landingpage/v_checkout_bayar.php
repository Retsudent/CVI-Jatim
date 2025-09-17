<?php

use App\Models\Model_app;
use Carbon\Carbon;

$this->model_app = new Model_app;
$this->carbon = new Carbon;

foreach ($dt_tiket as $row) {
	$idx = $row->idx_tiket;
	$status_bayar = $row->status_bayar;

	$datecheckin = Carbon::parse($row->tgl_tiket)->locale('id');
	$datecheckin->settings(['formatFunction' => 'translatedFormat']);
	$checkin = $datecheckin->format('l, j F Y');
?>
	<div class="space-top space-extra-bottom">
		<div class="outer-wrap">
			<div class="container">
				<?php
				$datenow = date('Y-m-d H:i:s');
				if ($row->status_bayar == 0) {
					if ($row->exp_billing > $datenow) { ?>
						<div class="row justify-content-end">
							<div class="col-md-12 col-lg-12 col-xl-12 cart_table">
								<div class="row ">
									<div class="col-12 text-center">
										<h2 class="h4">Detail Pembayaran</h2>
									</div>
								</div>
								<form>
									<table class="cart_totals">
										<input type="hidden" id="idx" value="<?= $row->idx_tiket; ?>">
										<tbody>
											<tr>
												<td>Nama <?= $row->nama_kategori; ?></td>
												<td data-title="nama_homestay">
													<span class="nama_homestay"><b><?= $row->nama_wisata; ?></b>
												</td>
												</td>
											</tr>
											<?php if ($row->id_kategori == 2) {
												$datecheckout = Carbon::parse($row->tgl_tiketout)->locale('id');
												$datecheckout->settings(['formatFunction' => 'translatedFormat']);
												$checkout = $datecheckout->format('l, j F Y');
											?>
												<tr>
													<td>Tanggal Menginap</td>
													<td data-title="nama_pemesan"><span class="tanggal_pemesan"><b><?= $checkin; ?> - <?= $checkout; ?></b></td>
												</tr>
												<tr>
												<?php } else { ?>
												<tr>
													<td>Tanggal Kunjungan</td>
													<td data-title="nama_pemesan"><span class="tanggal_pemesan"><b><?= $checkin; ?></b></td>
												</tr>
												<tr>
												<?php } ?>
												<tr>
													<td>Nama Pemesan</td>
													<td data-title="nama_pemesan"><span class="nama_pemesan"><b><?= $row->customer; ?></b></td>
												</tr>
												<tr>
													<td>Nomor WhatsApp</td>
													<td data-title="no_whatsapp"><span class="no_whatsapp"><b><?= $row->telpcustomer; ?></b></td>
												</tr>
												<tr>
													<td>Email</td>
													<td data-title="email"><span class="email"><b><?= $row->emailcustomer; ?></b></td>
												</tr>
										</tbody>
										<tfoot>
											<tr class="order-total">
												<td>Order Total</td>
												<td data-title="Total">
													<strong><span class="amount"><bdi><b><?= number_to_currency($row->amount_tiket, 'IDR', 'id_ID', 0); ?></b></bdi></span></strong>
												</td>
											</tr>
											<tr class="order-total">
												<td>Batas Pembayaran</td>
												<td data-title="Total">
													<strong><span class="amount"><bdi><b><?= date('d F Y H:i:s', strtotime($row->exp_billing)); ?></b></bdi></span></strong>
												</td>
											</tr>
										</tfoot>
									</table>
									<!--
						<div class="row">
							<div class="col-12 text-center">
								<img style="width:100px;" src="<?= site_url('home/qrcode?jns=qris&tgl=' . $row->tgl_tiket . '&name=' . $row->idx_tiket . '.png'); ?>">
							</div>
						</div>
						-->
									<div class="row">
										<div class="col-12 text-center">
											<img src="<?= site_url('home/qrcode?jns=qris&tgl=' . $row->tgl_tiket . '&name=' . $row->idx_tiket . '.png'); ?>">
										</div>
									</div>
									<a href="<?php echo base_url('home/checkoutstatus/' . $row->idx_tiket) ?>" class="vs-btn w-100 style4 mt-5" type="submit">Cek Status</a>
								</form>
							</div>
						</div>
					<?php } else { ?>
						<div class="row">
							<div class="col-xl-12 col-md-6 col-sm-6 col-12">
								<div class="features-style1" style="background-color: var(--error-color);">
									<div class="features-bg" data-bg-src="<?php echo base_url('assets/landingpage/img/shape/features.png') ?>"></div>
									<div class="features-image">
										<img src="<?php echo base_url('assets/landingpage/img/features/features-1-1.png') ?>" alt="image">
									</div>

									<div class="features-content">
										<h3 class="features-title">Pembayaran Gagal</h3>
										<p class="features-text">Pembayaran gagal, coba ulangi pesanan kamu kembali dan tetap semangat.</p>
									</div>
								</div>
							</div>
						</div>
					<?php }
				} else if ($row->status_bayar == 1) { ?>
					<div class="row">
						<div class="col-xl-12 col-md-6 col-sm-6 col-12">
							<div class="features-style1">
								<div class="features-image">
									<img src="<?php echo base_url('assets/landingpage/img/features/features-1-1.png') ?>" alt="image">
								</div>

								<div class="features-content">
									<h3 class="features-title">Pembayaran Berhasil</h3>
									<p class="features-text">Terimakasih telah berbelanja di Desa Wisata Kare Kabupaten Madiun</p>
								</div>
							</div>
						</div>
					</div>
				<?php } ?>
			</div>
		</div>
	</div>

	<?php if ($status_bayar	== 0) { ?>
		<script>
			jQuery(function($) {
				setInterval(function() {
					var idx = $("#idx").val();
					$.ajax({
						url: "<?php echo base_url('home/cekpembayaran'); ?>",
						type: 'GET',
						data: {
							'id': idx,
						},
						success: function(data) {
							var json = JSON.parse(data);
							if (json[0].status_bayar == 1) {
								window.location.href = '<?php echo base_url('home/checkoutstatus/' . $row->idx_tiket) ?>';
							}
						}
					});
				}, 10000);
			});
		</script>
	<?php } ?>

<?php } ?>