@extends('layouts.admin')

@section('title', 'Dashboard Guru')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4 animate-fade-in">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-chalkboard-teacher text-success"></i> Dashboard Guru</h1>
    <div>
        <span class="badge badge-success p-2 shadow-sm">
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
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Siswa Bimbingan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $siswaCount }}</div>
                        <small class="text-muted">Total bimbingan</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                <div class="progress progress-xs">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: 100%"></div>
                </div>
            </div>
            <i class="fas fa-user-graduate icon-bg"></i>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-4 animate-slide-up stagger-2">
        <div class="card border-left-warning shadow h-100 py-2 card-stats">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Laporan Menunggu Review</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $laporanReviewCount }}</div>
                        <small class="text-muted">Perlu diperiksa</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-alt fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                <div class="progress progress-xs">
                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $laporanReviewCount > 0 ? '100' : '0' }}%"></div>
                </div>
            </div>
            <i class="fas fa-file-signature icon-bg"></i>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-4 animate-slide-up stagger-3">
        <div class="card border-left-info shadow h-100 py-2 card-stats">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Jurnal Hari Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $jurnalHariIni }}</div>
                        <small class="text-muted">Terbaru</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-book fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                <div class="progress progress-xs">
                    <div class="progress-bar bg-info" role="progressbar" style="width: {{ $jurnalHariIni > 0 ? '100' : '0' }}%"></div>
                </div>
            </div>
            <i class="fas fa-pen-alt icon-bg"></i>
        </div>
    </div>
</div>

<div class="card shadow mb-4 animate-fade-in">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-clock"></i> Jurnal Terbaru Siswa Bimbingan
        </h6>
        <a href="{{ route('guru.jurnal.index') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-eye"></i> Lihat Semua
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Aktivitas</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentJurnal as $j)
                    <tr>
                        <td>
                            <span class="badge badge-light">
                                <i class="fas fa-calendar-day"></i>
                                {{ \Carbon\Carbon::parse($j->tanggal)->format('d/m/Y') }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user-circle fa-lg text-primary mr-2"></i>
                                <span>{{ $j->siswa->user->name ?? '-' }}</span>
                            </div>
                        </td>
                        <td>{{ str($j->aktivitas)->limit(60) }}</td>
                        <td class="text-center">
                            <a href="{{ route('guru.jurnal.show', $j->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted">Belum ada jurnal hari ini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection