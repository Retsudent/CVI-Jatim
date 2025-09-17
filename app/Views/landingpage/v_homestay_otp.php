  <!--==============================
	  Cart OTP
	==============================-->
  <div class="space-top space-extra-bottom">
    <div class="outer-wrap">
      <div class="container">
        <div class="row justify-content-end">
          <div class="col-md-12 col-lg-12 col-xl-12 cart_table">
              <form> 
                <div class="row ">
                  <div class="col-12 text-center">
                    <h2 class="h4">Kode OTP</h2>
                    <p class="sec-text">Masukkan Kode OTP yang udah dikirim melalui nomor WhatsApp kamu ya..<br><span style="color: var(--theme-color);">08573****508</span></p>
                    <div class="row">
                      <div class="form-group col-3">
                        <label for="otp_1" class="sr-only">*</label>
                        <input onKeyPress="if(this.value.length==1) return false;" style="padding: 0 5px 0 7px; text-align:center; padding-right: 7px; font-size: 25px;" type="number" class="form-control" placeholder="*" id="otp_1" required oninput="setCustomValidity('')" oninvalid="this.setCustomValidity('Data tidak boleh kosong')">
                      </div>
                      <div class="form-group col-3">
                        <label for="otp_2" class="sr-only">*</label>
                        <input onKeyPress="if(this.value.length==1) return false;" style="padding: 0 5px 0 7px; text-align:center; padding-right: 7px; font-size: 25px;" type="number" class="form-control" placeholder="*" id="otp_2" required oninput="setCustomValidity('')" oninvalid="this.setCustomValidity('Data tidak boleh kosong')">
                      </div>
                      <div class="form-group col-3">
                        <label for="otp_3" class="sr-only">*</label>
                        <input onKeyPress="if(this.value.length==1) return false;" style="padding: 0 5px 0 7px; text-align:center; padding-right: 7px; font-size: 25px;" type="number" class="form-control" placeholder="*" id="otp_3" required oninput="setCustomValidity('')" oninvalid="this.setCustomValidity('Data tidak boleh kosong')">
                      </div>
                      <div class="form-group col-3">
                        <label for="otp_4" class="sr-only">*</label>
                        <input onKeyPress="if(this.value.length==1) return false;" style="padding: 0 5px 0 7px; text-align:center; padding-right: 7px; font-size: 25px;" type="number" class="form-control" placeholder="*" id="otp_4" required oninput="setCustomValidity('')" oninvalid="this.setCustomValidity('Data tidak boleh kosong')">
                      </div>
                    </div>
                  </div>
                </div>
                <a href="<?php echo base_url('home/homestaybayar') ?>" class="vs-btn w-100 style4 mt-4 mb-4" type="submit">Proses Pembayaran</a>
              </form>
              <p class="sec-subtitle" style="text-align:right;">Tidak menerima Kode OTP ?<a href=""> Kirim Ulang</a></p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--==============================
	  Cart OTP
	==============================-->
