@extends('layouts.admin')

@section('title', 'Pengajuan PKL')

@section('content')
<div class="section-header">
    <h1>Pengajuan PKL</h1>
    <a href="{{ route('siswa.pengajuan.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Ajukan PKL Mandiri
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h4>Riwayat Pengajuan</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Perusahaan</th>
                        <th>Posisi</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuan as $key => $p)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $p->lowongan->industri->nama_perusahaan ?? '-' }}</td>
                        <td>{{ $p->lowongan->posisi ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->created_at)->format('d/m/Y') }}</td>
                        <td>
                            @php
                                $badge = match($p->status) {
                                    'pending' => 'bg-warning',
                                    'disetujui' => 'bg-success',
                                    'ditolak' => 'bg-danger',
                                    default => 'bg-info'
                                };
                            @endphp
                            <span class="badge {{ $badge }}">{{ ucfirst($p->status) }}</span>
                        </td>
                        <td>
                            <a href="{{ route('siswa.pengajuan.show', $p->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada pengajuan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
