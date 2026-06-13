<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Masuk ke dashboard DriveGo untuk mengelola inventaris, pelanggan, dan transaksi persewaan iPhone premium.">
    <title>Masuk - DriveGo Admin</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome for Premium Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg-primary: #070913;
            --bg-secondary: #0f132a;
            --bg-glass: rgba(15, 22, 42, 0.65);
            --bg-glass-hover: rgba(23, 32, 60, 0.8);
            --border-glass: rgba(255, 255, 255, 0.08);
            --border-glass-hover: rgba(255, 255, 255, 0.16);
            --accent-neon: #00f2fe;
            --accent-glow: rgba(0, 242, 254, 0.25);
            --accent-purple: #9b51e0;
            --accent-purple-glow: rgba(155, 81, 224, 0.25);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-x: hidden;
            background-image: 
                radial-gradient(circle at 15% 15%, rgba(155, 81, 224, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 85% 85%, rgba(0, 242, 254, 0.15) 0%, transparent 40%);
            background-attachment: fixed;
            padding: 24px;
        }

        .login-glow {
            position: absolute;
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, var(--accent-glow) 0%, transparent 70%);
            filter: blur(60px);
            z-index: 1;
            pointer-events: none;
        }

        /* Glassmorphism Card */
        .login-card {
            width: 100%;
            max-width: 460px;
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-glass);
            border-radius: 28px;
            padding: 48px 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
            z-index: 2;
            transition: all 0.4s ease;
            position: relative;
        }

        .login-card:hover {
            border-color: var(--border-glass-hover);
            box-shadow: 0 30px 60px -10px rgba(0, 242, 254, 0.1);
        }

        /* Header Area */
        .login-header {
            text-align: center;
            margin-bottom: 36px;
        }

        .logo-box {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #00f2fe 0%, #4facfe 100%);
            border-radius: 16px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
            box-shadow: 0 0 20px rgba(0, 242, 254, 0.4);
            transition: all 0.4s ease;
        }

        .logo-box i {
            font-size: 24px;
            color: #070913;
        }

        .login-card:hover .logo-box {
            transform: scale(1.05) rotate(5deg);
        }

        .brand-name {
            font-size: 28px;
            font-weight: 800;
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #00f2fe 0%, #9b51e0 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 8px;
        }

        .brand-subtitle {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.5;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 24px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
            letter-spacing: 0.5px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i.prefix-icon {
            position: absolute;
            left: 18px;
            color: rgba(255, 255, 255, 0.35);
            font-size: 15px;
            transition: color 0.3s ease;
            pointer-events: none;
        }

        .form-input {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-glass);
            border-radius: 14px;
            padding: 14px 18px 14px 48px;
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            transition: all 0.3s ease;
            width: 100%;
        }

        .form-input:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.06);
            border-color: var(--accent-neon);
            box-shadow: 0 0 15px rgba(0, 242, 254, 0.15);
        }

        .form-input:focus + i.prefix-icon {
            color: var(--accent-neon);
        }

        .form-input::placeholder {
            color: rgba(255, 255, 255, 0.2);
        }

        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: 18px;
            color: rgba(255, 255, 255, 0.35);
            cursor: pointer;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: var(--text-main);
        }

        /* Checkbox & Forgot Password */
        .flex-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            font-size: 13px;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            user-select: none;
            color: var(--text-muted);
            transition: color 0.3s ease;
        }

        .checkbox-container:hover {
            color: var(--text-main);
        }

        .checkbox-container input {
            display: none;
        }

        .custom-checkmark {
            width: 18px;
            height: 18px;
            border: 1px solid var(--border-glass);
            border-radius: 6px;
            background: rgba(255,255,255,0.03);
            display: inline-flex;
            justify-content: center;
            align-items: center;
            transition: all 0.3s ease;
        }

        .checkbox-container input:checked + .custom-checkmark {
            background: var(--accent-neon);
            border-color: var(--accent-neon);
            color: #070913;
        }

        .custom-checkmark i {
            font-size: 10px;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .checkbox-container input:checked + .custom-checkmark i {
            opacity: 1;
        }

        .forgot-link {
            color: var(--accent-neon);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .forgot-link:hover {
            color: #4facfe;
            text-shadow: 0 0 10px rgba(0, 242, 254, 0.3);
        }

        /* Submit Button */
        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #00f2fe 0%, #4facfe 100%);
            color: #070913;
            border: none;
            padding: 14px;
            border-radius: 14px;
            font-weight: 700;
            font-family: 'Outfit', sans-serif;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 0 20px rgba(0, 242, 254, 0.25);
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-bottom: 24px;
        }

        .btn-submit:hover {
            filter: brightness(1.1);
            box-shadow: 0 0 30px rgba(0, 242, 254, 0.4);
            transform: translateY(-2px);
        }

        /* Error Banner */
        .error-banner {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #ef4444;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Demo Admin Box */
        .demo-box {
            background: rgba(155, 81, 224, 0.05);
            border: 1px solid rgba(155, 81, 224, 0.15);
            border-radius: 14px;
            padding: 14px 18px;
            font-size: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .demo-box:hover {
            background: rgba(155, 81, 224, 0.1);
            border-color: var(--accent-purple);
            transform: scale(1.02);
        }

        .demo-title {
            color: var(--accent-purple);
            font-weight: 700;
            margin-bottom: 4px;
            font-family: 'Outfit', sans-serif;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .demo-credentials {
            color: var(--text-muted);
            line-height: 1.6;
        }

        .demo-credentials strong {
            color: var(--text-main);
        }

        /* Back to Home Link */
        .back-home {
            display: block;
            text-align: center;
            margin-top: 30px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 13px;
            transition: color 0.3s ease;
        }

        .back-home:hover {
            color: var(--text-main);
        }

        .back-home i {
            margin-right: 6px;
            transition: transform 0.3s ease;
        }

        .back-home:hover i {
            transform: translateX(-4px);
        }
    </style>
</head>
<body>

    <div class="login-glow"></div>

    <div class="login-card">
        
        <!-- Header -->
        <div class="login-header">
            <div class="logo-box">
                <i class="fa-solid fa-lock"></i>
            </div>
            <h2 class="brand-name">DriveGo</h2>
            <p class="brand-subtitle">Silakan masuk menggunakan email terdaftar untuk mengakses sistem administrasi.</p>
        </div>

        <!-- Validation Error Banner -->
        @if ($errors->any())
            <div class="error-banner">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <!-- Login Form -->
        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <!-- Email Input -->
            <div class="form-group">
                <label for="email">Alamat Email</label>
                <div class="input-wrapper">
                    <input type="email" name="email" id="email" class="form-input" placeholder="admin@DriveGo.com" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    <i class="fa-solid fa-envelope prefix-icon"></i>
                </div>
            </div>

            <!-- Password Input -->
            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <div class="input-wrapper">
                    <input type="password" name="password" id="password" class="form-input" placeholder="Masukkan kata sandi" required autocomplete="current-password">
                    <i class="fa-solid fa-key prefix-icon"></i>
                    <i class="fa-solid fa-eye password-toggle" id="togglePasswordIcon" onclick="togglePasswordVisibility()"></i>
                </div>
            </div>

            <!-- Remeber & Forgot -->
            <div class="flex-options">
                <label class="checkbox-container" onclick="toggleCheckbox()">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span class="custom-checkmark"><i class="fa-solid fa-check"></i></span>
                    <span>Ingat Saya</span>
                </label>
                <a href="#" class="forgot-link" onclick="alert('Silakan hubungi Super Admin/Developer untuk mereset kata sandi Anda.')">Lupa Password?</a>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-arrow-right-to-bracket"></i> Masuk ke Dashboard
            </button>

            <!-- Test Credentials Quick Fill Box -->
            <div class="demo-box" onclick="quickFillDemo()">
                <div class="demo-title">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> Akun Demo Admin
                </div>
                <div class="demo-credentials">
                    Klik kotak ini untuk mengisi otomatis:<br>
                    Email: <strong>admin@DriveGo.com</strong><br>
                    Password: <strong>admin123</strong>
                </div>
            </div>
        </form>

        <!-- Redirect to Register -->
        <div style="text-align: center; font-size: 13px; color: var(--text-muted); margin-top: 20px;">
            Belum memiliki akun? <a href="{{ route('register') }}" class="forgot-link">Daftar Sekarang</a>
        </div>

        <!-- Back Link -->
        <a href="{{ route('welcome') }}" class="back-home">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Halaman Utama
        </a>

    </div>

    <!-- Password visibility toggle script & quick fill -->
    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('togglePasswordIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        function toggleCheckbox() {
            const checkbox = document.getElementById('remember');
            checkbox.checked = !checkbox.checked;
        }

        function quickFillDemo() {
            document.getElementById('email').value = 'admin@DriveGo.com';
            document.getElementById('password').value = 'admin123';
            
            // Add scale animation effect on click
            const card = document.querySelector('.login-card');
            card.style.transform = 'scale(1.01)';
            setTimeout(() => {
                card.style.transform = 'scale(1)';
            }, 150);
        }
    </script>
</body>
</html>
