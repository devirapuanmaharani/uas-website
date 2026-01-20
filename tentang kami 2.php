<?php include "header.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>D'Brownies Rasheha - Brownies Premium</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
    /* ===== VARIABEL WARNA ===== */
    :root {
        --primary-brown: #5D4037;
        --secondary-brown: #8D6E63;
        --accent-brown: #D2691E;
        --light-brown: #FFE8D6;
        --cream: #FFF8F0;
        --dark-brown: #3E2723;
        --success-green: #25D366;
    }
    
    /* ===== RESET & BASE ===== */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        color: #333;
        background: linear-gradient(135deg, #f5e6d3 0%, #e8c4a5 50%, #d4a574 100%);
        background-attachment: fixed;
        min-height: 100vh;
        position: relative;
        overflow-x: hidden;
    }
    
    /* ===== BACKGROUND CUSTOM ===== */
    .bg-pattern {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: 
            radial-gradient(circle at 10% 20%, rgba(255, 200, 150, 0.15) 0%, transparent 20%),
            radial-gradient(circle at 90% 30%, rgba(210, 105, 30, 0.1) 0%, transparent 20%),
            radial-gradient(circle at 50% 80%, rgba(139, 69, 19, 0.1) 0%, transparent 20%),
            url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23d2691e' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
        z-index: -1;
        pointer-events: none;
    }
    
    /* ===== IDENTITAS PERUSAHAAN SECTION ===== */
    .company-identity-section {
        padding: 100px 0;
        background: linear-gradient(135deg, var(--cream) 0%, var(--light-brown) 100%);
        position: relative;
        min-height: 100vh;
        display: flex;
        align-items: center;
    }
    
    .identity-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 25px;
        padding: 60px 50px;
        box-shadow: 
            0 25px 70px rgba(139, 69, 19, 0.2),
            0 10px 30px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(210, 180, 140, 0.3);
        position: relative;
        overflow: hidden;
        max-width: 1000px;
        margin: 0 auto;
    }
    
    .identity-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #FF9800, #D2691E, #8D6E63);
        z-index: 1;
    }
    
    .identity-header {
        text-align: center;
        margin-bottom: 50px;
        position: relative;
    }
    
    .identity-header h2 {
        color: var(--dark-brown);
        font-size: 2.8rem;
        font-weight: 800;
        margin-bottom: 15px;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
        position: relative;
        display: inline-block;
        padding: 0 50px;
    }
    
    .identity-header h2::before,
    .identity-header h2::after {
        content: '✨';
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.8rem;
    }
    
    .identity-header h2::before {
        left: 0;
    }
    
    .identity-header h2::after {
        right: 0;
    }
    
    .identity-header p {
        color: var(--secondary-brown);
        font-size: 1.2rem;
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.7;
    }
    
    .identity-content {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 50px;
        margin-bottom: 40px;
    }
    
    .logo-wrapper {
        flex-shrink: 0;
        background: white;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 
            0 15px 35px rgba(139, 69, 19, 0.15),
            0 5px 15px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(210, 180, 140, 0.3);
        transition: all 0.4s ease;
    }
    
    .logo-wrapper:hover {
        transform: translateY(-5px);
        box-shadow: 
            0 20px 40px rgba(139, 69, 19, 0.25),
            0 10px 20px rgba(0, 0, 0, 0.12);
    }
    
    .logo-wrapper img {
        border-radius: 10px;
        filter: drop-shadow(0 8px 16px rgba(0, 0, 0, 0.1));
        display: block;
        max-width: 100%;
        height: auto;
    }
    
    .company-info {
        text-align: left;
    }
    
    .company-name {
        color: var(--dark-brown);
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 15px;
        line-height: 1.3;
    }
    
    .company-details {
        color: var(--secondary-brown);
        line-height: 1.8;
        margin-bottom: 25px;
    }
    
    .company-details p {
        margin-bottom: 10px;
    }
    
    .slogan-box {
        background: linear-gradient(135deg, rgba(255, 248, 240, 0.9) 0%, rgba(255, 232, 214, 0.9) 100%);
        padding: 25px;
        border-radius: 15px;
        border-left: 5px solid var(--accent-brown);
        margin-top: 30px;
        text-align: center;
        box-shadow: 0 8px 25px rgba(139, 69, 19, 0.1);
    }
    
    .slogan {
        color: var(--dark-brown);
        font-size: 1.5rem;
        font-weight: 600;
        font-style: italic;
        line-height: 1.5;
        margin: 0;
        position: relative;
        padding: 0 20px;
    }
    
    .slogan::before,
    .slogan::after {
        content: '"';
        font-size: 2rem;
        color: var(--accent-brown);
        position: absolute;
        top: -5px;
    }
    
    .slogan::before {
        left: 0;
    }
    
    .slogan::after {
        right: 0;
        top: auto;
        bottom: -10px;
    }
    
    .founded-date {
        text-align: center;
        color: var(--accent-brown);
        font-size: 1.1rem;
        font-weight: 600;
        margin-top: 10px;
        letter-spacing: 1px;
    }
    
    /* ===== RESPONSIVE DESIGN ===== */
    @media (max-width: 992px) {
        .identity-container {
            padding: 40px 30px;
            margin: 20px;
        }
        
        .identity-header h2 {
            font-size: 2.3rem;
            padding: 0 40px;
        }
        
        .identity-content {
            flex-direction: column;
            gap: 30px;
            text-align: center;
        }
        
        .company-info {
            text-align: center;
        }
    }
    
    @media (max-width: 768px) {
        .identity-header h2 {
            font-size: 1.9rem;
            padding: 0 30px;
        }
        
        .identity-header h2::before,
        .identity-header h2::after {
            font-size: 1.3rem;
        }
        
        .identity-header p {
            font-size: 1.1rem;
        }
        
        .company-name {
            font-size: 1.8rem;
        }
        
        .slogan {
            font-size: 1.3rem;
        }
        
        .logo-wrapper {
            padding: 20px;
        }
        
        .logo-wrapper img {
            max-width: 220px;
            height: auto;
        }
    }
    
    @media (max-width: 576px) {
        .company-identity-section {
            padding: 60px 0;
        }
        
        .identity-container {
            padding: 30px 20px;
        }
        
        .identity-header h2 {
            font-size: 1.6rem;
            padding: 0 25px;
        }
        
        .identity-header p {
            font-size: 1rem;
        }
        
        .company-name {
            font-size: 1.5rem;
        }
        
        .slogan {
            font-size: 1.1rem;
            padding: 0 15px;
        }
        
        .slogan-box {
            padding: 20px 15px;
        }
    }
    </style>
</head>
<body>
    <!-- Background Pattern -->
    <div class="bg-pattern"></div>
    
    <!-- Identitas Perusahaan Section -->
    <section class="company-identity-section">
        <div class="container">
            <div class="identity-container">
                <div class="identity-header">
                    <h2>✨ IDENTITAS PERUSAHAAN KAMI ✨</h2>
                    <p>Mengenal lebih dekat D'Brownies Rasheha</p>
                </div>
                
                <div class="identity-content">
                    <div class="logo-wrapper">
                        <img src="media/awal/brownies3.jpeg" width="260" height="330" alt="Logo D'Brownies Rasheha">
                    </div>
                    
                    <div class="company-info">
                        <h3 class="company-name">D'Brownies Rasheha</h3>
                        <div class="company-details">
                            <p><strong>Spesialisasi:</strong> Brownies Premium Berkualitas Tinggi</p>
                            <p><strong>Visi:</strong> Menjadi penyedia brownies terbaik dengan cita rasa tak terlupakan</p>
                            <p><strong>Misi:</strong> Menyajikan produk berkualitas dengan bahan-bahan pilihan terbaik</p>
                            <p><strong>Nilai:</strong> Kualitas, Keaslian, dan Kepuasan Pelanggan</p>
                        </div>
                        
                        <div class="slogan-box">
                            <p class="slogan">D'Brownies Rasheha - Cita Rasa Premium yang Tak Terlupakan Sejak 2020</p>
                            <p class="founded-date">Berdedikasi sejak 2020</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    
    <script>
    // Animasi sederhana untuk logo
    $(document).ready(function(){
        $('.logo-wrapper').hover(
            function() {
                $(this).css('transform', 'translateY(-8px)');
            },
            function() {
                $(this).css('transform', 'translateY(0)');
            }
        );
    });
    </script>
</body>
</html>

<?php include "footer.php"; ?>