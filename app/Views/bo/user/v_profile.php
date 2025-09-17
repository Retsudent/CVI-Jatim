<div class="d-lg-flex align-items-lg-start">

	<div class="sidebar sidebar-component sidebar-expand-lg bg-transparent shadow-none me-lg-3">

		<div class="sidebar-content">

			<div class="card">
				<div class="sidebar-section-body text-center">
					<div class="card-img-actions d-inline-block mb-3">
						<img class="img-fluid rounded-circle" src="<?= base_url('assets/bo/images/logo-kota-pekalongan.png');?>" width="150" height="150" alt="">
						<div class="card-img-actions-overlay card-img rounded-circle">
							<a href="#" class="btn btn-outline-white btn-icon rounded-pill">
								<i class="ph-pencil"></i>
							</a>
						</div>
					</div>

					<h6 class="mb-0"><?= mb_substr(session()->get('nama'), 0, 20); ?></h6>
					<span class="text-muted"><?= session()->get('nama_akses');?></span>
				</div>

				<ul class="nav nav-sidebar">
					<li class="nav-item">
						<a href="#profile" class="nav-link active" data-bs-toggle="tab">
							<i class="ph-user me-2"></i>
							Data Profile
						</a>
					</li>
					<li class="nav-item">
						<a href="#keamanan" class="nav-link" data-bs-toggle="tab">
							<i class="ph-lock me-2"></i>
							Data Akun
						</a>
					</li>
					<li class="nav-item-divider"></li>
					<li class="nav-item">
						<a href="<?= site_url('logout');?>" class="nav-link">
							<i class="ph-sign-out me-2"></i>
							Logout
						</a>
					</li>
				</ul>
			</div>
		</div>
	</div>

	<div class="tab-content flex-fill">
		<?php foreach($dt_informasi as $row){ ?>
		<div class="tab-pane fade active show" id="profile">
			<div class="card">
				<div class="card-header">
					<h5 class="mb-0">Data Profile</h5>
				</div>

				<div class="card-body">
					<form action="<?= site_url('user/editprofile/'.$row->id_user);?>" method="POST">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<input type="hidden" name="idx" value="<?= $row->id_user;?>">
						<div class="row">
							<div class="col-lg-6">
								<div class="mb-3">
									<label class="form-label">Nama</label>
									<input type="text" id="nama" name="nama" value="<?= $row->nama;?>" class="form-control">
								</div>
							</div>
							<div class="col-lg-6">
								<div class="mb-3">
									<label class="form-label">Alamat</label>
									<textarea id="alamat" name="alamat" class="form-control"><?= $row->alamat;?></textarea>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-lg-6">
								<div class="mb-3">
									<label class="form-label">Nomor WhatsApp</label>
									<input type="text" type="tel" id="telp" name="telp" value="<?= $row->telp;?>" class="form-control">
								</div>
							</div>
							<div class="col-lg-6">
								<div class="mb-3">
									<label class="form-label">Email</label>
									<input type="text" type="email" id="email" name="email" value="<?= $row->email;?>" class="form-control">
								</div>
							</div>
						</div>

						<div class="text-end">
							<button type="submit" class="btn btn-primary">Simpan</button>
						</div>
					</form>
				</div>
			</div>
		</div>
		<?php } ?>
		
		<?php foreach($dt_user as $row){ ?>
		<div class="tab-pane fade" id="keamanan">
			<div class="card">
				<div class="card-header">
					<h5 class="mb-0">Data Akun</h5>
				</div>

				<div class="card-body">
					<form action="<?= site_url('user/editkeamanan/'.$row->id_user);?>" method="POST">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<input type="hidden" name="idx" value="<?= $row->id_user; ?>">
						<div id="info"></div>
						<div class="row">
							<div class="col-lg-6">
								<div class="mb-3">
									<label class="form-label">Username</label>
									<input type="text" id="username" name="username" value="<?= $row->username;?>" class="form-control" required>
								</div>
							</div>

							<div class="col-lg-6">
								<div class="mb-3">
									<label class="form-label">Password</label>
									<input type="password" id="password" name="password" placeholder="Masukan password baru" class="form-control" required>
								</div>
							</div>
						</div>

						<div class="text-end">
							<button type="submit" class="btn btn-primary">Simpan</button>
						</div>
					</form>
				</div>
			</div>
		</div>
		<?php } ?>
	</div>
</div>