    <?php $akses = session()->get('akses'); ?>
	<!-- App Bottom Menu -->
    <div class="appBottomMenu">
        <a href="<?php echo site_url('appadmin/tiket');?>" class="item <?php if(isset($active_page)){ echo $active_page;}?>">
            <div class="col">
                <img src="<?php echo base_url('assets/app/img/svg/linear/ticket.svg');?>"  class="imaged w24"/>
                <strong>Tiket</strong>
            </div>
        </a>
		
		<a href="<?php echo site_url('appadmin');?>" class="item <?php if(isset($active_home)){ echo $active_home;}?>">
            <div class="col">
				<img src="<?php echo base_url('assets/app/img/svg/home.svg');?>"  class="imaged w24"/>
                <strong>Beranda</strong>
            </div>
        </a>
		
		<a href="<?php echo site_url('homeapp/logout');?>" class="item <?php if(isset($active_informasi)){ echo $active_informasi;}?>">
            <div class="col">
                <img src="<?php echo base_url('assets/app/img/svg/logout.svg');?>" class="imaged w24"/>
                <strong>Keluar</strong>
            </div>
        </a>
    </div>
	
	
	

    <!-- * App Bottom Menu -->
	
	<!-- ========= JS Files =========  -->
    <!-- Bootstrap -->
    <script src="<?php echo base_url('assets/app/js/lib/bootstrap.bundle.min.js');?>"></script>
    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@5.4.0/dist/ionicons/ionicons.js"></script>
    <!-- Splide -->
    <script src="<?php echo base_url('assets/app/js/plugins/splide/splide.min.js');?>"></script>
	<script src="<?php echo base_url('assets/app/js/plugins/apexcharts/apexcharts.min.js');?>"></script>
    <!-- Base Js File -->
    <script src="<?php echo base_url('assets/app/js/base.js');?>"></script>
	<!-- iconsax js -->
    <script src="<?php echo base_url('assets/app/js/iconsax.js');?>"></script>

    <script>
        // Add to Home with 2 seconds delay.
        AddtoHome("2000", "once");
    </script>
</body>

</html>