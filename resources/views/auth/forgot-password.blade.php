@extends('layout.auth')

@section('title', 'Lupa Sandi')

@section('content')
<div class="auth-visual-side">
    <div class="visual-logo-box">
        <a href="/" style="text-decoration:none; display:flex; align-items:center; gap:15px;">
            <img src="{{ asset('assets/img/logo-pro.png') }}" alt="Logo" style="width:40px; height:40px; border-radius:10px;">
            <span style="color:white; font-weight:900; font-size:1.2rem; letter-spacing:-1px;">{{ $shop_settings['shop_name'] ?? 'PrintPro' }}</span>
        </a>
    </div>

    <div class="visual-content">
        <div class="visual-badge">Security Access</div>
        <h2>Pemulihan<br>Kata Sandi.</h2>
        <p>Jangan khawatir, kami akan membantu Anda masuk kembali ke akun hanya dengan beberapa langkah mudah.</p>
    </div>

    <div class="visual-footer" style="position:relative; z-index:2; font-size:12px; color:rgba(255,255,255,0.4); font-weight:600;">
        &copy; {{ date('Y') }} {{ $shop_settings['shop_name'] ?? 'PrintPro' }} &bull; Enterprise Secure
    </div>
</div>

<div class="auth-form-side">
    <div class="form-header">
        <h1>Lupa Kata Sandi?</h1>
        <p>Masukkan email terdaftar Anda untuk menerima link pemulihan</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success" style="padding: 15px; background: #dcfce7; color: #166534; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('password.email') }}" method="POST">
        @csrf
        
        <div class="input-group-pro">
            <label class="label-pro">Alamat Email</label>
            <div class="input-box">
                <i class="lni lni-envelope"></i>
                <input type="email" name="email" class="control-pro @error('email') is-invalid @enderror" 
                    placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <button type="submit" class="btn-pro" style="margin-top: 20px;">
            Kirim Link Pemulihan <i class="lni lni-pointer"></i>
        </button>

    </form>

    <p class="auth-footer" style="margin-top: 30px;">
        Ingat kata sandi Anda? 
        <a href="{{ route('login') }}" class="auth-link">Kembali Login</a>
    </p>
</div>
@endsection
