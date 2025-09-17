<?php foreach ($dt_setting as $row) {
	$lat = $row->lat_set;
	$lng = $row->lng_set;
?>
	<div class="content">
		<div class="card border-top-3 border-top-danger border-bottom-3 border-bottom-danger rounded-0">
			<div class="card-header bg-danger text-white header-elements-inline">
				<h6 class="card-title">Pengaturan Aplikasi</h6>
			</div>

			<div class="card-body bg-white">
				<form action="<?php echo site_url('setting/update/' . $row->idx); ?>" method="post">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group row">
								<label class="col-lg-2 col-form-label" for="kabupaten">Kabupaten</label>
								<div class="col-lg-4">
									<select class="form-control select-search" id="kabupaten" name="kabupaten" data-placeholder="Pilih kabupaten" required>
										<option></option>
										<?php foreach ($dt_kabupaten as $kab) {
											if ($row->id_kabupaten == $kab->id_kabupaten) { ?>
												<option value="<?php echo $row->id_kabupaten; ?>" selected><?php echo $kab->nama_kabupaten; ?></option>
											<?php } else { ?>
												<option value="<?php echo $kab->id_kabupaten; ?>"><?php echo $kab->nama_kabupaten; ?></option>
										<?php }
										} ?>
									</select>
								</div>

								<label class="col-lg-2 col-form-label" for="kode_wilayah">Kode Kabupaten</label>
								<div class="col-lg-4">
									<input type="text" class="form-control" id="kode_wilayah" name="kode_wilayah" value="<?php echo $row->kode_wilayah; ?>" required>
								</div>
							</div>

							<div class="form-group row">
								<label class="col-lg-2 col-form-label" for="kode_opd">Kode OPD</label>
								<div class="col-lg-4">
									<input type="text" class="form-control" id="kode_opd" name="kode_opd" value="<?php echo $row->kode_opd; ?>" required>
								</div>

								<label class="col-lg-2 col-form-label" for="nama_opd">Nama OPD</label>
								<div class="col-lg-4">
									<input type="text" class="form-control" id="nama_opd" name="nama_opd" value="<?php echo $row->nama_opd; ?>" required>
								</div>
							</div>

							<legend class="text-uppercase font-size-sm font-weight-bold">DATA SETTING KOORDINAT</legend>

							<div class="form-group row mb-3">
								<div class="col-lg-8">
									<div id="mapleaflet" style="width:100%;height:50vh;"></div>
								</div>
								<div class="col-lg-4">
									<div class="form-group row">
										<label class="col-lg-12 col-form-label">Koordinat</label>
										<div class="col-lg-6">
											<input type="text" class="form-control" id="lat" name="lat" value="<?php echo $row->lat_set; ?>" placeholder="Latitude">
										</div>
										<div class="col-lg-6">
											<input type="text" class="form-control" id="lng" name="lng" value="<?php echo $row->lng_set; ?>" placeholder="Longitude">
										</div>
									</div>
								</div>
							</div>

							<div class="text-center">
								<button type="submit" class="btn bg-danger" onclick="return confirm('Anda yakin akan memperbarui pengaturan?')"><i class="icon-enter mr-1"></i>Ubah Pengaturan</button>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
<?php } ?>

<script type="text/javascript">
	//MAP

	var map = L.map('mapleaflet').setView([<?php echo $lat . ',' . $lng; ?>], 12);

	//osm layer
	var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
		attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
	});
	//osm.addTo(map);

	// google street 
	var googleStreets = L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
		maxZoom: 20,
		subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
	});
	// googleStreets.addTo(map);

	//google satellite
	var googleSat = L.tileLayer('http://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
		maxZoom: 20,
		subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
	});
	// googleSat.addTo(map)

	var googleHybrid = L.tileLayer('http://{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
		maxZoom: 20,
		subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
		attribution: 'Google Hybrid'
	});
	googleHybrid.addTo(map);

	var googleTerrain = L.tileLayer('http://{s}.google.com/vt/lyrs=p&x={x}&y={y}&z={z}', {
		maxZoom: 20,
		subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
		attribution: 'Google Terrain'
	});

	//Control Layer
	var baseMaps = {
		'Open Street Map': osm,
		'Google Streets': googleStreets,
		'Google Satellite': googleSat,
		'Google Hybrid': googleHybrid,
		'Google Terrain': googleTerrain,
	};
	var Layers = {};
	var layerControl = L.control.layers(baseMaps, Layers, {
		collapsed: true
	});
	layerControl.addTo(map);

	L.control.locate({
		locateOptions: {
			enableHighAccuracy: true
		}
	}).addTo(map);

	var marker, circle, clickmarker;

	map.on("click", function(e) {
		if (clickmarker) {
			map.removeLayer(clickmarker)
		}

		clickmarker = new L.Marker([e.latlng.lat, e.latlng.lng], {
			draggable: true
		}).addTo(map);
		document.getElementById("lat").value = e.latlng.lat;
		document.getElementById("lng").value = e.latlng.lng;
	});

	map.on('locationfound', (e) => {
		if (clickmarker) {
			map.removeLayer(clickmarker)
		}
		console.log(e);
		document.getElementById("lat").value = e.latlng.lat;
		document.getElementById("lng").value = e.latlng.lng;
	})

	L.Control.geocoder().addTo(map);
</script>