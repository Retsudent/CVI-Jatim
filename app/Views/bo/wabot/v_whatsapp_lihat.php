<?php 
$admin = session()->get('akses') == 1;
$operator = session()->get('akses') == 2;
	
foreach($dt_wabot as $row){
	$id = $row->id_wabot;
	$idx_wabot = $row->idx_wabot;
	$parent_header = $row->konten_header;
	$idpx['parent_bot'] = $row->id_wabot;
	$jenis = $row->jenis_bot;
?>
<div class="content">
	<div class="card border-top-3 border-top-primary border-bottom-3 border-bottom-primary rounded-0">
		<div class="card-header bg-primary text-white header-elements-inline">
			<h6 class="card-title">DATA BOT</h6>
		</div>
		
		<div class="card-body bg-white">
			<?php if ($admin) { ?>
				<div class="text-center">
					<h6 class="m-0 font-weight-semibold mb-1">TINDAKAN ADMINISTRATOR</h6>

					<a href="<?php echo site_url('wabot/edit?idx='.$idx_wabot.'&rdr='.urlencode(uri_string()));?>">
						<button type="button" class="btn bg-warning"><i class="icon-pencil7 mr-1"></i>Edit</button>
					</a>

					<a href="<?php echo site_url('wabot/hapus/' . $row->idx_wabot); ?>">
						<button type="button" class="btn bg-danger" onclick="return confirm('Anda yakin akan menghapus data?')"><i class="icon-trash mr-1"></i>Hapus</button>
					</a>
				</div>
				<br />
			<?php } ?>
			
			<div class="row">
				<div class="col-sm-6">
					<div class="table-responsive">
						<table class="table table-sm table-bordered">
							<tbody>
								<tr>
									<td class="font-weight-semibold">Jenis Pesan</td>
									<td><?= $row->jenis_bot;?></td>
								</tr>
								<tr>
									<td class="font-weight-semibold">Keyword</td>
									<td><?= $row->keyword; ?></td>
								</tr>
								<tr>
									<td class="font-weight-semibold">Parent</td>
									<td><?= $row->parent_bot; ?></td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
				
				<div class="col-sm-6">
					<div class="table-responsive">
						<table class="table table-sm table-bordered">
							<tbody>
								<tr>
									<td class="font-weight-semibold">Header Text</td>
									<td><?= $row->konten_header; ?></td>
								</tr>

								<tr>
									<td class="font-weight-semibold">Body Text</td>
									<td><?= $row->konten_isi; ?></td>
								</tr>

								<tr>
									<td class="font-weight-semibold">Footer Text</td>
									<td><?= $row->konten_footer; ?></td>
								</tr>
								
								<tr>
									<td class="font-weight-semibold">Media</td>
									<td></td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<?php if($jenis=='list'){ ?>
	<div class="card">
		<div class="card-header header-elements-inline">
			<h6 class="card-title">LIST PESAN</h6>
			
			<div class="header-elements">
				<a href="#" data-toggle="modal" data-target="#tambah-list">
					<button type="button" class="btn btn-info"><i class="icon-file-plus mr-2"></i> Tambah List</button>
				</a>
			</div>
		</div>
		
		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-wabotlist table-bordered">
					<thead>
						<tr>
							<th class="text-center">INDEX</th>
							<th class="text-center">JENIS PESAN</th>
							<th class="text-center">KEYWORD</th>
							<th class="text-center">HEADER</th>
							<th class="text-center">BODY</th>
							<th class="text-center">FOOTER</th>
							<th class="text-center">OPSI</th>
						</tr>
					</thead>
					<tbody>
						<?php 
							$no=1;
							foreach($dt_list as $row){
						?>
						<tr>
							<td class="text-center"><?= $row->index_bot;?></td>
							<td class="d-sm-table-cell"><?= $row->jenis_bot;?></td>
							<td class="d-sm-table-cell"><?= $row->keyword;?></td>
							<td class="d-sm-table-cell"><?= $row->konten_header;?></td>
							<td class="d-sm-table-cell"><?= $row->konten_isi;?></td>
							<td class="d-sm-table-cell"><?= $row->konten_footer;?></td>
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
	
	<?php
	$index = $this->model->getSelectedData('tbl_whatsapp_bot',$idpx)->getNumRows();
	?>

	<div id="tambah-list" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
			<form action="<?php echo site_url('wabot/prosestambahlist?idx='.$idx_wabot.'&rdr='.urlencode(uri_string()));?>" method="post" enctype="multipart/form-data">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-header bg-info">
					<h6 class="modal-title">Tambah List</h6>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
					<div class="form-group row">
						<label class="col-lg-2 col-form-label" for="index">Index</label>
						<input type="hidden" name="parent" value="<?= $id;?>">
						<input type="hidden" name="parent_header" value="<?= $parent_header;?>">
						<div class="col-lg-4">
							<input type="text" class="form-control" name="index" id="index" value="<?= $index;?>" placeholder="Index bot">
						</div>
						
						<label class="col-lg-2 col-form-label" for="jenis">Jenis Pesan</label>
						<div class="col-lg-4">
							<select class="form-control select-search" id="jenis" name="jenis" data-placeholder="Pilih jenis bot" required>
								<option></option>
								<option value="list">list</option>
								<option value="text">text</option>
								<option value="image">image</option>
								<option value="video">video</option>
								<option value="document">document</option>
							</select>
						</div>
					</div>
					
					<div class="form-group row">
						<label class="col-lg-2 col-form-label" for="header">Header</label>
						<div class="col-lg-10">
							<input type="text" class="form-control" name="header" id="header" placeholder="Header bot">
						</div>
					</div>
						
					<div class="form-group row">
						<label class="col-lg-2 col-form-label" for="konten">Konten</label>
						<div class="col-lg-10">
							<textarea name="isi" class="form-control" rows="4" cols="4" placeholder="Konten bot"></textarea>
						</div>
					</div>
					
					<div class="form-group row"> 
						<label class="col-lg-2 col-form-label" for="media">Media</label>
						<div class="col-lg-10">
							<input type="file" name="media" id="media" class="form-input-styled" data-fouc>
						</div>
					</div>
					
					<div class="form-group row">
						<label class="col-lg-2 col-form-label" for="footer">Footer</label>
						<div class="col-lg-10">
							<input type="text" class="form-control" name="footer" id="footer" placeholder="Footer bot">
						</div>
					</div>
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-link" data-dismiss="modal">Tutup</button>
					<button type="submit" class="btn bg-info">Simpan</button>
				</div>
			</form>
			</div>
		</div>
	</div>
	
	<?php } ?>
</div>
<?php } ?>