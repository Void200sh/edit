<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Disetujui</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f6f9; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #10b981, #059669); padding: 40px 32px; text-align: center; }
        .header .icon { font-size: 48px; margin-bottom: 12px; }
        .header h1 { color: #ffffff; font-size: 24px; margin: 0; font-weight: 700; }
        .header p { color: rgba(255,255,255,0.85); margin: 8px 0 0; font-size: 14px; }
        .body { padding: 40px 32px; }
        .body p { color: #374151; font-size: 15px; line-height: 1.6; margin: 0 0 16px; }
        .btn { display: inline-block; padding: 14px 36px; background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; text-decoration: none; border-radius: 10px; font-size: 15px; font-weight: 600; margin: 24px 0; }
        .btn:hover { background: linear-gradient(135deg, #059669, #047857); }
        .footer { padding: 24px 32px; border-top: 1px solid #e5e7eb; text-align: center; }
        .footer p { color: #9ca3af; font-size: 12px; margin: 0; }
        .info-box { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 16px; margin: 16px 0; }
        .info-box p { color: #166534; font-size: 13px; margin: 0; }
        .detail-box { background: #f9fafb; border-radius: 10px; padding: 20px; margin: 16px 0; }
        .detail-box .row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #e5e7eb; }
        .detail-box .row:last-child { border-bottom: none; }
        .detail-box .label { color: #6b7280; font-size: 13px; }
        .detail-box .value { color: #111827; font-size: 13px; font-weight: 600; text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="icon">✅</div>
            <h1>Pendaftaran Disetujui!</h1>
            <p>{{ config('app.name') }} - Sistem Praktik Kerja Lapangan</p>
        </div>
        <div class="body">
            <p>Kepada Yth. <strong>{{ $user->name }}</strong>,</p>
            <p>Selamat! Pendaftaran perusahaan <strong>{{ $industri->nama_perusahaan }}</strong> telah <strong>disetujui</strong> oleh admin {{ config('app.name') }}.</p>

            <div class="detail-box">
                <div class="row">
                    <span class="label">Nama Perusahaan</span>
                    <span class="value">{{ $industri->nama_perusahaan }}</span>
                </div>
                <div class="row">
                    <span class="label">Penanggung Jawab</span>
                    <span class="value">{{ $industri->pic_name ?? '-' }}</span>
                </div>
                <div class="row">
                    <span class="label">Bidang Usaha</span>
                    <span class="value">{{ $industri->bidang_usaha ?? '-' }}</span>
                </div>
                <div class="row">
                    <span class="label">Status</span>
                    <span class="value" style="color:#10b981;">✅ Disetujui</span>
                </div>
            </div>

            <p>Untuk mulai menggunakan akun, silakan aktivasi dengan mengklik tombol di bawah ini:</p>

            <div class="text-center">
                <a href="{{ $activationUrl }}" class="btn">Aktivasi Akun</a>
            </div>

            <div class="info-box">
                <p><strong>⏰ Batas waktu aktivasi:</strong> Link aktivasi ini berlaku selama <strong>24 jam</strong>. Setelah itu, link akan kadaluarsa dan Anda perlu menghubungi admin untuk mengirim ulang.</p>
            </div>

            <p style="font-size:13px;color:#6b7280;">Jika tombol di atas tidak berfungsi, salin dan tempel URL berikut ke browser Anda:</p>
            <p style="font-size:12px;color:#6366f1;word-break:break-all;">{{ $activationUrl }}</p>

            <p style="margin-top:24px;">Salam,<br><strong>Tim {{ config('app.name') }}</strong></p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
