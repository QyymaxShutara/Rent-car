<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelanggan - DriveGo Admin</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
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
            --accent-glow: rgba(0, 242, 254, 0.3);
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
            background-image: 
                radial-gradient(circle at 5% 5%, rgba(155, 81, 224, 0.08) 0%, transparent 35%),
                radial-gradient(circle at 95% 95%, rgba(0, 242, 254, 0.08) 0%, transparent 35%);
            background-attachment: fixed;
            padding-bottom: 60px;
        }

        .glass-panel {
            background: var(--bg-glass);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-glass);
            border-radius: 20px;
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Top Bar Navigation */
        .dash-nav {
            height: 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-glass);
            margin-bottom: 40px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 22px;
            font-weight: 800;
            text-decoration: none;
            color: var(--text-main);
            background: linear-gradient(135deg, #00f2fe 0%, #4facfe 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-family: 'Outfit', sans-serif;
        }

        .logo i {
            -webkit-text-fill-color: initial;
            background: linear-gradient(135deg, #00f2fe 0%, #4facfe 100%);
            border-radius: 6px;
            padding: 5px;
            color: var(--bg-primary);
            font-size: 16px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .nav-link {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--text-main);
            background: rgba(255, 255, 255, 0.05);
        }

        .nav-link.active {
            border: 1px solid var(--border-glass);
        }

        /* Page Headers */
        .page-header {
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-glass);
            color: var(--text-muted);
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            font-size: 16px;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--border-glass-hover);
            color: var(--text-main);
            transform: translateX(-2px);
        }

        .title-area h2 {
            font-size: 28px;
            font-weight: 800;
            font-family: 'Outfit', sans-serif;
        }

        .title-area p {
            font-size: 14px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Form Design */
        .form-card {
            padding: 40px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 32px;
        }

        .form-full {
            grid-column: span 2;
        }

        .form-group {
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

        .form-input {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-glass);
            border-radius: 12px;
            padding: 14px 18px;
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

        .form-input::placeholder {
            color: rgba(255,255,255,0.2);
        }

        .error-msg {
            color: #ef4444;
            font-size: 12px;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .btn-submit {
            background: linear-gradient(135deg, #00f2fe 0%, #4facfe 100%);
            color: #070913;
            border: none;
            padding: 14px 30px;
            border-radius: 12px;
            font-weight: 700;
            font-family: 'Outfit', sans-serif;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 0 20px rgba(0, 242, 254, 0.25);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-submit:hover {
            box-shadow: 0 0 30px rgba(0, 242, 254, 0.4);
            transform: translateY(-2px);
            filter: brightness(1.1);
        }

        .form-actions {
            border-top: 1px solid var(--border-glass);
            padding-top: 24px;
            display: flex;
            justify-content: flex-end;
            gap: 16px;
        }

        .btn-cancel {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-glass);
            color: var(--text-muted);
            padding: 14px 30px;
            border-radius: 12px;
            font-weight: 600;
            font-family: 'Outfit', sans-serif;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-cancel:hover {
            background: rgba(255, 255, 255, 0.08);
            color: var(--text-main);
        }

        @media (max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            .form-full {
                grid-column: span 1;
            }
            .form-card {
                padding: 24px;
            }
        }
    </style>
</head>
<body>

    <!-- Nav Bar -->
    <div class="container">
        <header class="dash-nav">
            <a href="{{ route('welcome') }}" class="logo">
                <img src="{{ asset('logo.jpg') }}" alt="DriveGo Logo" style="height: 28px; width: auto; border-radius: 6px;">
                <span>DriveGo</span>
            </a>
            <div class="nav-links">
                <a href="{{ route('welcome') }}" class="nav-link"><i class="fa-solid fa-house"></i> Landing</a>
                <a href="{{ route('pelanggan.index') }}" class="nav-link active"><i class="fa-solid fa-users"></i> Pelanggan</a>
                <a href="{{ route('inventaris.index') }}" class="nav-link"><i class="fa-solid fa-boxes-stacked"></i> Inventaris</a>
                <a href="{{ route('transaksi.index') }}" class="nav-link"><i class="fa-solid fa-receipt"></i> Transaksi</a>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="nav-link" style="background: none; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; font-family: inherit;"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button>
                </form>
            </div>
        </header>
    </div>

    <!-- Main Content -->
    <main class="container">
        
        <div class="page-header">
            <a href="{{ route('pelanggan.index') }}" class="btn-back" title="Kembali ke Daftar">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div class="title-area">
                <h2>Tambah Pelanggan</h2>
                <p>Daftarkan profil customer DriveGo baru</p>
            </div>
        </div>

        <div class="form-card glass-panel">
            <form action="{{ route('pelanggan.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" class="form-input" placeholder="Masukkan nama lengkap sesuai KTP" value="{{ old('nama') }}" required>
                        @error('nama')
                            <div class="error-msg"><i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <input type="email" name="email" id="email" class="form-input" placeholder="contoh@email.com" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="error-msg"><i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Kata Sandi (Password)</label>
                        <input type="password" name="password" id="password" class="form-input" placeholder="Min. 6 Karakter" required>
                        @error('password')
                            <div class="error-msg"><i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="KTP">Nomor KTP (NIK)</label>
                        <input type="text" name="KTP" id="KTP" class="form-input" placeholder="16 digit nomor NIK" value="{{ old('KTP') }}" required minlength="16" maxlength="16">
                        @error('KTP')
                            <div class="error-msg"><i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nomor_telepon">Nomor WhatsApp / Telepon</label>
                        <input type="text" name="nomor_telepon" id="nomor_telepon" class="form-input" placeholder="08xxxxxxxxxx" value="{{ old('nomor_telepon') }}" required>
                        @error('nomor_telepon')
                            <div class="error-msg"><i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group form-full">
                        <label for="alamat">Alamat Lengkap</label>
                        <input type="text" name="alamat" id="alamat" class="form-input" placeholder="Nama jalan, RT/RW, Kecamatan, Kota, Provinsi" value="{{ old('alamat') }}" required>
                        @error('alamat')
                            <div class="error-msg"><i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="form-actions">
                    <a href="{{ route('pelanggan.index') }}" class="btn-cancel">Batal</a>
                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-user-plus"></i> Simpan Profil Pelanggan
                    </button>
                </div>
            </form>
        </div>

    </main>

</body>
</html>
