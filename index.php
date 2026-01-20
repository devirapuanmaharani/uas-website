<?php include "header.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>D'Brownies Rasheha - Brownies Premium Terbaik</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
    /* ===== VARIABEL WARNA BROWNIES ===== */
    :root {
        --chocolate-dark: #5D4037;
        --chocolate-medium: #8D6E63;
        --chocolate-light: #BCAAA4;
        --chocolate-accent: #D2691E;
        --caramel: #FF9800;
        --cream-light: #FFF8F0;
        --cream-dark: #FFE8D6;
        --success: #25D366;
    }
    
    /* ===== RESET & BASE STYLES ===== */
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
    
    /* ===== ANIMATED BACKGROUND PATTERN ===== */
    .bg-pattern {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: 
            radial-gradient(circle at 20% 30%, rgba(255, 200, 150, 0.2) 0%, transparent 25%),
            radial-gradient(circle at 80% 70%, rgba(210, 105, 30, 0.15) 0%, transparent 25%),
            radial-gradient(circle at 40% 80%, rgba(139, 69, 19, 0.1) 0%, transparent 25%);
        z-index: -1;
        pointer-events: none;
    }
    
    .bg-pattern::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23d2691e' fill-opacity='0.03' fill-rule='evenodd'/%3E%3C/svg%3E");
        opacity: 0.5;
    }
    
    /* ===== HERO SECTION ===== */
    .hero-section {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        padding: 100px 20px;
        overflow: hidden;
    }
    
    .hero-container {
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(15px);
        border-radius: 30px;
        padding: 60px 50px;
        box-shadow: 
            0 30px 80px rgba(139, 69, 19, 0.25),
            0 15px 40px rgba(0, 0, 0, 0.12),
            inset 0 1px 0 rgba(255, 255, 255, 0.9);
        border: 1px solid rgba(210, 180, 140, 0.4);
        position: relative;
        max-width: 1200px;
        width: 100%;
        z-index: 2;
        overflow: hidden;
    }
    
    .hero-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #FF9800, #D2691E, #8D6E63, #5D4037);
        z-index: 1;
        border-radius: 30px 30px 0 0;
    }
    
    .hero-content {
        text-align: center;
        position: relative;
        z-index: 3;
    }
    
    .hero-title {
        color: var(--chocolate-dark);
        font-size: 3.8rem;
        font-weight: 800;
        margin-bottom: 25px;
        line-height: 1.2;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        position: relative;
        display: inline-block;
    }
    
    .hero-title::after {
        content: '🍫';
        position: absolute;
        right: -70px;
        top: 15px;
        font-size: 3rem;
        animation: floatChocolate 4s ease-in-out infinite;
    }
    
    .hero-title::before {
        content: '🧁';
        position: absolute;
        left: -70px;
        top: 15px;
        font-size: 3rem;
        animation: floatCupcake 4s ease-in-out infinite 0.5s;
    }
    
    @keyframes floatChocolate {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-15px) rotate(5deg); }
    }
    
    @keyframes floatCupcake {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-12px) rotate(-5deg); }
    }
    
    .hero-subtitle {
        color: var(--chocolate-medium);
        font-size: 1.5rem;
        margin-bottom: 40px;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
        line-height: 1.7;
    }
    
    /* ===== FEATURED IMAGE ===== */
    .featured-image-container {
        margin: 50px auto 60px;
        max-width: 900px;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 
            0 25px 60px rgba(139, 69, 19, 0.3),
            0 10px 30px rgba(0, 0, 0, 0.2);
        border: 3px solid rgba(255, 255, 255, 0.8);
        position: relative;
        transition: transform 0.5s ease;
    }
    
    .featured-image-container:hover {
        transform: translateY(-10px);
    }
    
    .featured-image {
        width: 100%;
        height: 400px;
        object-fit: cover;
        display: block;
        transition: transform 0.8s ease;
    }
    
    .featured-image-container:hover .featured-image {
        transform: scale(1.05);
    }
    
    .image-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(93, 64, 55, 0.9), transparent);
        padding: 30px;
        color: white;
        text-align: center;
    }
    
    .image-overlay h3 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 10px;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
    }
    
    .image-overlay p {
        font-size: 1.1rem;
        opacity: 0.9;
    }
    
    /* ===== ACTION BUTTONS ===== */
    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin-top: 50px;
        flex-wrap: wrap;
    }
    
    .action-btn {
        padding: 18px 40px;
        font-size: 1.2rem;
        font-weight: 700;
        border-radius: 50px;
        border: none;
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        min-width: 280px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        position: relative;
        overflow: hidden;
    }
    
    .action-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.7s ease;
    }
    
    .action-btn:hover::before {
        left: 100%;
    }
    
    .btn-info {
        background: linear-gradient(135deg, var(--chocolate-dark) 0%, var(--chocolate-accent) 100%);
        color: white;
    }
    
    .btn-info:hover {
        background: linear-gradient(135deg, var(--chocolate-accent) 0%, var(--chocolate-dark) 100%);
        color: white;
        transform: translateY(-8px) scale(1.05);
        box-shadow: 0 20px 40px rgba(93, 64, 55, 0.4);
    }
    
    .btn-order {
        background: linear-gradient(135deg, var(--success) 0%, #128C7E 100%);
        color: white;
    }
    
    .btn-order:hover {
        background: linear-gradient(135deg, #128C7E 0%, var(--success) 100%);
        color: white;
        transform: translateY(-8px) scale(1.05);
        box-shadow: 0 20px 40px rgba(37, 211, 102, 0.4);
    }
    
    .btn-icon {
        font-size: 1.4rem;
    }
    
    /* ===== FEATURES SECTION ===== */
    .features-section {
        padding: 80px 20px;
        background: linear-gradient(135deg, var(--cream-light) 0%, var(--cream-dark) 100%);
        border-radius: 30px;
        margin-top: 60px;
        box-shadow: 0 15px 40px rgba(139, 69, 19, 0.1);
        position: relative;
        overflow: hidden;
    }
    
    .features-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #FF9800, #D2691E, #8D6E63);
        border-radius: 30px 30px 0 0;
    }
    
    .section-title {
        text-align: center;
        color: var(--chocolate-dark);
        font-size: 2.8rem;
        font-weight: 800;
        margin-bottom: 60px;
        position: relative;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 150px;
        height: 4px;
        background: linear-gradient(90deg, transparent, var(--chocolate-accent), transparent);
        border-radius: 2px;
    }
    
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }
    
    .feature-card {
        background: white;
        padding: 40px 30px;
        border-radius: 20px;
        text-align: center;
        transition: all 0.4s ease;
        box-shadow: 0 10px 30px rgba(139, 69, 19, 0.1);
        border: 1px solid rgba(210, 180, 140, 0.3);
        position: relative;
        overflow: hidden;
    }
    
    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: var(--chocolate-accent);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s ease;
    }
    
    .feature-card:hover::before {
        transform: scaleX(1);
    }
    
    .feature-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 20px 40px rgba(139, 69, 19, 0.2);
    }
    
    .feature-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--cream-light), var(--cream-dark));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        font-size: 2.5rem;
        color: var(--chocolate-dark);
        box-shadow: 0 10px 20px rgba(139, 69, 19, 0.15);
        transition: all 0.4s ease;
    }
    
    .feature-card:hover .feature-icon {
        background: linear-gradient(135deg, var(--chocolate-accent), var(--caramel));
        color: white;
        transform: scale(1.1) rotate(10deg);
    }
    
    .feature-card h3 {
        color: var(--chocolate-dark);
        font-size: 1.6rem;
        font-weight: 700;
        margin-bottom: 15px;
    }
    
    .feature-card p {
        color: var(--chocolate-medium);
        line-height: 1.7;
    }
    
    /* ===== RESPONSIVE DESIGN ===== */
    @media (max-width: 1200px) {
        .hero-title {
            font-size: 3.2rem;
        }
        
        .hero-title::before,
        .hero-title::after {
            font-size: 2.5rem;
        }
    }
    
    @media (max-width: 992px) {
        .hero-container {
            padding: 50px 30px;
        }
        
        .hero-title {
            font-size: 2.8rem;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
        }
        
        .featured-image {
            height: 350px;
        }
        
        .action-btn {
            min-width: 250px;
            padding: 16px 35px;
        }
    }
    
    @media (max-width: 768px) {
        .hero-section {
            padding: 80px 15px;
        }
        
        .hero-title {
            font-size: 2.3rem;
        }
        
        .hero-title::before,
        .hero-title::after {
            display: none;
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
        }
        
        .featured-image {
            height: 300px;
        }
        
        .image-overlay {
            padding: 20px;
        }
        
        .image-overlay h3 {
            font-size: 1.5rem;
        }
        
        .action-buttons {
            flex-direction: column;
            align-items: center;
        }
        
        .action-btn {
            width: 100%;
            max-width: 300px;
        }
        
        .section-title {
            font-size: 2.2rem;
        }
    }
    
    @media (max-width: 576px) {
        .hero-title {
            font-size: 2rem;
        }
        
        .hero-subtitle {
            font-size: 1.1rem;
        }
        
        .featured-image {
            height: 250px;
        }
        
        .hero-container {
            padding: 40px 20px;
        }
        
        .section-title {
            font-size: 1.8rem;
        }
        
        .feature-card {
            padding: 30px 20px;
        }
        
        .features-section {
            padding: 60px 15px;
        }
    }
    
    /* ===== FLOATING ANIMATIONS ===== */
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    .floating-element {
        animation: float 6s ease-in-out infinite;
    }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-pattern"></div>
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-container floating-element">
            <div class="hero-content">
                <h1 class="hero-title">Temukan Brownies Favorit Anda dengan Harga Terbaik</h1>
                
                <p class="hero-subtitle">
                    Kami menyediakan berbagai pilihan brownies premium dengan cita rasa berkualitas tinggi. 
                    Setiap gigitan adalah pengalaman culinary yang tak terlupakan, dibuat dengan bahan-bahan 
                    pilihan terbaik dan penuh cinta.
                </p>
                
                <!-- Featured Image -->
                <div class="featured-image-container">
                    <img src="media/awal/masak.jpeg" alt="Brownies Premium D'Brownies Rasheha" class="featured-image">
                    <div class="image-overlay">
                        <h3>Brownies Premium Handmade</h3>
                        <p>Dibuat dengan bahan berkualitas dan teknik khusus untuk rasa yang sempurna</p>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="action-buttons">
                    <a href="produk_brownies.php" class="action-btn btn-info">
                        <i class="fas fa-box-open btn-icon"></i>
                        <span>Informasi Produk</span>
                    </a>
                    
                    <a href="order-brownies.php" class="action-btn btn-order">
                        <i class="fas fa-shopping-cart btn-icon"></i>
                        <span>Order Brownies</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title">✨ Keunggulan Brownies Kami ✨</h2>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>Kualitas Premium</h3>
                    <p>Menggunakan bahan-bahan terbaik dengan standar kualitas tinggi untuk rasa yang konsisten</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Dibuat dengan Cinta</h3>
                    <p>Setiap brownies dibuat dengan perhatian penuh dan sentuhan personal untuk kepuasan Anda</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h3>Harga Terjangkau</h3>
                    <p>Nikmati brownies premium dengan harga yang ramah di kantong dan kualitas yang tak tertandingi</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Garansi Kepuasan</h3>
                    <p>Kami jamin kepuasan Anda atau uang kembali. Quality guaranteed!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    
    <script>
    // Smooth scrolling for anchor links
    $(document).ready(function(){
        $('a[href^="#"]').on('click', function(event) {
            if (this.hash !== "") {
                event.preventDefault();
                const hash = this.hash;
                $('html, body').animate({
                    scrollTop: $(hash).offset().top - 80
                }, 800);
            }
        });
        
        // Parallax effect
        $(window).scroll(function() {
            const scrolled = $(window).scrollTop();
            $('.hero-container').css({
                'transform': 'translateY(' + (scrolled * 0.05) + 'px)'
            });
            
            $('.features-section').css({
                'background-position': 'center ' + (scrolled * 0.03) + 'px'
            });
        });
        
        // Button hover effect enhancement
        $('.action-btn').hover(
            function() {
                $(this).css({
                    'transform': 'translateY(-8px) scale(1.05)',
                    'box-shadow': '0 25px 50px rgba(0, 0, 0, 0.25)'
                });
            },
            function() {
                $(this).css({
                    'transform': 'translateY(0) scale(1)',
                    'box-shadow': '0 10px 25px rgba(0, 0, 0, 0.15)'
                });
            }
        );
    });
    </script>
</body>
</html>

<?php include "footer.php"; ?>