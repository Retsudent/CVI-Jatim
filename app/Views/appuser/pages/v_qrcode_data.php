<main class="booking-main book-hotel">
    <!-- page-title -->
    <div class="page-title">
        <button
            type="button"
            class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
            <img src="<?= base_url('assets/travgo/assets/svg/arrow-left-black.svg'); ?>" alt="arrow" />
        </button>
        <h3 class="main-title">Data Qrcode</h3>
    </div>

    <section class="customer-info px-24 pb-12">
        <div class="title mb-16 mb-5">
        </div>

        <table class="table table-striped table-hover">
            <tr>
                <th>Nama </th>
                <td><?= $row_tiket->customer; ?></td>
            </tr>
            <tr>
                <th>Nomor Telephone </th>
                <td><?= $row_tiket->telpcustomer; ?></td>
            </tr>
            <tr>
                <th>Nomor Plat Kendaraan </th>
                <td><?= $row_tiket->no_plat; ?></td>
            </tr>
            <tr>
                <th>Nomor Undian </th>
                <td><?= $row_tiket->undian; ?></td>
            </tr>
        </table>

    </section>


</main>