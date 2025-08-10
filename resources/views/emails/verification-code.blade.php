<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode Verifikasi - Satu Pintu</title>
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
        .code-container {
            background-color: #f9fafb;
            border: 2px dashed #ec4899;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            margin: 30px 0;
        }
        .code-label {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .verification-code {
            font-size: 32px;
            font-weight: bold;
            color: #be185d;
            letter-spacing: 8px;
            font-family: 'Courier New', monospace;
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
            <h1>Verifikasi Email Anda</h1>
        </div>

        <div class="content">
            <div class="welcome-text">
                Halo {{ $userName }}!
            </div>

            <div class="description">
                Terima kasih telah mendaftar di Satu Pintu. Untuk menyelesaikan proses verifikasi email Anda, silakan gunakan kode verifikasi berikut:
            </div>

            <div class="code-container">
                <div class="code-label">Kode Verifikasi Anda:</div>
                <div class="verification-code">{{ $verificationCode }}</div>
            </div>

            <div class="warning">
                <strong>Penting:</strong> Kode ini akan kedaluwarsa dalam 15 menit untuk keamanan akun Anda. Jangan bagikan kode ini kepada siapapun.
            </div>

            <div class="description">
                Jika Anda tidak melakukan permintaan ini, silakan abaikan email ini. Untuk bantuan lebih lanjut, hubungi tim support kami.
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
