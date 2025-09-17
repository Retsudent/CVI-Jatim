<div class="mt-3"></div>
<?php
if(!empty($dt_rekappendapatan)){ ?>
<div class="text-end mb-3">
	<a href="<?= site_url('laporan/exportpendapatan?wisata='.$wisata.'&awal='.$awal.'&akhir='.$akhir);?>" class="btn btn-success">
		<i class="ph-file-xls me-2"></i>
		Export
	</a>
</div>

<div class="table-responsive mt-3">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
				<th>No Transaksi</th>
                <th>Nama Wisata</th>
                <th>Jenis Tiket</th>
				<th>Customer</th>
				<th>Tgl Bayar</th>
                <th>Metode Bayar</th>
				<th>Nominal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach($dt_rekappendapatan as $row){ ?>
            <tr>
                <td><?= $no++;?></td>
                <td><?= $row->id_billing;?></td>
                <td><?= $row->nama_wisata;?></td>
                <td><?= $row->jenis_tiket;?></td>
                <td><?= $row->customer;?></td>
				<td><?= $row->tgl_bayar;?></td>
                <td><?= $row->metode_bayar;?></td>
                <td class="text-end"><?= number_to_currency($row->amount_tiket, 'IDR', 'id_ID', 0);?></td>
            </tr>
            <?php } ?>
        </tbody>
		<tfoot>
			<?php foreach($dt_rekappendapatantotal as $row){ ?>
			<tr>
                <th colspan="7" class="text-end">Total Pendapatan</th>
				<th class="text-end"><?= number_to_currency($row->total_amount, 'IDR', 'id_ID', 0);?></th>
            </tr>
			<?php } ?>
			<?php foreach($dt_rekappendapatanmetode as $row){ ?>
			<tr>
                <th colspan="7" class="text-end">Total Pendapatan <?= $row->metode_bayar;?></th>
				<th class="text-end"><?= number_to_currency($row->total_amount, 'IDR', 'id_ID', 0);?></th>
            </tr>
			<?php } ?>
		</tfoot>
    </table>
</div>
<?php } else { ?>
<div class="alert alert-danger alert-icon-start alert-dismissible fade show">
	<span class="alert-icon bg-danger text-white">
		<i class="ph-x-circle"></i>
	</span>
	<span class="fw-semibold">Maaf!</span> Data Tidak Ditemukan.
	<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php } ?>