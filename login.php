<!doctype HTML>
<html>
<head>
    <title>Login Admin - Modern Design</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4361ee;
            --primary-dark: #3a56d4;
            --secondary-color: #7209b7;
            --light-bg: #f8f9fa;
            --dark-text: #2d3748;
            --light-text: #718096;
            --border-radius: 12px;
            --box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            --box-shadow-hover: 0 15px 30px rgba(67, 97, 238, 0.15);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: var(--dark-text);
        }
        
        .login-container {
            width: 100%;
            max-width: 450px;
        }
        
        .login-card {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow-hover);
        }
        
        .login-header {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .login-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            opacity: 0.3;
            animation: float 20s linear infinite;
        }
        
        @keyframes float {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .login-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            width: 80px;
            height: 80px;
            border-radius: 50%;
            line-height: 80px;
            text-align: center;
            backdrop-filter: blur(5px);
        }
        
        .login-title {
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }
        
        .login-subtitle {
            font-weight: 300;
            opacity: 0.9;
            font-size: 0.95rem;
        }
        
        .login-body {
            padding: 35px;
        }
        
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-text);
            font-size: 0.95rem;
        }
        
        .input-with-icon {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--light-text);
            font-size: 1.1rem;
        }
        
        .form-control {
            width: 100%;
            padding: 15px 15px 15px 50px;
            border: 2px solid #e2e8f0;
            border-radius: var(--border-radius);
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
            background-color: #f8fafc;
            color: var(--dark-text);
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
            outline: none;
            background-color: white;
        }
        
        .form-control::placeholder {
            color: #a0aec0;
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--light-text);
            cursor: pointer;
            font-size: 1.1rem;
        }
        
        .btn-login {
            background: linear-gradient(to right, var(--primary-color), var(--primary-dark));
            color: white;
            border: none;
            border-radius: var(--border-radius);
            padding: 15px;
            font-size: 1rem;
            font-weight: 600;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
            margin-top: 10px;
            letter-spacing: 0.5px;
        }
        
        .btn-login:hover {
            background: linear-gradient(to right, var(--primary-dark), #2a4bc9);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4);
        }
        
        .btn-login:active {
            transform: translateY(2px);
        }
        
        .action-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            gap: 10px;
        }
        
        .btn-secondary {
            background-color: #f1f5f9;
            color: var(--dark-text);
            border: 2px solid #e2e8f0;
            border-radius: var(--border-radius);
            padding: 12px 20px;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
            flex: 1;
            text-align: center;
        }
        
        .btn-secondary:hover {
            background-color: #e2e8f0;
            border-color: #cbd5e0;
        }
        
        .home-link {
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            margin-top: 25px;
            transition: color 0.3s;
            padding: 8px;
            border-radius: 6px;
        }
        
        .home-link:hover {
            color: var(--primary-dark);
            background-color: #f1f5f9;
        }
        
        .home-link i {
            margin-right: 8px;
            font-size: 1.1rem;
        }
        
        .extra-info {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            font-size: 0.85rem;
            color: var(--light-text);
        }
        
        @media (max-width: 576px) {
            .login-body {
                padding: 25px;
            }
            
            .login-header {
                padding: 25px 20px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(67, 97, 238, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(67, 97, 238, 0); }
            100% { box-shadow: 0 0 0 0 rgba(67, 97, 238, 0); }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h1 class="login-title">Admin Panel</h1>
                <p class="login-subtitle">Masukkan kredensial Anda untuk melanjutkan</p>
            </div>
            
            <div class="login-body">
                <form action="proses-login.php" method="POST" id="loginForm">
                    <div class="form-group">
                        <label class="form-label" for="Username">
                            <i class="fas fa-user" style="margin-right: 8px;"></i>Username
                        </label>
                        <div class="input-with-icon">
                            <div class="input-icon">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <input type="text" name="Username" id="Username" class="form-control" placeholder="Masukkan username Anda" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="Password">
                            <i class="fas fa-lock" style="margin-right: 8px;"></i>Password
                        </label>
                        <div class="input-with-icon">
                            <div class="input-icon">
                                <i class="fas fa-key"></i>
                            </div>
                            <input type="password" name="Password" id="Password" class="form-control" placeholder="Masukkan password Anda" required>
                            <button type="button" class="password-toggle" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" name="kirim" class="btn-login pulse">
                        <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i>Login
                    </button>
                    
                    <div class="action-buttons">
                        <button type="reset" name="kosongkan" class="btn-secondary">
                            <i class="fas fa-redo" style="margin-right: 8px;"></i>Reset Form
                        </button>
                        <a href="index.php" class="btn-secondary">
                            <i class="fas fa-home" style="margin-right: 8px;"></i>Halaman Utama
                        </a>
                    </div>
                    
                    <a href="index.php" class="home-link">
                        <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                    </a>
                    
                    <div class="extra-info">
                        <p><i class="fas fa-info-circle"></i> Gunakan kredensial yang diberikan administrator</p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('Password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
        
        // Form submission animation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const submitBtn = document.querySelector('.btn-login');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
            submitBtn.classList.remove('pulse');
            submitBtn.disabled = true;
            
            // Simulate loading for demo (remove in production)
            setTimeout(() => {
                submitBtn.innerHTML = '<i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i>Login';
                submitBtn.disabled = false;
                submitBtn.classList.add('pulse');
            }, 2000);
        });
        
        // Input focus effects
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.querySelector('.input-icon').style.color = 'var(--primary-color)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.querySelector('.input-icon').style.color = '';
            });
        });
    </script>
</body>
</html>