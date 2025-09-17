<div class="content">
	<div class="card">
		<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
			<h3 class="py-sm-3 mb-sm-auto"><?php echo strtoupper($headertitle);?></h3>
			<div class="ms-sm-auto my-sm-auto">
			</div>
		</div>
		
		<div class="card-body">
			<div class="table-responsive">
				<table id="tabel-tiket" class="table table-bordered">
					<thead>
						<tr>
							<th class="text-center">No</th>
							<th class="text-center">Tanggal</th>
							<th class="text-center">Wisata</th>
							<th class="text-center">Billing</th>
							<th class="text-center">Jumlah</th>
							<th class="text-center">Tarif</th>
							<th class="text-center">Metode Bayar</th>
							<th class="text-center">Status Bayar</th>
							<th class="text-center">Opsi</th>
						</tr>
					</thead>
					<tbody></tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<script>
var tabel = null;
$(document).ready(function() {
	tabel = $('#tabel-tiket').DataTable({
		"processing": true,
		"responsive":true,
		"serverSide": true,
		"ordering": true,
		"order": [[ 0, 'desc' ]],
		"ajax":
		{
			"url": "<?php echo base_url('tiket/get_tabletiket'); ?>",
			"type": "POST",
		},
		"deferRender": true,
		"aLengthMenu": [[10, 25, 50, 100, 500, 1000],[ 10, 25, 50, 100, 500, 1000]],
		"columns": [
			{"data": 'id_tiket',"sortable": false, 
				render: function (data, type, row, meta) {
					return meta.row + meta.settings._iDisplayStart + 1;
				}  
			},
			{ "data": "tgl_tiket" },
			{ "data": "nama_wisata" },
			{ "data": "id_billing" },
			{ "data": "jumlah_tiket" }, 
			{ "data": "amount_tiket" },
			{ "data": "metode_bayar" }, 
			{ "data": "status_bayar" }, 
			{
				"data": null,
				"orderable": false,
				"mRender" : function ( data, type, row ) {
					return '<div class="d-inline-flex"><a href="lihat/'+data.id_tiket+'" class="text-body" data-bs-popup="tooltip" title="Lihat"><i class="ph-eye"></i></a></div>';
				}
			}
			
		],
	});
});
</script>