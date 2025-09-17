
<div class="appHeader">
	<div class="pageTitle">
		
		<img src="<?php echo base_url('assets/app/img/logo.png');?>" alt="logo" class="logo">
	</div>
</div>
<!-- * App Header -->
<!-- App Capsule -->

<!-- * App Capsule -->
<script src="<?php echo base_url('assets/app/js/plugins/apexcharts/apexcharts.min.js'); ?>"></script>



<div id="appCapsule">
	
	<div class="section mt-1 mb-2">
            <div class="section-title">Formulir Tambah Tagihan Retribusi</div>
            <div class="card">
                <div class="card-body">
                    <form>
						<div class="form-group boxed">
                            <div class="input-wrapper">
                                <label class="label" for="pasar">Pasar</label>
                                <select class="form-control custom-select" id="pasar">
                                    <option value="1">Select 1</option>
                                    <option value="2">Select 2</option>
                                    <option value="3">Select 3</option>
                                    <option value="4">Select 4</option>
                                </select>
                            </div>
                        </div>
						<div class="form-group boxed">
                            <div class="input-wrapper">
                                <label class="label" for="pedagang">Pedagang</label>
                                <select class="form-control custom-select" id="pedagang">
                                    <option value="1">Select 1</option>
                                    <option value="2">Select 2</option>
                                    <option value="3">Select 3</option>
                                    <option value="4">Select 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group boxed">
                            <div class="input-wrapper">
                                <label class="label" for="nama_pedagang">Nama Pedagang</label>
                                <input type="text" class="form-control" id="nama_pedagang" placeholder="Masukkan Nama Pedagang">
                                <i class="clear-input">
                                    <ion-icon name="close-circle" role="img" class="md hydrated" aria-label="close circle"></ion-icon>
                                </i>
                            </div>
                        </div>
						<div class="form-group boxed">
                            <div class="input-wrapper">
                                <label class="label" for="nama_lapak">Nama Lapak</label>
                                <input type="text" class="form-control" id="nama_lapak" placeholder="Masukkan Nama Lapak">
                                <i class="clear-input">
                                    <ion-icon name="close-circle" role="img" class="md hydrated" aria-label="close circle"></ion-icon>
                                </i>
                            </div>
                        </div>
						 <div class="form-group boxed">
                            <div class="input-wrapper">
                                <label class="label" for="sisa_tagihan">Sisa Tagihan</label>
                                <input type="number" class="form-control" id="sisa_tagihan" placeholder="Masukkan Sisa Tagihan">
                                <i class="clear-input">
                                    <ion-icon name="close-circle" role="img" class="md hydrated" aria-label="close circle"></ion-icon>
                                </i>
                            </div>
                        </div>
						<div class="form-group boxed">
                            <div class="input-wrapper">
                                <label class="label" for="kode_billing">Kode Billing</label>
                                <input type="text" class="form-control" id="kode_billing" placeholder="Masukkan Kode Billing">
                                <i class="clear-input">
                                    <ion-icon name="close-circle" role="img" class="md hydrated" aria-label="close circle"></ion-icon>
                                </i>
                            </div>
                        </div>
						<div class="form-group boxed">
                            <div class="input-wrapper">
                                <label class="label" for="tanggal_tagihan">Tanggal Tagihan</label>
                                <input type="date" class="form-control" id="tanggal_tagihan" placeholder="Text Input">
                            </div>
                        </div>
						 <div class="form-group boxed">
                            <div class="input-wrapper">
                                <label class="label" for="jumlah_tagihan">Jumlah Tagihan</label>
                                <input type="number" class="form-control" id="jumlah_tagihan" placeholder="Masukkan Jumlah Tagihan">
                                <i class="clear-input">
                                    <ion-icon name="close-circle" role="img" class="md hydrated" aria-label="close circle"></ion-icon>
                                </i>
                            </div>
                        </div>
						 <div class="form-group boxed">
                            <div class="input-wrapper">
                                <label class="label" for="total_tagihan">Total Tagihan</label>
                                <input type="number" class="form-control" id="total_tagihan" placeholder="Masukkan Total Tagihan">
                                <i class="clear-input">
                                    <ion-icon name="close-circle" role="img" class="md hydrated" aria-label="close circle"></ion-icon>
                                </i>
                            </div>
                        </div>
						<button  type="submit" class="btn btn-primary btn-block mt-2">Kirim Formulir</button>
                    </form>

                </div>
            </div>
        </div>
	</div>
