<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menunggu Persetujuan - {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('startbootstrap-sb-admin-2-gh-pages/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --primary: #6366f1; --success: #10b981; --warning: #f59e0b; --dark: #0f172a; --text-primary: #f1f5f9; --text-secondary: #94a3b8; --text-muted: #64748b; --glass-bg: rgba(255,255,255,0.05); --glass-border: rgba(255,255,255,0.1); }
        body { font-family: 'Inter', sans-serif; background: var(--dark); min-height: 100vh; display: flex; align-items: center; justify-content: center; color: var(--text-primary); }
        .bg-layer { position: fixed; inset: 0; z-index: 0; overflow: hidden; }
        .bg-gradient { position: absolute; inset: -50%; background: radial-gradient(ellipse 80% 60% at 50% 50%, rgba(245,158,11,0.1) 0%, transparent 60%); animation: gradientShift 20s ease-in-out infinite alternate; }
        @keyframes gradientShift { 0% { transform: translate(0,0); } 100% { transform: translate(5%,-5%); } }
        .container { position: relative; z-index: 1; max-width: 520px; padding: 20px; width: 100%; }
        .card { background: var(--glass-bg); backdrop-filter: blur(20px); border: 1px solid var(--glass-border); border-radius: 24px; padding: 48px 40px; text-align: center; animation: appear 0.8s ease-out; }
        @keyframes appear { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        .icon-wrapper { width: 96px; height: 96px; margin: 0 auto 24px; background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(99,102,241,0.1)); border-radius: 50%; display: flex; align-items: center; justify-content: center; position: relative; }
        .icon-wrapper i { font-size: 2.5rem; color: var(--warning); animation: pulse 2s ease-in-out infinite; }
        @keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.1); } 100% { transform: scale(1); } }
        .icon-wrapper .ring { position: absolute; inset: -8px; border-radius: 50%; border: 2px solid rgba(245,158,11,0.2); animation: ringPulse 2s ease-in-out infinite; }
        @keyframes ringPulse { 0% { transform: scale(1); opacity: 1; } 100% { transform: scale(1.2); opacity: 0; } }
        h1 { font-size: 1.5rem; font-weight: 700; margin-bottom: 8px; }
        p { color: var(--text-secondary); font-size: 0.95rem; line-height: 1.6; margin-bottom: 8px; }
        .status-badge { display: inline-flex; align-items: center; gap: 8px; padding: 8px 20px; background: rgba(245,158,11,0.1); border: 1px solid rgba(245,158,11,0.2); border-radius: 20px; color: var(--warning); font-size: 0.85rem; font-weight: 500; margin: 20px 0; }
        .steps { text-align: left; margin: 24px 0; }
        .step { display: flex; align-items: flex-start; gap: 12px; padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .step:last-child { border-bottom: none; }
        .step .num { width: 28px; height: 28px; border-radius: 50%; background: rgba(99,102,241,0.1); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 600; flex-shrink: 0; }
        .step .text { font-size: 0.85rem; color: var(--text-secondary); }
        .step .text strong { color: var(--text-primary); }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 12px 32px; background: linear-gradient(135deg, var(--primary), #4f46e5); border: none; border-radius: 12px; color: white; font-family: 'Inter', sans-serif; font-size: 0.95rem; font-weight: 600; cursor: pointer; text-decoration: none; transition: all 0.3s ease; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 16px 32px -8px rgba(99,102,241,0.4); }
        .btn-outline { background: transparent; border: 1.5px solid rgba(255,255,255,0.1); color: var(--text-secondary); }
        .btn-outline:hover { background: rgba(255,255,255,0.05); color: var(--text-primary); box-shadow: none; }
        .actions { display: flex; gap: 12px; justify-content: center; margin-top: 24px; flex-wrap: wrap; }
    </style>
</head>
<body>
    <div class="bg-layer"><div class="bg-gradient"></div></div>
    <div class="container">
        <div class="card">
            <div class="icon-wrapper">
                <div class="ring"></div>
                <i class="fas fa-clock"></i>
            </div>
            <h1>Menunggu Persetujuan</h1>
            <p>Pendaftaran perusahaan Anda telah kami terima dan sedang dalam proses review oleh admin.</p>

            <div class="status-badge">
                <i class="fas fa-hourglass-half"></i> Status: Pending Review
            </div>

            <div class="steps">
                <div class="step">
                    <div class="num"><i class="fas fa-check"></i></div>
                    <div class="text"><strong>✓ Tahap 1: Pendaftaran</strong><br>Data perusahaan telah berhasil dikirim.</div>
                </div>
                <div class="step">
                    <div class="num">2</div>
                    <div class="text"><strong>Tahap 2: Review Admin</strong><br>Admin akan memverifikasi data dan dokumen perusahaan.</div>
                </div>
                <div class="step">
                    <div class="num">3</div>
                    <div class="text"><strong>Tahap 3: Aktivasi</strong><br>Jika disetujui, Anda akan menerima email aktivasi untuk mulai menggunakan akun.</div>
                </div>
            </div>

            <p style="font-size:0.85rem;color:var(--text-muted);">
                <i class="fas fa-envelope"></i> Proses review biasanya memakan waktu 1x24 jam. 
                Anda akan menerima notifikasi email setelah akun diaktifkan.
            </p>

            <div class="actions">
                <a href="{{ route('login') }}" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Kembali ke Login
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if (session('success'))
            Swal.fire({ icon: 'success', title: 'Terdaftar!', text: '{{ session('success') }}', timer: 4000, showConfirmButton: false, background: '#1e293b', color: '#f1f5f9', iconColor: '#10b981' });
        @endif
    </script>
</body>
</html>
