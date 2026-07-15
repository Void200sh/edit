@extends('layouts.admin')

@section('title', 'Detail Pengajuan')

@section('content')
<div class="section-header">
    <h1>Detail Pengajuan</h1>
    <a href="{{ route('industri.pengajuan.index') }}" class="btn btn-secondary">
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
                <th style="width: 200px;">Nama Siswa</th>
                <td>{{ $pengajuan->siswa->user->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>NIS</th>
                <td>{{ $pengajuan->siswa->nis ?? '-' }}</td>
            </tr>
            <tr>
                <th>Lowongan</th>
                <td>{{ $pengajuan->lowongan->posisi ?? '-' }}</td>
            </tr>
            <tr>
                <th>Tanggal Pengajuan</th>
                <td>{{ \Carbon\Carbon::parse($pengajuan->created_at)->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <th>Dokumen</th>
                <td>
                    @if($pengajuan->dokumen)
                    <a href="{{ asset('storage/' . $pengajuan->dokumen) }}" class="btn btn-sm btn-success" download>
                        <i class="fas fa-download"></i> Download Dokumen
                    </a>
                    @else
                    -
                    @endif
                </td>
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
            @if($pengajuan->status == 'ditolak' && $pengajuan->catatan_industri)
            <tr>
                <th>Catatan Industri</th>
                <td>{{ $pengajuan->catatan_industri }}</td>
            </tr>
            @endif
        </table>
    </div>
</div>

@if($pengajuan->status == 'pending')
<div class="row">
    <div class="col-md-6">
        <div class="card border-success">
            <div class="card-header">
                <h4 class="text-success">Setujui Pengajuan</h4>
            </div>
            <div class="card-body">
                <p>Setujui pengajuan PKL dari siswa ini.</p>
                <form action="{{ route('industri.pengajuan.approve', $pengajuan->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> Approve
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-danger">
            <div class="card-header">
                <h4 class="text-danger">Tolak Pengajuan</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('industri.pengajuan.reject', $pengajuan->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="catatan_industri" class="form-label">Alasan Penolakan</label>
                        <textarea name="catatan_industri" id="catatan_industri" rows="3" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times"></i> Reject
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
