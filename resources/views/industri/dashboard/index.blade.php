@extends('layouts.admin')

@section('title', 'Dashboard Industri')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4 animate-fade-in">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-building text-warning"></i> Dashboard Industri</h1>
    <div>
        <span class="badge badge-warning p-2 shadow-sm">
            <i class="fas fa-calendar-alt"></i> {{ now()->format('d F Y') }}
        </span>
    </div>
</div>

<div class="row">
    <div class="col-xl-4 col-md-6 mb-4 animate-slide-up stagger-1">
        <div class="card border-left-primary shadow h-100 py-2 card-stats">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Lowongan Aktif</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $lowonganCount }}</div>
                        <small class="text-muted">Posisi tersedia</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-briefcase fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                <div class="progress progress-xs">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: 100%"></div>
                </div>
            </div>
            <i class="fas fa-briefcase icon-bg"></i>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-4 animate-slide-up stagger-2">
        <div class="card border-left-warning shadow h-100 py-2 card-stats">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Pelamar</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pelamarCount }}</div>
                        <small class="text-muted">Mendaftar</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                <div class="progress progress-xs">
                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $pelamarCount > 0 ? '100' : '0' }}%"></div>
                </div>
            </div>
            <i class="fas fa-user-plus icon-bg"></i>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-4 animate-slide-up stagger-3">
        <div class="card border-left-info shadow h-100 py-2 card-stats">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Kuota Tersedia</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $kuotaTersedia }}</div>
                        <small class="text-muted">Masih bisa diisi</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chair fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                <div class="progress progress-xs">
                    <div class="progress-bar bg-info" role="progressbar" style="width: {{ $kuotaTersedia > 0 ? '100' : '0' }}%"></div>
                </div>
            </div>
            <i class="fas fa-door-open icon-bg"></i>
        </div>
    </div>
</div>

<div class="card shadow mb-4 animate-fade-in">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-file-signature"></i> Pengajuan Terbaru
        </h6>
        <a href="{{ route('industri.pengajuan.index') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-eye"></i> Lihat Semua
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Siswa</th>
                        <th>Lowongan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentPengajuan as $key => $p)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user-circle fa-lg text-primary mr-2"></i>
                                <span>{{ $p->siswa->user->name ?? '-' }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-light">{{ $p->lowongan->posisi ?? '-' }}</span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($p->created_at)->format('d/m/Y') }}</td>
                        <td>
                            @php
                                $badge = match($p->status) {
                                    'pending' => 'badge-warning',
                                    'disetujui' => 'badge-success',
                                    'ditolak' => 'badge-danger',
                                    default => 'badge-info'
                                };
                            @endphp
                            <span class="badge {{ $badge }}">{{ ucfirst($p->status) }}</span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('industri.pengajuan.show', $p->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted">Belum ada pengajuan masuk.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection