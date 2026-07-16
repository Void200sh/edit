<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Onboarding - {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('startbootstrap-sb-admin-2-gh-pages/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --primary: #6366f1; --primary-dark: #4f46e5; --success: #10b981; --warning: #f59e0b; --danger: #ef4444; --dark: #0f172a; --text-primary: #f1f5f9; --text-secondary: #94a3b8; --text-muted: #64748b; --glass-bg: rgba(255,255,255,0.05); --glass-border: rgba(255,255,255,0.1); }
        body { font-family: 'Inter', sans-serif; background: var(--dark); min-height: 100vh; color: var(--text-primary); }
        .bg-layer { position: fixed; inset: 0; z-index: 0; overflow: hidden; }
        .bg-gradient { position: absolute; inset: -50%; background: radial-gradient(ellipse 80% 60% at 20% 30%, rgba(99,102,241,0.1) 0%, transparent 60%); animation: gradientShift 20s ease-in-out infinite alternate; }
        @keyframes gradientShift { 0% { transform: translate(0,0); } 100% { transform: translate(5%,-5%); } }
        .container { position: relative; z-index: 1; max-width: 720px; margin: 0 auto; padding: 40px 20px; }
        .card { background: var(--glass-bg); backdrop-filter: blur(20px); border: 1px solid var(--glass-border); border-radius: 24px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); padding: 40px; animation: appear 0.8s ease-out; }
        @keyframes appear { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        .header { text-align: center; margin-bottom: 32px; }
        .header .icon { width: 72px; height: 72px; margin: 0 auto 16px; background: linear-gradient(135deg, #8b5cf6, #6366f1); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; color: white; }
        .header h1 { font-size: 1.5rem; font-weight: 700; }
        .header p { color: var(--text-muted); font-size: 0.9rem; margin-top: 4px; }
        .progress-section { background: rgba(255,255,255,0.03); border-radius: 16px; padding: 24px; margin-bottom: 32px; }
        .progress-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
        .progress-header .title { font-size: 0.9rem; font-weight: 600; }
        .progress-header .pct { font-size: 1.3rem; font-weight: 700; color: var(--primary-light); }
        .progress-bar-bg { height: 10px; background: rgba(255,255,255,0.06); border-radius: 5px; overflow: hidden; }
        .progress-bar-fill { height: 100%; border-radius: 5px; background: linear-gradient(90deg, var(--primary), var(--success)); transition: width 0.8s ease; }
        .progress-detail { display: flex; justify-content: space-between; margin-top: 8px; font-size: 0.8rem; color: var(--text-muted); }

        .task-list { display: flex; flex-direction: column; gap: 12px; }
        .task-item { background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.06); border-radius: 14px; padding: 20px; transition: all 0.3s ease; }
        .task-item:hover { background: rgba(255,255,255,0.04); border-color: rgba(255,255,255,0.1); }
        .task-item.completed { border-color: rgba(16,185,129,0.2); background: rgba(16,185,129,0.03); }
        .task-item.completed .task-status { color: var(--success); }
        .task-header { display: flex; align-items: center; gap: 14px; }
        .task-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; }
        .task-icon.pending { background: rgba(99,102,241,0.1); color: var(--primary-light); }
        .task-icon.done { background: rgba(16,185,129,0.1); color: var(--success); }
        .task-info { flex: 1; }
        .task-info .name { font-size: 0.9rem; font-weight: 500; }
        .task-info .desc { font-size: 0.8rem; color: var(--text-muted); margin-top: 2px; }
        .task-status { font-size: 1.2rem; }
        .task-status.done { color: var(--success); }
        .task-status.pending { color: var(--text-muted); }
        .task-actions { margin-top: 16px; padding-top: 16px; border-top: 1px solid rgba(255,255,255,0.06); display: none; }
        .task-item.active .task-actions { display: block; }
        .btn-action { display: inline-flex; align-items: center; gap: 6px; padding: 10px 24px; border: none; border-radius: 10px; font-family: 'Inter', sans-serif; font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease; }
        .btn-primary { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px -6px rgba(99,102,241,0.4); }
        .btn-success { background: linear-gradient(135deg, var(--success), #059669); color: white; }
        .btn-success:hover { transform: translateY(-2px); box-shadow: 0 8px 24px -6px rgba(16,185,129,0.4); }
        .btn-outline { background: transparent; border: 1.5px solid rgba(255,255,255,0.1); color: var(--text-secondary); }
        .btn-outline:hover { background: rgba(255,255,255,0.05); color: var(--text-primary); }
        .file-upload-sm { position: relative; display: inline-block; }
        .file-upload-sm input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
        .form-input-sm { padding: 10px 16px; background: rgba(255,255,255,0.04); border: 1.5px solid rgba(255,255,255,0.08); border-radius: 10px; color: var(--text-primary); font-family: 'Inter', sans-serif; font-size: 0.85rem; width: 100%; }
        .form-input-sm:focus { border-color: var(--primary); outline: none; }
        .complete-banner { text-align: center; padding: 32px; }
        .complete-banner .big-icon { font-size: 4rem; color: var(--success); margin-bottom: 16px; }
        .complete-banner h2 { font-size: 1.4rem; font-weight: 700; margin-bottom: 8px; }
        .complete-banner p { color: var(--text-secondary); margin-bottom: 24px; }
        .row { display: flex; gap: 12px; }
        .row .form-group { flex: 1; }
        @media (max-width: 600px) { .card { padding: 24px; } .row { flex-direction: column; } }
    </style>
</head>
<body>
    <div class="bg-layer"><div class="bg-gradient"></div></div>
    <div class="container">
        <div class="card">
            <div class="header">
                <div class="icon"><i class="fas fa-tasks"></i></div>
                <h1>Selamat Datang, {{ auth()->user()->name }}!</h1>
                <p>Lengkapi data perusahaan Anda untuk mulai menggunakan {{ config('app.name') }}</p>
            </div>

            @if($progress['is_complete'])
                <div class="complete-banner">
                    <div class="big-icon"><i class="fas fa-check-circle"></i></div>
                    <h2>Semua Task Selesai! 🎉</h2>
                    <p>Semua data perusahaan sudah lengkap. Anda sekarang bisa mengakses dashboard.</p>
                    <a href="{{ route('industri.dashboard') }}" class="btn-action btn-success">
                        <i class="fas fa-arrow-right"></i> Masuk ke Dashboard
                    </a>
                </div>
            @else
                <div class="progress-section">
                    <div class="progress-header">
                        <span class="title"><i class="fas fa-chart-line"></i> Progress Kelengkapan</span>
                        <span class="pct">{{ $progress['percentage'] }}%</span>
                    </div>
                    <div class="progress-bar-bg">
                        <div class="progress-bar-fill" style="width: {{ $progress['percentage'] }}%"></div>
                    </div>
                    <div class="progress-detail">
                        <span>{{ $progress['completed'] }} dari {{ $progress['total'] }} task selesai</span>
                        <span>{{ $progress['total'] - $progress['completed'] }} task tersisa</span>
                    </div>
                </div>

                <div class="task-list">
                    @foreach($progress['tasks'] as $task)
                    <div class="task-item {{ $task['completed'] ? 'completed' : '' }}" id="task-{{ $task['id'] }}">
                        <div class="task-header" onclick="toggleTask('{{ $task['id'] }}')" style="cursor:pointer;">
                            <div class="task-icon {{ $task['completed'] ? 'done' : 'pending' }}">
                                <i class="fas {{ $task['icon'] }}"></i>
                            </div>
                            <div class="task-info">
                                <div class="name">{{ $task['label'] }}</div>
                                <div class="desc">
                                    @if($task['completed'])
                                        ✅ Selesai
                                    @elseif(!empty($task['optional']))
                                        ⏭️ Opsional
                                    @else
                                        ⏳ Belum dikerjakan
                                    @endif
                                </div>
                            </div>
                            <div class="task-status {{ $task['completed'] ? 'done' : 'pending' }}">
                                <i class="fas {{ $task['completed'] ? 'fa-check-circle' : 'fa-circle' }}"></i>
                            </div>
                        </div>

                        @if(!$task['completed'])
                        <div class="task-actions" id="actions-{{ $task['id'] }}">
                            <form action="{{ route('industri.onboarding.update', $task['id']) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @if(in_array($task['id'], ['nib', 'npwp', 'photo', 'logo', 'company_profile']))
                                    <div class="file-upload-sm">
                                        <input type="file" name="{{ $task['id'] }}" accept=".pdf,.jpg,.jpeg,.png,.svg" onchange="this.form.submit()" required>
                                        <button type="button" class="btn-action btn-primary" onclick="this.parentElement.querySelector('input').click()">
                                            <i class="fas fa-upload"></i> Upload File
                                        </button>
                                    </div>
                                @elseif(in_array($task['id'], ['pic']))
                                    <div class="row">
                                        <div class="form-group">
                                            <input type="text" name="pic_name" class="form-input-sm" placeholder="Nama PIC" value="{{ $industri->pic_name }}" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="text" name="no_telp" class="form-input-sm" placeholder="No. Telepon" value="{{ $industri->no_telp }}" required>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn-action btn-primary" style="margin-top:8px;">
                                        <i class="fas fa-save"></i> Simpan
                                    </button>
                                @elseif(in_array($task['id'], ['company']))
                                    <div class="form-group" style="margin-bottom:8px;">
                                        <input type="text" name="bidang_usaha" class="form-input-sm" placeholder="Bidang Usaha" value="{{ $industri->bidang_usaha }}" list="bidang-list" required>
                                        <datalist id="bidang-list">
                                            <option value="Teknologi">
                                            <option value="Manufaktur">
                                            <option value="Pendidikan">
                                            <option value="Kesehatan">
                                            <option value="Perbankan">
                                            <option value="Lainnya">
                                        </datalist>
                                    </div>
                                    <div class="form-group" style="margin-bottom:8px;">
                                        <input type="text" name="alamat" class="form-input-sm" placeholder="Alamat Perusahaan" value="{{ $industri->alamat }}" required>
                                    </div>
                                    <div class="form-group" style="margin-bottom:8px;">
                                        <textarea name="deskripsi" class="form-input-sm" rows="2" placeholder="Deskripsi Perusahaan" required>{{ $industri->deskripsi }}</textarea>
                                    </div>
                                    <button type="submit" class="btn-action btn-primary">
                                        <i class="fas fa-save"></i> Simpan
                                    </button>
                                @endif
                            </form>

                            @if(!empty($task['optional']))
                            <form action="{{ route('industri.onboarding.skip', $task['id']) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn-action btn-outline" style="margin-top:8px;">
                                    <i class="fas fa-forward"></i> Lewati
                                </button>
                            </form>
                            @endif
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function toggleTask(id) {
            const el = document.getElementById('actions-' + id);
            const item = document.getElementById('task-' + id);
            if (el) {
                const isActive = item.classList.contains('active');
                document.querySelectorAll('.task-item.active').forEach(i => i.classList.remove('active'));
                if (!isActive) item.classList.add('active');
            }
        }

        @if (session('success'))
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session('success') }}', timer: 3000, showConfirmButton: false, background: '#1e293b', color: '#f1f5f9', iconColor: '#10b981' });
        @endif
        @if (session('error'))
            Swal.fire({ icon: 'error', title: 'Gagal!', text: '{{ session('error') }}', timer: 3000, showConfirmButton: false, background: '#1e293b', color: '#f1f5f9', iconColor: '#ef4444' });
        @endif
    </script>
</body>
</html>
