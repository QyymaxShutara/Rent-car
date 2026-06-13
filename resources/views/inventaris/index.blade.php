<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Inventaris - DriveGo Admin</title>
    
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
            --accent-gold: #f2c94c;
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

        .nav-link:hover, .nav-link.active {
            color: var(--text-main);
            background: rgba(255, 255, 255, 0.05);
        }

        .nav-link.active {
            border: 1px solid var(--border-glass);
        }

        /* Page Headers */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .title-area h2 {
            font-size: 28px;
            font-weight: 800;
            font-family: 'Outfit', sans-serif;
        }

        .title-area p {
            font-size: 14px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .btn-add {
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
        }

        .btn-add:hover {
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

        /* Table design */
        .table-card {
            padding: 24px;
            overflow-x: auto;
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
            padding: 16px;
            border-bottom: 1px solid var(--border-glass);
        }

        .custom-table td {
            padding: 18px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            color: rgba(255, 255, 255, 0.9);
        }

        .custom-table tr:last-child td {
            border-bottom: none;
        }

        .custom-table tr:hover td {
            background: rgba(255, 255, 255, 0.01);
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
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .status-badge.available {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }

        .status-badge.rented {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .condition-badge {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-glass);
            color: rgba(255, 255, 255, 0.8);
            padding: 6px 12px;
            border-radius: 100px;
            font-size: 11px;
            font-weight: 600;
            width: fit-content;
        }

        .action-btns {
            display: flex;
            gap: 10px;
        }

        .btn-action {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid var(--border-glass);
            display: inline-flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-edit {
            background: rgba(242, 201, 76, 0.1);
            color: #f2c94c;
            border-color: rgba(242, 201, 76, 0.2);
        }

        .btn-edit:hover {
            background: #f2c94c;
            color: #000;
            box-shadow: 0 0 15px rgba(242, 201, 76, 0.3);
            transform: scale(1.05);
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border-color: rgba(239, 68, 68, 0.2);
        }

        .btn-delete:hover {
            background: #ef4444;
            color: #fff;
            box-shadow: 0 0 15px rgba(239, 68, 68, 0.3);
            transform: scale(1.05);
        }

        /* Empty state styling */
        .empty-state {
            text-align: center;
            padding: 60px 40px;
        }

        .empty-icon {
            font-size: 48px;
            color: var(--text-muted);
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .empty-desc {
            font-size: 14px;
            color: var(--text-muted);
            max-width: 400px;
            margin: 0 auto 24px auto;
            line-height: 1.6;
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
                <a href="{{ route('pelanggan.index') }}" class="nav-link"><i class="fa-solid fa-users"></i> Pelanggan</a>
                <a href="{{ route('inventaris.index') }}" class="nav-link active"><i class="fa-solid fa-boxes-stacked"></i> Inventaris</a>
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
        
        <!-- Flash Message -->
        @if(session('success'))
            <div class="alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="page-header">
            <div class="title-area">
                <h2>Inventaris Unit</h2>
                <p>Manajemen data unit iPhone yang disewakan</p>
            </div>
            <a href="{{ route('inventaris.create') }}" class="btn-add">
                <i class="fa-solid fa-plus"></i> Tambah Unit
            </a>
        </div>

        <div class="table-card glass-panel">
            @if($inventaris->isNotEmpty())
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th>Seri iPhone</th>
                            <th>Ketersediaan</th>
                            <th>Kondisi Barang</th>
                            <th style="width: 100px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inventaris as $item)
                            <tr>
                                <td style="font-family: monospace; color: var(--accent-neon); font-weight: 600;">
                                    #INV-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}
                                </td>
                                <td style="font-weight: 600;">
                                    <i class="fa-solid fa-mobile-screen-button" style="margin-right: 8px; color: var(--accent-neon);"></i>
                                    {{ $item->{'jenis Iphone'} ?? $item->jenis_iphone }}
                                </td>
                                <td>
                                    @php $status = strtolower($item->ketersediaan); @endphp
                                    @if($status == 'tersedia')
                                        <span class="status-badge available"><i class="fa-solid fa-circle-check"></i> Tersedia</span>
                                    @else
                                        <span class="status-badge rented"><i class="fa-solid fa-circle-xmark"></i> Disewa</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="condition-badge">{{ $item->{'kondisi barang'} ?? $item->kondisi_barang }}</span>
                                </td>
                                <td style="text-align: center;">
                                    <div class="action-btns">
                                        <a href="{{ route('inventaris.edit', $item->id) }}" class="btn-action btn-edit" title="Edit Unit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        
                                        <form action="{{ route('inventaris.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus unit inventaris ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action btn-delete" title="Hapus Unit">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <i class="fa-solid fa-boxes-packing empty-icon"></i>
                    <h3 class="empty-title font-outfit">Belum Ada Inventaris</h3>
                    <p class="empty-desc">Data inventaris barang sewaan DriveGo masih kosong. Daftarkan unit iPhone sewaan Anda sekarang.</p>
                    <a href="{{ route('inventaris.create') }}" class="btn-add">
                        <i class="fa-solid fa-plus"></i> Tambah Unit Pertama
                    </a>
                </div>
            @endif
        </div>

    </main>

</body>
</html>
