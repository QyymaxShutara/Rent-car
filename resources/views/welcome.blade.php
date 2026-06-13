<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DriveGo - Layanan Sewa Mobil Premium Terpercaya. Sewa Toyota Avanza, Honda Civic, Pajero Sport, dan lainnya dengan harga terjangkau, syarat mudah, dan pengiriman cepat.">
    <title>DriveGo - Sewa Mobil Premium Terpercaya</title>
    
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
            --accent-glow: rgba(0, 242, 254, 0.3);
            --accent-purple: #9b51e0;
            --accent-purple-glow: rgba(155, 81, 224, 0.3);
            --accent-gold: #f2c94c;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --success-glow: rgba(34, 197, 94, 0.3);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-main);
            overflow-x: hidden;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(155, 81, 224, 0.12) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(0, 242, 254, 0.12) 0%, transparent 40%);
            background-attachment: fixed;
        }

        h1, h2, h3, h4, .font-outfit {
            font-family: 'Outfit', sans-serif;
        }

        /* custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-primary);
        }
        ::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #334155;
        }

        /* Glassmorphism utility */
        .glass-panel {
            background: var(--bg-glass);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-glass);
            border-radius: 20px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .glass-panel:hover {
            border-color: var(--border-glass-hover);
            box-shadow: 0 12px 40px -10px rgba(0, 0, 0, 0.5);
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Navigation */
        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            background: rgba(7, 9, 19, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-glass);
            transition: all 0.3s ease;
        }

        header.scrolled {
            padding: 8px 0;
            background: rgba(7, 9, 19, 0.9);
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
        }

        .nav-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 80px;
            transition: height 0.3s ease;
        }

        header.scrolled .nav-wrapper {
            height: 64px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: 800;
            text-decoration: none;
            color: var(--text-main);
            background: linear-gradient(135deg, #00f2fe 0%, #4facfe 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }

        .logo i {
            -webkit-text-fill-color: initial;
            background: linear-gradient(135deg, #00f2fe 0%, #4facfe 100%);
            border-radius: 8px;
            padding: 6px;
            color: var(--bg-primary);
            font-size: 18px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
            list-style: none;
        }

        .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            transition: color 0.3s ease;
            position: relative;
        }

        .nav-links a:hover, .nav-links a.active {
            color: var(--text-main);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent-neon);
            box-shadow: 0 0 10px var(--accent-neon);
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after, .nav-links a.active::after {
            width: 100%;
        }

        .btn-rent-now {
            background: linear-gradient(135deg, #00f2fe 0%, #4facfe 100%);
            color: #070913;
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            font-family: 'Outfit', sans-serif;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 0 20px rgba(0, 242, 254, 0.3);
        }

        .btn-rent-now:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 30px rgba(0, 242, 254, 0.5);
            filter: brightness(1.1);
        }

        /* Hero Section */
        .hero {
            padding: 160px 0 100px 0;
            position: relative;
            overflow: hidden;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 40px;
            align-items: center;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(0, 242, 254, 0.08);
            border: 1px solid rgba(0, 242, 254, 0.2);
            padding: 8px 16px;
            border-radius: 100px;
            color: var(--accent-neon);
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 24px;
            animation: pulseGlow 3s infinite alternate;
        }

        @keyframes pulseGlow {
            0% { box-shadow: 0 0 10px rgba(0, 242, 254, 0.05); }
            100% { box-shadow: 0 0 25px rgba(0, 242, 254, 0.2); }
        }

        .hero-title {
            font-size: 54px;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -1.5px;
            margin-bottom: 20px;
        }

        .hero-title span {
            background: linear-gradient(135deg, #00f2fe 0%, #9b51e0 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-desc {
            font-size: 17px;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 36px;
            max-width: 520px;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 48px;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-glass);
            color: var(--text-main);
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 600;
            font-family: 'Outfit', sans-serif;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--border-glass-hover);
            transform: translateY(-2px);
        }

        .hero-stats {
            display: flex;
            align-items: center;
            gap: 40px;
            border-top: 1px solid var(--border-glass);
            padding-top: 32px;
        }

        .stat-item h3 {
            font-size: 32px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 4px;
            background: linear-gradient(135deg, #fff 0%, #94a3b8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-item p {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* 3D Showcase iPhone */
        .showcase-wrapper {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .showcase-glow {
            position: absolute;
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, var(--accent-glow) 0%, transparent 70%);
            filter: blur(40px);
            z-index: 1;
            transition: background 0.8s ease;
        }

        .iphone-3d {
            width: 250px;
            height: 500px;
            border-radius: 44px;
            background: #1c1c1e;
            border: 8px solid #3a3a3c;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
            position: relative;
            z-index: 2;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 16px;
            transition: all 0.5s ease;
        }

        .iphone-3d::before {
            content: '';
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            width: 90px;
            height: 25px;
            background: #000;
            border-radius: 20px;
            z-index: 10;
            box-shadow: inset 0 0 4px rgba(255,255,255,0.2);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Screen Reflection */
        .iphone-3d::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.08) 0%, rgba(255,255,255,0) 50%);
            pointer-events: none;
            z-index: 5;
        }

        .iphone-screen {
            flex-grow: 1;
            border-radius: 32px;
            background: linear-gradient(180deg, #12131C 0%, #050609 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px 16px 16px 16px;
            position: relative;
            overflow: hidden;
        }

        .screen-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            font-weight: 600;
            color: rgba(255,255,255,0.6);
            z-index: 6;
        }

        .screen-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            flex-grow: 1;
            z-index: 6;
            margin-top: 20px;
        }

        .screen-title {
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--accent-neon);
            font-weight: 700;
            margin-bottom: 8px;
        }

        .screen-model-name {
            font-size: 26px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 12px;
        }

        .screen-badge {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 4px 10px;
            border-radius: 100px;
            font-size: 10px;
            font-weight: 500;
            color: #fff;
        }

        .screen-price {
            margin-top: 15px;
            background: rgba(0, 242, 254, 0.08);
            border: 1px solid rgba(0, 242, 254, 0.2);
            padding: 6px 12px;
            border-radius: 8px;
            font-family: 'Outfit', sans-serif;
        }

        .screen-price-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
        }

        .screen-price-val {
            font-size: 16px;
            font-weight: 700;
            color: var(--accent-neon);
        }

        .screen-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 6;
        }

        .screen-btn {
            background: #fff;
            color: #000;
            border: none;
            width: 100%;
            padding: 10px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 12px;
            font-family: 'Outfit', sans-serif;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(255,255,255,0.25);
            text-align: center;
        }

        /* Dynamic Showcase Control */
        .showcase-control {
            position: absolute;
            bottom: -30px;
            display: flex;
            gap: 12px;
            z-index: 10;
        }

        .color-dot {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .color-dot.active {
            border-color: #fff;
            transform: scale(1.25);
        }

        .dot-titanium { background-color: #8E8E93; }
        .dot-blue { background-color: #2F5070; }
        .dot-purple { background-color: #5C4E6B; }
        .dot-gold { background-color: #E5C158; }

        /* Section Header */
        .section-header {
            text-align: center;
            margin-bottom: 60px;
            position: relative;
        }

        .section-title-badge {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--accent-neon);
            font-weight: 700;
            margin-bottom: 12px;
            display: block;
        }

        .section-title {
            font-size: 40px;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 16px;
        }

        .section-subtitle {
            font-size: 16px;
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Catalog Section */
        .catalog {
            padding: 100px 0;
            border-top: 1px solid var(--border-glass);
            background: linear-gradient(180deg, rgba(7, 9, 19, 0) 0%, rgba(15, 19, 42, 0.4) 50%, rgba(7, 9, 19, 0) 100%);
        }

        /* Filters */
        .catalog-filters {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-bottom: 48px;
            flex-wrap: wrap;
        }

        .filter-btn {
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--border-glass);
            color: var(--text-muted);
            padding: 10px 24px;
            border-radius: 100px;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-btn:hover {
            background: rgba(255,255,255,0.08);
            border-color: var(--border-glass-hover);
            color: var(--text-main);
        }

        .filter-btn.active {
            background: var(--accent-neon);
            border-color: var(--accent-neon);
            color: #070913;
            box-shadow: 0 0 20px rgba(0, 242, 254, 0.3);
        }

        /* Catalog Grid */
        .catalog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }

        .product-card {
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .card-glow-bg {
            position: absolute;
            top: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            filter: blur(40px);
            z-index: 1;
            opacity: 0.15;
            transition: opacity 0.5s ease;
        }

        .product-card:hover .card-glow-bg {
            opacity: 0.35;
        }

        .glow-titanium { background-color: #8E8E93; }
        .glow-blue { background-color: #00f2fe; }
        .glow-purple { background-color: #9b51e0; }
        .glow-gold { background-color: #f2c94c; }
        .glow-green { background-color: #22c55e; }
        .glow-red { background-color: #ef4444; }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
            z-index: 2;
        }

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
            box-shadow: 0 0 10px rgba(34, 197, 94, 0.1);
        }

        .status-badge.available i {
            animation: pulsePoint 1.5s infinite;
        }

        @keyframes pulsePoint {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.3); opacity: 0.5; }
            100% { transform: scale(1); opacity: 1; }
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
        }

        .card-body {
            margin-bottom: 24px;
            z-index: 2;
        }

        .product-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .product-specs {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 14px;
        }

        .product-specs li {
            font-size: 13px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .product-specs li i {
            color: var(--accent-neon);
            font-size: 12px;
            width: 14px;
        }

        .card-footer {
            border-top: 1px solid var(--border-glass);
            padding-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 2;
        }

        .price-wrapper {
            display: flex;
            flex-direction: column;
        }

        .price-label {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .price-value {
            font-size: 20px;
            font-weight: 800;
            color: var(--text-main);
            font-family: 'Outfit', sans-serif;
        }

        .price-value span {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
        }

        .btn-card-rent {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-glass);
            color: var(--text-main);
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'Outfit', sans-serif;
        }

        .btn-card-rent:hover {
            background: var(--accent-neon);
            color: #070913;
            border-color: var(--accent-neon);
            box-shadow: 0 0 15px rgba(0, 242, 254, 0.4);
            transform: translateY(-2px);
        }

        .btn-card-rent.disabled {
            background: rgba(255, 255, 255, 0.02);
            border-color: rgba(255, 255, 255, 0.05);
            color: rgba(255, 255, 255, 0.2);
            cursor: not-allowed;
            pointer-events: none;
        }

        /* How it Works Section */
        .steps-section {
            padding: 100px 0;
            border-top: 1px solid var(--border-glass);
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 30px;
        }

        .step-card {
            padding: 36px 28px;
            text-align: center;
            position: relative;
        }

        .step-num {
            position: absolute;
            top: 20px;
            right: 24px;
            font-size: 40px;
            font-weight: 900;
            color: rgba(255, 255, 255, 0.03);
            font-family: 'Outfit', sans-serif;
            line-height: 1;
        }

        .step-icon-box {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            background: rgba(0, 242, 254, 0.05);
            border: 1px solid rgba(0, 242, 254, 0.15);
            display: inline-flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 24px;
            transition: all 0.4s ease;
        }

        .step-card:hover .step-icon-box {
            transform: scale(1.1) rotate(5deg);
            background: rgba(0, 242, 254, 0.12);
            border-color: var(--accent-neon);
            box-shadow: 0 0 25px rgba(0, 242, 254, 0.2);
        }

        .step-icon-box i {
            font-size: 28px;
            color: var(--accent-neon);
        }

        .step-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 12px;
            color: var(--text-main);
        }

        .step-desc {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* Recent Transactions Section */
        .live-feed-section {
            padding: 100px 0;
            border-top: 1px solid var(--border-glass);
            background: linear-gradient(180deg, rgba(7, 9, 19, 0) 0%, rgba(155, 81, 224, 0.03) 100%);
        }

        .feed-wrapper {
            max-width: 800px;
            margin: 0 auto;
            padding: 24px;
        }

        .feed-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-glass);
            padding-bottom: 16px;
            margin-bottom: 20px;
        }

        .feed-pulse {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #22c55e;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .feed-pulse-dot {
            width: 8px;
            height: 8px;
            background-color: #22c55e;
            border-radius: 50%;
            box-shadow: 0 0 10px #22c55e;
            animation: pulsePoint 1.5s infinite;
        }

        .feed-container {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .feed-item {
            display: grid;
            grid-template-columns: 50px 1.5fr 1fr 1fr;
            align-items: center;
            padding: 16px 20px;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .feed-item:hover {
            background: rgba(255, 255, 255, 0.04);
            border-color: rgba(255, 255, 255, 0.08);
            transform: translateX(5px);
        }

        .feed-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(155, 81, 224, 0.15);
            color: var(--accent-purple);
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 700;
            font-size: 14px;
        }

        .feed-renter-name {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-main);
        }

        .feed-renter-meta {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .feed-iphone {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-main);
        }

        .feed-duration {
            font-size: 13px;
            color: var(--accent-neon);
            font-weight: 600;
        }

        .feed-status {
            text-align: right;
        }

        .feed-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 100px;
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

        /* Booking / Rental Modal & Form */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(7, 9, 19, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            z-index: 1000;
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            pointer-events: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 20px;
        }

        .modal-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }

        .modal-box {
            width: 100%;
            max-width: 650px;
            max-height: 90vh;
            overflow-y: auto;
            border-radius: 24px;
            transform: scale(0.9) translateY(30px);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            padding: 40px;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.8);
            position: relative;
        }

        .modal-overlay.active .modal-box {
            transform: scale(1) translateY(0);
        }

        .modal-close {
            position: absolute;
            top: 24px;
            right: 24px;
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border-glass);
            color: var(--text-muted);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: rgba(255,255,255,0.1);
            color: var(--text-main);
            transform: scale(1.05);
        }

        .modal-header {
            margin-bottom: 30px;
        }

        .modal-title {
            font-size: 28px;
            font-weight: 800;
            color: var(--text-main);
        }

        .modal-subtitle {
            font-size: 14px;
            color: var(--text-muted);
            margin-top: 6px;
        }

        /* Form styling */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 24px;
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
            padding: 12px 16px;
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
            color: rgba(255,255,255,0.25);
        }

        select.form-input {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
            padding-right: 40px;
        }

        .rental-summary-panel {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 14px;
            padding: 18px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .summary-left h4 {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-main);
        }

        .summary-left p {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .summary-right {
            text-align: right;
        }

        .summary-price-label {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        .summary-total {
            font-size: 24px;
            font-weight: 800;
            color: var(--accent-neon);
            font-family: 'Outfit', sans-serif;
        }

        .btn-submit-booking {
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
        }

        .btn-submit-booking:hover {
            filter: brightness(1.1);
            box-shadow: 0 0 30px rgba(0, 242, 254, 0.4);
            transform: translateY(-2px);
        }

        /* Fullscreen Success Confetti overlay */
        .success-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: #070913;
            z-index: 2000;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
            opacity: 1;
            transition: all 0.5s ease;
        }

        .success-card {
            max-width: 500px;
            padding: 40px;
        }

        .success-icon-box {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(34, 197, 94, 0.1);
            border: 2px solid #22c55e;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 30px auto;
            position: relative;
            box-shadow: 0 0 30px rgba(34, 197, 94, 0.25);
        }

        .success-icon-box i {
            font-size: 40px;
            color: #22c55e;
        }

        .success-title {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 16px;
        }

        .success-desc {
            font-size: 15px;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .simulated-panel {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 14px;
            padding: 18px 24px;
            text-align: left;
            margin-bottom: 30px;
        }

        .simulated-panel h5 {
            font-size: 13px;
            color: var(--accent-neon);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
        }

        .simulated-grid {
            display: grid;
            grid-template-columns: auto 1fr;
            row-gap: 8px;
            column-gap: 16px;
            font-size: 14px;
        }

        .simulated-label {
            color: var(--text-muted);
            font-weight: 500;
        }

        .simulated-val {
            color: var(--text-main);
            font-weight: 600;
        }

        .btn-success-close {
            background: linear-gradient(135deg, #22c55e 0%, #15803d 100%);
            color: #fff;
            border: none;
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: 700;
            font-family: 'Outfit', sans-serif;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 0 20px rgba(34, 197, 94, 0.3);
        }

        .btn-success-close:hover {
            box-shadow: 0 0 30px rgba(34, 197, 94, 0.5);
            filter: brightness(1.1);
        }

        /* Footer */
        footer {
            border-top: 1px solid var(--border-glass);
            background: #04050b;
            padding: 60px 0 30px 0;
            font-size: 14px;
            color: var(--text-muted);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-brand p {
            margin-top: 16px;
            line-height: 1.6;
            max-width: 320px;
        }

        .footer-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 20px;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-links a {
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--accent-neon);
        }

        .footer-bottom {
            border-top: 1px solid var(--border-glass);
            padding-top: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .social-links {
            display: flex;
            gap: 16px;
        }

        .social-link {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--border-glass);
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--text-muted);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background: var(--accent-neon);
            color: #070913;
            border-color: var(--accent-neon);
            transform: scale(1.1);
        }

        /* Responsive Layouts */
        @media (max-width: 968px) {
            .hero-grid {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 60px;
            }

            .hero-desc {
                margin: 0 auto 36px auto;
            }

            .hero-actions {
                justify-content: center;
            }

            .hero-stats {
                justify-content: center;
                gap: 30px;
            }

            .showcase-wrapper {
                margin-top: 20px;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }

        @media (max-width: 600px) {
            .hero-title {
                font-size: 38px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-full {
                grid-column: span 1;
            }

            .feed-item {
                grid-template-columns: 40px 1fr;
                gap: 12px;
            }

            .feed-iphone, .feed-status {
                grid-column: span 2;
                margin-top: 8px;
                text-align: left;
                padding-left: 52px;
            }

            .feed-status {
                text-align: right;
            }

            .modal-box {
                padding: 24px;
            }
        }
    </style>
</head>
<body>

    <!-- Header Navbar -->
    <header id="main-header">
        <div class="container">
            <div class="nav-wrapper">
                <a href="#" class="logo">
                    <img src="{{ asset('logo.jpg') }}" alt="DriveGo Logo" style="height: 28px; width: auto; border-radius: 6px;">
                    <span>DriveGo</span>
                </a>
                
                <ul class="nav-links">
                    <li><a href="#" class="active">Home</a></li>
                    <li><a href="#katalog">Katalog</a></li>
                    <li><a href="#cara-kerja">Cara Kerja</a></li>
                    <li><a href="#live-aktivitas">Aktivitas</a></li>
                    @if(Auth::check() || session('admin_logged_in'))
                        <li><a href="{{ route('pelanggan.index') }}"><i class="fa-solid fa-gauge-high"></i> Dashboard</a></li>
                    @else
                        <li><a href="{{ route('login') }}"><i class="fa-solid fa-lock"></i> Login</a></li>
                    @endif
                </ul>

                <div>
                    <a href="#katalog" class="btn-rent-now">
                        <i class="fa-solid fa-circle-play"></i> Sewa Sekarang
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Success Confirmation Overlay -->
    @if(session('success'))
        <div class="success-overlay" id="successOverlay">
            <div class="success-card glass-panel">
                <div class="success-icon-box">
                    <i class="fa-solid fa-check"></i>
                </div>
                <h3 class="success-title font-outfit">Transaksi Berhasil!</h3>
                <p class="success-desc">{{ session('success') }}</p>

                @if(session('simulated_booking'))
                    @php $sim = session('simulated_booking'); @endphp
                    <div class="simulated-panel">
                        <h5 class="font-outfit"><i class="fa-solid fa-receipt"></i> Detail Pesanan Anda</h5>
                        <div class="simulated-grid">
                            <div class="simulated-label">Penyewa:</div>
                            <div class="simulated-val">{{ $sim['nama'] }}</div>
                            <div class="simulated-label">iPhone:</div>
                            <div class="simulated-val">{{ $sim['jenis_iphone'] }}</div>
                            <div class="simulated-label">Tanggal Sewa:</div>
                            <div class="simulated-val">{{ \Carbon\Carbon::parse($sim['tanggal_sewa'])->translatedFormat('d F Y') }}</div>
                            <div class="simulated-label">Durasi Sewa:</div>
                            <div class="simulated-val">{{ $sim['durasi_sewa'] }} Hari</div>
                        </div>
                    </div>
                @endif

                <button class="btn-success-close" onclick="closeSuccess()">
                    <i class="fa-solid fa-circle-check"></i> Selesai
                </button>
            </div>
        </div>
    @endif

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-grid">
                
                <!-- Hero Left Info -->
                <div class="hero-info">
                    <div class="hero-badge">
                        <i class="fa-solid fa-car"></i>
                        <span>Premium Car Rental Service</span>
                    </div>
                    <h1 class="hero-title">
                        Sewa Mobil Impian<br>
                        <span>Mudah & Terpercaya</span>
                    </h1>
                    <p class="hero-desc">
                        Nikmati kenyamanan berkendara dengan mobil premium tanpa beban kepemilikan. DriveGo menyediakan Toyota, Honda, Mitsubishi, dan banyak lagi dengan kondisi prima dan jaminan layanan terbaik.
                    </p>
                    
                    <div class="hero-actions">
                        <a href="#katalog" class="btn-rent-now" style="padding: 14px 32px; font-size: 16px;">
                            <i class="fa-solid fa-car-side"></i> Jelajahi Armada
                        </a>
                        <a href="#cara-kerja" class="btn-secondary">
                            Pelajari Selengkapnya
                        </a>
                    </div>

                    <div class="hero-stats">
                        <div class="stat-item">
                            <h3>100%</h3>
                            <p>Kondisi Prima</p>
                        </div>
                        <div class="stat-item">
                            <h3>50+</h3>
                            <p>Armada Tersedia</p>
                        </div>
                        <div class="stat-item">
                            <h3>5,000+</h3>
                            <p>Perjalanan Selesai</p>
                        </div>
                    </div>
                </div>

                <!-- Hero Right Interactive Mockup -->
                <div class="showcase-wrapper" style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center;">
                    <div class="showcase-glow" id="showcaseGlow"></div>
                    
                    <div style="position: relative; z-index: 10; margin-bottom: 20px;">
                        <img id="showcasePhoneImage" src="{{ asset('images/car_avanza.png') }}" alt="Armada DriveGo" style="width: 380px; height: auto; object-fit: contain; filter: drop-shadow(0 20px 40px rgba(0,0,0,0.5)); transition: transform 0.4s ease, opacity 0.4s ease;">
                    </div>

                    <div class="showcase-action" style="position: relative; z-index: 10; display: flex; flex-direction: column; align-items: center; gap: 8px;">
                        <span class="screen-badge" id="phoneColorName" style="margin-bottom: 4px;">MPV · 7 Penumpang</span>
                        <h4 class="screen-model-name font-outfit" id="phoneModelName" style="font-size: 28px; font-weight: 800; color: #fff;">Toyota Avanza</h4>
                        
                        <div class="screen-price" style="margin-bottom: 16px;">
                            <div class="screen-price-label" style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Mulai dari</div>
                            <div class="screen-price-val" id="phonePriceVal" style="color: var(--accent-neon); font-size: 20px; font-weight: 700;">Rp 300.000 / hari</div>
                        </div>

                        <button id="heroSewaBtn" class="btn-submit" onclick="openBookingModal('Toyota Avanza', 300000)" style="width: 100%; max-width: 240px; justify-content: center;">
                            Sewa Sekarang <i class="fa-solid fa-chevron-right"></i>
                        </button>
                    </div>

                    <div class="showcase-control" style="margin-top: 30px; position: relative; z-index: 10;">
                        <div class="color-dot dot-titanium active" onclick="changeShowcase('avanza', 'Toyota Avanza', 'MPV · 7 Penumpang', 300000, '#8E8E93', 'car_avanza.png')" style="background-color: #C0C0C0;"></div>
                        <div class="color-dot dot-blue" onclick="changeShowcase('civic', 'Honda Civic', 'Sedan · Sporty', 400000, '#00f2fe', 'car_civic.png')" style="background-color: #2F3640;"></div>
                        <div class="color-dot dot-purple" onclick="changeShowcase('pajero', 'Mitsubishi Pajero Sport', 'SUV · Off-Road', 500000, '#9b51e0', 'car_pajero.png')" style="background-color: #4A4A4A;"></div>
                        <div class="color-dot dot-gold" onclick="changeShowcase('innova', 'Toyota Innova Zenix', 'MPV · Premium', 350000, '#f2c94c', 'car_innova.png')" style="background-color: #F5F5F5; border: 1px solid rgba(255,255,255,0.3);"></div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Catalog Section -->
    <section class="catalog" id="katalog">
        <div class="container">
            
            <div class="section-header">
                <span class="section-title-badge">Armada Kami</span>
                <h2 class="section-title font-outfit">Pilih Mobil Terbaikmu</h2>
                <p class="section-subtitle">
                    Semua armada kami terawat, melewati proses 50-titik pengecekan kondisi, dibersihkan secara menyeluruh, dan siap diantar ke lokasi Anda.
                </p>
            </div>

            <!-- Tab Filters -->
            <div class="catalog-filters">
                <button class="filter-btn active" onclick="filterCatalog('semua', this)">Semua</button>
                <button class="filter-btn" onclick="filterCatalog('mpv', this)">MPV</button>
                <button class="filter-btn" onclick="filterCatalog('suv', this)">SUV</button>
                <button class="filter-btn" onclick="filterCatalog('sedan', this)">Sedan</button>
            </div>

            <!-- Product Grid -->
            <div class="catalog-grid">
                @php
                    $defaultInventaris = [
                        [
                            'jenis_iphone' => 'Toyota Avanza',
                            'ketersediaan' => 'Tersedia',
                            'kondisi_barang' => 'Terawat Sempurna',
                            'specs' => ['Kapasitas 7 Penumpang', 'Mesin 1500cc DOHC', 'Transmisi Manual/Otomatis', 'Full AC & Audio'],
                            'harga' => 300000,
                            'harga_format' => 'Rp 300.000',
                            'glow' => 'glow-titanium',
                            'color' => '#8E8E93',
                            'category' => 'mpv',
                            'img' => 'car_avanza.png'
                        ],
                        [
                            'jenis_iphone' => 'Toyota Innova Zenix',
                            'ketersediaan' => 'Tersedia',
                            'kondisi_barang' => 'Mewah & Prima',
                            'specs' => ['Kapasitas 7 Penumpang', 'Mesin Hybrid 2000cc', 'Transmisi Otomatis CVT', 'Kursi Kulit Premium'],
                            'harga' => 350000,
                            'harga_format' => 'Rp 350.000',
                            'glow' => 'glow-blue',
                            'color' => '#2F5070',
                            'category' => 'mpv',
                            'img' => 'car_innova.png'
                        ],
                        [
                            'jenis_iphone' => 'Honda Civic',
                            'ketersediaan' => 'Tersedia',
                            'kondisi_barang' => 'Sporty & Mulus',
                            'specs' => ['Kapasitas 5 Penumpang', 'Mesin 1500cc Turbo', 'Transmisi CVT', 'Sunroof & Android Auto'],
                            'harga' => 400000,
                            'harga_format' => 'Rp 400.000',
                            'glow' => 'glow-purple',
                            'color' => '#5C4E6B',
                            'category' => 'sedan',
                            'img' => 'car_civic.png'
                        ],
                        [
                            'jenis_iphone' => 'Honda CR-V',
                            'ketersediaan' => 'Tersedia',
                            'kondisi_barang' => 'Terawat Baik',
                            'specs' => ['Kapasitas 5 Penumpang', 'Mesin 1500cc Turbo', 'AWD Traction Control', 'Panoramic Sunroof'],
                            'harga' => 450000,
                            'harga_format' => 'Rp 450.000',
                            'glow' => 'glow-gold',
                            'color' => '#E5C158',
                            'category' => 'suv',
                            'img' => 'car_crv.png'
                        ],
                        [
                            'jenis_iphone' => 'Mitsubishi Pajero Sport',
                            'ketersediaan' => 'Disewa',
                            'kondisi_barang' => 'Prima & Tangguh',
                            'specs' => ['Kapasitas 7 Penumpang', 'Diesel 2400cc 4WD', 'Transmisi Otomatis', 'Off-Road Ready'],
                            'harga' => 500000,
                            'harga_format' => 'Rp 500.000',
                            'glow' => 'glow-green',
                            'color' => '#3F4E3F',
                            'category' => 'suv',
                            'img' => 'car_pajero.png'
                        ],
                        [
                            'jenis_iphone' => 'Daihatsu Xenia',
                            'ketersediaan' => 'Tersedia',
                            'kondisi_barang' => 'Ekonomis & Nyaman',
                            'specs' => ['Kapasitas 7 Penumpang', 'Mesin 1300cc Efisien', 'Transmisi Manual/Otomatis', 'Ramah di Kantong'],
                            'harga' => 250000,
                            'harga_format' => 'Rp 250.000',
                            'glow' => 'glow-red',
                            'color' => '#8C2B32',
                            'category' => 'mpv',
                            'img' => 'car_xenia.png'
                        ]
                    ];
                @endphp

                @if($inventaris->isNotEmpty())
                    @foreach($inventaris as $item)
                        @php
                            $jenis = $item->{'jenis Iphone'} ?? $item->jenis_iphone ?? 'Mobil';
                            $ketersediaan = $item->ketersediaan ?? 'Tersedia';
                            $kondisi = $item->{'kondisi barang'} ?? $item->kondisi_barang ?? 'Terawat Baik';
                            
                            // Map category based on car type
                            $category = 'semua';
                            $jenisLower = strtolower($jenis);
                            if (str_contains($jenisLower, 'avanza') || str_contains($jenisLower, 'innova') || str_contains($jenisLower, 'xenia') || str_contains($jenisLower, 'xpander') || str_contains($jenisLower, 'ertiga')) $category = 'mpv';
                            elseif (str_contains($jenisLower, 'pajero') || str_contains($jenisLower, 'crv') || str_contains($jenisLower, 'cr-v') || str_contains($jenisLower, 'fortuner') || str_contains($jenisLower, 'rush')) $category = 'suv';
                            elseif (str_contains($jenisLower, 'civic') || str_contains($jenisLower, 'camry') || str_contains($jenisLower, 'accord') || str_contains($jenisLower, 'altis')) $category = 'sedan';

                            // Map price based on car
                            $harga = 300000;
                            if (str_contains($jenisLower, 'pajero') || str_contains($jenisLower, 'fortuner')) $harga = 500000;
                            elseif (str_contains($jenisLower, 'cr-v') || str_contains($jenisLower, 'crv')) $harga = 450000;
                            elseif (str_contains($jenisLower, 'civic') || str_contains($jenisLower, 'accord') || str_contains($jenisLower, 'camry')) $harga = 400000;
                            elseif (str_contains($jenisLower, 'innova')) $harga = 350000;
                            elseif (str_contains($jenisLower, 'avanza') || str_contains($jenisLower, 'xpander')) $harga = 300000;
                            elseif (str_contains($jenisLower, 'xenia') || str_contains($jenisLower, 'ertiga')) $harga = 250000;

                            $glow = 'glow-blue';
                            if ($category === 'mpv') $glow = 'glow-titanium';
                            elseif ($category === 'suv') $glow = 'glow-green';
                            elseif ($category === 'sedan') $glow = 'glow-purple';

                            // Map car image
                            $imgSrc = asset('images/car_avanza.png');
                            if (str_contains($jenisLower, 'innova')) $imgSrc = asset('images/car_innova.png');
                            elseif (str_contains($jenisLower, 'civic')) $imgSrc = asset('images/car_civic.png');
                            elseif (str_contains($jenisLower, 'pajero')) $imgSrc = asset('images/car_pajero.png');
                            elseif (str_contains($jenisLower, 'cr-v') || str_contains($jenisLower, 'crv')) $imgSrc = asset('images/car_crv.png');
                            elseif (str_contains($jenisLower, 'xenia')) $imgSrc = asset('images/car_xenia.png');
                        @endphp
                        
                        <div class="product-card glass-panel" data-category="{{ $category }}">
                            <div class="card-glow-bg {{ $glow }}"></div>
                            
                            <div class="card-header">
                                <span class="status-badge {{ strtolower($ketersediaan) == 'tersedia' ? 'available' : 'rented' }}">
                                    @if(strtolower($ketersediaan) == 'tersedia')
                                        <i class="fa-solid fa-circle"></i> Tersedia
                                    @else
                                        <i class="fa-solid fa-circle-xmark"></i> Disewa
                                    @endif
                                </span>
                                <span class="condition-badge">{{ $kondisi }}</span>
                            </div>

                            <div class="card-image" style="text-align: center; padding: 20px 0; z-index: 2; position: relative;">
                                <img src="{{ $imgSrc }}" alt="{{ $jenis }}" style="height: 160px; width: 100%; object-fit: contain; filter: drop-shadow(0 15px 25px rgba(0,0,0,0.4)); transition: transform 0.4s ease;" onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='scale(1)'">
                            </div>

                            <div class="card-body" style="z-index: 2; position: relative;">
                                <h3 class="product-title font-outfit">{{ $jenis }}</h3>
                                <ul class="product-specs">
                                    <li><i class="fa-solid fa-gas-pump"></i> Bahan Bakar Bensin / Solar</li>
                                    <li><i class="fa-solid fa-shield-halved"></i> Asuransi & Garansi Mesin</li>
                                    <li><i class="fa-solid fa-snowflake"></i> Full AC & Audio Sistem</li>
                                    <li><i class="fa-solid fa-wrench"></i> Servis Berkala & Siap Pakai</li>
                                </ul>
                            </div>

                            <div class="card-footer">
                                <div class="price-wrapper">
                                    <span class="price-label">Mulai dari</span>
                                    <span class="price-value">Rp {{ number_format($harga, 0, ',', '.') }}<span>/hari</span></span>
                                </div>
                                @if(strtolower($ketersediaan) == 'tersedia')
                                    <button onclick="openBookingModal('{{ $jenis }}', {{ $harga }})" class="btn-card-rent">
                                        <i class="fa-solid fa-key"></i> Sewa
                                    </button>
                                @else
                                    <button class="btn-card-rent disabled" disabled style="opacity:0.45; cursor:not-allowed;">
                                        <i class="fa-solid fa-lock"></i> Sedang Disewa
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    <!-- Fallback Mock Catalog if Database empty or not configured -->
                    @foreach($defaultInventaris as $item)
                        <div class="product-card glass-panel" data-category="{{ $item['category'] }}">
                            <div class="card-glow-bg {{ $item['glow'] }}"></div>
                            
                            <div class="card-header">
                                <span class="status-badge {{ strtolower($item['ketersediaan']) == 'tersedia' ? 'available' : 'rented' }}">
                                    @if(strtolower($item['ketersediaan']) == 'tersedia')
                                        <i class="fa-solid fa-circle"></i> Tersedia
                                    @else
                                        <i class="fa-solid fa-circle-xmark"></i> Disewa
                                    @endif
                                </span>
                                <span class="condition-badge">{{ $item['kondisi_barang'] }}</span>
                            </div>

                            @php
                                $imgSrcFallback = asset('images/' . ($item['img'] ?? 'car_avanza.png'));
                            @endphp
                            
                            <div class="card-image" style="text-align: center; padding: 20px 0; z-index: 2; position: relative;">
                                <img src="{{ $imgSrcFallback }}" alt="{{ $item['jenis_iphone'] }}" style="height: 160px; width: 100%; object-fit: contain; filter: drop-shadow(0 15px 25px rgba(0,0,0,0.4)); transition: transform 0.4s ease;" onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='scale(1)'">
                            </div>

                            <div class="card-body" style="z-index: 2; position: relative;">
                                <h3 class="product-title font-outfit">{{ $item['jenis_iphone'] }}</h3>
                                <ul class="product-specs">
                                    @foreach($item['specs'] as $spec)
                                        <li><i class="fa-solid fa-circle-check"></i> {{ $spec }}</li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="card-footer">
                                <div class="price-wrapper">
                                    <span class="price-label">Mulai dari</span>
                                    <span class="price-value">{{ $item['harga_format'] }}<span>/hari</span></span>
                                </div>
                                <button onclick="openBookingModal('{{ $item['jenis_iphone'] }}', {{ $item['harga'] }})" class="btn-card-rent {{ strtolower($item['ketersediaan']) != 'tersedia' ? 'disabled' : '' }}">
                                    <i class="fa-solid fa-key"></i> Sewa
                                </button>
                            </div>
                        </div>
                    @endforeach
                @endif

            </div>

        </div>
    </section>

    <!-- How It Works Section -->
    <section class="steps-section" id="cara-kerja">
        <div class="container">
            
            <div class="section-header">
                <span class="section-title-badge">Langkah Mudah</span>
                <h2 class="section-title font-outfit">Bagaimana Cara Menyewa?</h2>
                <p class="section-subtitle">
                    Hanya butuh 4 langkah mudah untuk mendapatkan mobil impian Anda. Tanpa ribet, proses kilat 10 menit selesai.
                </p>
            </div>

            <div class="steps-grid">
                
                <div class="step-card glass-panel">
                    <span class="step-num">01</span>
                    <div class="step-icon-box">
                        <i class="fa-solid fa-car-side"></i>
                    </div>
                    <h3 class="step-title font-outfit">Pilih Mobil</h3>
                    <p class="step-desc">Pilih tipe mobil yang sesuai kebutuhan — MPV untuk keluarga, SUV untuk petualangan, atau Sedan untuk gaya urban.</p>
                </div>

                <div class="step-card glass-panel">
                    <span class="step-num">02</span>
                    <div class="step-icon-box">
                        <i class="fa-solid fa-file-invoice"></i>
                    </div>
                    <h3 class="step-title font-outfit">Isi Data Diri</h3>
                    <p class="step-desc">Lengkapi formulir pemesanan dengan KTP, SIM aktif, kontak WhatsApp, dan alamat tujuan pengantaran mobil.</p>
                </div>

                <div class="step-card glass-panel">
                    <span class="step-num">03</span>
                    <div class="step-icon-box">
                        <i class="fa-solid fa-shield-check"></i>
                    </div>
                    <h3 class="step-title font-outfit">Verifikasi Cepat</h3>
                    <p class="step-desc">Tim kami akan memverifikasi identitas dan dokumen Anda dalam hitungan menit. Proses aman dan transparan.</p>
                </div>

                <div class="step-card glass-panel">
                    <span class="step-num">04</span>
                    <div class="step-icon-box">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>
                    <h3 class="step-title font-outfit">Antar ke Lokasi</h3>
                    <p class="step-desc">Selesaikan pembayaran dan mobil pilihan Anda akan langsung diantarkan ke lokasi yang Anda tentukan. Siap berkendara!</p>
                </div>

            </div>

        </div>
    </section>

    <!-- Recent Transactions Activity Section -->
    <section class="live-feed-section" id="live-aktivitas">
        <div class="container">
            
            <div class="section-header">
                <span class="section-title-badge">Aktivitas Rental</span>
                <h2 class="section-title font-outfit">Transaksi Terkini</h2>
                <p class="section-subtitle">
                    Bergabunglah bersama ribuan pelanggan aktif yang menyewa mobil setiap harinya bersama DriveGo.
                </p>
            </div>

            <div class="feed-wrapper glass-panel">
                <div class="feed-header">
                    <span class="font-outfit" style="font-weight: 700; font-size: 16px;"><i class="fa-solid fa-rectangle-list"></i> Aktivitas Terakhir</span>
                    <span class="feed-pulse">
                        <span class="feed-pulse-dot"></span> Live updates
                    </span>
                </div>

                <div class="feed-container">
                    @php
                        $defaultTransaksi = [
                            ['penyewa' => 'Muhammad Fikri', 'tanggal' => 'Baru saja', 'durasi' => '3 Hari', 'pembayaran' => 'lunas', 'iphone' => 'Toyota Avanza', 'avatar' => 'MF'],
                            ['penyewa' => 'Siti Maulida', 'tanggal' => '10 menit lalu', 'durasi' => '2 Hari', 'pembayaran' => 'lunas', 'iphone' => 'Honda Civic', 'avatar' => 'SM'],
                            ['penyewa' => 'Kevin Alexander', 'tanggal' => '1 jam lalu', 'durasi' => '5 Hari', 'pembayaran' => 'menyicil', 'iphone' => 'Mitsubishi Pajero Sport', 'avatar' => 'KA'],
                            ['penyewa' => 'Adinda Saraswati', 'tanggal' => '4 jam lalu', 'durasi' => '7 Hari', 'pembayaran' => 'lunas', 'iphone' => 'Toyota Innova Zenix', 'avatar' => 'AS'],
                        ];
                    @endphp

                    @if($transaksi->isNotEmpty())
                        @foreach($transaksi as $trans)
                            @php
                                $penyewa = $trans->penyewa ?? 'Pelanggan';
                                $tanggal = $trans->{'tanggal sewa'} ?? $trans->tanggal_sewa ?? 'Baru saja';
                                $durasi = $trans->{'durasi sewa'} ?? $trans->durasi_sewa ?? '7 Hari';
                                $pembayaran = $trans->pembayaran ?? 'lunas';
                                $iphoneVal = 'iPhone';
                                
                                // Map avatar initials
                                $initials = '';
                                $words = explode(' ', $penyewa);
                                foreach(array_slice($words, 0, 2) as $w) {
                                    $initials .= strtoupper(substr($w, 0, 1));
                                }
                                if(empty($initials)) $initials = 'P';
                            @endphp
                            
                            <div class="feed-item">
                                <div class="feed-avatar">{{ $initials }}</div>
                                <div>
                                    <div class="feed-renter-name">{{ $penyewa }}</div>
                                    <div class="feed-renter-meta">{{ $tanggal }}</div>
                                </div>
                                <div class="feed-iphone">{{ $iphoneVal }}</div>
                                <div class="feed-duration">{{ $durasi }}</div>
                                <div class="feed-status">
                                    @if(strtolower($pembayaran) == 'lunas')
                                        <span class="feed-status-badge status-paid"><i class="fa-solid fa-circle-check"></i> Lunas</span>
                                    @elseif(strtolower($pembayaran) == 'menyicil')
                                        <span class="feed-status-badge status-installment"><i class="fa-solid fa-clock"></i> Menyicil</span>
                                    @else
                                        <span class="feed-status-badge status-unpaid"><i class="fa-solid fa-circle-exclamation"></i> Belum Lunas</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @else
                        <!-- Fallback Activity list if DB empty -->
                        @foreach($defaultTransaksi as $item)
                            <div class="feed-item">
                                <div class="feed-avatar">{{ $item['avatar'] }}</div>
                                <div>
                                    <div class="feed-renter-name">{{ $item['penyewa'] }}</div>
                                    <div class="feed-renter-meta">{{ $item['tanggal'] }}</div>
                                </div>
                                <div class="feed-iphone">{{ $item['iphone'] }}</div>
                                <div class="feed-duration">{{ $item['durasi'] }}</div>
                                <div class="feed-status">
                                    @if($item['pembayaran'] == 'lunas')
                                        <span class="feed-status-badge status-paid"><i class="fa-solid fa-circle-check"></i> Lunas</span>
                                    @elseif($item['pembayaran'] == 'menyicil')
                                        <span class="feed-status-badge status-installment"><i class="fa-solid fa-clock"></i> Menyicil</span>
                                    @else
                                        <span class="feed-status-badge status-unpaid"><i class="fa-solid fa-circle-exclamation"></i> Belum Lunas</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @endif

                </div>
            </div>

        </div>
    </section>

    <!-- Rental / Booking Glassmorphic Modal -->
    <div class="modal-overlay" id="bookingModalOverlay">
        <div class="modal-box glass-panel" id="bookingModalBox">
            <button class="modal-close" onclick="closeBookingModal()"><i class="fa-solid fa-xmark"></i></button>
            
            <div class="modal-header">
                <h3 class="modal-title font-outfit">Sewa Mobil Sekarang</h3>
                <p class="modal-subtitle">Lengkapi formulir sewa secara cepat di bawah ini.</p>
            </div>

            <!-- Booking Submission Form -->
            <form action="{{ route('rent.inquiry') }}" method="POST" id="bookingForm">
                @csrf
                <div class="form-grid">
                    
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" class="form-input" placeholder="Masukkan nama sesuai KTP" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <input type="email" name="email" id="email" class="form-input" placeholder="contoh@email.com" required>
                    </div>

                    <div class="form-group">
                        <label for="KTP">Nomor KTP (NIK)</label>
                        <input type="text" name="KTP" id="KTP" class="form-input" placeholder="16 digit angka NIK KTP" required minlength="16" maxlength="16">
                    </div>

                    <div class="form-group">
                        <label for="nomor_telepon">Nomor WhatsApp</label>
                        <input type="text" name="nomor_telepon" id="nomor_telepon" class="form-input" placeholder="08xxxxxxxxxx" required>
                    </div>

                    <div class="form-group form-full">
                        <label for="alamat">Alamat Lengkap Pengiriman</label>
                        <input type="text" name="alamat" id="alamat" class="form-input" placeholder="Nama jalan, RT/RW, Kecamatan, Kota" required>
                    </div>

                    <div class="form-group">
                        <label for="jenis_iphone">Unit Mobil yang Tersedia</label>
                        <select name="jenis_iphone" id="jenis_iphone" class="form-input" onchange="updatePrice()" required>
                            @php
                                $unitTersedia = $inventaris->filter(fn($i) => strtolower($i->ketersediaan) === 'tersedia');
                            @endphp
                            @if($unitTersedia->isNotEmpty())
                                @foreach($unitTersedia as $unit)
                                    @php
                                        $namaUnit = $unit->{'jenis Iphone'} ?? $unit->jenis_iphone ?? 'Mobil Unit';
                                        $namaLower = strtolower($namaUnit);
                                        // Kalkulasi harga berdasarkan nama unit mobil
                                        $hargaUnit = 300000;
                                        if (str_contains($namaLower, 'pajero') || str_contains($namaLower, 'fortuner')) $hargaUnit = 500000;
                                        elseif (str_contains($namaLower, 'cr-v') || str_contains($namaLower, 'crv')) $hargaUnit = 450000;
                                        elseif (str_contains($namaLower, 'civic') || str_contains($namaLower, 'camry')) $hargaUnit = 400000;
                                        elseif (str_contains($namaLower, 'innova')) $hargaUnit = 350000;
                                        elseif (str_contains($namaLower, 'avanza') || str_contains($namaLower, 'xpander')) $hargaUnit = 300000;
                                        elseif (str_contains($namaLower, 'xenia') || str_contains($namaLower, 'ertiga')) $hargaUnit = 250000;
                                        $hargaFormatted = 'Rp ' . number_format($hargaUnit, 0, ',', '.');
                                    @endphp
                                    <option value="{{ $namaUnit }}" data-price="{{ $hargaUnit }}">
                                        {{ $namaUnit }} — {{ $hargaFormatted }}/hari
                                    </option>
                                @endforeach
                            @else
                                {{-- Fallback bila tidak ada unit tersedia di DB --}}
                                <option value="Toyota Avanza" data-price="300000">Toyota Avanza — Rp 300.000/hari</option>
                                <option value="Toyota Innova Zenix" data-price="350000">Toyota Innova Zenix — Rp 350.000/hari</option>
                                <option value="Honda Civic" data-price="400000">Honda Civic — Rp 400.000/hari</option>
                                <option value="Mitsubishi Pajero Sport" data-price="500000">Mitsubishi Pajero Sport — Rp 500.000/hari</option>
                            @endif
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tanggal_sewa">Tanggal Mulai Sewa</label>
                        <input type="date" name="tanggal_sewa" id="tanggal_sewa" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label for="durasi_sewa">Durasi Sewa (Hari)</label>
                        <input type="number" name="durasi_sewa" id="durasi_sewa" class="form-input" min="1" max="90" value="7" oninput="updatePrice()" required>
                        <span style="font-size:11px; color:var(--text-muted); margin-top:4px;">Durasi minimal 1 hari, maksimal 90 hari</span>
                    </div>

                </div>

                <!-- Live Price Calculation Panel -->
                <div class="rental-summary-panel">
                    <div class="summary-left">
                        <h4>Estimasi Pembayaran</h4>
                        <p id="summaryDetails">Toyota Avanza &times; 1 Hari</p>
                    </div>
                    <div class="summary-right">
                        <div class="summary-price-label">Total Biaya</div>
                        <div class="summary-total" id="summaryTotal">Rp 525.000</div>
                    </div>
                </div>

                <button type="submit" class="btn-submit-booking">
                    <i class="fa-solid fa-key"></i> Kirim Pengajuan Sewa
                </button>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                
                <div class="footer-brand">
                    <a href="#" class="logo">
                        <img src="{{ asset('logo.jpg') }}" alt="DriveGo Logo" style="height: 28px; width: auto; border-radius: 6px;">
                        <span>DriveGo</span>
                    </a>
                    <p>
                        Solusi sewa mobil premium terpercaya di Indonesia. Armada lengkap, kondisi prima, dan layanan antar-jemput ke seluruh wilayah.
                    </p>
                </div>

                <div>
                    <h4 class="footer-title font-outfit">Sitemap</h4>
                    <ul class="footer-links">
                        <li><a href="#">Home</a></li>
                        <li><a href="#katalog">Katalog Armada</a></li>
                        <li><a href="#cara-kerja">Cara Penyewaan</a></li>
                        <li><a href="#live-aktivitas">Aktivitas Terkini</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-title font-outfit">Kontak</h4>
                    <ul class="footer-links">
                        <li><i class="fa-solid fa-envelope"></i> support@DriveGo.com</li>
                        <li><i class="fa-solid fa-phone"></i> +62 821 2345 6789</li>
                        <li><i class="fa-solid fa-location-dot"></i> Sudirman Central Business District (SCBD), Jakarta Selatan</li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom">
                <p>&copy; 2026 DriveGo. Hak Cipta Dilindungi Undang-Undang.</p>
                <div class="social-links">
                    <a href="#" class="social-link"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="social-link"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="social-link"><i class="fa-brands fa-whatsapp"></i></a>
                    <a href="#" class="social-link"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Interactive Scripts for animations and logic -->
    <script>
        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.getElementById('main-header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Interactive Showcase Color Picker
        function changeShowcase(colorKey, modelName, colorLabel, basePrice, glowColor, imageName) {
            // Update active dots
            const dots = document.querySelectorAll('.color-dot');
            dots.forEach(dot => dot.classList.remove('active'));
            event.target.classList.add('active');

            // Update details
            document.getElementById('phoneModelName').innerText = modelName;
            document.getElementById('phoneColorName').innerText = colorLabel;
            
            // Format price
            const formatter = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });
            document.getElementById('phonePriceVal').innerText = formatter.format(basePrice) + ' / hari';

            // Change glow effect
            const glow = document.getElementById('showcaseGlow');
            glow.style.background = `radial-gradient(circle, ${glowColor}50 0%, transparent 70%)`;
            
            // Update button
            const btn = document.getElementById('heroSewaBtn');
            btn.setAttribute('onclick', `openBookingModal('${modelName}', ${basePrice})`);

            // Subtle hover scale phone and change image
            const phoneImage = document.getElementById('showcasePhoneImage');
            phoneImage.style.opacity = '0';
            phoneImage.style.transform = 'scale(0.95)';
            setTimeout(() => {
                phoneImage.src = `{{ asset('images') }}/${imageName}`;
                phoneImage.style.opacity = '1';
                phoneImage.style.transform = 'scale(1)';
            }, 200);
        }

        // Tabbed Catalog Filter
        function filterCatalog(category, button) {
            // Active button class
            const filterBtns = document.querySelectorAll('.filter-btn');
            filterBtns.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');

            // Filter items
            const cards = document.querySelectorAll('.product-card');
            cards.forEach(card => {
                if (category === 'semua' || card.getAttribute('data-category') === category) {
                    card.style.display = 'flex';
                    card.style.opacity = '0';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'scale(1)';
                    }, 50);
                } else {
                    card.style.transform = 'scale(0.95)';
                    card.style.opacity = '0';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 200);
                }
            });
        }

        // Booking Modal Management
        const modalOverlay = document.getElementById('bookingModalOverlay');
        
        function openBookingModal(iphoneName, pricePerDay) {
            modalOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
            
            // Coba cocokkan nama unit dengan opsi di select (dari DB)
            const selector = document.getElementById('jenis_iphone');
            const options = Array.from(selector.options);
            let matched = false;

            // 1. Coba exact match dulu
            for (let opt of options) {
                if (opt.value === iphoneName) {
                    selector.value = iphoneName;
                    matched = true;
                    break;
                }
            }

            // 2. Jika tidak ada exact match, coba partial match (contains)
            if (!matched) {
                const nameLower = iphoneName.toLowerCase();
                for (let opt of options) {
                    if (opt.value.toLowerCase().includes(nameLower) || nameLower.includes(opt.value.toLowerCase())) {
                        selector.value = opt.value;
                        matched = true;
                        break;
                    }
                }
            }

            // 3. Jika masih tidak cocok, pilih opsi pertama
            if (!matched && options.length > 0) {
                selector.selectedIndex = 0;
            }

            // Update kalkulasi harga
            updatePrice();
            
            // Set tanggal minimum = hari ini
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tanggal_sewa').min = today;
            if (!document.getElementById('tanggal_sewa').value) {
                document.getElementById('tanggal_sewa').value = today;
            }
        }

        function closeBookingModal() {
            modalOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        // Close on escape key
        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modalOverlay.classList.contains('active')) {
                closeBookingModal();
            }
        });

        // Close on clicking overlay bg
        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) {
                closeBookingModal();
            }
        });

        // Price calculator
        function updatePrice() {
            const selector = document.getElementById('jenis_iphone');
            const selectedOption = selector.options[selector.selectedIndex];
            const price = parseInt(selectedOption.getAttribute('data-price')) || 50000;
            const duration = parseInt(document.getElementById('durasi_sewa').value) || 1;
            
            const total = price * duration;
            
            // Formatter
            const formatter = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });
            
            document.getElementById('summaryDetails').innerHTML = `${selectedOption.value} &times; ${duration} Hari`;
            document.getElementById('summaryTotal').innerText = formatter.format(total).replace('Rp', 'Rp ');
        }

        // Close success screen
        function closeSuccess() {
            const overlay = document.getElementById('successOverlay');
            if (overlay) {
                overlay.style.opacity = '0';
                setTimeout(() => {
                    overlay.style.display = 'none';
                }, 500);
            }
        }
    </script>
</body>
</html>
