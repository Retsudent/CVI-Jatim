<?php

use App\Models\Model_app;
use Carbon\Carbon;

$this->model_app = new Model_app;
$this->carbon = new Carbon;

foreach ($dt_wisata as $row) {
    $id_wisata = $row->id_wisata;
?>
    <main class="booking-main book-hotel">
        <!-- page-title -->
        <div class="page-title">
            <button
                type="button"
                class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
                <img src="<?= base_url('assets/travgo/assets/svg/arrow-left-black.svg'); ?>" alt="arrow" />
            </button>
            <h3 class="main-title">Booking</h3>
        </div>

        <div class="details-body">
            <form action="<?php echo base_url('appuser/prosescheckout/' . $row->id_wisata); ?>" method="post">
                <?= csrf_field(); ?>
                <input type="hidden" name="idx_wisata" value="<?= $idx; ?>">

                <!-- search start -->
                <section class="search pt-12">

                    <?php if (session()->get('error') !=  null) { ?>
                        <div class="alert alert-danger">
                            <?= session()->get('error'); ?>
                        </div>
                    <?php } ?>

                    <!-- title -->
                    <div class="title d-flex align-items-center justify-content-between">
                        <h4 class="shrink-0">Informasi</h4>
                    </div>

                    <div class="mb-2">
                        <p class="pb-8">Nama Lengkap</p>
                        <label
                            for="hcindate"
                            class="w-100 d-flex align-items-center gap-8 radius-24">
                            <input
                                type="text"
                                id="nama_lengkap"
                                name="nama_lengkap"
                                placeholder="Masukkan nama lengkap"
                                class="input-field" />
                        </label>
                    </div>
                    <div class="mb-2">
                        <p class="pb-8">Nama Sapaan</p>
                        <label
                            for="hcindate"
                            class="w-100 d-flex align-items-center gap-8 radius-24">
                            <input
                                type="text"
                                id="nama_sapaan"
                                name="nama_sapaan"
                                placeholder="Masukkan nama sapaan"
                                class="input-field" />
                        </label>
                    </div>
                    <div class="mb-2">
                        <p class="pb-8">Alamat Lengkap</p>
                        <label
                            for="hcindate"
                            class="w-100 d-flex align-items-center gap-8 radius-24">
                            <input
                                type="text"
                                id="alamat"
                                name="alamat"
                                placeholder="Masukkan Alamat Lengkap"
                                class="input-field" />
                        </label>
                    </div>
                    <div class="mb-2">
                        <!-- <div id="cek_telp"></div> -->
                        <p class="">Nomor WhatsApp</p>
                        <span style="font-size: 12px; font-style: italic;" class="text-muted">*Pastikan awalan dari nomor adalah 62</span>
                        <label
                            for="hcindate"
                            class="w-100 d-flex align-items-center gap-8 radius-24">
                            <input
                                type="number"
                                id="no_whatsapp"
                                name="no_whatsapp"
                                placeholder="Masukkan nomor telephone"
                                class="input-field"
                                oninput="validatePhoneNumber(this)"
                                oninvalid="this.setCustomValidity('Data tidak boleh kosong')" />
                            <input type="hidden" name="telp_cek" id="telp_cek">
                        </label>
                    </div>
                    <div class="mb-2">
                        <p class="pb-8">Nomor Plat Kendaraan</p>
                        <span style="font-size: 12px; font-style: italic;" class="text-muted">*Contoh : AE-1234-BC</span>
                        <label
                            for="hcindate"
                            class="w-100 d-flex align-items-center gap-8 radius-24">
                            <input
                                type="text"
                                id="no_plat"
                                name="no_plat"
                                placeholder="Masukkan Nomor Plat Kendaraan"
                                class="input-field" />
                        </label>
                    </div>
                    <div class="mb-2">
                        <p class="pb-8">Jumlah Peserta Dewasa</p>
                        <label
                            for="hcindate"
                            class="w-100 d-flex align-items-center gap-8 radius-24">
                            <select name="jml_dewasa" id="jml_dewasa" class="input-field" required>
                                <option value="">Silahkan Pilih</option>
                                <option value="1">1 Orang</option>
                                <option value="2">2 Orang</option>
                                <option value="3">3 Orang</option>
                                <option value="4">4 Orang</option>
                                <option value="5">5 Orang</option>
                            </select>
                        </label>
                    </div>
                    <div class="mb-2">
                        <p class="pb-8">Jumlah Peserta Anak anak</p>
                        <label
                            for="hcindate"
                            class="w-100 d-flex align-items-center gap-8 radius-24">
                            <select name="jml_anak" id="jml_anak" class="input-field" required>
                                <option value="">Silahkan Pilih</option>
                                <option value="0">0 Anak</option>
                                <option value="1">1 Anak</option>
                                <option value="2">2 Anak</option>
                                <option value="3">3 Anak</option>
                                <option value="4">4 Anak</option>
                                <option value="5">5 Anak</option>
                            </select>
                        </label>
                    </div>

                </section>
                <!-- search end -->

                <!-- pay-btn start -->
                <div class="pay-btn mt-64 mb-5">
                    <button type="submit" class="btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </main>


<?php } ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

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

    $(document).ready(function(e) {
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

        $("#no_whatsapp").keyup(function() {
            if ($("#no_whatsapp").val().length > 8) {
                var telp = $("#no_whatsapp").val();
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