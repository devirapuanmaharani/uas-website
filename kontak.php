<?php include "header.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Pengembang - D'Brownies Rasheha</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
    /* ===== VARIABEL WARNA ===== */
    :root {
        --chocolate-dark: #5D4037;
        --chocolate-medium: #8D6E63;
        --chocolate-light: #BCAAA4;
        --chocolate-accent: #D2691E;
        --caramel: #FF9800;
        --cream-light: #FFF8F0;
        --cream-dark: #FFE8D6;
        --success: #25D366;
        --purple: #8A2BE2;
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
    
    /* ===== ANIMATED BACKGROUND ===== */
    .bg-pattern {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: 
            radial-gradient(circle at 20% 30%, rgba(255, 200, 150, 0.15) 0%, transparent 25%),
            radial-gradient(circle at 80% 70%, rgba(210, 105, 30, 0.12) 0%, transparent 25%),
            radial-gradient(circle at 40% 80%, rgba(139, 69, 19, 0.08) 0%, transparent 25%);
        z-index: -1;
        pointer-events: none;
    }
    
    /* ===== MAIN PROFILE SECTION ===== */
    .profile-section {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }
    
    .profile-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border-radius: 30px;
        padding: 50px 40px;
        box-shadow: 
            0 25px 70px rgba(139, 69, 19, 0.25),
            0 15px 40px rgba(0, 0, 0, 0.15),
            inset 0 1px 0 rgba(255, 255, 255, 0.9);
        border: 1px solid rgba(210, 180, 140, 0.4);
        position: relative;
        max-width: 1100px;
        width: 100%;
        overflow: hidden;
    }
    
    .profile-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #FF9800, #D2691E, #8D6E63, #5D4037, #8A2BE2);
        z-index: 1;
        border-radius: 30px 30px 0 0;
    }
    
    /* ===== PROFILE HEADER ===== */
    .profile-header {
        text-align: center;
        margin-bottom: 50px;
        position: relative;
    }
    
    .profile-title {
        color: var(--chocolate-dark);
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 10px;
        position: relative;
        display: inline-block;
    }
    
    .profile-title::after {
        content: '👩‍💻';
        position: absolute;
        right: -50px;
        top: 10px;
        font-size: 2.2rem;
        animation: float 3s ease-in-out infinite;
    }
    
    .profile-title::before {
        content: '🍫';
        position: absolute;
        left: -50px;
        top: 10px;
        font-size: 2.2rem;
        animation: float 3s ease-in-out infinite reverse;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    .profile-subtitle {
        color: var(--chocolate-medium);
        font-size: 1.3rem;
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.7;
    }
    
    /* ===== PROFILE CONTENT ===== */
    .profile-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        margin-bottom: 40px;
    }
    
    @media (max-width: 992px) {
        .profile-content {
            grid-template-columns: 1fr;
            gap: 30px;
        }
    }
    
    /* ===== DEVELOPER INFO ===== */
    .developer-info {
        background: linear-gradient(135deg, rgba(255, 248, 240, 0.9) 0%, rgba(255, 232, 214, 0.9) 100%);
        padding: 40px;
        border-radius: 25px;
        box-shadow: 0 15px 40px rgba(139, 69, 19, 0.15);
        border: 1px solid rgba(210, 180, 140, 0.3);
        position: relative;
        overflow: hidden;
    }
    
    .developer-info::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: linear-gradient(to bottom, var(--purple), var(--chocolate-accent));
    }
    
    .info-title {
        color: var(--chocolate-dark);
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .info-title i {
        color: var(--purple);
        font-size: 2rem;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .info-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid rgba(210, 180, 140, 0.3);
    }
    
    .info-item:last-child {
        border-bottom: none;
    }
    
    .info-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, var(--purple), var(--chocolate-accent));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.3rem;
        flex-shrink: 0;
        box-shadow: 0 5px 15px rgba(138, 43, 226, 0.3);
    }
    
    .info-content {
        flex: 1;
    }
    
    .info-label {
        color: var(--chocolate-medium);
        font-size: 0.95rem;
        font-weight: 600;
        margin-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .info-value {
        color: var(--chocolate-dark);
        font-size: 1.3rem;
        font-weight: 700;
        line-height: 1.4;
    }
    
    /* ===== COMPANY INFO ===== */
    .company-info {
        background: linear-gradient(135deg, rgba(255, 248, 240, 0.9) 0%, rgba(255, 232, 214, 0.9) 100%);
        padding: 40px;
        border-radius: 25px;
        box-shadow: 0 15px 40px rgba(139, 69, 19, 0.15);
        border: 1px solid rgba(210, 180, 140, 0.3);
        position: relative;
        overflow: hidden;
    }
    
    .company-info::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: linear-gradient(to bottom, var(--chocolate-accent), var(--caramel));
    }
    
    .company-title {
        color: var(--chocolate-dark);
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .company-title i {
        color: var(--chocolate-accent);
        font-size: 2rem;
    }
    
    .company-logo-container {
        text-align: center;
        margin: 30px 0;
    }
    
    .company-logo {
        width: 180px;
        height: 230px;
        object-fit: cover;
        border-radius: 15px;
        box-shadow: 0 15px 35px rgba(139, 69, 19, 0.25);
        border: 3px solid white;
        transition: transform 0.4s ease;
    }
    
    .company-logo:hover {
        transform: scale(1.05) rotate(-2deg);
    }
    
    .company-slogan {
        color: var(--chocolate-dark);
        font-size: 1.4rem;
        font-weight: 600;
        font-style: italic;
        text-align: center;
        margin-top: 25px;
        padding: 20px;
        background: rgba(255, 255, 255, 0.7);
        border-radius: 15px;
        border-left: 4px solid var(--chocolate-accent);
    }
    
    /* ===== STATS SECTION ===== */
    .stats-section {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 25px;
        margin: 50px 0;
    }
    
    .stat-card {
        background: white;
        padding: 30px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(139, 69, 19, 0.15);
        border: 1px solid rgba(210, 180, 140, 0.3);
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(139, 69, 19, 0.25);
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--purple), var(--chocolate-accent));
    }
    
    .stat-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, var(--cream-light), var(--cream-dark));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 2rem;
        color: var(--chocolate-dark);
        box-shadow: 0 10px 20px rgba(139, 69, 19, 0.15);
    }
    
    .stat-number {
        color: var(--chocolate-dark);
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 10px;
        line-height: 1;
    }
    
    .stat-label {
        color: var(--chocolate-medium);
        font-size: 1.1rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    /* ===== DISCOUNT BANNER ===== */
    .discount-banner {
        background: linear-gradient(135deg, var(--chocolate-dark) 0%, var(--chocolate-accent) 100%);
        color: white;
        padding: 50px 30px;
        border-radius: 25px;
        text-align: center;
        margin: 50px 0;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(139, 69, 19, 0.3);
    }
    
    .discount-banner::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: 
            radial-gradient(circle at 20% 80%, rgba(255, 193, 7, 0.2) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
    }
    
    .banner-content {
        position: relative;
        z-index: 1;
    }
    
    .banner-title {
        font-size: 2.8rem;
        font-weight: 800;
        margin-bottom: 20px;
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
    }
    
    .banner-text {
        font-size: 1.4rem;
        max-width: 700px;
        margin: 0 auto 30px;
        opacity: 0.9;
    }
    
    .discount-badge {
        display: inline-block;
        background: linear-gradient(135deg, #FF9800 0%, #FF5722 100%);
        color: white;
        padding: 20px 50px;
        border-radius: 50px;
        font-size: 2.2rem;
        font-weight: 800;
        box-shadow: 0 15px 35px rgba(255, 87, 34, 0.4);
        animation: pulse 2s infinite ease-in-out;
        text-transform: uppercase;
        letter-spacing: 2px;
        position: relative;
        overflow: hidden;
    }
    
    .discount-badge::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.3) 50%, transparent 70%);
        animation: shine 3s infinite linear;
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }
    
    @keyframes shine {
        0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
        100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    }
    
    /* ===== FOOTER ===== */
    .modern-footer {
        background: linear-gradient(135deg, var(--chocolate-dark) 0%, #1a0f0c 100%);
        color: white;
        padding: 60px 0 25px;
        position: relative;
        overflow: hidden;
        margin-top: 60px;
        border-radius: 30px 30px 0 0;
    }
    
    .modern-footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #FF9800, var(--chocolate-accent), #FF9800);
    }
    
    .footer-content {
        position: relative;
        z-index: 1;
    }
    
    .footer-logo {
        font-size: 2rem;
        font-weight: 800;
        color: white;
        margin-bottom: 20px;
        display: inline-block;
        position: relative;
    }
    
    .footer-logo::after {
        content: '🍫';
        position: absolute;
        right: -35px;
        top: 5px;
        font-size: 1.5rem;
    }
    
    .footer-description {
        color: #d1d5db;
        line-height: 1.7;
        margin-bottom: 25px;
        font-size: 0.95rem;
    }
    
    .social-icons {
        display: flex;
        gap: 12px;
        margin-top: 20px;
    }
    
    .social-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    
    .social-icon:hover {
        background: var(--chocolate-accent);
        transform: translateY(-5px);
    }
    
    .footer-heading {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 20px;
        position: relative;
        padding-bottom: 10px;
        color: white;
    }
    
    .footer-heading::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 40px;
        height: 3px;
        background: var(--chocolate-accent);
    }
    
    .footer-links {
        list-style: none;
        padding: 0;
    }
    
    .footer-links li {
        margin-bottom: 10px;
    }
    
    .footer-links a {
        color: #d1d5db;
        text-decoration: none;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.95rem;
    }
    
    .footer-links a:hover {
        color: var(--chocolate-accent);
        transform: translateX(5px);
    }
    
    .payment-methods {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 15px;
    }
    
    .payment-method {
        width: 60px;
        height: 32px;
        background: white;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }
    
    .payment-method:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }
    
    .payment-method img {
        max-width: 80%;
        max-height: 80%;
        object-fit: contain;
    }
    
    .contact-info {
        color: #d1d5db;
    }
    
    .contact-item {
        margin-bottom: 15px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 0.95rem;
    }
    
    .contact-item i {
        color: var(--chocolate-accent);
        font-size: 1.1rem;
        margin-top: 2px;
    }
    
    .copyright {
        text-align: center;
        padding-top: 25px;
        margin-top: 40px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        color: #9ca3af;
        font-size: 0.85rem;
    }
    
    /* ===== RESPONSIVE DESIGN ===== */
    @media (max-width: 1200px) {
        .profile-container {
            padding: 40px 30px;
        }
        
        .profile-title {
            font-size: 2.5rem;
        }
        
        .banner-title {
            font-size: 2.3rem;
        }
        
        .discount-badge {
            font-size: 1.8rem;
            padding: 18px 40px;
        }
    }
    
    @media (max-width: 768px) {
        .profile-section {
            padding: 30px 15px;
        }
        
        .profile-container {
            padding: 30px 20px;
        }
        
        .profile-title {
            font-size: 2rem;
        }
        
        .profile-title::before,
        .profile-title::after {
            display: none;
        }
        
        .profile-subtitle {
            font-size: 1.1rem;
        }
        
        .info-title,
        .company-title {
            font-size: 1.8rem;
        }
        
        .info-value {
            font-size: 1.2rem;
        }
        
        .developer-info,
        .company-info {
            padding: 30px 20px;
        }
        
        .banner-title {
            font-size: 2rem;
        }
        
        .banner-text {
            font-size: 1.2rem;
        }
        
        .discount-badge {
            font-size: 1.5rem;
            padding: 15px 30px;
        }
        
        .stat-number {
            font-size: 2rem;
        }
        
        .footer-logo {
            font-size: 1.7rem;
        }
    }
    
    @media (max-width: 576px) {
        .profile-title {
            font-size: 1.7rem;
        }
        
        .profile-subtitle {
            font-size: 1rem;
        }
        
        .info-title,
        .company-title {
            font-size: 1.5rem;
        }
        
        .info-icon {
            width: 40px;
            height: 40px;
            font-size: 1.1rem;
        }
        
        .info-value {
            font-size: 1.1rem;
        }
        
        .company-logo {
            width: 150px;
            height: 200px;
        }
        
        .stats-section {
            grid-template-columns: 1fr;
        }
        
        .stat-card {
            padding: 25px 20px;
        }
        
        .banner-title {
            font-size: 1.7rem;
        }
        
        .banner-text {
            font-size: 1.1rem;
        }
        
        .discount-badge {
            font-size: 1.3rem;
            padding: 12px 25px;
        }
    }
    </style>
</head>
<body>
    <!-- Background Pattern -->
    <div class="bg-pattern"></div>
    
    <!-- Profile Section -->
    <section class="profile-section">
        <div class="profile-container">
            <!-- Profile Header -->
            <div class="profile-header">
                <h1 class="profile-title">Profil Pengembang</h1>
                <p class="profile-subtitle">Mengenal lebih dekat tim dibalik D'Brownies Rasheha</p>
            </div>
            
            <!-- Profile Content -->
            <div class="profile-content">
                <!-- Developer Info -->
                <div class="developer-info">
                    <h2 class="info-title">
                        <i class="fas fa-user-graduate"></i>
                        Data Pengembang
                    </h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Nama Lengkap</div>
                                <div class="info-value">Devira Puan Maharani</div>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Status</div>
                                <div class="info-value">Mahasiswa Aktif</div>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Program Studi</div>
                                <div class="info-value">Sistem Informasi</div>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Semester</div>
                                <div class="info-value">Semester 5 (Lima)</div>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Nomor Telepon</div>
                                <div class="info-value">+62 895-3294-55399</div>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-heart"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Spesialisasi</div>
                                <div class="info-value">Web Development & UI/UX Design</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Company Info -->
                <div class="company-info">
                    <h2 class="company-title">
                        <i class="fas fa-store"></i>
                        Tentang Perusahaan
                    </h2>
                    <div class="company-logo-container">
                        <img src="media/awal/brownies3.jpeg" alt="Logo D'Brownies Rasheha" class="company-logo">
                    </div>
                    <div class="company-slogan">
                        D'Brownies Rasheha - Cita Rasa Premium yang Tak Terlupakan
                    </div>
                </div>
            </div>
            
            <!-- Stats Section -->
            <div class="stats-section">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-number">5+</div>
                    <div class="stat-label">Tahun Berdiri</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number">1000+</div>
                    <div class="stat-label">Pelanggan</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-number">4.9</div>
                    <div class="stat-label">Rating</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Varian Rasa</div>
                </div>
            </div>
            
            <!-- Discount Banner -->
            <div class="discount-banner">
                <div class="banner-content">
                    <h2 class="banner-title">🎉 Diskon Spesial Hingga 50% 🎉</h2>
                    <p class="banner-text">Jangan lewatkan penawaran terbaik dari Brownies Rasheha! Rasakan kelezatan autentik dengan harga yang sangat terjangkau.</p>
                    <div class="discount-badge">
                        HEMAT HINGGA 50%
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
   

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    
    <script>
    // Animasi sederhana untuk stat cards
    $(document).ready(function(){
        // Animate stats on scroll
        function animateStats() {
            $('.stat-card').each(function() {
                const elementTop = $(this).offset().top;
                const elementBottom = elementTop + $(this).outerHeight();
                const viewportTop = $(window).scrollTop();
                const viewportBottom = viewportTop + $(window).height();
                
                if (elementBottom > viewportTop && elementTop < viewportBottom) {
                    $(this).addClass('animated');
                }
            });
        }
        
        // Initial animation check
        animateStats();
        
        // Check on scroll
        $(window).scroll(function() {
            animateStats();
        });
        
        // Hover effects for info items
        $('.info-item').hover(
            function() {
                $(this).find('.info-icon').css({
                    'transform': 'scale(1.1) rotate(5deg)'
                });
            },
            function() {
                $(this).find('.info-icon').css({
                    'transform': 'scale(1) rotate(0deg)'
                });
            }
        );
    });
    </script>
</body>
</html>

<?php include "footer.php"; ?>