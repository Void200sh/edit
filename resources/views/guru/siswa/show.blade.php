@extends('layouts.admin')

@section('title', 'Detail Siswa')

@section('content')
<div class="section-header">
    <h1>Detail Siswa</h1>
    <a href="{{ route('guru.siswa.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h4>Informasi Siswa</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 150px;">Nama</th>
                        <td>{{ $siswa->user->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>NIS</th>
                        <td>{{ $siswa->nis }}</td>
                    </tr>
                    <tr>
                        <th>Kelas</th>
                        <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Industri</th>
                        <td>{{ $siswa->penempatan->first()?->industri?->nama_perusahaan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Guru Pembimbing</th>
                        <td>{{ $siswa->penempatan->first()?->guru?->user?->name ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<ul class="nav nav-tabs" id="siswaTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="jurnal-tab" data-toggle="tab" data-target="#jurnal" type="button" role="tab">
            <i class="fas fa-book"></i> Jurnal
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="laporan-tab" data-toggle="tab" data-target="#laporan" type="button" role="tab">
            <i class="fas fa-file-alt"></i> Laporan
        </button>
    </li>
</ul>
<div class="tab-content" id="siswaTabContent">
    <div class="tab-pane fade show active" id="jurnal" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Aktivitas</th>
                                <th>Dokumentasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($siswa->jurnal as $j)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($j->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ str($j->aktivitas)->limit(100) }}</td>
                                <td>
                                    @if($j->dokumentasi)
                                    <a href="{{ asset('storage/' . $j->dokumentasi) }}" target="_blank" class="btn btn-sm btn-info">
                                        <i class="fas fa-image"></i> Lihat
                                    </a>
                                    @else
                                    -
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center">Belum ada jurnal.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="tab-pane fade" id="laporan" role="tabpanel">
        <div class="card">
            <div class="card-body">
                @if($siswa->laporan)
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 150px;">Status</th>
                        <td>
                            @php
                                $badgeLap = match($siswa->laporan->status) {
                                    'menunggu_review' => 'bg-warning',
                                    'disetujui' => 'bg-success',
                                    'revisi' => 'bg-danger',
                                    'ditolak' => 'bg-danger',
                                    default => 'bg-info'
                                };
                            @endphp
                            <span class="badge {{ $badgeLap }}">{{ ucfirst(str_replace('_', ' ', $siswa->laporan->status)) }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Catatan Guru</th>
                        <td>{{ $siswa->laporan->catatan_guru ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>File</th>
                        <td>
                            @if($siswa->laporan->file)
                            <a href="{{ asset('storage/' . $siswa->laporan->file) }}" class="btn btn-sm btn-success" download>
                                <i class="fas fa-download"></i> Download
                            </a>
                            @else
                            -
                            @endif
                        </td>
                    </tr>
                </table>
                @else
                <p class="text-center">Belum ada laporan.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
