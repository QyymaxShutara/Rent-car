<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Daftar akun DriveGo baru untuk mengelola penyewaan iPhone premium.">
    <title>Daftar Akun Baru - DriveGo</title>
    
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

        .register-glow {
            position: absolute;
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, var(--accent-glow) 0%, transparent 70%);
            filter: blur(60px);
            z-index: 1;
            pointer-events: none;
        }

        /* Glassmorphism Card */
        .register-card {
            width: 100%;
            max-width: 480px;
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-glass);
            border-radius: 28px;
            padding: 44px 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
            z-index: 2;
            transition: all 0.4s ease;
            position: relative;
        }

        .register-card:hover {
            border-color: var(--border-glass-hover);
            box-shadow: 0 30px 60px -10px rgba(0, 242, 254, 0.1);
        }

        /* Header Area */
        .register-header {
            text-align: center;
            margin-bottom: 32px;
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

        .register-card:hover .logo-box {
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
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            gap: 6px;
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
            margin-top: 10px;
            margin-bottom: 24px;
        }

        .btn-submit:hover {
            filter: brightness(1.1);
            box-shadow: 0 0 30px rgba(0, 242, 254, 0.4);
            transform: translateY(-2px);
        }

        /* Error Message Input */
        .error-msg {
            color: #ef4444;
            font-size: 12px;
            margin-top: 4px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Account Options Link */
        .option-footer {
            text-align: center;
            font-size: 13px;
            color: var(--text-muted);
        }

        .option-link {
            color: var(--accent-neon);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .option-link:hover {
            color: #4facfe;
            text-shadow: 0 0 10px rgba(0, 242, 254, 0.3);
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

        .back-home i {
            margin-right: 6px;
            transition: transform 0.3s ease;
        }

        .back-home:hover i {
            transform: translateX(-4px);
        }

        .back-home:hover {
            color: var(--text-main);
        }
    </style>
</head>
<body>

    <div class="register-glow"></div>

    <div class="register-card">
        
        <!-- Header -->
        <div class="register-header">
            <div class="logo-box">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h2 class="brand-name">DriveGo</h2>
            <p class="brand-subtitle">Daftarkan akun admin baru untuk mengelola sistem rental iPhone premium.</p>
        </div>

        <!-- Registration Form -->
        <form action="{{ route('register.post') }}" method="POST">
            @csrf

            <!-- Name Input -->
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <div class="input-wrapper">
                    <input type="text" name="name" id="name" class="form-input" placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required autocomplete="name" autofocus>
                    <i class="fa-solid fa-user prefix-icon"></i>
                </div>
                @error('name')
                    <div class="error-msg"><i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}</div>
                @enderror
            </div>

            <!-- Email Input -->
            <div class="form-group">
                <label for="email">Alamat Email</label>
                <div class="input-wrapper">
                    <input type="email" name="email" id="email" class="form-input" placeholder="contoh@email.com" value="{{ old('email') }}" required autocomplete="email">
                    <i class="fa-solid fa-envelope prefix-icon"></i>
                </div>
                @error('email')
                    <div class="error-msg"><i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}</div>
                @enderror
            </div>

            <!-- Password Input -->
            <div class="form-group">
                <label for="password">Kata Sandi (Password)</label>
                <div class="input-wrapper">
                    <input type="password" name="password" id="password" class="form-input" placeholder="Minimal 6 karakter" required autocomplete="new-password">
                    <i class="fa-solid fa-lock prefix-icon"></i>
                    <i class="fa-solid fa-eye password-toggle" id="togglePasswordIcon" onclick="togglePasswordVisibility('password', 'togglePasswordIcon')"></i>
                </div>
                @error('password')
                    <div class="error-msg"><i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}</div>
                @enderror
            </div>

            <!-- Password Confirmation -->
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                <div class="input-wrapper">
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-input" placeholder="Ulangi kata sandi" required autocomplete="new-password">
                    <i class="fa-solid fa-key prefix-icon"></i>
                    <i class="fa-solid fa-eye password-toggle" id="toggleConfirmIcon" onclick="togglePasswordVisibility('password_confirmation', 'toggleConfirmIcon')"></i>
                </div>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-circle-check"></i> Daftar Akun Baru
            </button>

            <!-- Redirect to Login -->
            <div class="option-footer">
                Sudah memiliki akun? <a href="{{ route('login') }}" class="option-link">Masuk Sekarang</a>
            </div>
        </form>

        <!-- Back Link -->
        <a href="{{ route('welcome') }}" class="back-home">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Halaman Utama
        </a>

    </div>

    <!-- Password visibility toggle script -->
    <script>
        function togglePasswordVisibility(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = document.getElementById(iconId);
            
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
    </script>
</body>
</html>
