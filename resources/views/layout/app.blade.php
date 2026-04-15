<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Dasbor Admin') | {{ $shop_settings['shop_name'] ?? 'PrintPro' }}</title>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}" />
  <link rel="stylesheet" href="https://cdn.lineicons.com/4.0/lineicons.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  
  @stack('css')

  <style>
    :root {
      --pro-primary: #4f46e5;
      --pro-primary-light: #818cf8;
      --pro-primary-dark: #3730a3;
      --pro-primary-glow: rgba(79, 70, 229, 0.15);
      --pro-bg: #f8fafc;
      --pro-sidebar: #ffffff;
      --pro-sidebar-item: #64748b;
      --pro-text: #0f172a;
      --pro-border: #f1f5f9;
      --pro-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
      --radius-pro: 16px;
      --sidebar-w: 280px;
      --transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: var(--pro-bg);
      color: var(--pro-text);
      overflow-x: hidden;
      -webkit-font-smoothing: antialiased;
    }

    /* ── SIDEBAR PREMIUM ── */
    .left-sidebar {
      position: fixed;
      top: 0; left: 0;
      width: var(--sidebar-w);
      height: 100vh;
      background: var(--pro-sidebar);
      border-right: 1px solid var(--pro-border);
      z-index: 1000;
      transition: var(--transition);
      display: flex;
      flex-direction: column;
      box-shadow: 20px 0 60px rgba(0,0,0,0.02);
    }

    .brand-logo-pro {
      padding: 35px 28px;
      display: flex;
      align-items: center;
      gap: 14px;
      text-decoration: none;
      transition: var(--transition);
    }

    .brand-logo-pro:hover { transform: scale(1.02); }

    .logo-pro-img {
      width: 44px;
      height: 44px;
      border-radius: 14px;
      background: #fff;
      border: 2px solid var(--pro-border);
      padding: 2px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.05);
      transition: var(--transition);
    }

    .brand-text-pro {
      font-size: 1.4rem;
      font-weight: 800;
      color: var(--pro-text);
      letter-spacing: -1px;
      line-height: 1;
    }

    .brand-text-pro span {
        display: block;
        font-size: 10px;
        color: var(--pro-primary);
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-top: 4px;
    }

    .sidebar-nav-pro {
      flex: 1;
      padding: 10px 20px;
      overflow-y: auto;
    }

    .nav-cap-pro {
      font-size: 11px;
      font-weight: 800;
      color: #94a3b8;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      padding: 28px 16px 14px;
    }

    .sidebar-link-pro {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 14px 18px;
      border-radius: 18px;
      color: var(--pro-sidebar-item);
      text-decoration: none !important;
      font-weight: 700;
      font-size: 14.5px;
      margin-bottom: 6px;
      transition: var(--transition);
      border: 1px solid transparent;
    }

    .sidebar-link-pro i { font-size: 22px; transition: var(--transition); opacity: 0.7; }

    .sidebar-link-pro:hover {
      background: #f1f5f9;
      color: var(--pro-primary);
      transform: translateX(6px);
      border-color: var(--pro-border);
    }

    .sidebar-link-pro:hover i { opacity: 1; transform: scale(1.1); }

    .sidebar-link-pro.active {
      background: linear-gradient(135deg, var(--pro-primary) 0%, var(--pro-primary-dark) 100%);
      color: #ffffff;
      box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
      border-color: rgba(255,255,255,0.1);
    }

    .sidebar-link-pro.active i { opacity: 1; color: #fff; }

    /* FOOTER SIDEBAR */
    .sidebar-footer-pro {
      padding: 24px;
      border-top: 1px solid var(--pro-border);
      background: rgba(248, 250, 252, 0.5);
    }

    .user-profile-lite {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 14px;
      background: #fff;
      border-radius: 20px;
      transition: var(--transition);
      cursor: pointer;
      border: 1px solid var(--pro-border);
      box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }

    .user-profile-lite:hover { 
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.06);
        border-color: var(--pro-primary-light);
    }

    .avatar-mini-pro {
      width: 42px; height: 42px;
      border-radius: 14px;
      background: linear-gradient(135deg, var(--pro-primary) 0%, var(--pro-primary-dark) 100%);
      color: #fff;
      display: flex; align-items: center; justify-content: center;
      font-weight: 800;
      font-size: 16px;
      box-shadow: 0 4px 10px rgba(79, 70, 229, 0.2);
    }

    /* ── BODY WRAPPER ── */
    .body-wrapper-pro {
      margin-left: var(--sidebar-w);
      min-height: 100vh;
      transition: var(--transition);
    }

    .header-pro {
      height: 90px;
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(25px);
      -webkit-backdrop-filter: blur(25px);
      border-bottom: 1px solid var(--pro-border);
      position: sticky;
      top: 0;
      z-index: 500;
      display: flex;
      align-items: center;
      padding: 0 48px;
      justify-content: space-between;
      box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }

    .header-left { display: flex; align-items: center; gap: 24px; }

    .page-title-box h4 {
        margin: 0;
        font-weight: 800;
        font-size: 18px;
        color: var(--pro-text);
        letter-spacing: -0.5px;
    }

    .page-title-box span {
        font-size: 12px;
        color: #94a3b8;
        font-weight: 600;
    }

    .toggle-pro {
      background: #fff;
      border: 2px solid var(--pro-border);
      width: 46px; height: 46px;
      border-radius: 14px;
      display: flex; align-items: center; justify-content: center;
      color: var(--pro-text);
      cursor: pointer;
      transition: var(--transition);
    }

    .toggle-pro:hover { 
        border-color: var(--pro-primary); 
        color: var(--pro-primary); 
        transform: scale(1.05);
    }

    .main-content-pro {
      padding: 48px;
      max-width: 1440px;
      margin: 0 auto;
    }

    /* SEARCH BAR (Visual) */
    .header-search {
        background: #f1f5f9;
        border-radius: 14px;
        padding: 10px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
        width: 320px;
        color: #94a3b8;
        transition: var(--transition);
        border: 1px solid transparent;
    }

    .header-search:focus-within {
        background: #fff;
        border-color: var(--pro-primary-light);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.08);
        color: var(--pro-primary);
    }

    .header-search input {
        background: transparent;
        border: none;
        outline: none;
        font-weight: 600;
        font-size: 14px;
        width: 100%;
        color: var(--pro-text);
    }

    /* MODAL IMPROVEMENT */
    .modal-content-pro {
        border-radius: 30px;
        border: none;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }

    /* RESPONSIVE */
    @media (max-width: 1199px) {
      .left-sidebar { transform: translateX(-100%); width: 280px; }
      .left-sidebar.show { transform: translateX(0); }
      .body-wrapper-pro { margin-left: 0; }
      .header-pro { padding: 0 24px; }
      .main-content-pro { padding: 24px; }
      .header-search { display: none; }
    }

    /* ANIMATIONS */
    @keyframes slideInRight { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: translateX(0); } }
    .animate-slide-in { animation: slideInRight 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
  </style>
</head>

<body>

  @include('partials.splash-screen')
  @include('partials.notifications')

  <div class="page-wrapper-pro" id="main-wrapper">

    {{-- ── SIDEBAR ── --}}
    <aside class="left-sidebar" id="sidebar">
      <a href="/" class="brand-logo-pro">
        <img src="{{ asset('assets/img/logo-pro.png') }}" alt="{{ $shop_settings['shop_name'] ?? 'PrintPro' }} Logo" class="logo-pro-img">
        <div class="brand-text-pro">
            {{ $shop_settings['shop_name'] ?? 'PrintPro' }}
            <span>Portal Pengelola</span>
        </div>
      </a>

      <nav class="sidebar-nav-pro">
        <div class="nav-cap-pro">Ikhtisar Internal</div>
        <a class="sidebar-link-pro {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">
          <i class="ti ti-chart-pie"></i> Dasbor Wawasan
        </a>

        <div class="nav-cap-pro">Operasi Utama</div>
        <a class="sidebar-link-pro {{ request()->is('categories*') ? 'active' : '' }}" href="/categories">
          <i class="ti ti-layout-grid"></i> Kategori Produk
        </a>
        <a class="sidebar-link-pro {{ request()->is('products*') ? 'active' : '' }}" href="/products">
          <i class="ti ti-box-seam"></i> Katalog Produk
        </a>
        <a class="sidebar-link-pro {{ request()->is('admin/orders*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
          <i class="ti ti-receipt-2"></i> Riwayat Transaksi
        </a>
        <a class="sidebar-link-pro {{ request()->is('service/admin*') ? 'active' : '' }}" href="{{ route('admin.jasa.index') }}">
          <i class="ti ti-settings-repair"></i> Permintaan Service
        </a>

        <div class="nav-cap-pro">Pengaturan Utama</div>
        <a class="sidebar-link-pro {{ request()->is('settings*') ? 'active' : '' }}" href="/settings">
          <i class="ti ti-adjustments-horizontal"></i> Pengaturan Toko
        </a>
      </nav>

      <div class="sidebar-footer-pro">
        <div class="user-profile-lite dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
           <div class="avatar-mini-pro">{{ substr(auth()->user()->name, 0, 1) }}</div>
           <div style="flex:1; min-width:0;">
              <div style="font-size:14px; font-weight:800; color:var(--pro-text); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ auth()->user()->name }}</div>
              <div style="font-size:11px; color:var(--pro-primary); font-weight:800; text-transform:uppercase;">{{ auth()->user()->role }}</div>
           </div>
        </div>
        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-2" style="border-radius:20px; min-width: 220px; border: 1px solid var(--pro-border) !important;">
            <li><a class="dropdown-item px-3 py-2 rounded-3 fw-700 fs-14" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#profileModal"><i class="ti ti-user-circle me-2 text-primary fs-5"></i> Akun Saya</a></li>
            <li><hr class="dropdown-divider opacity-50"></li>
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item px-3 py-2 rounded-3 fw-700 fs-14 text-danger"><i class="ti ti-power me-2 fs-5"></i> Keluar Sistem</button>
                </form>
            </li>
        </ul>
      </div>
    </aside>

    {{-- ── BODY ── --}}
    <div class="body-wrapper-pro">
      <header class="header-pro">
        <div class="header-left">
            <div class="toggle-pro" id="sidebarToggle">
                <i class="ti ti-baseline-density-medium"></i>
            </div>
            <div class="header-search">
                <i class="ti ti-search fs-5"></i>
                <input type="text" placeholder="Cari transaksi cepat...">
            </div>
        </div>
        
        <div class="page-title-box d-none d-lg-block text-center">
            <h4>@yield('page_title', 'Manajemen Sistem')</h4>
            <span>Unit Kontrol Operasional</span>
        </div>

        <div class="d-flex align-items-center gap-4">
             <div class="d-none d-md-flex flex-column text-end">
                <span style="font-size:13px; font-weight:800; color:var(--pro-text);">{{ auth()->user()->name }}</span>
                <div class="d-flex align-items-center gap-1 justify-content-end">
                    <span style="width:6px; height:6px; background:#10b981; border-radius:50%;"></span>
                    <span style="font-size:10px; color:#10b981; font-weight:800; text-transform:uppercase;">Sesi Online</span>
                </div>
             </div>
             <div class="avatar-header dropdown" data-bs-toggle="dropdown" style="cursor:pointer;">
                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=4f46e5&color=fff&bold=true" 
                     alt="Avatar" style="width:48px; height:48px; border-radius:18px; border:3px solid #fff; box-shadow: 0 10px 20px rgba(0,0,0,0.06); transition:0.3s;"
                     class="hover-scale">
             </div>
        </div>
      </header>

      <div class="main-content-pro animate-slide-in">
        <div class="container-fluid p-0">
            @yield('content')
        </div>
      </div>
    </div>

  </div>

  {{-- PROFILE MODAL (PREMIUM) --}}
  <div class="modal fade" id="profileModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-pro overflow-hidden">
            <div class="modal-header border-0 pb-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-800 mb-0">Pengaturan Identitas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="text-center mb-5">
                        <div class="position-relative d-inline-block">
                             <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=4f46e5&color=fff&size=128&bold=true" 
                             class="rounded-circle shadow-lg border border-4 border-white mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                             <div class="position-absolute bottom-0 end-0 bg-primary rounded-circle border border-4 border-white" style="width:30px; height:30px; display:flex; align-items:center; justify-content:center;">
                                <i class="ti ti-camera text-white fs-12"></i>
                             </div>
                        </div>
                        <h6 class="fw-800 mb-0 mt-2 fs-18">{{ auth()->user()->name }}</h6>
                        <p class="text-muted small fw-600">Level Akses: {{ strtoupper(auth()->user()->role) }}</p>
                    </div>

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-800 text-muted letter-spacing-1">NAMA LENGKAP LEGAL</label>
                            <div class="input-group bg-light rounded-4 px-3 border-0">
                                <span class="input-group-text bg-transparent border-0 text-muted"><i class="ti ti-user-edit fs-5"></i></span>
                                <input type="text" name="name" class="form-control bg-transparent border-0 py-3 fs-14 fw-700" 
                                       value="{{ auth()->user()->name }}" required>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-800 text-muted letter-spacing-1">ALAMAT EMAIL</label>
                            <div class="input-group bg-light rounded-4 px-3 border-0 opacity-50">
                                <span class="input-group-text bg-transparent border-0 text-muted"><i class="ti ti-mail-opened fs-5"></i></span>
                                <input type="email" class="form-control bg-transparent border-0 py-3 fs-14 fw-700" 
                                       value="{{ auth()->user()->email }}" readonly>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-800 text-muted letter-spacing-1">NOMOR TELEPON</label>
                            <div class="input-group bg-light rounded-4 px-3 border-0 opacity-50">
                                <span class="input-group-text bg-transparent border-0 text-muted"><i class="ti ti-phone-check fs-5"></i></span>
                                <input type="text" class="form-control bg-transparent border-0 py-3 fs-14 fw-700" 
                                       value="{{ auth()->user()->phone ?? '-' }}" readonly>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" class="btn btn-primary w-100 rounded-4 py-3 fw-800 shadow-lg" style="letter-spacing:1px; background: linear-gradient(135deg, #4f46e5, #3730a3);">PERBARUI IDENTITAS</button>
                </div>
            </form>
        </div>
    </div>
  </div>

  <script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
  <script>
    $('#sidebarToggle').on('click', function() {
      $('#sidebar').toggleClass('show');
    });
    
    // Close sidebar on small screens when clicking outside
    $(document).on('click', function(e) {
      if ($(window).width() < 1200) {
        if (!$(e.target).closest('#sidebar, #sidebarToggle').length) {
          $('#sidebar').removeClass('show');
        }
      }
    });

    // Add visual feedback on active nav
    $('.sidebar-link-pro').on('click', function() {
        if(!$(this).hasClass('active')) {
            $('.sidebar-link-pro').removeClass('active');
            $(this).addClass('active');
        }
    });
  </script>
  @stack('modals')
  @stack('js')
</body>
</html>