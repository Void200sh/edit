@extends('layouts.admin')
@section('title', 'Detail Laporan')
@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1>Detail Laporan</h1>
    <a href="{{ route('guru.laporan.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h4>Laporan {{ $laporan->siswa->user->name ?? '-' }}</h4>
    </div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <th style="width: 150px;">Siswa</th>
                <td>{{ $laporan->siswa->user->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>File Laporan</th>
                <td>
                    @if($laporan->file_laporan)
                    <a href="{{ route('guru.laporan.download', $laporan->id) }}" class="btn btn-sm btn-success">
                        <i class="fas fa-download"></i> Download Laporan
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
                        $badge = match($laporan->status) {
                            'menunggu_review' => 'bg-warning',
                            'disetujui' => 'bg-success',
                            'revisi' => 'bg-danger',
                            default => 'bg-info'
                        };
                    @endphp
                    <span class="badge {{ $badge }}">{{ ucfirst(str_replace('_', ' ', $laporan->status)) }}</span>
                </td>
            </tr>
            @if($laporan->catatan_guru)
            <tr>
                <th>Catatan Guru</th>
                <td>{{ $laporan->catatan_guru }}</td>
            </tr>
            @endif
        </table>

        @if(in_array($laporan->status, ['menunggu_review', 'revisi']))
        <hr>
        <div class="row">
            <div class="col-md-6">
                <h5>Setujui Laporan</h5>
                <form action="{{ route('guru.laporan.setujui', $laporan->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> Setujui
                    </button>
                </form>
            </div>
            <div class="col-md-6">
                <h5>Minta Revisi</h5>
                <form action="{{ route('guru.laporan.revisi', $laporan->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="catatan_guru" class="form-label">Catatan Revisi</label>
                        <textarea name="catatan_guru" id="catatan_guru" rows="3" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Minta Revisi
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
