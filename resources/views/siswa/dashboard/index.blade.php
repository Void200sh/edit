@extends('layouts.admin')
@section('title', 'Dashboard Siswa')
@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4 animate-fade-in">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-user-graduate text-info"></i> Dashboard Siswa</h1>
    <div>
        <span class="badge badge-info p-2 shadow-sm">
            <i class="fas fa-calendar-alt"></i> {{ now()->format('d F Y') }}
        </span>
    </div>
</div>

<div class="alert alert-info animate-slide-up d-flex align-items-center">
    <div class="mr-3">
        <div class="icon-circle bg-primary text-white" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
            <i class="fas fa-user fa-lg"></i>
        </div>
    </div>
    <div>
        <h5 class="mb-0">Selamat datang, <strong>{{ $siswa->user->name }}</strong>!</h5>
        <small class="mb-0">
            @if($penempatan)
                PKL di <strong>{{ $penempatan->industri->nama_perusahaan ?? '-' }}</strong>
            @else
                Silakan lengkapi data PKL Anda
            @endif
        </small>
    </div>
</div>

<div class="row">
    <div class="col-xl-4 col-md-6 mb-4 animate-slide-up stagger-1">
        <div class="card border-left-primary shadow h-100 py-2 card-stats">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Status PKL</div>
                        <div class="h5 mb-0 font-weight-bold">
                            @php
                                $statusPkl = optional($penempatan)->status ?? 'belum_ada';
                                $labelPkl = match($statusPkl) {
                                    'sudah_ditempatkan' => 'Sudah Ditempatkan',
                                    'menunggu_penempatan' => 'Menunggu',
                                    'belum_ada' => 'Belum Ada',
                                    default => $statusPkl
                                };
                                $badgePkl = match($statusPkl) {
                                    'sudah_ditempatkan' => 'badge-success',
                                    'menunggu_penempatan' => 'badge-warning',
                                    default => 'badge-secondary'
                                };
                            @endphp
                            <span class="badge {{ $badgePkl }} p-2">{{ $labelPkl }}</span>
                        </div>
                        <small class="text-muted">Status terbaru</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-briefcase fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
            <i class="fas fa-check-circle icon-bg"></i>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-4 animate-slide-up stagger-2">
        <div class="card border-left-warning shadow h-100 py-2 card-stats">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Status Laporan</div>
                        <div class="h5 mb-0 font-weight-bold">
                            @if($laporanTerbaru)
                                @php
                                    $badgeLap = match($laporanTerbaru->status) {
                                        'menunggu_review' => 'badge-warning',
                                        'disetujui' => 'badge-success',
                                        'revisi' => 'badge-danger',
                                        default => 'badge-info'
                                    };
                                    $labelLap = match($laporanTerbaru->status) {
                                        'menunggu_review' => 'Menunggu Review',
                                        'disetujui' => 'Disetujui',
                                        'revisi' => 'Revisi',
                                        default => str_replace('_', ' ', $laporanTerbaru->status)
                                    };
                                @endphp
                                <span class="badge {{ $badgeLap }} p-2">{{ $labelLap }}</span>
                            @else
                                <span class="badge badge-secondary p-2">Belum Upload</span>
                            @endif
                        </div>
                        <small class="text-muted">Laporan PKL</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-alt fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
            <i class="fas fa-file-upload icon-bg"></i>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-4 animate-slide-up stagger-3">
        <div class="card border-left-info shadow h-100 py-2 card-stats">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Jumlah Jurnal</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $jumlahJurnal }}</div>
                        <small class="text-muted">Total jurnal ditulis</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-book fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                <div class="progress progress-xs">
                    <div class="progress-bar bg-info" role="progressbar" style="width: {{ min($jumlahJurnal, 100) }}%"></div>
                </div>
            </div>
            <i class="fas fa-pen-alt icon-bg"></i>
        </div>
    </div>
</div>

<div class="row">
    @if($penempatan)
    <div class="col-md-6 mb-4 animate-slide-left">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-info-circle"></i> Informasi Penempatan
                </h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-4 text-muted">Industri</div>
                    <div class="col-8 font-weight-bold">{{ $penempatan->industri->nama_perusahaan ?? '-' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-4 text-muted">Periode</div>
                    <div class="col-8">{{ optional($penempatan->periodePkl)->nama_periode ?? '-' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-4 text-muted">Mulai</div>
                    <div class="col-8">
                        <i class="fas fa-calendar-check text-success"></i>
                        {{ optional($penempatan->periodePkl)->tanggal_mulai ? \Carbon\Carbon::parse($penempatan->periodePkl->tanggal_mulai)->format('d/m/Y') : '-' }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 text-muted">Selesai</div>
                    <div class="col-8">
                        <i class="fas fa-calendar-times text-danger"></i>
                        {{ optional($penempatan->periodePkl)->tanggal_selesai ? \Carbon\Carbon::parse($penempatan->periodePkl->tanggal_selesai)->format('d/m/Y') : '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($pengajuanTerbaru && $pengajuanTerbaru->status == 'pending')
    <div class="col-md-6 mb-4 animate-slide-right">
        <div class="card border-left-warning shadow h-100">
            <div class="card-body d-flex align-items-center">
                <div class="mr-3">
                    <div class="icon-circle bg-warning text-white" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <i class="fas fa-clock fa-lg"></i>
                    </div>
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-1 font-weight-bold">Pengajuan Sedang Diproses</h6>
                    <small class="text-muted">Pengajuan PKL Anda sedang menunggu persetujuan.</small>
                </div>
                <a href="{{ route('siswa.pengajuan.show', $pengajuanTerbaru->id) }}" class="btn btn-sm btn-warning">
                    <i class="fas fa-eye"></i> Detail
                </a>
            </div>
        </div>
    </div>
    @endif
</div>

@if(!$penempatan && !$pengajuanTerbaru)
<div class="card shadow mb-4 animate-fade-in">
    <div class="card-body text-center py-5">
        <i class="fas fa-rocket fa-4x text-primary mb-4 d-block"></i>
        <h4 class="text-gray-800 mb-3">Mulai Perjalanan PKL Anda!</h4>
        <p class="text-muted mb-4">Anda belum memiliki penempatan PKL. Silakan daftar ke industri terlebih dahulu.</p>
        <a href="{{ route('siswa.industri.index') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-building"></i> Lihat Daftar Industri
        </a>
    </div>
</div>
@endif
@endsection