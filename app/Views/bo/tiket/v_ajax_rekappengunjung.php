<div class="mt-3"></div>
<?php
if(!empty($dt_rekappengunjung)){ ?>
<div class="text-end mb-3">
	<a href="<?= site_url('laporan/exportpengunjung?wisata='.$wisata.'&awal='.$awal.'&akhir='.$akhir);?>" class="btn btn-success">
		<i class="ph-file-xls me-2"></i>
		Export
	</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Wisata</th>
                <th>Tanggal Tiket</th>
                <th>Jenis Tiket</th>
                <th>Customer</th>
                <th>Telp</th>
                <th>Jumlah Tiket</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach($dt_rekappengunjung as $row){ ?>
            <tr>
                <td><?= $no++;?></td>
                <td><?= $row->nama_wisata;?></td>
                <td><?= $row->tgl_tiket;?></td>
                <td><?= $row->jenis_tiket;?></td>
                <td><?= $row->customer;?></td>
                <td><?= $row->telpcustomer;?></td>
                <td><?= $row->jumlah_tiket;?></td>
            </tr>
            <?php } ?>
        </tbody>
		<tfoot>
			<?php foreach($dt_rekappengunjungtotal as $row){ ?>
			<tr>
                <th colspan="6" class="text-end">Total Pengunjung</th>
				<th><?= $row->total_tiket;?></th>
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