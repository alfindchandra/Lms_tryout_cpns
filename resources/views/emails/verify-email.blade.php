<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - Web Falcon</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        .content {
            padding: 40px 30px;
        }
        .content h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 20px;
        }
        .content p {
            margin-bottom: 15px;
            color: #666;
            line-height: 1.8;
        }
        .button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 40px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: bold;
            text-align: center;
        }
        .button:hover {
            opacity: 0.9;
        }
        .info-box {
            background-color: #f0f4ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            font-size: 14px;
            color: #555;
        }
        .footer {
            background-color: #f9f9f9;
            padding: 20px 30px;
            border-top: 1px solid #eee;
            text-align: center;
            font-size: 12px;
            color: #999;
        }
        .social-links {
            margin: 10px 0;
        }
        .social-links a {
            color: #667eea;
            text-decoration: none;
            margin: 0 10px;
        }
        .divider {
            height: 2px;
            background: linear-gradient(to right, transparent, #667eea, transparent);
            margin: 30px 0;
        }
        .highlight {
            color: #667eea;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🦅 Web Falcon</h1>
            <p>Verifikasi Email Anda</p>
        </div>

        <!-- Content -->
        <div class="content">
            <h2>Halo {{ $user->name }}!</h2>
            
            <p>Terima kasih telah mendaftar di <span class="highlight">Web Falcon</span>.</p>
            
            <p>Kami sangat senang Anda bergabung dengan komunitas kami. Untuk menyelesaikan pendaftaran, silakan verifikasi alamat email Anda dengan mengklik tombol di bawah:</p>

            <center>
                <a href="{{ $verificationUrl }}" class="button">Verifikasi Email Saya</a>
            </center>

            <div class="info-box">
                <strong>⏱️ Penting:</strong> Link verifikasi ini akan berlaku selama <strong>24 jam</strong>. Setelah itu, Anda perlu meminta ulang.
            </div>

            <p>Atau salin dan paste URL ini di browser Anda:</p>
            <p style="word-break: break-all; background-color: #f5f5f5; padding: 10px; border-radius: 4px; font-size: 12px;">{{ $verificationUrl }}</p>

            <div class="divider"></div>

            <p><strong>Jika Anda tidak membuat akun ini:</strong></p>
            <p>Tidak perlu khawatir, cukup abaikan email ini. Akun Anda tidak akan aktif sampai Anda memverifikasi email.</p>

            <p style="margin-top: 30px;">
                Pertanyaan? Hubungi tim support kami di <span class="highlight">support@webfalcon.com</span>
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>&copy; {{ date('Y') }} Web Falcon. Semua hak dilindungi.</p>
            <p style="margin-top: 10px; color: #bbb;">
                Ini adalah email otomatis, mohon jangan balas email ini.
            </p>
        </div>
    </div>
</body>
</html>
