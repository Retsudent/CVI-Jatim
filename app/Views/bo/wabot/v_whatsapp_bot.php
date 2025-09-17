<?php 
	$admin = session()->get('akses') == 1;
	$operator1 = session()->get('akses') == 2;
	$operator2 = session()->get('akses') == 3;
	$operator3 = session()->get('akses') == 4;
	$operator4 = session()->get('akses') == 5;
?>
	
<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title"><?= strtoupper($headertitle);?></h3>
			<?php if($admin||$operator1){ ?>
			<div class="header-elements">
				<a href="<?= site_url('wabot/tambah?rdr='.urlencode(uri_string()));?>">
					<button type="button" class="btn btn-info"><i class="icon-file-plus mr-2"></i> Tambah</button>
				</a>
			</div>
			<?php } ?>
		</div>
		
		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-wabot table-bordered">
					<thead>
						<tr>
							<th class="text-center"></th>
							<th class="text-center">JENIS PESAN</th>
							<th class="text-center">KEYWORD</th>
							<th class="text-center">PARENT</th>
							<th class="text-center">HEADER</th>
							<th class="text-center">OPSI</th>
						</tr>
					</thead>
					<tbody>
						<?php 
							$no=1;
							foreach($dt_wabot as $row){
						?>
						<tr>
							<td class="text-center"><?= $no++;?></td>
							<td class="d-sm-table-cell"><?= $row->jenis_bot;?></td>
							<td class="d-sm-table-cell"><?= $row->keyword;?></td>
							<td class="d-sm-table-cell"><?= $row->parent_bot;?></td>
							<td class="d-sm-table-cell"><?= $row->konten_header;?></td>
							<td class="text-center">
								<div class="list-icons">
									<a href="<?= site_url('wabot/lihat/'.$row->id_wabot.'/'.$row->idx_wabot);?>" class="list-icons-item text-success-600" data-popup="tooltip" title="Lihat"><i class="icon-search4"></i></a>
								</div>
							</td>
						</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>