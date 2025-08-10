<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Satu Pintu</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #ec4899, #be185d);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header img {
            height: 50px;
            margin-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }
        .content {
            padding: 40px 30px;
        }
        .welcome-text {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        .button-container {
            text-align: center;
            margin: 30px 0;
        }
        .reset-button {
            display: inline-block;
            background: linear-gradient(135deg, #ec4899, #be185d);
            color: white;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 16px;
            box-shadow: 0 4px 6px rgba(236, 72, 153, 0.3);
            transition: all 0.3s ease;
        }
        .reset-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(236, 72, 153, 0.4);
        }
        .warning {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin: 20px 0;
            color: #92400e;
            font-size: 14px;
        }
        .footer {
            background-color: #f9fafb;
            padding: 20px 30px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
        .social-links {
            margin-top: 15px;
        }
        .social-links a {
            color: #ec4899;
            text-decoration: none;
            margin: 0 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ asset('assets/img/logo_satu_pintu.png') }}" alt="Satu Pintu" style="filter: brightness(0) invert(1);">
            <h1>Reset Password Anda</h1>
        </div>

        <div class="content">
            <div class="welcome-text">
                Halo {{ $userName }}!
            </div>

            <div class="description">
                Kami menerima permintaan untuk reset password akun Satu Pintu Anda. Silakan klik tombol di bawah ini untuk membuat password baru:
            </div>

            <div class="button-container">
                <a href="{{ $resetLink }}" class="reset-button">Reset Password</a>
            </div>

            <div class="description">
                Jika tombol di atas tidak berfungsi, Anda juga dapat menyalin dan menempelkan URL berikut ke browser Anda:
                <br>
                <a href="{{ $resetLink }}" style="color: #ec4899; word-break: break-all;">{{ $resetLink }}</a>
            </div>

            <div class="warning">
                <strong>Penting:</strong> Link ini akan kedaluwarsa dalam 60 menit untuk keamanan akun Anda. Jika Anda tidak melakukan permintaan reset password, silakan abaikan email ini.
            </div>

            <div class="description">
                Untuk bantuan lebih lanjut, silakan hubungi tim support kami.
            </div>
        </div>

        <div class="footer">
            <p>Email ini dikirim secara otomatis oleh sistem Satu Pintu</p>
            <div class="social-links">
                <a href="https://satupintu.com">Website</a> |
                <a href="mailto:support@satupintu.com">Support</a> |
                <a href="https://instagram.com/satu_pintu.id">Instagram</a>
            </div>
        </div>
    </div>
</body>
</html>