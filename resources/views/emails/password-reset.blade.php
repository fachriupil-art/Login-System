<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 8px; }
        .header { text-align: center; margin-bottom: 20px; }
        .btn { display: inline-block; padding: 12px 24px; background-color: #2563eb; color: #ffffff !important; text-decoration: none; border-radius: 6px; font-weight: bold; margin: 20px 0; }
        .footer { font-size: 12px; color: #64748b; text-align: center; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Reset Password Anda</h2>
        </div>
        <p>Halo,</p>
        <p>Anda menerima email ini karena kami menerima permintaan reset password untuk akun Anda di sistem <strong>Jasa Printer</strong>.</p>
        <p>Silakan klik tombol di bawah ini untuk mereset password Anda:</p>
        
        <div style="text-align: center;">
            <a href="{{ route('password.reset', ['token' => $token]) . '?email=' . urlencode($email) }}" class="btn">Reset Password</a>
        </div>

        <p>Masa berlaku link ini terbatas. Jika Anda tidak merasa melakukan permintaan ini, abaikan email ini.</p>
        
        <div class="footer">
            &copy; {{ date('Y') }} Jasa Printer. Seluruh Hak Cipta.
        </div>
    </div>
</body>
</html>
