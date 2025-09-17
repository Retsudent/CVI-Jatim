<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title">REKAP PESAN WHATSAPP</h3>
		</div>
		
		<div class="card-body">
			<div class="table-responsive">
				<table id="example" class="table table-bordered">
					<thead>
						<tr>
							<th class="text-center">No</th>
							<th class="text-center">Sender</th>
							<th class="text-center">Nomor WhatsApp</th>
							<th class="text-center">Pesan</th>
							<th class="text-center">Tanggal Pesan</th>
							<th class="text-center">Tanggal Terkirim</th>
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
	tabel = $('#example').DataTable({
		"processing": true,
		"responsive":true,
		"serverSide": true,
		"ordering": true,
		"order": [[ 4, 'desc' ]],
		"ajax":
		{
			"url": "<?php echo base_url('wagateway/get_tablerekap'); ?>",
			"type": "POST",
		},
		"deferRender": true,
		"aLengthMenu": [[10, 25, 50, 100],[ 10, 25, 50, 100]],
		"columns": [
			{"data": 'id_wagateway',"sortable": false, 
				render: function (data, type, row, meta) {
					return meta.row + meta.settings._iDisplayStart + 1;
				}  
			},
			{ "data": "sender" },
			{ "data": "phone" },
			{ "data": "message" }, 
			{ "data": "date_create" },
			{ "data": "date_send" }, 
			{
				"data": null,
				"orderable": false,
				"mRender" : function ( data, type, row ) {
					return '<div class="list-icons"><a class="list-icons-item text-danger-600" href="hapuspesan/'+data.id_wagateway+'"><i class="icon-trash"></i></a></div>';
				}
			}
			
		],
	});
});
</script>