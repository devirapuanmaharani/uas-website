<?php
// order.php (di ROOT folder - untuk PENGUNJUNG)
include "koneksi.php";
include "header.php"
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Brownies Devira</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color: #f8f9fa;
        font-family: 'Arial', sans-serif;
    }
    .header {
        background: linear-gradient(135deg, #5D4037 0%, #3E2723 100%);
        color: white;
        padding: 40px 0;
        text-align: center;
        margin-bottom: 40px;
    }
    .product-card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 30px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s;
        border: 1px solid #e0e0e0;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }
    .product-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 15px;
    }
    .product-name {
        color: #5D4037;
        font-weight: bold;
        font-size: 1.3em;
        margin-bottom: 10px;
    }
    .price {
        color: #c62828;
        font-weight: bold;
        font-size: 1.2em;
        margin: 10px 0;
    }
    .details {
        color: #666;
        font-size: 0.9em;
        margin-bottom: 15px;
    }
    .whatsapp-btn {
        background: #25D366;
        color: white;
        padding: 12px 25px;
        border-radius: 50px;
        text-decoration: none;
        display: inline-block;
        font-weight: bold;
        width: 100%;
        text-align: center;
        transition: all 0.3s;
        border: none;
    }
    .whatsapp-btn:hover {
        background: #128C7E;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3);
    }
    .whatsapp-btn i {
        margin-right: 8px;
    }
    .empty-state {
        text-align: center;
        padding: 50px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<!-- Header -->
<div class="header">
    <div class="container">
        <h1><i class="fas fa-birthday-cake"></i> Brownies Devira</h1>
        <p class="lead">Cita Rasa yang Tak Terlupakan</p>
    </div>
</div>

<!-- Main Content -->
<div class="container">
    <h2 style="text-align:center; margin-bottom:30px; color:#5D4037;">
        🍫 Pilih Brownies Favorit Anda 🍫
    </h2>
    
    <div class="row">
        <?php
        // Ambil data dari database
        $sql = $koneksi->query("SELECT * FROM brownies ORDER BY id DESC");
        
        if($sql->num_rows == 0) {
            echo '<div class="col-md-12">';
            echo '<div class="empty-state">';
            echo '<h3><i class="fas fa-box-open"></i> Belum ada produk tersedia</h3>';
            echo '<p>Produk brownies sedang dalam persiapan. Silakan hubungi kami untuk informasi lebih lanjut.</p>';
            echo '<a href="https://wa.me/62895329455399" class="whatsapp-btn" style="width:auto; padding:10px 20px;">';
            echo '<i class="fab fa-whatsapp"></i> Hubungi Kami via WhatsApp';
            echo '</a>';
            echo '</div>';
            echo '</div>';
        } else {
            while($row = $sql->fetch_assoc()):
                // PESAN WHATSAPP SEDERHANA: Hanya tanya apakah barang masih ada
                $nama_produk = $row['nama'];
                $pesan_wa = "Halo%20Devira,%20apakah%20$nama_produk%20masih%20ada?";
        ?>
        <div class="col-md-4">
            <div class="product-card">
                <!-- Foto Produk -->
                <?php if(!empty($row['foto']) && file_exists("media/brownies/" . $row['foto'])): ?>
                <img src="media/brownies/<?php echo $row['foto']; ?>" 
                     alt="<?php echo $row['nama']; ?>"
                     onerror="this.src='media/default.jpg'">
                <?php else: ?>
                <img src="media/default.jpg" alt="Default Image">
                <?php endif; ?>
                
                <!-- Nama Produk -->
                <div class="product-name"><?php echo $row['nama']; ?></div>
                
                <!-- Harga -->
                <div class="price">
                    <i class="fas fa-tag"></i> 
                    Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?>/bungkus
                </div>
                
                <!-- Detail -->
                <div class="details">
                    <p><i class="fas fa-cube"></i> <?php echo $row['jumlah_pcs']; ?> pcs per bungkus</p>
                    <p><i class="fas fa-info-circle"></i> <?php echo $row['deskripsi']; ?></p>
                </div>
                
                <!-- Tombol WhatsApp -->
                <a href="https://wa.me/62895329455399?text=<?php echo $pesan_wa; ?>" 
                   class="whatsapp-btn" 
                   target="_blank">
                   <i class="fab fa-whatsapp"></i> Tanya Stok via WhatsApp
                </a>
            </div>
        </div>
        <?php endwhile; } ?>
    </div>
    
    <!-- Info Tambahan -->
    <div style="margin-top: 50px; padding: 20px; background: #FFF8F0; border-radius: 10px; text-align: center;">
        <h4 style="color: #5D4037;"><i class="fas fa-info-circle"></i> Cara Order:</h4>
        <p>1. Klik "Tanya Stok via WhatsApp" pada produk yang diinginkan</p>
        <p>2. Admin akan membalas ketersediaan stok dan harga</p>
        <p>3. Lakukan pembayaran dan konfirmasi order</p>
        <p>4. Barang akan dikirim sesuai kesepakatan</p>
        
        <div style="margin-top: 20px;">
            <a href="https://wa.me/62895329455399" class="whatsapp-btn" style="width:auto; display:inline-block;">
                <i class="fab fa-whatsapp"></i> Langsung Chat Admin
            </a>
        </div>
    </div>
</div>

<!-- Footer -->
<div style="margin-top: 50px; padding: 20px; background: #5D4037; color: white; text-align: center;">
    <p>&copy; <?php echo date('Y'); ?> Brownies Devira. All rights reserved.</p>
    <p>📞 0895-3294-55399 | 📍 Jl. Brownies Lezat No. 123</p>
</div>

<script>
// Efek hover untuk tombol WhatsApp
document.querySelectorAll('.whatsapp-btn').forEach(btn => {
    btn.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-3px)';
    });
    btn.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });
});
</script>

</body>
</html>