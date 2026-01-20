<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>d'brownies rashesha</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="bootstrap/css/dataTables.bootstrap.min.css" rel="stylesheet">
    <link href="bootstrap/css/styles.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reset margin dan padding untuk body dan html */
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            overflow-x: hidden;
        }
        
        body {
            padding-top: 0; /* HAPUS padding-top */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        /* PERBAIKAN: Navbar dengan posisi fixed yang benar */
        .navbar-exx {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 1030;
            background: linear-gradient(90deg, 
                #10c3cfff, 
                #4e3506ff, 
                #3b0442d0,
                #963f6fff);
            background-size: 400% 400%;
            animation: gradientAnimation 10s ease infinite;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            min-height: 60px;
            transition: all 0.3s ease;
            margin-bottom: 0;
        }
        
        /* Efek animasi gradient bergerak */
        @keyframes gradientAnimation {
            0% {
                background-position: 0% 50%;
            }
            25% {
                background-position: 100% 50%;
            }
            50% {
                background: linear-gradient(90deg, 
                    #700505ff, 
                    #eb0606ff, 
                    #421ce7ff,
                    #4e024aff);
                background-size: 400% 400%;
                background-position: 0% 50%;
            }
            75% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }
        
        /* Logo/Brand styling */
        .navbar-exx .navbar-brand {
            color: white !important;
            font-size: 24px;
            font-weight: 700;
            padding: 18px 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }
        
        .navbar-exx .navbar-brand:hover {
            transform: scale(1.05);
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }
        
        /* Menu items styling */
        .navbar-exx .navbar-nav > li > a {
            color: white !important;
            font-size: 14px;
            font-weight: 600;
            padding: 20px 15px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .navbar-exx .navbar-nav > li > a:hover,
        .navbar-exx .navbar-nav > li > a:focus {
            color: #ffd700 !important;
            background-color: rgba(255, 255, 255, 0.15);
        }
        
        .navbar-exx .navbar-nav > li > a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 3px;
            background-color: #ffd700;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .navbar-exx .navbar-nav > li > a:hover::after {
            width: 80%;
        }
        
        /* Active menu item */
        .navbar-exx .navbar-nav > .active > a {
            color: #ffd700 !important;
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .navbar-exx .navbar-nav > .active > a::after {
            width: 80%;
            background-color: #ffd700;
        }
        
        /* Dropdown menu styling */
        .navbar-exx .dropdown-menu {
            background: linear-gradient(135deg, 
                rgba(45, 23, 141, 0.95), 
                rgba(194, 8, 8, 0.95), 
                rgba(84, 7, 94, 0.95));
            border: none;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            margin-top: 0;
        }
        
        .navbar-exx .dropdown-menu > li > a {
            color: white !important;
            padding: 10px 20px;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .navbar-exx .dropdown-menu > li > a:hover {
            color: #ffd700 !important;
            background-color: rgba(255, 255, 255, 0.1);
            border-left: 3px solid #ffd700;
            padding-left: 25px;
        }
        
        /* User dropdown khusus */
        .navbar-exx .navbar-right .dropdown-menu {
            min-width: 200px;
        }
        
        /* Toggle button untuk mobile */
        .navbar-exx .navbar-toggle {
            border: 1px solid #ffd700;
            margin-top: 13px;
        }
        
        .navbar-exx .navbar-toggle .icon-bar {
            background-color: #ffd700;
            height: 2px;
        }
        
        .navbar-exx .navbar-toggle:hover {
            background-color: rgba(255, 215, 0, 0.1);
        }
        
        /* CSS untuk Dropdown yang Responsif */
        @media (min-width: 769px) {
            .navbar-exx .dropdown:hover > .dropdown-menu {
                display: block;
                margin-top: 0;
            }
            
            .navbar-exx .dropdown-menu {
                min-width: 220px;
            }
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .navbar-exx .navbar-nav > li > a {
                padding: 12px 20px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }
            
            .navbar-exx .dropdown-menu {
                background: linear-gradient(135deg, 
                    rgba(45, 23, 141, 0.95), 
                    rgba(194, 8, 8, 0.95));
                box-shadow: none;
            }
            
            .navbar-exx .navbar-brand {
                padding: 15px 15px;
                font-size: 20px;
            }
        }
        
        /* Badge untuk notifikasi */
        .menu-badge {
            background: linear-gradient(90deg, #ffd700, #ff6b6b);
            color: #2d178dff;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 10px;
            position: absolute;
            top: 12px;
            right: 3px;
            font-weight: bold;
        }
        
        /* User icon styling */
        .user-icon {
            color: #ffd700;
            margin-right: 5px;
            font-size: 16px;
        }
        
        /* Caret styling */
        .navbar-exx .caret {
            border-top-color: #ffd700;
            border-width: 4px 4px 0;
        }
        
        /* PERBAIKAN: Konten utama harus ada margin atas untuk menghindari tertutup navbar */
        .main-content {
            margin-top: 70px; /* Sesuaikan dengan tinggi navbar */
            padding: 20px 0;
        }
        
        /* Pastikan container tidak memiliki padding atas yang mengganggu */
        .container {
            padding-top: 0;
        }
    </style>
</head>
<body>
    <!-- PERBAIKAN: Navbar diubah dari navbar-fixed-top ke navbar-default dengan style fixed manual -->
    <nav class="navbar navbar-exx">
        <div class="container">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="Index.php">
                    <i class="fas fa-cake-candles"></i> D'Brownies Rasheha
          </a>
            </div>
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav">
                    <li class="active">
                        <a href="index.php">
                            <i class="fas fa-home"></i> Home
                            
                        </a>
                    </li>
                    <li>
                        <a href="tentang kami 2.php">
                            <i class="fas fa-info-circle"></i> Tentang Kami
                        </a>
                    </li>
                    <li>
                        <a href="kontak.php">
                            <i class="fas fa-phone-alt"></i> Kontak
                        </a>
                    </li>
                 
                        <ul class="dropdown-menu">
                            <li><a href="prancis1.php"><i class="fas fa-landmark" style="color: #ff7e5f;"></i> Promo</a></li>
                        </ul>
                    </li>
                </ul>
                <ul class="nav navbar-nav navbar-right">
                    <li class="dropdown" id="userDropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-user-circle user-icon"></i> 
                            <span style="background: linear-gradient(90deg, #fff, #e0e7ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-size: 14px;">
                                User
                            </span>
                            <span class="caret"></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login admin</a></li>
                             <li><a href="login ya.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                            <li role="separator" class="divider"></li>
                                                   </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- PERBAIKAN: Konten utama dimasukkan dalam div dengan class main-content -->
  
            
            <!-- Konten tambahan untuk menunjukkan navbar bekerja -->
            
            
            <!-- Konten panjang untuk testing scroll -->
           
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script>
        // Script untuk menangani dropdown dengan baik
        $(document).ready(function() {
            // Inisialisasi dropdown Bootstrap
            $('.dropdown-toggle').dropdown();
            
            // Efek smooth scroll untuk anchor link
            $('a[href^="#"]').on('click', function(event) {
                var target = $(this.getAttribute('href'));
                if(target.length) {
                    event.preventDefault();
                    $('html, body').stop().animate({
                        scrollTop: target.offset().top - 70 // Sesuaikan dengan tinggi navbar
                    }, 800);
                }
            });
            
            // Pastikan dropdown berfungsi dengan benar
            $('.dropdown').on('show.bs.dropdown', function () {
                $(this).find('.dropdown-menu').slideDown(200);
            });
            
            $('.dropdown').on('hide.bs.dropdown', function () {
                $(this).find('.dropdown-menu').slideUp(200);
            });
            
            // Untuk klik langsung pada item dropdown
            $('.dropdown-menu li a').click(function(e) {
                var href = $(this).attr('href');
                if (href && href !== '#') {
                    window.location.href = href;
                }
            });
            
            // Deteksi halaman aktif
            var currentPage = window.location.pathname.split('/').pop();
            
            // Hapus semua kelas active
            $('.navbar-nav li').removeClass('active');
            
            // Tentukan halaman aktif berdasarkan URL
            if (currentPage === 'Index.php' || currentPage === '' || currentPage === 'index.php') {
                $('a[href="Index.php"]').parent().addClass('active');
            } else if (currentPage === 'tentang kami 2.php') {
                $('a[href="tentang kami 2.php"]').parent().addClass('active');
            } else if (currentPage === 'kontak.php') {
                $('a[href="kontak.php"]').parent().addClass('active');
            } else if (currentPage.includes('prancis') || 
                       currentPage.includes('italia') || 
                       currentPage.includes('spanyol') || 
                       currentPage.includes('jerman')) {
                $('#destinasiDropdown').addClass('active');
            }
            
            // Tambahkan hover effect untuk desktop
            if ($(window).width() > 768) {
                $('.dropdown').hover(
                    function() {
                        $(this).addClass('open');
                        $(this).find('.dropdown-menu').stop(true, true).fadeIn(150);
                    },
                    function() {
                        $(this).removeClass('open');
                        $(this).find('.dropdown-menu').stop(true, true).fadeOut(150);
                    }
                );
            }
            
            // Untuk mobile, pastikan dropdown bisa ditutup dengan klik di luar
            $(document).on('click', function(e) {
                if ($(window).width() <= 768) {
                    if (!$(e.target).closest('.dropdown').length) {
                        $('.dropdown').removeClass('open');
                        $('.dropdown-menu').hide();
                    }
                }
            });
        });
    </script>
</body>
</html>