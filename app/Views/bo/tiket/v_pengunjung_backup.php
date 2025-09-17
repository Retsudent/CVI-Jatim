<div class="card">		
	<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
		<h3 class="py-sm-3 mb-sm-auto"><?php echo strtoupper($headertitle);?></h3>
		<div class="ms-sm-auto my-sm-auto">
			<input type="text" id="tanggal" class="form-control daterange-single" placeholder="Pilih tanggal">
		</div>
	</div>
	
	<div class="card-body">
		<div class="table-responsive">
			<table id="tabel-tiket" class="table table-striped table-hover">
				<thead>
					<tr>
						<th class="text-center">No</th>
						<th class="text-center">Tanggal</th>
						<th class="text-center">Wisata</th>
						<th class="text-center">Billing</th>
						<th class="text-center">Pengunjung</th>
					</tr>
				</thead>
				<tbody></tbody>
				<thead>
					<tr>
						<th class="text-center" colspan="4">Jumlah Pengunjung</th>
						<th class="text-center">Pengunjung</th>
					</tr>
				</thead>
			</table>
		</div>
	</div>
</div>

<script>
$(document).ready(function() {
	tabel = $('#tabel-tiket').DataTable({
		processing: true,
        serverSide: true,
		ajax: {
            url: '<?php echo base_url('tiket/get_tablepengunjung'); ?>',
            data: function (d) {
                d.tanggal = $('#tanggal').val();
            }
        },
		order: [],
	});
	
	$('#tanggal').change(function(event) {
        tabel.ajax.reload();
    });
});
</script>