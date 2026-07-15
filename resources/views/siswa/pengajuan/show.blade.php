@extends('layouts.admin')

@section('title', 'Detail Pengajuan')

@section('content')
<div class="section-header">
    <h1>Detail Pengajuan</h1>
    <a href="{{ route('siswa.pengajuan.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h4>Informasi Pengajuan</h4>
    </div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <th style="width: 150px;">Perusahaan</th>
                <td>{{ $pengajuan->lowongan->industri->nama_perusahaan ?? '-' }}</td>
            </tr>
            <tr>
                <th>Posisi</th>
                <td>{{ $pengajuan->lowongan->posisi ?? '-' }}</td>
            </tr>
            <tr>
                <th>Tanggal Pengajuan</th>
                <td>{{ \Carbon\Carbon::parse($pengajuan->created_at)->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    @php
                        $badge = match($pengajuan->status) {
                            'pending' => 'bg-warning',
                            'disetujui' => 'bg-success',
                            'ditolak' => 'bg-danger',
                            default => 'bg-info'
                        };
                    @endphp
                    <span class="badge {{ $badge }}">{{ ucfirst($pengajuan->status) }}</span>
                </td>
            </tr>
            <tr>
                <th>Dokumen</th>
                <td>
                    @if($pengajuan->dokumen_pendukung)
                    <a href="{{ asset('storage/' . $pengajuan->dokumen_pendukung) }}" class="btn btn-sm btn-success" download>
                        <i class="fas fa-download"></i> Download Dokumen
                    </a>
                    @else
                    -
                    @endif
                </td>
            </tr>
            @if($pengajuan->catatan_industri)
            <tr>
                <th>Catatan Industri</th>
                <td>{{ $pengajuan->catatan_industri }}</td>
            </tr>
            @endif
        </table>
    </div>
</div>
@endsection
