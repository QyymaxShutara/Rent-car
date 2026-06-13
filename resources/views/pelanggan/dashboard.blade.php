<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Pelanggan - DriveGo</title>
    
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
            --accent-purple: #9b51e0;
            --accent-purple-glow: rgba(155, 81, 224, 0.3);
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
            border-radius: 24px;
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
            transition: all 0.3s ease;
        }

        .glass-panel:hover {
            border-color: var(--border-glass-hover);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Top Bar Dashboard Navigation */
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

        .nav-link:hover {
            color: var(--text-main);
            background: rgba(255, 255, 255, 0.05);
        }

        /* Welcome Banner */
        .welcome-banner {
            padding: 32px 40px;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .welcome-banner-glow {
            position: absolute;
            right: -50px;
            top: -50px;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, var(--accent-purple-glow) 0%, transparent 70%);
            filter: blur(30px);
            z-index: 1;
        }

        .welcome-text {
            z-index: 2;
        }

        .welcome-text h2 {
            font-size: 32px;
            font-weight: 800;
            font-family: 'Outfit', sans-serif;
            margin-bottom: 6px;
        }

        .welcome-text p {
            color: var(--text-muted);
            font-size: 15px;
        }

        .btn-rent-another {
            background: linear-gradient(135deg, #00f2fe 0%, #4facfe 100%);
            color: #070913;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-family: 'Outfit', sans-serif;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 0 20px rgba(0, 242, 254, 0.25);
            transition: all 0.3s ease;
            z-index: 2;
        }

        .btn-rent-another:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 30px rgba(0, 242, 254, 0.4);
            filter: brightness(1.1);
        }

        /* Success alerts */
        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.2);
            color: #22c55e;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 500;
        }

        /* Dashboard Grid Layout */
        .dash-grid {
            display: grid;
            grid-template-columns: 0.8fr 1.2fr;
            gap: 30px;
        }

        /* Profile details card */
        .profile-card {
            padding: 32px;
            height: fit-content;
        }

        .profile-header {
            border-bottom: 1px solid var(--border-glass);
            padding-bottom: 20px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .profile-avatar {
            width: 50px;
            height: 50px;
            background: rgba(0, 242, 254, 0.1);
            border: 1px solid var(--accent-neon);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
            color: var(--accent-neon);
            font-weight: 700;
        }

        .profile-meta h3 {
            font-family: 'Outfit', sans-serif;
            font-size: 18px;
            font-weight: 700;
        }

        .profile-meta span {
            font-size: 12px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .profile-details {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .detail-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-value {
            font-size: 14px;
            color: var(--text-main);
            font-weight: 500;
        }

        .detail-value.monospace {
            font-family: monospace;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-glass);
            padding: 4px 8px;
            border-radius: 6px;
            width: fit-content;
            color: var(--text-muted);
        }

        /* Rental Table Details */
        .rentals-card {
            padding: 32px;
        }

        .rentals-header {
            border-bottom: 1px solid var(--border-glass);
            padding-bottom: 20px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .rentals-header h3 {
            font-family: 'Outfit', sans-serif;
            font-size: 20px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .rentals-header h3 i {
            color: var(--accent-neon);
        }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }

        .custom-table th {
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-glass);
        }

        .custom-table td {
            padding: 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            color: rgba(255, 255, 255, 0.9);
        }

        .custom-table tr:last-child td {
            border-bottom: none;
        }

        /* Status badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 100px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-paid {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }

        .status-unpaid {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .status-installment {
            background: rgba(242, 201, 76, 0.1);
            color: #f2c94c;
            border: 1px solid rgba(242, 201, 76, 0.2);
        }

        /* Empty state styling */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
        }

        .empty-icon {
            font-size: 40px;
            color: var(--text-muted);
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .empty-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .empty-desc {
            font-size: 13px;
            color: var(--text-muted);
            max-width: 300px;
            margin: 0 auto 20px auto;
            line-height: 1.6;
        }

        @media (max-width: 968px) {
            .dash-grid {
                grid-template-columns: 1fr;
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
                <a href="{{ route('welcome') }}" class="nav-link"><i class="fa-solid fa-house"></i> Halaman Utama</a>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="nav-link" style="background: none; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; font-family: inherit;"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button>
                </form>
            </div>
        </header>
    </div>

    <!-- Main Content -->
    <main class="container">
        
        <!-- Flash Message -->
        @if(session('success'))
            <div class="alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Welcome Banner -->
        <div class="welcome-banner glass-panel">
            <div class="welcome-banner-glow"></div>
            <div class="welcome-text">
                <h2>Selamat datang kembali, {{ $customerNama }}! 👋</h2>
                <p>Pantau status pengajuan sewa, jadwal sewa, dan tagihan invoice sewa iPhone Anda.</p>
            </div>
            <a href="{{ route('welcome') }}#katalog" class="btn-rent-another">
                <i class="fa-solid fa-plus"></i> Sewa Unit Baru
            </a>
        </div>

        <div class="dash-grid">
            
            <!-- Profile Details Card (Left) -->
            <div class="profile-card glass-panel">
                <div class="profile-header">
                    <div class="profile-avatar">
                        {{ strtoupper(substr($customerNama, 0, 1)) }}
                    </div>
                    <div class="profile-meta">
                        <h3>{{ $customerNama }}</h3>
                        <span>Profil Customer</span>
                    </div>
                </div>

                @if($customer)
                    <div class="profile-details">
                        <div class="detail-item">
                            <div class="detail-label">Nomor KTP (NIK)</div>
                            <div class="detail-value monospace">{{ $customer->KTP }}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Alamat Email</div>
                            <div class="detail-value">{{ $customer->email }}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Nomor WhatsApp</div>
                            <div class="detail-value">{{ $customer->{'nomor telepon'} ?? $customer->nomor_telepon }}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Alamat Pengiriman</div>
                            <div class="detail-value">{{ $customer->alamat }}</div>
                        </div>
                    </div>
                @else
                    <p style="color: var(--text-muted); font-size: 14px;">Profil tidak tersedia.</p>
                @endif
            </div>

            <!-- Active Rentals Card (Right) -->
            <div class="rentals-card glass-panel">
                <div class="rentals-header">
                    <h3><i class="fa-solid fa-receipt"></i> Status Persewaan Anda</h3>
                </div>

                @if($transaksi->isNotEmpty())
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>ID Transaksi</th>
                                <th>Perangkat</th>
                                <th>Mulai Sewa</th>
                                <th>Durasi</th>
                                <th style="text-align: center;">Status Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi as $trx)
                                <tr>
                                    <td style="font-family: monospace; color: var(--accent-neon); font-weight: 600;">
                                        #TRX-{{ str_pad($trx->id, 4, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td style="font-weight: 600;">
                                        <i class="fa-solid fa-mobile-screen" style="color: var(--accent-neon); margin-right: 8px;"></i>
                                        {{ $trx->jenis_iphone ?? $trx->{'seri Iphone'} ?? $trx->seri_iphone ?? 'iPhone Unit' }}
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($trx->{'tanggal sewa'} ?? $trx->tanggal_sewa)->translatedFormat('d F Y') }}
                                    </td>
                                    <td>{{ $trx->{'durasi sewa'} ?? $trx->durasi_sewa }}</td>
                                    <td style="text-align: center;">
                                        @php 
                                            $payment = strtolower($trx->pembayaran);
                                        @endphp
                                        @if($payment == 'lunas')
                                            <span class="status-badge status-paid"><i class="fa-solid fa-circle-check"></i> Lunas</span>
                                        @elseif($payment == 'menyicil')
                                            <span class="status-badge status-installment"><i class="fa-solid fa-clock"></i> Menyicil</span>
                                        @else
                                            <span class="status-badge status-unpaid"><i class="fa-solid fa-circle-exclamation"></i> Belum Lunas</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        <i class="fa-solid fa-circle-info empty-icon"></i>
                        <h4 class="empty-title font-outfit">Belum Ada Transaksi Sewa</h4>
                        <p class="empty-desc">Anda belum memiliki riwayat persewaan iPhone yang aktif saat ini. Mulai sewa iPhone impian Anda sekarang!</p>
                        <a href="{{ route('welcome') }}#katalog" class="btn-rent-another" style="padding: 10px 20px; font-size: 13px;">
                            <i class="fa-solid fa-circle-play"></i> Sewa Sekarang
                        </a>
                    </div>
                @endif
            </div>

        </div>

    </main>

</body>
</html>
