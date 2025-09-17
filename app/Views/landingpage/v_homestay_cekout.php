  <!--==============================
	  Cart Area Start
	==============================-->
  <div class="space-top space-extra-bottom">
    <div class="outer-wrap">
      <div class="container">
        <div class="row justify-content-end">
          <div class="col-md-12 col-lg-12 col-xl-12 cart_table">
            <h2 class="h4 summary-title">Detail Menginap</h2>
              <form> 
                <table class="cart_totals">
                  <tbody>
                    <tr>
                      <td>Nama</td>
                      <td data-title="Nama">
                        <span class="Nama"><b>Homestay Nirwana Wilis</b></td>
                      </td>
                    </tr>
                    <tr>
                      <td>Malam</td>
                      <td data-title="Malam">
                        <div class="quantity">
                          <button class="quantity-minus qut-btn">
                            <i class="far fa-minus"></i>
                          </button>
                          <input type="number" class="qty-input" value="1" min="1" max="99" readonly />
                          <button class="quantity-plus qut-btn">
                            <i class="far fa-plus"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td>Kamar</td>
                      <td data-title="Kamar">
                        <div class="quantity">
                          <button class="quantity-minus qut-btn">
                            <i class="far fa-minus"></i>
                          </button>
                          <input type="number" class="qty-input" value="1" min="1" max="99" readonly />
                          <button class="quantity-plus qut-btn">
                            <i class="far fa-plus"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                  <tfoot>
                    <tr class="order-total">
                      <td>Order Total</td>
                      <td data-title="Total">
                        <strong><span class="amount"><bdi><b>100.000</b></bdi></span></strong>
                      </td>
                    </tr>
                  </tfoot>
                </table>
                <div class="row ">
                  <div class="col-lg-12">
                    <h2 class="h4">Detail Pemesan</h2>
                    <div class="row">
                      <div class="form-group">
                        <label for="nama" class="sr-only">Nama Lengkap Sesuai Identitas</label>
                        <input type="text" class="form-control" placeholder="Nama Lengkap Sesuai Identitas*" id="nama" required oninput="setCustomValidity('')" oninvalid="this.setCustomValidity('Data tidak boleh kosong')">
                      </div>
                      <div class="form-group">
                        <label for="no_whatsapp" class="sr-only">Nomor WhatsApp</label>
                        <input type="number" class="form-control" placeholder="Nomor WhatsApp*" id="no_whatsapp" required oninput="setCustomValidity('')" oninvalid="this.setCustomValidity('Data tidak boleh kosong')">
                      </div>
                      <div class="form-group">
                        <label for="email" class="sr-only">Email</label>
                        <input type="text" class="form-control" placeholder="Email*" id="email"  required oninput="setCustomValidity('')" oninvalid="this.setCustomValidity('Data tidak boleh kosong')">
                      </div>
                    </div>
                  </div>
                </div>
                <div class="woocommerce-checkout-payment">
                <h2 class="h4">Metode Pembayaran</h2>
                  <ul class="wc_payment_methods payment_methods methods">
                    <li class="wc_payment_method payment_method_bacs">
                      <input id="payment_method_bacs" type="radio" class="input-radio" name="payment_method" value="bacs"
                        checked="checked">
                      <label for="payment_method_bacs">QRIS</label>
                      <div class="payment_box payment_method_bacs" style="display: block;">
                        <p>QRIS adalah standar kode QR nasional yang diluncurkan oleh Bank Indonesia dan Asosiasi Sistem Pembayaran Indonesia untuk mengintegrasikan seluruh metode pembayaran nontunai di Indonesia. QRIS dapat digunakan untuk semua metode pembayaran dengan pemindai kode QR.</p>
                      </div>
                    </li>
                  </ul>
                </div>
                <a href="<?php echo base_url('home/homestayotp') ?>" class="vs-btn w-100 style4 mt-4" type="submit">Bayar Sekarang</a>
              </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--==============================
	  Cart Area End
	==============================-->
