<?php
/**
 * Login Page
 */
require_once __DIR__ . '/../../includes/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('pages/dashboard.php');
}

// Handle login form submission
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // TODO: Replace with actual database authentication
    // Demo credentials: admin / admin123
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['user_id'] = 1;
        $_SESSION['user'] = [
            'id' => 1,
            'name' => 'Administrator',
            'username' => 'admin',
            'role' => 'admin'
        ];
        
        flash('success', 'Selamat datang kembali!');
        redirect('pages/dashboard.php');
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo e(APP_NAME); ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
    
    <style>
        /* Login Page Specific Styles */
        .login-bg-pattern {
            position: absolute;
            inset: 0;
            overflow: hidden;
            z-index: 0;
        }
        
        /* University Logo Background - Overlay pada background image */
        .login-bg-logo {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            height: 100%;
            max-width: 900px;
            max-height: 900px;
            opacity: 0.15;
            background-image: url('<?php echo asset('images/uniska-logo.png'); ?>');
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            z-index: 1;
            pointer-events: none;
            filter: blur(1px);
            animation: logoPulse 20s ease-in-out infinite;
        }
        
        @keyframes logoPulse {
            0%, 100% { opacity: 0.15; transform: translate(-50%, -50%) scale(1); }
            50% { opacity: 0.2; transform: translate(-50%, -50%) scale(1.05); }
        }
        
        /* Fallback jika logo belum ada */
        .login-bg-logo::before {
            content: 'UNISKA';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 180px;
            font-weight: 900;
            color: rgba(255, 255, 255, 0.15);
            letter-spacing: 25px;
            font-family: 'Inter', sans-serif;
            text-shadow: 0 0 30px rgba(255, 255, 255, 0.1);
        }
        
        /* Hide fallback text jika logo ada */
        .login-bg-logo[style*="background-image"]::before {
            display: none;
        }
        
        /* Decorative elements */
        .login-bg-pattern::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            top: -200px;
            right: -200px;
            animation: float 8s ease-in-out infinite;
            z-index: 1;
        }
        
        .login-bg-pattern::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            bottom: -100px;
            left: -100px;
            animation: float 10s ease-in-out infinite reverse;
            z-index: 1;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        .login-card {
            position: relative;
            z-index: 2;
            animation: slideUp 0.6s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            padding: 4px;
            border-radius: 4px;
        }
        
        .password-toggle:hover {
            color: var(--primary);
            background: var(--primary-light);
            transform: translateY(-50%) scale(1.1);
        }
        
        .password-toggle:active {
            transform: translateY(-50%) scale(0.95);
        }
        
        .input-icon-wrapper {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }
        
        .input-icon-wrapper .form-control {
            padding-left: 44px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .input-icon-wrapper .form-control:focus {
            padding-left: 48px;
        }
        
        .input-icon-wrapper .form-control:hover {
            border-color: var(--primary);
            background: #fafbff;
        }
        
        .input-icon {
            transition: all 0.3s ease;
        }
        
        .input-icon-wrapper:focus-within .input-icon {
            color: var(--primary);
            transform: translateY(-50%) scale(1.1);
        }
        
        .input-icon-wrapper:hover .input-icon {
            color: var(--text-secondary);
        }
        
        .login-logo .logo-icon {
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            cursor: pointer;
        }
        
        .login-logo:hover .logo-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 15px 40px rgba(99, 102, 241, 0.5);
        }
        
        .login-logo .logo-icon:active {
            transform: scale(1.05) rotate(0deg);
            transition: all 0.1s ease;
        }
        
        .login-logo h1 {
            animation: titleFade 0.8s ease-out 0.2s both;
        }
        
        .login-logo .subtitle {
            font-size: 14px;
            color: var(--text-secondary);
            margin-top: 4px;
            font-weight: 500;
            animation: titleFade 0.8s ease-out 0.4s both;
        }
        
        .login-logo .welcome-text {
            font-size: 13px;
            margin-top: 8px;
            color: var(--text-muted);
            animation: titleFade 0.8s ease-out 0.6s both;
        }
        
        @keyframes titleFade {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .form-control:focus {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.2);
        }
        
        .form-control:active {
            transform: translateY(0);
        }
        
        .form-group {
            position: relative;
            animation: formSlide 0.5s ease-out both;
        }
        
        .form-group:nth-child(1) { animation-delay: 0.8s; }
        .form-group:nth-child(2) { animation-delay: 0.9s; }
        .form-group:nth-child(3) { animation-delay: 1s; }
        
        @keyframes formSlide {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .form-label {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 8px;
            display: inline-block;
            transition: color 0.3s ease;
        }
        
        .form-group:focus-within .form-label {
            color: var(--primary);
        }
        
        .btn-primary {
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.25);
            transform: translate(-50%, -50%);
            transition: width 0.5s ease, height 0.5s ease;
        }
        
        .btn-primary:hover::before {
            width: 400px;
            height: 400px;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.6);
        }
        
        .btn-primary span,
        .btn-primary i {
            position: relative;
            z-index: 1;
        }
        
        .btn-primary:active {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(99, 102, 241, 0.4);
        }
        
        .login-btn {
            animation: formSlide 0.5s ease-out 1.1s both;
        }
        
        /* Checkbox animation */
        .form-check {
            transition: all 0.3s ease;
        }
        
        .form-check:hover {
            transform: translateX(2px);
        }
        
        .form-check-input {
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        
        .form-check-input:hover {
            transform: scale(1.1);
            border-color: var(--primary);
        }
        
        .form-check-input:active {
            transform: scale(0.95);
        }
        
        /* Link hover effect */
        a {
            transition: all 0.3s ease;
            position: relative;
        }
        
        a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }
        
        a:hover::after {
            width: 100%;
        }
        
        a:hover {
            color: var(--primary);
            transform: translateY(-1px);
        }
        
        /* Alert animation */
        .alert {
            animation: alertSlide 0.5s ease-out both;
        }
        
        @keyframes alertSlide {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Footer animation */
        .login-footer {
            animation: titleFade 0.8s ease-out 1.2s both;
        }
    </style>
</head>
<body>
    <div class="login-page">
        <div class="login-bg-pattern">
            <div class="login-bg-logo"></div>
        </div>
        
        <div class="login-card">
            <!-- Logo -->
            <div class="login-logo">
                <div class="logo-icon">
                    <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="64" height="64" rx="12" fill="url(#gradient)"/>
                        <path d="M32 20L20 28V44L32 52L44 44V28L32 20Z" fill="white" opacity="0.9"/>
                        <path d="M32 24L24 30V42L32 48L40 42V30L32 24Z" fill="white" opacity="0.7"/>
                        <defs>
                            <linearGradient id="gradient" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#6366F1"/>
                                <stop offset="1" stop-color="#8B5CF6"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                <h1><?php echo e(SCHOOL_NAME); ?></h1>
                <p class="subtitle">Sistem Manajemen Sekolah</p>
                <p class="welcome-text">Silakan masuk ke akun Anda</p>
            </div>
            
            <!-- Error Message -->
            <?php if ($error): ?>
                <div class="alert alert-danger" style="margin-bottom: 20px;">
                    <i data-lucide="alert-circle" width="20" height="20"></i>
                    <span><?php echo e($error); ?></span>
                </div>
            <?php endif; ?>
            
            <!-- Login Form -->
            <form method="POST" action="" class="login-form" id="loginForm">
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <div class="input-icon-wrapper">
                        <i data-lucide="user" width="18" height="18" class="input-icon"></i>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="username" 
                            name="username" 
                            placeholder="Masukkan username"
                            required
                            autocomplete="username"
                            value="<?php echo e($_POST['username'] ?? ''); ?>"
                        >
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-icon-wrapper">
                        <i data-lucide="lock" width="18" height="18" class="input-icon"></i>
                        <input 
                            type="password" 
                            class="form-control" 
                            id="password" 
                            name="password" 
                            placeholder="Masukkan password"
                            required
                            autocomplete="current-password"
                        >
                        <span class="password-toggle" id="passwordToggle">
                            <i data-lucide="eye" width="18" height="18"></i>
                        </span>
                    </div>
                </div>
                
                <div class="form-group" style="display: flex; justify-content: space-between; align-items: center;">
                    <label class="form-check">
                        <input type="checkbox" class="form-check-input" name="remember">
                        <span class="form-check-label">Ingat saya</span>
                    </label>
                    <a href="#" style="font-size: 14px;">Lupa password?</a>
                </div>
                
                <button type="submit" class="btn btn-primary login-btn">
                    <i data-lucide="log-in" width="18" height="18"></i>
                    <span>Masuk</span>
                </button>
            </form>
            
            <!-- Footer -->
            <div class="login-footer">
                <p class="text-muted text-sm">
                    &copy; <?php echo date('Y'); ?> <?php echo e(SCHOOL_NAME); ?>
                </p>
                <p class="text-muted text-sm" style="margin-top: 4px; font-size: 11px;">
                    <?php echo e(APP_NAME); ?>
                </p>
            </div>
        </div>
    </div>
    
    <script>
        // Initialize icons
        lucide.createIcons();
        
        // Password toggle
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordInput = document.getElementById('password');
        
        passwordToggle.addEventListener('click', function() {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
            
            // Toggle icon
            this.innerHTML = type === 'password' 
                ? '<i data-lucide="eye" width="18" height="18"></i>'
                : '<i data-lucide="eye-off" width="18" height="18"></i>';
            lucide.createIcons();
        });
    </script>
</body>
</html>
