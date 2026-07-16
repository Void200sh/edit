<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Industri - {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('startbootstrap-sb-admin-2-gh-pages/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    {!! NoCaptcha::renderJs() !!}
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --primary: #6366f1; --primary-dark: #4f46e5; --primary-light: #a5b4fc;
            --accent: #06b6d4; --success: #10b981; --danger: #ef4444; --warning: #f59e0b;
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
        .container { position: relative; z-index: 1; max-width: 720px; margin: 0 auto; padding: 40px 20px; }
        .card {
            background: var(--glass-bg); backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border); border-radius: 24px;
            box-shadow: var(--glass-shadow); padding: 40px;
            animation: containerAppear 0.8s ease-out;
        }
        @keyframes containerAppear { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        .card-header { text-align: center; margin-bottom: 32px; }
        .card-header .icon {
            width: 72px; height: 72px; margin: 0 auto 16px;
            background: linear-gradient(135deg, #8b5cf6, #6366f1);
            border-radius: 20px; display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; color: white;
            box-shadow: 0 16px 32px -8px rgba(99,102,241,0.3);
        }
        .card-header h2 { font-size: 1.5rem; font-weight: 700; }
        .card-header p { color: var(--text-muted); font-size: 0.9rem; margin-top: 4px; }
        .section-title {
            font-size: 0.85rem; font-weight: 600; color: var(--primary-light);
            margin-bottom: 20px; padding-bottom: 8px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex; align-items: center; gap: 8px;
        }
        .section-title i { font-size: 1rem; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 6px; font-size: 0.85rem; font-weight: 500; color: var(--text-secondary); }
        .form-group label .required { color: var(--danger); }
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
        textarea.form-input { resize: vertical; min-height: 80px; }
        select.form-input { cursor: pointer; }
        select.form-input option { background: var(--dark-card); color: var(--text-primary); }
        .row { display: flex; gap: 16px; margin-bottom: 0; }
        .row .form-group { flex: 1; }

        /* File upload */
        .file-upload {
            position: relative; padding: 24px;
            border: 2px dashed rgba(255,255,255,0.1); border-radius: 12px;
            text-align: center; cursor: pointer; transition: all 0.3s ease;
            background: rgba(255,255,255,0.02);
        }
        .file-upload:hover { border-color: var(--primary); background: rgba(99,102,241,0.04); }
        .file-upload.has-file { border-color: var(--success); background: rgba(16,185,129,0.04); }
        .file-upload .upload-icon { font-size: 2rem; color: var(--text-muted); margin-bottom: 8px; }
        .file-upload .upload-text { font-size: 0.85rem; color: var(--text-muted); }
        .file-upload .upload-text strong { color: var(--text-secondary); }
        .file-upload .file-name { font-size: 0.8rem; color: var(--success); margin-top: 8px; display: none; }
        .file-upload.has-file .file-name { display: block; }
        .file-upload input[type="file"] { display: none; }

        .btn-submit {
            width: 100%; padding: 14px 24px;
            background: linear-gradient(135deg, #8b5cf6, var(--primary-dark));
            border: none; border-radius: 12px; color: white;
            font-family: 'Inter', sans-serif; font-size: 1rem; font-weight: 600;
            cursor: pointer; transition: all 0.3s ease; display: flex;
            align-items: center; justify-content: center; gap: 8px; margin-top: 8px;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 16px 32px -8px rgba(99,102,241,0.4); }
        .btn-submit:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
        .divider { display: flex; align-items: center; gap: 16px; margin: 20px 0; color: var(--text-muted); font-size: 0.8rem; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.08), transparent); }
        .login-link { text-align: center; margin-top: 16px; }
        .login-link a { color: var(--primary-light); text-decoration: none; font-weight: 600; transition: all 0.3s ease; }
        .login-link a:hover { color: var(--accent-light); }
        .recaptcha-wrapper { margin-bottom: 20px; display: flex; justify-content: center; }
        @media (max-width: 600px) { .card { padding: 24px; } .row { flex-direction: column; gap: 0; } }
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
                <div class="icon"><i class="fas fa-building"></i></div>
                <h2>Daftar Sebagai Industri</h2>
                <p>Isi data perusahaan Anda untuk bermitra PKL</p>
            </div>

            <form method="POST" action="{{ route('register.industry') }}" enctype="multipart/form-data" id="registerForm">
                @csrf

                <!-- Data Perusahaan -->
                <div class="section-title"><i class="fas fa-building"></i> Data Perusahaan</div>

                <div class="row">
                    <div class="form-group">
                        <label>Nama Perusahaan <span class="required">*</span></label>
                        <input type="text" name="nama_perusahaan" class="form-input @error('nama_perusahaan') is-invalid @enderror"
                               value="{{ old('nama_perusahaan') }}" required placeholder="Nama lengkap perusahaan">
                        @error('nama_perusahaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Penanggung Jawab <span class="required">*</span></label>
                        <input type="text" name="pic_name" class="form-input @error('pic_name') is-invalid @enderror"
                               value="{{ old('pic_name') }}" required placeholder="Nama PIC perusahaan">
                        @error('pic_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Bidang Usaha <span class="required">*</span></label>
                        <select name="bidang_usaha" class="form-input @error('bidang_usaha') is-invalid @enderror" required>
                            <option value="">Pilih Bidang Usaha</option>
                            @foreach($bidangUsaha as $bidang)
                                <option value="{{ $bidang }}" {{ old('bidang_usaha') == $bidang ? 'selected' : '' }}>{{ $bidang }}</option>
                            @endforeach
                        </select>
                        @error('bidang_usaha') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>No. Telepon</label>
                        <input type="text" name="no_telp" class="form-input @error('no_telp') is-invalid @enderror"
                               value="{{ old('no_telp') }}" placeholder="08xxxxxxxxxx">
                        @error('no_telp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-input @error('alamat') is-invalid @enderror"
                              rows="2" placeholder="Alamat lengkap perusahaan">{{ old('alamat') }}</textarea>
                    @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Kontak (Email/Website)</label>
                        <input type="text" name="kontak" class="form-input @error('kontak') is-invalid @enderror"
                               value="{{ old('kontak') }}" placeholder="Email atau website perusahaan">
                        @error('kontak') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label>Deskripsi Perusahaan</label>
                    <textarea name="deskripsi" class="form-input @error('deskripsi') is-invalid @enderror"
                              rows="3" placeholder="Deskripsi singkat tentang perusahaan">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Data Akun -->
                <div class="section-title" style="margin-top:32px;"><i class="fas fa-user-circle"></i> Data Akun</div>

                <div class="row">
                    <div class="form-group">
                        <label>Nama Admin <span class="required">*</span></label>
                        <input type="text" name="name" class="form-input @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" required placeholder="Nama admin perusahaan">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Email <span class="required">*</span></label>
                        <input type="email" name="email" class="form-input @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" required placeholder="admin@perusahaan.com">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Password <span class="required">*</span></label>
                        <input type="password" name="password" class="form-input @error('password') is-invalid @enderror"
                               required placeholder="Minimal 8 karakter">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password <span class="required">*</span></label>
                        <input type="password" name="password_confirmation" class="form-input" required placeholder="Ulangi password">
                    </div>
                </div>

                <!-- Dokumen -->
                <div class="section-title" style="margin-top:32px;"><i class="fas fa-file"></i> Dokumen Perusahaan</div>

                <div class="row">
                    <div class="form-group">
                        <label>File NIB <span class="required">*</span></label>
                        <div class="file-upload" onclick="this.querySelector('input').click()">
                            <input type="file" name="nib_file" accept=".pdf,.jpg,.jpeg,.png" onchange="previewFile(this, 'nib')" required>
                            <div class="upload-icon"><i class="fas fa-file-pdf"></i></div>
                            <div class="upload-text">Klik untuk upload <strong>NIB</strong><br><small>PDF/JPG/PNG, max 2MB</small></div>
                            <div class="file-name" id="nib-name"></div>
                        </div>
                        @error('nib_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>File NPWP <span class="required">*</span></label>
                        <div class="file-upload" onclick="this.querySelector('input').click()">
                            <input type="file" name="npwp_file" accept=".pdf,.jpg,.jpeg,.png" onchange="previewFile(this, 'npwp')" required>
                            <div class="upload-icon"><i class="fas fa-file-invoice"></i></div>
                            <div class="upload-text">Klik untuk upload <strong>NPWP</strong><br><small>PDF/JPG/PNG, max 2MB</small></div>
                            <div class="file-name" id="npwp-name"></div>
                        </div>
                        @error('npwp_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Logo Perusahaan</label>
                        <div class="file-upload" onclick="this.querySelector('input').click()">
                            <input type="file" name="logo_file" accept=".jpg,.jpeg,.png,.svg" onchange="previewFile(this, 'logo')">
                            <div class="upload-icon"><i class="fas fa-image"></i></div>
                            <div class="upload-text">Klik untuk upload <strong>Logo</strong><br><small>JPG/PNG/SVG, max 2MB (opsional)</small></div>
                            <div class="file-name" id="logo-name"></div>
                        </div>
                        @error('logo_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Foto Tampak Depan <span class="required">*</span></label>
                        <div class="file-upload" onclick="this.querySelector('input').click()">
                            <input type="file" name="photo_file" accept=".jpg,.jpeg,.png" onchange="previewFile(this, 'photo')" required>
                            <div class="upload-icon"><i class="fas fa-camera"></i></div>
                            <div class="upload-text">Klik untuk upload <strong>Foto Depan</strong><br><small>JPG/PNG, max 2MB</small></div>
                            <div class="file-name" id="photo-name"></div>
                        </div>
                        @error('photo_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label>Company Profile</label>
                    <div class="file-upload" onclick="this.querySelector('input').click()">
                        <input type="file" name="company_profile" accept=".pdf" onchange="previewFile(this, 'profile')">
                        <div class="upload-icon"><i class="fas fa-file-alt"></i></div>
                        <div class="upload-text">Klik untuk upload <strong>Company Profile</strong><br><small>PDF, max 5MB (opsional)</small></div>
                        <div class="file-name" id="profile-name"></div>
                    </div>
                    @error('company_profile') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="recaptcha-wrapper" style="margin-top: 24px;">
                    {!! NoCaptcha::display() !!}
                </div>
                @error('g-recaptcha-response') <div class="invalid-feedback" style="display:block;text-align:center;">{{ $message }}</div> @enderror

                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="fas fa-paper-plane"></i>
                    <span>Kirim Pendaftaran</span>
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
        // File preview
        function previewFile(input, prefix) {
            const nameEl = document.getElementById(prefix + '-name');
            const uploadEl = input.closest('.file-upload');
            if (input.files && input.files[0]) {
                nameEl.textContent = '📄 ' + input.files[0].name + ' (' + (input.files[0].size / 1024).toFixed(1) + ' KB)';
                uploadEl.classList.add('has-file');
            } else {
                nameEl.textContent = '';
                uploadEl.classList.remove('has-file');
            }
        }

        // Submit loading
        document.getElementById('registerForm')?.addEventListener('submit', function(e) {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim Pendaftaran...';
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
