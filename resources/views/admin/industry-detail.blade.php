@extends('layouts.admin')

@section('title', 'Detail Industri - ' . $industri->nama_perusahaan)

@push('styles')
<style>
    .detail-card { background: var(--dark-card); border-radius: 16px; border: 1px solid rgba(255,255,255,0.06); padding: 24px; margin-bottom: 24px; }
    .detail-card .card-title { font-size: 0.85rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid rgba(255,255,255,0.06); }
    .detail-item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.04); }
    .detail-item:last-child { border-bottom: none; }
    .detail-item .label { color: var(--text-muted); font-size: 0.85rem; }
    .detail-item .value { color: var(--text-primary); font-size: 0.9rem; font-weight: 500; text-align: right; max-width: 60%; }
    .file-preview-item { display: flex; align-items: center; gap: 12px; padding: 12px 16px; background: rgba(255,255,255,0.03); border-radius: 10px; margin-bottom: 8px; transition: all 0.2s ease; }
    .file-preview-item:hover { background: rgba(255,255,255,0.06); }
    .file-preview-item .file-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; }
    .file-preview-item .file-icon.pdf { background: rgba(239,68,68,0.1); color: #ef4444; }
    .file-preview-item .file-icon.image { background: rgba(16,185,129,0.1); color: #10b981; }
    .file-preview-item .file-icon.svg { background: rgba(99,102,241,0.1); color: #6366f1; }
    .file-preview-item .file-info { flex: 1; }
    .file-preview-item .file-info .file-name { font-size: 0.85rem; font-weight: 500; color: var(--text-primary); }
    .file-preview-item .file-info .file-size { font-size: 0.75rem; color: var(--text-muted); }
    .status-badge { display: inline-flex; align-items: center; gap: 6px; padding: 6px 16px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
    .status-badge.pending { background: rgba(245,158,11,0.1); color: #f59e0b; border: 1px solid rgba(245,158,11,0.2); }
    .status-badge.approved { background: rgba(16,185,129,0.1); color: #10b981; border: 1px solid rgba(16,185,129,0.2); }
    .status-badge.rejected { background: rgba(239,68,68,0.1); color: #ef4444; border: 1px solid rgba(239,68,68,0.2); }
    .status-badge.active { background: rgba(59,130,246,0.1); color: #3b82f6; border: 1px solid rgba(59,130,246,0.2); }
    .modal-content { background: var(--dark-card); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; }
    .modal-header { border-bottom: 1px solid rgba(255,255,255,0.06); }
    .modal-footer { border-top: 1px solid rgba(255,255,255,0.06); }
    .modal .btn-close { color: var(--text-primary); }
    .rejection-reason { background: rgba(239,68,68,0.05); border: 1px solid rgba(239,68,68,0.1); border-radius: 10px; padding: 16px; margin-top: 12px; }
    .rejection-reason .reason-label { font-size: 0.8rem; color: var(--text-muted); margin-bottom: 4px; }
    .rejection-reason .reason-text { font-size: 0.9rem; color: #fca5a5; }
</style>
@endpush

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-building text-primary"></i> Detail Industri
    </h1>
    <div>
        <a href="{{ route('admin.industri.index') }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Data Perusahaan -->
        <div class="detail-card animate-slide-up">
            <div class="card-title"><i class="fas fa-building me-2"></i> Data Perusahaan</div>
            <div class="detail-item">
                <span class="label">Nama Perusahaan</span>
                <span class="value">{{ $industri->nama_perusahaan }}</span>
            </div>
            <div class="detail-item">
                <span class="label">Penanggung Jawab</span>
                <span class="value">{{ $industri->pic_name ?? '-' }}</span>
            </div>
            <div class="detail-item">
                <span class="label">Bidang Usaha</span>
                <span class="value">{{ $industri->bidang_usaha ?? '-' }}</span>
            </div>
            <div class="detail-item">
                <span class="label">Alamat</span>
                <span class="value">{{ $industri->alamat ?? '-' }}</span>
            </div>
            <div class="detail-item">
                <span class="label">Kontak</span>
                <span class="value">{{ $industri->kontak ?? '-' }}</span>
            </div>
            <div class="detail-item">
                <span class="label">No. Telepon</span>
                <span class="value">{{ $industri->no_telp ?? '-' }}</span>
            </div>
            <div class="detail-item">
                <span class="label">Deskripsi</span>
                <span class="value">{{ $industri->deskripsi ?? '-' }}</span>
            </div>
            <div class="detail-item">
                <span class="label">Status</span>
                <span class="value">
                    <span class="status-badge {{ $industri->status_industri }}">
                        @if($industri->isPending()) <i class="fas fa-clock"></i> Pending
                        @elseif($industri->isApproved()) <i class="fas fa-check-circle"></i> Disetujui (belum aktivasi)
                        @elseif($industri->isRejected()) <i class="fas fa-times-circle"></i> Ditolak
                        @elseif($industri->isActive()) <i class="fas fa-check-circle"></i> Aktif
                        @endif
                    </span>
                </span>
            </div>
            <div class="detail-item">
                <span class="label">Tanggal Daftar</span>
                <span class="value">{{ $industri->created_at->isoFormat('DD MMMM YYYY, HH:mm') }}</span>
            </div>
            @if($industri->approved_at)
            <div class="detail-item">
                <span class="label">Diproses Pada</span>
                <span class="value">{{ $industri->approved_at->isoFormat('DD MMMM YYYY, HH:mm') }}</span>
            </div>
            @endif
            @if($industri->approver)
            <div class="detail-item">
                <span class="label">Diproses Oleh</span>
                <span class="value">{{ $industri->approver->name }}</span>
            </div>
            @endif
        </div>

        <!-- Data Akun -->
        <div class="detail-card animate-slide-up">
            <div class="card-title"><i class="fas fa-user-circle me-2"></i> Data Akun</div>
            <div class="detail-item">
                <span class="label">Nama Admin</span>
                <span class="value">{{ $industri->user->name ?? '-' }}</span>
            </div>
            <div class="detail-item">
                <span class="label">Email</span>
                <span class="value">{{ $industri->user->email ?? '-' }}</span>
            </div>
            <div class="detail-item">
                <span class="label">Status User</span>
                <span class="value">
                    @if($industri->user->hasVerifiedEmail())
                        <span class="badge badge-success">Email Terverifikasi</span>
                    @else
                        <span class="badge badge-warning">Belum Verifikasi</span>
                    @endif
                </span>
            </div>
        </div>

        <!-- Alasan Penolakan -->
        @if($industri->isRejected() && $industri->rejected_reason)
        <div class="detail-card animate-slide-up" style="border-color: rgba(239,68,68,0.15);">
            <div class="card-title" style="color: #ef4444;"><i class="fas fa-times-circle me-2"></i> Alasan Penolakan</div>
            <div class="rejection-reason">
                <div class="reason-label"><i class="fas fa-quote-left"></i> Alasan dari admin:</div>
                <div class="reason-text">{{ $industri->rejected_reason }}</div>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <!-- Dokumen -->
        <div class="detail-card animate-slide-right">
            <div class="card-title"><i class="fas fa-file me-2"></i> Dokumen</div>

            @if($industri->nib_file)
            <div class="file-preview-item" onclick="previewFile('{{ Storage::disk('public')->url($industri->nib_file) }}', 'NIB')" style="cursor:pointer;">
                <div class="file-icon pdf"><i class="fas fa-file-pdf"></i></div>
                <div class="file-info">
                    <div class="file-name">File NIB</div>
                    <div class="file-size">Klik untuk lihat</div>
                </div>
                <a href="{{ Storage::disk('public')->url($industri->nib_file) }}" target="_blank" class="btn btn-sm btn-outline-light" onclick="event.stopPropagation();">
                    <i class="fas fa-external-link-alt"></i>
                </a>
            </div>
            @endif

            @if($industri->npwp_file)
            <div class="file-preview-item" onclick="previewFile('{{ Storage::disk('public')->url($industri->npwp_file) }}', 'NPWP')" style="cursor:pointer;">
                <div class="file-icon pdf"><i class="fas fa-file-invoice"></i></div>
                <div class="file-info">
                    <div class="file-name">File NPWP</div>
                    <div class="file-size">Klik untuk lihat</div>
                </div>
                <a href="{{ Storage::disk('public')->url($industri->npwp_file) }}" target="_blank" class="btn btn-sm btn-outline-light" onclick="event.stopPropagation();">
                    <i class="fas fa-external-link-alt"></i>
                </a>
            </div>
            @endif

            @if($industri->logo_file)
            <div class="file-preview-item" onclick="previewFile('{{ Storage::disk('public')->url($industri->logo_file) }}', 'Logo')" style="cursor:pointer;">
                <div class="file-icon image"><i class="fas fa-image"></i></div>
                <div class="file-info">
                    <div class="file-name">Logo Perusahaan</div>
                    <div class="file-size">Klik untuk lihat</div>
                </div>
                <a href="{{ Storage::disk('public')->url($industri->logo_file) }}" target="_blank" class="btn btn-sm btn-outline-light" onclick="event.stopPropagation();">
                    <i class="fas fa-external-link-alt"></i>
                </a>
            </div>
            @endif

            @if($industri->photo_file)
            <div class="file-preview-item" onclick="previewFile('{{ Storage::disk('public')->url($industri->photo_file) }}', 'Foto Depan')" style="cursor:pointer;">
                <div class="file-icon image"><i class="fas fa-camera"></i></div>
                <div class="file-info">
                    <div class="file-name">Foto Tampak Depan</div>
                    <div class="file-size">Klik untuk lihat</div>
                </div>
                <a href="{{ Storage::disk('public')->url($industri->photo_file) }}" target="_blank" class="btn btn-sm btn-outline-light" onclick="event.stopPropagation();">
                    <i class="fas fa-external-link-alt"></i>
                </a>
            </div>
            @endif

            @if($industri->company_profile)
            <div class="file-preview-item" onclick="previewFile('{{ Storage::disk('public')->url($industri->company_profile) }}', 'Company Profile')" style="cursor:pointer;">
                <div class="file-icon pdf"><i class="fas fa-file-alt"></i></div>
                <div class="file-info">
                    <div class="file-name">Company Profile</div>
                    <div class="file-size">Klik untuk lihat</div>
                </div>
                <a href="{{ Storage::disk('public')->url($industri->company_profile) }}" target="_blank" class="btn btn-sm btn-outline-light" onclick="event.stopPropagation();">
                    <i class="fas fa-external-link-alt"></i>
                </a>
            </div>
            @endif

            @if(!$industri->nib_file && !$industri->npwp_file && !$industri->logo_file && !$industri->photo_file && !$industri->company_profile)
                <p class="text-muted text-center py-3">Tidak ada dokumen</p>
            @endif
        </div>

        <!-- Actions -->
        @if($industri->isPending())
        <div class="detail-card animate-slide-right">
            <div class="card-title"><i class="fas fa-tasks me-2"></i> Aksi</div>

            <!-- Approve Button -->
            <form action="{{ route('admin.industri.approve', $industri->id) }}" method="POST" class="mb-3">
                @csrf
                <button type="button" class="btn btn-success btn-block w-100" onclick="confirmApprove(this)">
                    <i class="fas fa-check-circle"></i> Setujui Pendaftaran
                </button>
            </form>

            <!-- Reject Button -->
            <button type="button" class="btn btn-danger btn-block w-100" data-toggle="modal" data-target="#rejectModal">
                <i class="fas fa-times-circle"></i> Tolak Pendaftaran
            </button>
        </div>
        @endif
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="previewTitle">Preview File</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body text-center p-0" id="previewBody">
                <iframe id="previewFrame" src="" style="width:100%;height:500px;border:none;border-radius:0 0 16px 16px;"></iframe>
                <img id="previewImage" src="" style="max-width:100%;max-height:500px;display:none;" class="p-3">
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-times-circle text-danger"></i> Tolak Pendaftaran</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('admin.industri.reject', $industri->id) }}" method="POST" id="rejectForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="text-white">Alasan Penolakan</label>
                        <textarea name="rejected_reason" class="form-control bg-dark text-white border-secondary"
                                  rows="4" required placeholder="Jelaskan alasan mengapa pendaftaran ditolak..."></textarea>
                        <small class="text-muted">Minimal 10 karakter. Alasan ini akan dikirim ke email industri.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger" id="rejectBtn">
                        <i class="fas fa-times-circle"></i> Ya, Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function previewFile(url, name) {
        document.getElementById('previewTitle').textContent = 'Preview: ' + name;
        const frame = document.getElementById('previewFrame');
        const image = document.getElementById('previewImage');

        if (url.match(/\.(jpg|jpeg|png|gif|svg)$/i)) {
            frame.style.display = 'none';
            image.style.display = 'inline';
            image.src = url;
        } else {
            frame.style.display = 'block';
            image.style.display = 'none';
            frame.src = url;
        }

        $('#previewModal').modal('show');
    }

    function confirmApprove(btn) {
        Swal.fire({
            title: 'Setujui Industri?',
            text: 'Industri akan menerima email aktivasi untuk mengaktifkan akun mereka.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            confirmButtonText: '<i class="fas fa-check"></i> Ya, Setujui',
            cancelButtonText: 'Batal',
            background: '#1e293b',
            color: '#f1f5f9',
            iconColor: '#f59e0b'
        }).then((result) => {
            if (result.isConfirmed) {
                btn.closest('form').submit();
            }
        });
    }

    document.getElementById('rejectForm')?.addEventListener('submit', function(e) {
        const btn = document.getElementById('rejectBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
    });

    @if (session('success'))
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session('success') }}', timer: 4000, showConfirmButton: false, background: '#1e293b', color: '#f1f5f9', iconColor: '#10b981' });
    @endif
    @if (session('error'))
        Swal.fire({ icon: 'error', title: 'Gagal!', text: '{{ session('error') }}', timer: 3000, showConfirmButton: false, background: '#1e293b', color: '#f1f5f9', iconColor: '#ef4444' });
    @endif
</script>
@endpush
