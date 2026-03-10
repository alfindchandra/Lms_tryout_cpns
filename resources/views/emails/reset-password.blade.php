<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Web Falcon</title>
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
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
        .warning-box {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            font-size: 14px;
            color: #856404;
        }
        .info-box {
            background-color: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            font-size: 14px;
            color: #0c5460;
        }
        .footer {
            background-color: #f9f9f9;
            padding: 20px 30px;
            border-top: 1px solid #eee;
            text-align: center;
            font-size: 12px;
            color: #999;
        }
        .divider {
            height: 2px;
            background: linear-gradient(to right, transparent, #f5576c, transparent);
            margin: 30px 0;
        }
        .highlight {
            color: #f5576c;
            font-weight: bold;
        }
        .security-tips {
            background-color: #f0f0f0;
            padding: 15px;
            border-radius: 4px;
            font-size: 13px;
            margin: 20px 0;
        }
        .security-tips ul {
            list-style-position: inside;
            margin-top: 10px;
        }
        .security-tips li {
            margin-bottom: 8px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🔐 Reset Password</h1>
            <p>Web Falcon</p>
        </div>

        <!-- Content -->
        <div class="content">
            <h2>Halo {{ $user->name }}!</h2>
            
            <p>Kami menerima permintaan untuk <span class="highlight">mereset password</span> akun Anda.</p>
            
            <p>Jika Anda yang membuat permintaan ini, klik tombol di bawah untuk membuat password baru:</p>

            <center>
                <a href="{{ $resetUrl }}" class="button">Reset Password Saya</a>
            </center>

            <div class="warning-box">
                <strong>⏱️ Penting:</strong> Link ini hanya berlaku selama <strong>60 menit</strong>. Jika sampai waktu habis, Anda perlu meminta link baru.
            </div>

            <p>Atau salin dan paste URL ini di browser Anda:</p>
            <p style="word-break: break-all; background-color: #f5f5f5; padding: 10px; border-radius: 4px; font-size: 12px;">{{ $resetUrl }}</p>

            <div class="divider"></div>

            <h3 style="color: #333; margin-top: 25px; margin-bottom: 15px;">Jika Anda tidak membuat permintaan ini:</h3>
            <div class="info-box">
                <p><strong>Jangan panik!</strong> Akun Anda <span class="highlight">aman dan terlindungi</span>. Password Anda tidak akan berubah sampai Anda mengakses link di atas dan membuat password baru.</p>
                <p style="margin-top: 10px;">Jika Anda merasa keamanan akun terancam, segera hubungi tim support kami.</p>
            </div>

            <div class="security-tips">
                <strong>💡 Tips Keamanan:</strong>
                <ul>
                    <li>Gunakan password yang kuat (minimal 8 karakter)</li>
                    <li>Kombinasikan huruf besar, kecil, angka, dan simbol</li>
                    <li>Jangan bagikan password dengan siapapun</li>
                    <li>Gunakan password yang berbeda untuk setiap akun</li>
                    <li>Aktifkan two-factor authentication jika tersedia</li>
                </ul>
            </div>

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
