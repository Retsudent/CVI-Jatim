    <?php $akses = session()->get('akses'); ?>
	
	
	
	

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