<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Ditolak</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f6f9; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #ef4444, #dc2626); padding: 40px 32px; text-align: center; }
        .header .icon { font-size: 48px; margin-bottom: 12px; }
        .header h1 { color: #ffffff; font-size: 24px; margin: 0; font-weight: 700; }
        .header p { color: rgba(255,255,255,0.85); margin: 8px 0 0; font-size: 14px; }
        .body { padding: 40px 32px; }
        .body p { color: #374151; font-size: 15px; line-height: 1.6; margin: 0 0 16px; }
        .footer { padding: 24px 32px; border-top: 1px solid #e5e7eb; text-align: center; }
        .footer p { color: #9ca3af; font-size: 12px; margin: 0; }
        .reason-box { background: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; padding: 20px; margin: 16px 0; }
        .reason-box .reason-label { font-size: 12px; color: #991b1b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
        .reason-box .reason-text { color: #b91c1c; font-size: 14px; line-height: 1.6; }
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
            <div class="icon">❌</div>
            <h1>Pendaftaran Ditolak</h1>
            <p>{{ config('app.name') }} - Sistem Praktik Kerja Lapangan</p>
        </div>
        <div class="body">
            <p>Kepada Yth. <strong>{{ $user->name }}</strong>,</p>
            <p>Kami informasikan bahwa pendaftaran perusahaan <strong>{{ $industri->nama_perusahaan }}</strong> di {{ config('app.name') }} <strong>tidak dapat disetujui</strong> dengan alasan sebagai berikut:</p>

            <div class="reason-box">
                <div class="reason-label"><i class="fas fa-quote-left"></i> Alasan Penolakan</div>
                <div class="reason-text">{{ $reason }}</div>
            </div>

            <p>Anda dapat mengajukan pendaftaran ulang setelah melengkapi atau memperbaiki data sesuai dengan alasan di atas.</p>

            <div class="text-center" style="margin-top:24px;">
                <a href="{{ route('register.industry') }}" style="display:inline-block;padding:12px 28px;background:#6366f1;color:#ffffff;text-decoration:none;border-radius:8px;font-size:14px;font-weight:600;">Daftar Ulang</a>
            </div>

            <p style="margin-top:24px;">Jika ada pertanyaan, silakan hubungi admin {{ config('app.name') }}.</p>

            <p>Salam,<br><strong>Tim {{ config('app.name') }}</strong></p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
