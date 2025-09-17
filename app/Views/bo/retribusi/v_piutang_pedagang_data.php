<?php 
	$admin = session()->get('akses') == 1;
	$operator1 = session()->get('akses') == 2;
	$operator2 = session()->get('akses') == 3;
	$operator3 = session()->get('akses') == 4;
	$operator4 = session()->get('akses') == 5;
?>
	
<div class="card">		
	<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
		<h5 class="py-sm-3 mb-sm-auto"><?php echo strtoupper($headertitle);?></h5>
		<div class="ms-sm-auto my-sm-auto">
			<a href="<?= site_url('retribusi/penerimaanexport'); ?>" type="button" class="btn btn-success">
				<i class="ph-export me-2"></i>
				Export
			</a>
			
			<a href="#" type="button" id="payment" class="btn btn-warning">
				<i class="ph-qr-code me-2"></i>
				Bayar
			</a>
		</div>
	</div>
	
	<div class="card-body">
		<div class="table-responsive">
			<table class="table datatable-piutangpedagangdata table-bordered" id="tabledata">
				<thead>
					<tr>
						<th></th>
						<th>Idx</th>
						<th>Nama Lapak</th>
						<th>Nama Pedagang</th>
						<th>Kode Billing</th>
						<th>Tagihan</th>
						<th>Tanggal Tagihan</th>
						<th>Tanggal Jatuh Tempo</th>
						<th class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$no=1;
						foreach($dt_retribusi as $row){
					?>
					<tr>
						<td class="text-center"></td>
						<td class="text-center"><?= $row->id_retribusi;?></td>
						<td><?= $row->nama_lapak;?></td>
						<td><?= $row->nama_pedagang;?></td>
						<td><?= $row->id_billing;?></td>
						<td><?= number_to_currency($row->tagihan, 'IDR', 'id_ID', 0);?></td>
						<td class="text-center"><?= date("d F Y", strtotime($row->tgl_tagihan));?></td>
						<td class="text-center"><?= date("d F Y", strtotime($row->tgl_jth_tempo));?></td>
						<td class="text-center">
							<div class="d-inline-flex">
								<div class="dropdown">
									<a href="#" class="text-body" data-bs-toggle="dropdown">
										<i class="ph-list"></i>
									</a>

									<div class="dropdown-menu dropdown-menu-end">
										<a href="<?= site_url('retribusi/tagihanlihat/'.$row->idx); ?>" class="dropdown-item">
											<i class="ph-eye me-2"></i>
											Lihat Tagihan
										</a>
										
										<a href="<?= site_url('retribusi/tagihancetak/'.$row->idx); ?>" target="_blank" class="dropdown-item">
											<i class="ph-printer me-2"></i>
											Cetak Tagihan
										</a>
										
										<a href="<?= site_url('retribusi/tagihanedit?id='.$row->id_retribusi.'&idx='.$row->idx.'&rdr='.uri_string());?>" class="dropdown-item">
											<i class="ph-note-pencil me-2"></i>
											Edit Tagihan
										</a>
										
										<a href="<?= site_url('retribusi/tagihanproses?id='.$row->id_retribusi.'&idx='.$row->idx.'&rdr='.uri_string());?>" class="dropdown-item">
											<i class="ph-check-square-offset me-2"></i>
											Proses Lunas Tagihan
										</a>
										
										<a href="<?= site_url('retribusi/tagihanpending?id='.$row->id_retribusi.'&idx='.$row->idx.'&rdr='.uri_string());?>" class="dropdown-item" onclick="return confirm('Anda yakin akan mempending tagihan?')">
											<i class="ph-clock-clockwise me-2"></i>
											Pending Tagihan
										</a>
										
										<a href="<?= site_url('retribusi/tagihanhapus?id='.$row->id_retribusi.'&idx='.$row->idx.'&rdr='.uri_string());?>" class="dropdown-item">
											<i class="ph-trash me-2"></i>
											Hapus Tagihan
										</a>
									</div>
								</div>
							</div>
						</td>
					</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<script>
	 $.extend( $.fn.dataTable.defaults, {
		autoWidth: false,
		dom: '<"datatable-header"fl><"datatable-scroll"t><"datatable-footer"ip>',
		language: {
			search: '<span class="me-3">Filter:</span> <div class="form-control-feedback form-control-feedback-end flex-fill">_INPUT_<div class="form-control-feedback-icon"><i class="ph-magnifying-glass opacity-50"></i></div></div>',
			searchPlaceholder: 'Type to filter...',
			lengthMenu: '<span class="me-3">Show:</span> _MENU_',
			paginate: { 'first': 'First', 'last': 'Last', 'next': document.dir == "rtl" ? '&larr;' : '&rarr;', 'previous': document.dir == "rtl" ? '&rarr;' : '&larr;' }
		}
	});
		
	var table = $('#tabledata').DataTable({		
		columnDefs: [
			{
				orderable: false,
				className: 'select-checkbox',
				targets: 0,
				checkboxes: {
					selectRow: true
				}
			},
		],
		fixedColumns: {
			start: 2
		},
		select: {
			style: 'multi',
			//selector: 'td:first-child'
		},
		order: [[1, 'asc']]
	});
	
	$('#payment').on('click', function() {
		$.each(table.rows('.selected').nodes(), function(i, item) {
			var id = item.id;
			var data = table.row(this).data();

			alert("Produt Id : " +
			id + " && product Status:  " + data[1]);
		});
	})
	
	/*
	$('#payment').on('click', function(e){
		  var form = this;
		  
		  var rows_selected = table.column(0).checkboxes.selected();

		  // Iterate over all selected checkboxes
		  $.each(rows_selected, function(index, rowId){
			 // Create a hidden element 
			 $(form).append(
				 $('<input>')
					.attr('type', 'hidden')
					.attr('name', 'id[]')
					.val(rowId)
			 );
		  });

		  // FOR DEMONSTRATION ONLY
		  // The code below is not needed in production
		  
		  // Output form data to a console     
		  $('#example-console-rows').text(rows_selected.join(","));
		  
		  // Output form data to a console     
		  $('#example-console-form').text($(form).serialize());
		   
		  // Remove added elements
		  $('input[name="id\[\]"]', form).remove();
		   
		  // Prevent actual form submission
		  e.preventDefault();
	   });  
*/	   
</script>