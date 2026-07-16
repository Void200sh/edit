<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Email</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f6f9; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #6366f1, #4f46e5); padding: 40px 32px; text-align: center; }
        .header h1 { color: #ffffff; font-size: 24px; margin: 0; font-weight: 700; }
        .header p { color: rgba(255,255,255,0.85); margin: 8px 0 0; font-size: 14px; }
        .body { padding: 40px 32px; }
        .body p { color: #374151; font-size: 15px; line-height: 1.6; margin: 0 0 16px; }
        .btn { display: inline-block; padding: 14px 36px; background: linear-gradient(135deg, #6366f1, #4f46e5); color: #ffffff; text-decoration: none; border-radius: 10px; font-size: 15px; font-weight: 600; margin: 24px 0; }
        .btn:hover { background: linear-gradient(135deg, #4f46e5, #4338ca); }
        .footer { padding: 24px 32px; border-top: 1px solid #e5e7eb; text-align: center; }
        .footer p { color: #9ca3af; font-size: 12px; margin: 0; }
        .info-box { background: #f0f5ff; border: 1px solid #dbeafe; border-radius: 10px; padding: 16px; margin: 16px 0; }
        .info-box p { color: #1e40af; font-size: 13px; margin: 0; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Verifikasi Email</h1>
            <p>{{ config('app.name') }} - Sistem Praktik Kerja Lapangan</p>
        </div>
        <div class="body">
            <p>Halo <strong>{{ $user->name }}</strong>,</p>
            <p>Terima kasih telah mendaftar di <strong>{{ config('app.name') }}</strong>. Silakan klik tombol di bawah ini untuk memverifikasi alamat email Anda.</p>

            <div class="text-center">
                <a href="{{ $verificationUrl }}" class="btn">Verifikasi Email</a>
            </div>

            <div class="info-box">
                <p><strong>⚠️ Perhatian:</strong> Link verifikasi ini akan berlaku selama <strong>24 jam</strong>. Jika Anda tidak memverifikasi dalam waktu tersebut, Anda perlu mengirim ulang link verifikasi.</p>
            </div>

            <p style="font-size:13px;color:#6b7280;">Jika tombol di atas tidak berfungsi, salin dan tempel URL berikut ke browser Anda:</p>
            <p style="font-size:12px;color:#6366f1;word-break:break-all;">{{ $verificationUrl }}</p>

            <p style="font-size:13px;color:#6b7280;margin-top:24px;">Abaikan email ini jika Anda tidak mendaftar di {{ config('app.name') }}.</p>

            <p style="margin-top:24px;">Salam,<br><strong>Tim {{ config('app.name') }}</strong></p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
