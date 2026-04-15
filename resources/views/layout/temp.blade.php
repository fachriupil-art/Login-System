<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Produk') | {{ $shop_settings['shop_name'] ?? 'PrintPro' }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}" />
    <link rel="stylesheet" href="https://cdn.lineicons.com/4.0/lineicons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --pro-primary: #4f46e5;
            --pro-bg: #f8fafc;
            --pro-text: #0f172a;
            --pro-muted: #64748b;
            --pro-glass: rgba(255, 255, 255, 0.85);
            --radius-pro: 20px;
        }

        body {
            background-color: var(--pro-bg);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--pro-text);
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* ── SOFT GLOW BACKGROUND ── */
        .bg-glow {
            position: fixed;
            inset: 0;
            z-index: -1;
            background: 
                radial-gradient(circle at 0% 0%, #eef2ff 0%, transparent 40%),
                radial-gradient(circle at 100% 100%, #f0f9ff 0%, transparent 40%);
        }

        /* ── PREMIUM TOPBAR ── */
        .topbar-pro {
            position: sticky;
            top: 20px;
            width: calc(100% - 40px);
            max-width: 1320px;
            height: 70px;
            margin: 0 auto;
            background: var(--pro-glass);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            display: flex;
            align-items: center;
            padding: 0 25px;
            z-index: 1000;
            box-shadow: 0 10px 40px rgba(0,0,0,0.03);
            animation: slideDown 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideDown { from { opacity: 0; transform: translateY(-30px); } to { opacity: 1; transform: translateY(0); } }

        .back-btn-pro {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            border: 1.5px solid #f1f5f9;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            color: var(--pro-text);
            padding: 0;
            outline: none;
        }

        .back-btn-pro:hover {
            background: var(--pro-primary);
            border-color: var(--pro-primary);
            color: #ffffff;
            transform: translateX(-3px);
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2);
        }

        .sep-pro { width: 1px; height: 24px; background: #e2e8f0; margin: 0 20px; }

        .brand-pro {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            font-weight: 800;
            font-size: 1.2rem;
            color: var(--pro-text);
            letter-spacing: -0.5px;
        }

        .logo-pro-img { width: 40px; height: 40px; border-radius: 50%; border: 3px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }

        .spacer-pro { flex: 1; }

        .user-view-pro {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 6px 6px 14px;
            background: #ffffff;
            border: 1.5px solid #f1f5f9;
            border-radius: 14px;
            transition: 0.3s;
            cursor: pointer;
            text-decoration: none;
        }

        .user-view-pro:hover { border-color: var(--pro-primary); transform: translateY(-2px); }

        .user-name-pro { font-size: 13px; font-weight: 800; color: var(--pro-text); }
        .user-avatar-pro { width: 34px; height: 34px; border-radius: 10px; background: var(--pro-primary); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; }

        /* ── CART ICON PRO ── */
        .cart-trigger-pro {
            position: relative;
            width: 48px;
            height: 48px;
            background: #ffffff;
            border: 1.5px solid #f1f5f9;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: var(--pro-text);
            transition: 0.3s;
            margin-right: 15px;
        }
        .cart-trigger-pro:hover {
            border-color: var(--pro-primary);
            color: var(--pro-primary);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        }
        .cart-badge-pro {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #ef4444;
            color: white;
            font-size: 10px;
            font-weight: 800;
            width: 22px;
            height: 22px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
            box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3);
            transition: 0.3s;
        }
        .cart-badge-pro.empty { display: none; }
        .cart-badge-pro.bump { transform: scale(1.3); }

        main { padding: 40px 20px; position: relative; width: 100%; max-width: 1400px; margin: 0 auto; }

        @media (max-width: 768px) {
            .topbar-pro { width: calc(100% - 20px); top: 10px; padding: 0 15px; }
            .user-name-pro { display: none; }
            .sep-pro { margin: 0 10px; }
            .brand-pro span { display: none; }
        }
    </style>

    @yield('styles')
</head>
<body>

    @include('partials.splash-screen')
    @include('partials.notifications')

    <div class="bg-glow"></div>

    <nav class="topbar-pro">
        <button class="back-btn-pro" onclick="window.history.back()" type="button" title="Kembali">
            <i class="lni lni-arrow-left" style="font-weight: 800;"></i>
        </button>

        <div class="sep-pro"></div>

        <a href="/" class="brand-pro">
            <img src="{{ asset('assets/img/logo-pro.png') }}" class="logo-pro-img" alt="Logo">
            <span>{{ $shop_settings['shop_name'] ?? 'PrintPro' }}</span>
        </a>



        <div class="spacer-pro"></div>

        <a href="{{ route('cart.index') }}" class="cart-trigger-pro" title="Keranjang Belanja">
            <i class="lni lni-cart" style="font-size: 20px; font-weight: 800;"></i>
            <span class="cart-badge-pro {{ ($cartCount ?? 0) > 0 ? '' : 'empty' }}" id="globalCartBadge">
                {{ $cartCount ?? 0 }}
            </span>
        </a>

        @auth
            <a href="/dashboard" class="user-view-pro">
                <span class="user-name-pro">{{ auth()->user()->name }}</span>
                <div class="user-avatar-pro">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </a>
        @else
            <a href="/login" class="btn btn-dark fw-bold rounded-pill px-4">Masuk</a>
        @endauth
    </nav>

    <main class="animate-pro">
        @yield('content')
    </main>

    <script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    
    @yield('scripts')
    @stack('scripts')

</body>
</html>