<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Email - {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('startbootstrap-sb-admin-2-gh-pages/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --primary: #6366f1; --primary-light: #a5b4fc; --success: #10b981; --dark: #0f172a; --text-primary: #f1f5f9; --text-secondary: #94a3b8; --text-muted: #64748b; --glass-bg: rgba(255,255,255,0.05); --glass-border: rgba(255,255,255,0.1); }
        body { font-family: 'Inter', sans-serif; background: var(--dark); min-height: 100vh; display: flex; align-items: center; justify-content: center; color: var(--text-primary); }
        .bg-layer { position: fixed; inset: 0; z-index: 0; overflow: hidden; }
        .bg-gradient { position: absolute; inset: -50%; background: radial-gradient(ellipse 80% 60% at 50% 50%, rgba(99,102,241,0.1) 0%, transparent 60%); animation: gradientShift 20s ease-in-out infinite alternate; }
        @keyframes gradientShift { 0% { transform: translate(0,0); } 100% { transform: translate(5%,-5%); } }
        .container { position: relative; z-index: 1; max-width: 520px; padding: 20px; width: 100%; }
        .card { background: var(--glass-bg); backdrop-filter: blur(20px); border: 1px solid var(--glass-border); border-radius: 24px; padding: 48px 40px; text-align: center; animation: appear 0.8s ease-out; }
        @keyframes appear { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        .icon-wrapper { width: 96px; height: 96px; margin: 0 auto 24px; background: linear-gradient(135deg, rgba(99,102,241,0.15), rgba(16,185,129,0.1)); border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .icon-wrapper i { font-size: 2.5rem; color: var(--primary-light); }
        h1 { font-size: 1.5rem; font-weight: 700; margin-bottom: 12px; }
        p { color: var(--text-secondary); font-size: 0.95rem; line-height: 1.6; margin-bottom: 8px; }
        .email-display { display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: rgba(99,102,241,0.08); border: 1px solid rgba(99,102,241,0.15); border-radius: 12px; color: var(--primary-light); font-weight: 600; font-size: 0.95rem; margin: 16px 0; }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 12px 32px; background: linear-gradient(135deg, var(--primary), #4f46e5); border: none; border-radius: 12px; color: white; font-family: 'Inter', sans-serif; font-size: 0.95rem; font-weight: 600; cursor: pointer; text-decoration: none; transition: all 0.3s ease; margin-top: 20px; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 16px 32px -8px rgba(99,102,241,0.4); }
        .btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; box-shadow: none; }
        .btn-outline { background: transparent; border: 1.5px solid rgba(255,255,255,0.1); color: var(--text-secondary); }
        .btn-outline:hover { background: rgba(255,255,255,0.05); color: var(--text-primary); box-shadow: none; }
        .resend-section { margin-top: 24px; padding-top: 24px; border-top: 1px solid rgba(255,255,255,0.06); }
        .resend-section p { font-size: 0.85rem; color: var(--text-muted); }
        .cooldown { color: var(--text-muted); font-size: 0.85rem; margin-top: 8px; }
        .cooldown.active { color: var(--success); }
    </style>
</head>
<body>
    <div class="bg-layer"><div class="bg-gradient"></div></div>
    <div class="container">
        <div class="card">
            <div class="icon-wrapper">
                <i class="fas fa-envelope-open-text"></i>
            </div>
            <h1>Cek Email Anda</h1>
            <p>Kami telah mengirimkan link verifikasi ke alamat email:</p>
            <div class="email-display">
                <i class="fas fa-envelope"></i>
                {{ auth()->check() ? auth()->user()->email : session('email', old('email', '')) }}
            </div>
            <p style="font-size:0.85rem;color:var(--text-muted);">
                <i class="fas fa-info-circle"></i> Klik link verifikasi di email untuk mengaktifkan akun Anda.<br>
                Jika tidak ada, periksa folder spam atau kirim ulang.
            </p>

            <!-- Resend form -->
            <div class="resend-section">
                <p>Tidak menerima email?</p>
                <form method="POST" action="{{ route('verification.resend') }}" id="resendForm" style="margin-top:12px;">
                    @csrf
                    <input type="hidden" name="email" value="{{ auth()->check() ? auth()->user()->email : session('email', old('email', '')) }}">
                    <button type="submit" class="btn" id="resendBtn">
                        <i class="fas fa-paper-plane"></i> Kirim Ulang Link Verifikasi
                    </button>
                </form>
                <div class="cooldown" id="cooldown"></div>
            </div>

            <a href="{{ route('login') }}" class="btn btn-outline" style="margin-top:16px;">
                <i class="fas fa-arrow-left"></i> Kembali ke Login
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Cooldown timer for resend (60 seconds)
        let cooldownActive = false;
        document.getElementById('resendForm')?.addEventListener('submit', function(e) {
            if (cooldownActive) {
                e.preventDefault();
                return;
            }
            const btn = document.getElementById('resendBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';

            // Start cooldown
            cooldownActive = true;
            let seconds = 60;
            const cooldownEl = document.getElementById('cooldown');
            const interval = setInterval(() => {
                cooldownEl.textContent = 'Tunggu ' + seconds + ' detik untuk kirim ulang';
                cooldownEl.classList.add('active');
                seconds--;
                if (seconds < 0) {
                    clearInterval(interval);
                    cooldownActive = false;
                    cooldownEl.textContent = '';
                    cooldownEl.classList.remove('active');
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-paper-plane"></i> Kirim Ulang Link Verifikasi';
                }
            }, 1000);
        });

        @if (session('success'))
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session('success') }}', timer: 4000, showConfirmButton: false, background: '#1e293b', color: '#f1f5f9', iconColor: '#10b981' });
        @endif
        @if (session('error'))
            Swal.fire({ icon: 'error', title: 'Gagal!', text: '{{ session('error') }}', timer: 3000, showConfirmButton: false, background: '#1e293b', color: '#f1f5f9', iconColor: '#ef4444' });
        @endif
    </script>
</body>
</html>
