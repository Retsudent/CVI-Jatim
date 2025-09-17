    <!-- App Capsule -->
    <div id="appCapsule">

        <div class="section text-center">
            <h1>Verifikasi OTP</h1>
			<img src="<?php echo base_url('assets/app/img/sample/photo/otp1.png');?>" alt="image" class="imaged w200">
            <h3 class="mt-3">Kami telah mengirimkan kode OTP ke : 085XXX468XXX</h3>
        </div>
        <div class="section mb-5 p-2">
            <form action="#">
                <div class="form-group basic">
                    <input type="number" class="form-control verification-input" id="smscode" placeholder="****"
                        maxlength="4">
                </div>
				
				<div class="section text-center mb-5">
                    <p>Kode akan terefresh dalam <span id="timer"></span></p>
                </div>
				<button type="submit" class="btn btn-primary btn-block mt-2">Masuk</button>
				
                <div class="form-button-group transparent text-center">
                     <h5>Belum menerima kode ? <a href="#" class="text-decoration-none fw-bold">Kirim Lagi..</a></h5>
                </div>

            </form>
        </div>

    </div>
    <!-- * App Capsule -->
	 <script type="text/javascript">
        var minutes = 3; // Jumlah menit timer
        var seconds = 0; // Jumlah detik timer

        function updateTimer() {
            var timerElement = document.getElementById('timer');
            timerElement.innerHTML = minutes + ":" + seconds.toString().padStart(2, '0');

            if (minutes === 0 && seconds === 0) {
                clearInterval(timerInterval);
                location.reload();
            } else {
                if (seconds === 0) {
                    minutes--;
                    seconds = 59;
                } else {
                    seconds--;
                }
            }
        }

        var timerInterval = setInterval(updateTimer, 1000); // Mengupdate timer setiap 1 detik (1000 milidetik)
    </script>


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
