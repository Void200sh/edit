<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Siswa - {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('startbootstrap-sb-admin-2-gh-pages/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    {!! NoCaptcha::renderJs() !!}
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --primary: #6366f1; --primary-dark: #4f46e5; --primary-light: #a5b4fc;
            --accent: #06b6d4; --accent-light: #67e8f9;
            --success: #10b981; --warning: #f59e0b; --danger: #ef4444;
            --dark: #0f172a; --dark-card: #1e293b;
            --text-primary: #f1f5f9; --text-secondary: #94a3b8; --text-muted: #64748b;
            --glass-bg: rgba(255,255,255,0.05); --glass-border: rgba(255,255,255,0.1);
            --glass-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
        }
        body {
            font-family: 'Inter', sans-serif; background: var(--dark);
            min-height: 100vh; color: var(--text-primary); overflow-x: hidden;
        }
        .bg-layer { position: fixed; inset: 0; z-index: 0; overflow: hidden; }
        .bg-gradient {
            position: absolute; inset: -50%;
            background: radial-gradient(ellipse 80% 60% at 20% 30%, rgba(99,102,241,0.15) 0%, transparent 60%),
                        radial-gradient(ellipse 60% 50% at 80% 70%, rgba(6,182,212,0.12) 0%, transparent 60%);
            animation: gradientShift 20s ease-in-out infinite alternate;
        }
        @keyframes gradientShift {
            0% { transform: translate(0,0) rotate(0deg); }
            100% { transform: translate(5%,-5%) rotate(2deg); }
        }
        .bg-grid {
            position: absolute; inset: 0;
            background-image: linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                            linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 60px 60px; animation: gridFloat 30s linear infinite;
        }
        @keyframes gridFloat { 0% { transform: translateY(0); } 100% { transform: translateY(-60px); } }
        .orb {
            position: absolute; border-radius: 50%; filter: blur(80px); pointer-events: none;
            animation: orbFloat 15s ease-in-out infinite alternate;
        }
        .orb-1 { width: 400px; height: 400px; background: rgba(99,102,241,0.12); top: -10%; left: -5%; }
        .orb-2 { width: 350px; height: 350px; background: rgba(6,182,212,0.1); bottom: -15%; right: -5%; }
        @keyframes orbFloat { 0% { transform: translate(0,0) scale(1); } 100% { transform: translate(30px,-30px) scale(1.1); } }
        .container { position: relative; z-index: 1; max-width: 600px; margin: 0 auto; padding: 40px 20px; }
        .card {
            background: var(--glass-bg); backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border); border-radius: 24px;
            box-shadow: var(--glass-shadow); padding: 40px;
            animation: containerAppear 0.8s ease-out;
        }
        @keyframes containerAppear { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        .card-header { text-align: center; margin-bottom: 32px; }
        .card-header .icon {
            width: 64px; height: 64px; margin: 0 auto 16px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 18px; display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; color: white;
            box-shadow: 0 12px 24px -8px rgba(99,102,241,0.3);
        }
        .card-header h2 { font-size: 1.5rem; font-weight: 700; margin-bottom: 4px; }
        .card-header p { color: var(--text-muted); font-size: 0.9rem; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 6px; font-size: 0.85rem; font-weight: 500; color: var(--text-secondary); }
        .form-input {
            width: 100%; padding: 12px 16px;
            background: rgba(255,255,255,0.04); border: 1.5px solid rgba(255,255,255,0.08);
            border-radius: 12px; color: var(--text-primary); font-size: 0.95rem;
            font-family: 'Inter', sans-serif; transition: all 0.3s ease; outline: none;
        }
        .form-input::placeholder { color: var(--text-muted); }
        .form-input:focus { background: rgba(99,102,241,0.06); border-color: var(--primary); box-shadow: 0 0 0 4px rgba(99,102,241,0.1); }
        .form-input.is-invalid { border-color: var(--danger); box-shadow: 0 0 0 4px rgba(239,68,68,0.1); }
        .invalid-feedback { color: #fca5a5; font-size: 0.8rem; margin-top: 4px; }
        select.form-input { cursor: pointer; }
        select.form-input option { background: var(--dark-card); color: var(--text-primary); }
        .row { display: flex; gap: 16px; margin-bottom: 0; }
        .row .form-group { flex: 1; }
        .btn-submit {
            width: 100%; padding: 14px 24px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none; border-radius: 12px; color: white;
            font-family: 'Inter', sans-serif; font-size: 1rem; font-weight: 600;
            cursor: pointer; transition: all 0.3s ease; display: flex;
            align-items: center; justify-content: center; gap: 8px;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 16px 32px -8px rgba(99,102,241,0.4); }
        .btn-submit:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
        .divider { display: flex; align-items: center; gap: 16px; margin: 24px 0; color: var(--text-muted); font-size: 0.8rem; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.08), transparent); }
        .login-link { text-align: center; }
        .login-link a { color: var(--primary-light); text-decoration: none; font-weight: 600; transition: all 0.3s ease; }
        .login-link a:hover { color: var(--accent-light); }
        .gender-group { display: flex; gap: 12px; }
        .gender-option {
            flex: 1; padding: 10px; text-align: center;
            background: rgba(255,255,255,0.04); border: 1.5px solid rgba(255,255,255,0.08);
            border-radius: 12px; cursor: pointer; transition: all 0.3s ease;
            color: var(--text-muted); font-size: 0.9rem;
        }
        .gender-option:hover { border-color: rgba(255,255,255,0.15); }
        .gender-option.active { border-color: var(--primary); background: rgba(99,102,241,0.1); color: var(--primary-light); }
        .gender-option input { display: none; }
        @media (max-width: 600px) { .card { padding: 24px; } .row { flex-direction: column; gap: 0; } }
        .recaptcha-wrapper { margin-bottom: 20px; display: flex; justify-content: center; }
        .recaptcha-wrapper > div { transform: scale(0.9); transform-origin: center; }
    </style>
</head>
<body>
    <div class="bg-layer">
        <div class="bg-gradient"></div>
        <div class="bg-grid"></div>
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
    </div>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <div class="icon"><i class="fas fa-user-graduate"></i></div>
                <h2>Daftar Sebagai Siswa</h2>
                <p>Isi data diri Anda untuk mendaftar PKL</p>
            </div>

            <form method="POST" action="{{ route('register.student') }}" id="registerForm">
                @csrf

                <div class="row">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-input @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" required placeholder="Masukkan nama lengkap">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>NIS</label>
                        <input type="text" name="nis" class="form-input @error('nis') is-invalid @enderror"
                               value="{{ old('nis') }}" required placeholder="Nomor Induk Siswa">
                        @error('nis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Nama Panggilan (untuk akun)</label>
                        <input type="text" name="nama_lengkap" class="form-input @error('nama_lengkap') is-invalid @enderror"
                               value="{{ old('nama_lengkap') }}" required placeholder="Nama lengkap untuk profil">
                        @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <div class="gender-group">
                            <label class="gender-option {{ old('jenis_kelamin') == 'L' ? 'active' : '' }}">
                                <input type="radio" name="jenis_kelamin" value="L" {{ old('jenis_kelamin') == 'L' ? 'checked' : '' }}>
                                <i class="fas fa-mars"></i> Laki-laki
                            </label>
                            <label class="gender-option {{ old('jenis_kelamin') == 'P' ? 'active' : '' }}">
                                <input type="radio" name="jenis_kelamin" value="P" {{ old('jenis_kelamin') == 'P' ? 'checked' : '' }}>
                                <i class="fas fa-venus"></i> Perempuan
                            </label>
                        </div>
                        @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-input @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" required placeholder="contoh@email.com">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-input @error('tanggal_lahir') is-invalid @enderror"
                               value="{{ old('tanggal_lahir') }}">
                        @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <select name="kelas_id" class="form-input @error('kelas_id') is-invalid @enderror" required>
                        <option value="">Pilih Kelas</option>
                        @foreach($kelasList as $kelas)
                            <option value="{{ $kelas->id }}" {{ old('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                {{ $kelas->tingkat }} {{ $kelas->nama_kelas }} ({{ $kelas->jurusan->nama_jurusan ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                    @error('kelas_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-input @error('alamat') is-invalid @enderror"
                              rows="2" placeholder="Alamat lengkap">{{ old('alamat') }}</textarea>
                    @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>No. Telepon</label>
                        <input type="text" name="no_telp" class="form-input @error('no_telp') is-invalid @enderror"
                               value="{{ old('no_telp') }}" placeholder="08xxxxxxxxxx">
                        @error('no_telp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <hr style="border-color: rgba(255,255,255,0.08); margin: 24px 0;">

                <div class="row">
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-input @error('password') is-invalid @enderror"
                               required placeholder="Minimal 8 karakter" id="password">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-input"
                               required placeholder="Ulangi password">
                    </div>
                </div>

                <div class="recaptcha-wrapper">
                    {!! NoCaptcha::display() !!}
                </div>
                @error('g-recaptcha-response') <div class="invalid-feedback" style="display:block;text-align:center;">{{ $message }}</div> @enderror

                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="fas fa-user-plus"></i>
                    <span>Daftar Sekarang</span>
                </button>

                <div class="divider">atau</div>

                <div class="login-link">
                    <small style="color: var(--text-muted);">Sudah punya akun?</small>
                    <a href="{{ route('login') }}">Login di sini <i class="fas fa-arrow-right"></i></a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Gender selection
        document.querySelectorAll('.gender-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.gender-option').forEach(o => o.classList.remove('active'));
                this.classList.add('active');
                this.querySelector('input').checked = true;
            });
        });

        // Submit loading
        document.getElementById('registerForm')?.addEventListener('submit', function(e) {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mendaftarkan...';
        });

        @if (session('success'))
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session('success') }}', timer: 3000, showConfirmButton: false, background: '#1e293b', color: '#f1f5f9', iconColor: '#10b981' });
        @endif
        @if (session('error'))
            Swal.fire({ icon: 'error', title: 'Gagal!', text: '{{ session('error') }}', timer: 3000, showConfirmButton: false, background: '#1e293b', color: '#f1f5f9', iconColor: '#ef4444' });
        @endif
    </script>
</body>
</html>
