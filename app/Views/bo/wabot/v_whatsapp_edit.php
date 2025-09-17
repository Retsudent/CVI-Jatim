<?php foreach($dt_wabot as $row){ ?>
<div class="content">
	<div class="card border-top-3 border-top-primary border-bottom-3 border-bottom-primary rounded-0">		
		<div class="card-header bg-primary text-white header-elements-inline">
			<h6 class="card-title">Formulir <?php echo $headertitle;?></h6>
		</div>
		
		<div class="card-body bg-white">
			<form action="<?= site_url('wabot/prosesedit?rdr='.$rdr);?>" method="post">
			<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
			<input type="hidden" name="id_wabot" value="<?= $row->idx_wabot;?>">
			
			<div class="row">
				<div class="col-sm-12">					
					<div class="form-group row">
						<label class="col-lg-2 col-form-label" for="jenis">Jenis Pesan Bot</label>
						<div class="col-lg-4">
							<select class="form-control select-search" id="jenis" name="jenis" data-placeholder="Pilih jenis pesan bot" required>
								<option></option>
								<option value="<?= $row->jenis_bot;?>" selected><?= $row->jenis_bot;?></option>
								<option value="list">list</option>
								<option value="text">text</option>
								<option value="image">image</option>
								<option value="video">video</option>
								<option value="document">document</option>
							</select>
						</div>
						
						<label class="col-lg-2 col-form-label" for="keyword">Keyword</label>
						<div class="col-lg-4">
							<input type="text" class="form-control" name="keyword" id="keyword" value="<?= $row->keyword;?>" placeholder="Keyword">
						</div>
					</div>
					
					<div class="form-group row">
						<label class="col-lg-2 col-form-label" for="header">Header Text</label>
						<div class="col-lg-10">
							<input type="text" class="form-control" name="header" id="header" value="<?= $row->konten_header;?>" placeholder="Header bot">
						</div>
					</div>
						
					<div class="form-group row">
						<label class="col-lg-2 col-form-label" for="konten">Body Text</label>
						<div class="col-lg-10">
							<textarea name="isi" class="form-control" rows="4" cols="4" placeholder="Konten bot"><?= $row->konten_isi;?></textarea>
						</div>
					</div>
					
					<div class="form-group row">
						<label class="col-lg-2 col-form-label" for="footer">Footer Text</label>
						<div class="col-lg-10">
							<input type="text" class="form-control" name="footer" id="footer" value="<?= $row->konten_footer;?>" placeholder="Footer bot">
						</div>
					</div>
					
					<div class="form-group row"> 
						<label class="col-lg-2 col-form-label" for="media">Media</label>
						<div class="col-lg-10">
							<input type="file" name="media" id="media" class="form-input-styled" data-fouc>
						</div>
					</div>
					
					<div class="text-center">
						<button type="submit" class="btn bg-primary" onclick="return confirm('Anda yakin data sudah benar?')"><i class="icon-enter mr-1"></i>Simpan</button>
					</div>
				</div>
			</div>
			</form>
		</div>
	</div>
</div>
<?php } ?>