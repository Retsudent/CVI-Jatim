<?php

use App\Models\Model_app;
use Carbon\Carbon;

$this->model_app = new Model_app;
$this->carbon = new Carbon;

foreach ($dt_wisata as $row) {
    $id_wisata = $row->id_wisata;
?>
    <!-- header Section Start -->
    <header class="header-style-4 py-0">
        <div class="top-header px-15 position-relative">
            <div class="left-header">
                <a href="<?= base_url('appuser/lihat/' . $id_wisata); ?>">
                    <i class="ri-arrow-left-s-line"></i>
                </a>
                <div>
                    <h4>Detail Pesanan</h4>
                </div>
            </div>
        </div>
    </header>
    <!-- header Section End -->

    <form class="form-style-5" action="<?php echo base_url('appuser/prosescheckout/' . $row->id_kategori . '/' . $row->id_wisata); ?>" method="post">
        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
        <input type="hidden" name="idx" id="idx" value="<?= $row->id_wisata; ?>">
        <!-- Review Hotel Section Start -->
        <section class="review-hotel-section section-t-space-2">
            <div class="custom-container">

                <div class="row g-3">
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
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="telp" id="fName" value="<?= $row->nama_wisata; ?>" readonly>
                                <label for="fName">Nama <?= $row->nama_kategori; ?></label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="telp" id="fName" value="<?= number_to_currency($trf->nominal_tarif, 'IDR', 'id_ID', 0); ?>" readonly>
                                <label for="fName">Tarif <?= $trf->nama_tarif; ?></label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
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
                                <label for="tgl_checkin">Tanggal Check-in</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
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
                                <label for="tgl_checkout">Tanggal Check-out</label>
                            </div>
                        </div>
                        <input type="hidden" name="waktu_inap" id="waktu_inap" readonly />
                        <input type="hidden" name="max_book" id="max_book" value="<?= $max_pax; ?>">
                        <div class="col-12 mb-3">
                            <label for="fName">Kamar Tersedia</label>
                            <div id="avail_room"></div>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="fName">Jumlah Kamar</label>
                            <div class="quantity">
                                <input type="hidden" name="price[]" id="price<?= $numb; ?>" value="<?= $trf->nominal_tarif; ?>" readonly />
                                <button class="quantity-minus qut-btn btn-qty" type="button">
                                    <i class="far fa-minus"></i>
                                </button>
                                <input type="number" name="qty[]" id="qty<?= $numb; ?>" class="qty-input" value="0" min="<?= $trf->min_pax; ?>" max="<?= $max_pax; ?>" readonly />
                                <button class="quantity-plus qut-btn btn-qty" type="button">
                                    <i class="far fa-plus"></i>
                                </button>
                                <input type="hidden" id="namatarif<?= $numb; ?>" name="namatarif[]" value="<?= $trf->nama_tarif; ?>">
                                <input type="hidden" id="result<?= $numb; ?>" name="result[]" class="result">
                            </div>
                        </div>
                    <?php } ?>
                    <div class="col-12">
                        <div class="form-floating">
                            <input type="text" class="form-control amount" name="total_result" id="total_result" required oninput="setCustomValidity('')" oninvalid="this.setCustomValidity('Data tidak boleh kosong')" readonly>
                            <input type="hidden" class="amount" type="number" name="total_qty" id="total_qty" readonly />
                            <label for="total_result">Order Total</label>
                        </div>
                    </div>

                    <div class="col-12">
                        <div id="cek_telp"></div>
                        <div class="form-floating">
                            <input type="text" class="form-control" name="telp" id="telp" value="<?= (!empty($row_user)) ? $row_user->telp : ''; ?>" placeholder="Nomor WhatsApp*" required oninput="validatePhoneNumber(this)" oninvalid="this.setCustomValidity('Data tidak boleh kosong')">
                            <label for="telp">Nomor WhatsApp</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">
                            <input type="text" class="form-control" name="nama" id="fName" value="<?= (!empty($row_user)) ? $row_user->nama : ''; ?>" placeholder="Nama Lengkap Sesuai Identitas*" required oninput="setCustomValidity('')" oninvalid="this.setCustomValidity('Data tidak boleh kosong')">
                            <label for="fName">Nama Lengkap Sesuai Identitas</label>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-floating">
                            <input type="email" class="form-control" name="email" id="email" value="<?= (!empty($row_user)) ? $row_user->email : ''; ?>" placeholder="Email*" required oninput="setCustomValidity('')" oninvalid="this.setCustomValidity('Data tidak boleh kosong')">
                            <label for="email">Email</label>
                        </div>
                    </div>

                    <div class="col-12">
                        <h2 class="h4">Metode Pembayaran</h2>
                        <ul class="wc_payment_methods payment_methods methods">
                            <li class="wc_payment_method payment_method_bacs">
                                <input id="payment_method_bacs" type="radio" class="input-radio" name="payment_method" value="qris" checked="checked">
                                <label for="payment_method_bacs">QRIS</label>
                                <div class="payment_box payment_method_bacs" style="display: block;">
                                    <p>QRIS adalah standar kode QR nasional yang diluncurkan oleh Bank Indonesia dan Asosiasi Sistem Pembayaran Indonesia untuk mengintegrasikan seluruh metode pembayaran nontunai di Indonesia. QRIS dapat digunakan untuk semua metode pembayaran dengan pemindai kode QR.</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-gradient btn-gradient-outline">
                            Bayar Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </section>
        <!-- Review Hotel Section End -->

        <!-- Review Bottom Start -->
        <div class="review-bottom-box">
            <button type="submit" class="btn btn-gradient btn-gradient-3 continue-button">bayar Sekarang</button>
        </div>
        <!-- Review Bottom End -->
    </form>

<?php } ?>


<script>
    function validatePhoneNumber(input) {
        let value = input.value;

        // Jika angka pertama adalah "0", ubah menjadi "62"
        if (value.startsWith("0")) {
            input.value = "62" + value.substring(1);
        }

        // Kosongkan pesan validasi saat input diperbaiki
        input.setCustomValidity('');
    }

    $(document).ready(function($) {

        $(".quantity-plus").each(function() {
            $(this).on("click", function(e) {
                e.preventDefault();
                var $qty = $(this).siblings(".qty-input");
                var currentVal = parseInt($qty.val());
                var maxValue = parseInt($qty.attr("max"));
                /*
                if (!isNaN(currentVal)) {
                  $qty.val(currentVal + 1);
                }
                */
                if (currentVal < maxValue) {
                    $qty.val(currentVal + 1);
                }
            });
        });

        $(".quantity-minus").each(function() {
            $(this).on("click", function(e) {
                e.preventDefault();
                var $qty = $(this).siblings(".qty-input");
                var currentVal = parseInt($qty.val());
                var minValue = parseInt($qty.attr("min"));
                /*
                if (!isNaN(currentVal) && currentVal > 1) {
                  $qty.val(currentVal - 1);
                }
                */
                if (currentVal > minValue) {
                    $qty.val(currentVal - 1);
                }
            });
        });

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
            console.log(qty1);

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
                        // $(".qty-input").val("0");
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