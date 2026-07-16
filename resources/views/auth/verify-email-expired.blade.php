<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Link Kadaluarsa - {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('startbootstrap-sb-admin-2-gh-pages/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --primary: #6366f1; --danger: #ef4444; --warning: #f59e0b; --dark: #0f172a; --text-primary: #f1f5f9; --text-secondary: #94a3b8; --text-muted: #64748b; --glass-bg: rgba(255,255,255,0.05); --glass-border: rgba(255,255,255,0.1); }
        body { font-family: 'Inter', sans-serif; background: var(--dark); min-height: 100vh; display: flex; align-items: center; justify-content: center; color: var(--text-primary); }
        .bg-layer { position: fixed; inset: 0; z-index: 0; overflow: hidden; }
        .bg-gradient { position: absolute; inset: -50%; background: radial-gradient(ellipse 80% 60% at 50% 50%, rgba(239,68,68,0.08) 0%, transparent 60%); animation: gradientShift 20s ease-in-out infinite alternate; }
        @keyframes gradientShift { 0% { transform: translate(0,0); } 100% { transform: translate(5%,-5%); } }
        .container { position: relative; z-index: 1; max-width: 480px; padding: 20px; width: 100%; }
        .card { background: var(--glass-bg); backdrop-filter: blur(20px); border: 1px solid var(--glass-border); border-radius: 24px; padding: 48px 40px; text-align: center; animation: appear 0.8s ease-out; }
        @keyframes appear { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        .icon-wrapper { width: 80px; height: 80px; margin: 0 auto 24px; background: linear-gradient(135deg, rgba(239,68,68,0.12), rgba(245,158,11,0.08)); border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .icon-wrapper i { font-size: 2rem; color: var(--warning); }
        h1 { font-size: 1.4rem; font-weight: 700; margin-bottom: 8px; }
        p { color: var(--text-secondary); font-size: 0.95rem; line-height: 1.6; margin-bottom: 8px; }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 12px 32px; background: linear-gradient(135deg, var(--primary), #4f46e5); border: none; border-radius: 12px; color: white; font-family: 'Inter', sans-serif; font-size: 0.95rem; font-weight: 600; cursor: pointer; text-decoration: none; transition: all 0.3s ease; margin-top: 20px; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 16px 32px -8px rgba(99,102,241,0.4); }
        .btn-outline { background: transparent; border: 1.5px solid rgba(255,255,255,0.1); color: var(--text-secondary); margin-top: 12px; }
        .btn-outline:hover { background: rgba(255,255,255,0.05); color: var(--text-primary); box-shadow: none; }
        .email-display { display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: rgba(99,102,241,0.08); border: 1px solid rgba(99,102,241,0.15); border-radius: 12px; color: var(--primary); font-weight: 500; font-size: 0.9rem; margin: 16px 0; }
    </style>
</head>
<body>
    <div class="bg-layer"><div class="bg-gradient"></div></div>
    <div class="container">
        <div class="card">
            <div class="icon-wrapper">
                <i class="fas fa-clock"></i>
            </div>
            <h1>Link Kadaluarsa</h1>
            <p>Link verifikasi yang Anda gunakan sudah tidak berlaku karena telah melewati batas waktu (24 jam).</p>

            @if(isset($user))
                <div class="email-display">
                    <i class="fas fa-envelope"></i> {{ $user->email }}
                </div>

                <form method="POST" action="{{ route('verification.resend') }}">
                    @csrf
                    <input type="hidden" name="email" value="{{ $user->email }}">
                    <button type="submit" class="btn">
                        <i class="fas fa-paper-plane"></i> Kirim Ulang Link Verifikasi
                    </button>
                </form>
            @else
                <p style="font-size:0.85rem;color:var(--text-muted);">
                    Silakan login dan kirim ulang link verifikasi dari halaman verifikasi email.
                </p>
                <a href="{{ route('login') }}" class="btn">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
            @endif

            <a href="{{ route('login') }}" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i> Kembali ke Login
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if (session('error'))
            Swal.fire({ icon: 'error', title: 'Kadaluarsa', text: '{{ session('error') }}', timer: 3000, showConfirmButton: false, background: '#1e293b', color: '#f1f5f9', iconColor: '#ef4444' });
        @endif
    </script>
</body>
</html>
