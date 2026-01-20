<?php 
include "header.php"; 
?>
<?php if (isset($_GET['status']) && $_GET['status'] == 'berhasil'): ?>
<script>
$(document).ready(function(){
    $('#successModal').modal('show');
});
</script>
<?php endif; ?>


    <!-- Modal Pemesanan -->
     <!-- Modal Form Pemesanan -->
<div class="modal fade" id="bookingModal" tabindex="-1" role="dialog" aria-labelledby="bookingModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <form method="POST" action="proses_pemesanan_produk.php">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title" id="bookingModalLabel">Form Order Brownies</h4>
                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <label>Nomor HP</label>
                        <input type="tel" name="Nomor_HP" class="form-control" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="form-group">
                        <label>Topping</label>
                        <input type="text" name="Topping" class="form-control" placeholder="Masukkan email" required>
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <input type="text" name="Alamat" class="form-control" placeholder="Masukkan nomor telepon" required>
                    </div>

                    <div class="form-group">
                        <label>Tanggal pemeesanan</label>
                        <input type="date" name="Tanggal_Pemesanan" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Jumlah bungkus</label>
                        <select name="Jumlah_bungkus" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <?php for($i=1; $i<=10; $i++): ?>
                                <option value="<?= $i ?>"><?= $i ?> bungkus</option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jumlah isi</label>
                        <select name="Jumlah_isi" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="1">4 pcs/bungkus</option>
                            <option value="2">6 pcs/bungkus</option>
                            <option value="3">8 pcs/bungkus</option>
                            <option value="4">12 pcs/bungkus</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="Email" class="form-control" placeholder="Masukkan email" required>
                    </div>

                    <div class="form-group">
                        <label>Nama lengkap</label>
                        <input type="text" name="Nama_lengkap" class="form-control" placeholder="Masukkan email" required>
                    </div>


                  <div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
    <button type="submit" class="btn btn-primary">Pesan Sekarang</button>
</div>
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<!-- Modal Sukses -->
<div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" id="successModalLabel">Pesanan Berhasil</h4>
            </div>

            <div class="modal-body">
                <p>Terima kasih! Pesanan brownies Anda telah selesai.</p>
                <p>Detail pemesanan akan dikirim ke email Anda.</p>
            </div>

            <div class="modal-footer">
                <button class="btn btn-primary" data-dismiss="modal">OK</button>
            </div>

        </div>
    </div>
</div>

    <div class="container" style="background-color:rgba(63, 38, 5, 0.8); padding:20px; margin-top:20px; border-radius:5px;">
        <h2 class="text-center">pesan brownies yang anda suka sekarang.</h2>
        
        <div class="row">
            <!-- Tiket 1 - Candi Borobudur -->
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/awal/brownies1.jpeg" alt="Candi Borobudur" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>
                            Orginal
                            <a href="https://maps.app.goo.gl/XvbqFi3ACD1cg6Nj7" target="_blank" style="color: red; margin-left: 5px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </a>
                        </h3>
                        
                        <P>brownies original dengan rasa yang khas dari toko kami, dijamin rasa yang tidak mengecewakan lidah anda ketika masuk ke lidah anda.</P>
                        
                    </div>
                </div>
            </div>

            <!-- Tiket 2 - Danau Toba -->
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/awal/almon.jpeg" alt="Danau Toba" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>
                            Kacang Almond
                            <a href="https://maps.app.goo.gl/qiCS3zcVk2sEXSYJA?g_st=aw" target="_blank" style="color: red; margin-left: 5px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </a>
                        </h3>
                        
                        <p>kacang almond yang kami gunakan adalah kacang yang berkualitas tinggi dijamin memiliki rasa yang sangat luar biasa ketika masuk di lidah anda </P>
                        
                    </div>
                </div>
            </div>

            <!-- Tiket 3 - Pantai Bali -->
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/awal/keju.jpeg" alt="Pantai Bali" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>
                            Keju
                            <a href="https://maps.app.goo.gl/7q2BoMbnTjJPFG9TA?g_st=aw" target="_blank" style="color: red; margin-left: 5px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </a>
                        </h3>
                         
                        <p> rasakan lumernya dari varian rasa keju mozarella di toko kami, keju berkualitas tinggi yang langsung kami ambil dari pabrik nya sehingga memiliki rasa yang khas dari susu sapi yang berkualitas  </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" style="margin-top:20px;">
            <!-- Tiket 4 - Benteng Montjuic -->
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/awal/meises.jpeg" alt="Benteng Montjuic" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>
                            Meises
                            <a href="https://maps.app.goo.gl/sHAF2YmKwCFY17ew5?g_st=aw" target="_blank" style="color: red; margin-left: 5px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </a>
                        </h3>

                        <p> meises yang kami gunakan adalah meises yang berkualitas tinggi sehingga memilirasa yang begitu khas di jamin cocok di lidah anda, coba sekarang variannya sebelum kehabisan.</P>
                    
                    </div>
                </div>
            </div>

            <!-- Tiket 5 - Pantai Barcelonetta -->
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/awal/choco.jpeg" alt="Pantai Barcelonetta" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>
                            Choco Chip
                            <a href="https://goo.gl/maps/9Z8Y7X6W5V4U3T2S1" target="_blank" style="color: red; margin-left: 5px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </a>
                        </h3>
                    
                        <P> choco chip dengan coklat premium sehingga memiliki rasa yang tidak mungkin di tolak oleh lidah anda, anda akan meraskaan kembali kebahagiaan yang hilang hidup anda ketika sudah memakannya.</P>
                        
                    </div>
                </div>
            </div>

            <!-- Tiket 6 - Plaza Mayor -->
            <div class="col-md-4">
                <div class="thumbnail">
                    <img src="media/awal/oreo.jpeg" alt="Plaza Mayor" style="height:270px; width:100%;">
                    <div class="caption">
                        <h3>
                            Oreo 
                            <a href="https://goo.gl/maps/2S3D4F5G6H7J8K9L0" target="_blank" style="color: red; margin-left: 5px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </a>
                        </h3>
                        
                        <P> varian rasa oreo coklat dan vanila di jamin membuat lidah anda ketagihan setelah memakannya dan......pasti mau lagi, tidak percaya? makannya cobain</P>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Banner Section -->
     <section class="banner" style="padding: 80px 0; background: linear-gradient(135deg, #3a0331ff 0%, #683903ff 100%); color: white; text-align: center; position: relative; overflow: hidden;">
        <div class="container">
            <h2 style="font-size: 2.5rem; margin-bottom: 20px;">Diskon Hingga 50%</h2>
            <p style="font-size: 1.2rem; margin-bottom: 30px; max-width: 700px; margin-left: auto; margin-right: auto;">Jangan lewatkan penjualan brownies termurah kami di toko kami.</p>
            
    </section>



    <!-- Testimonials Section -->
    <section class="testimonials" style="padding: 80px 0;">
        <div class="container">
            <h2 class="text-center" style="font-size: 2rem; margin-bottom: 2rem; position: relative;">logo perusahaan kami</h2>
            <div style="text-align: center;">
                <img src="media/awal/brownies3.jpeg" width="200" height="250">
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
   

    <!-- Footer Section -->
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>

</body>
</html>

<?php include "footer.php"; ?>