@extends('layouts.admin')
@section('title', 'Laporan PKL')
@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Laporan PKL</h1>
</div>

<div class="card">
    <div class="card-header"><h4>Status Laporan</h4></div>
    <div class="card-body">
        @if($laporan)
            <table class="table table-borderless">
                <tr>
                    <th style="width: 150px;">Status</th>
                    <td>
                        @php
                            $badge = match($laporan->status) {
                                'menunggu_review' => 'bg-warning',
                                'disetujui' => 'bg-success',
                                'revisi' => 'bg-danger',
                                default => 'bg-info'
                            };
                            $label = match($laporan->status) {
                                'menunggu_review' => 'Menunggu Review',
                                'disetujui' => 'Disetujui',
                                'revisi' => 'Revisi',
                                default => str_replace('_', ' ', $laporan->status)
                            };
                        @endphp
                        <span class="badge {{ $badge }}">{{ $label }}</span>
                    </td>
                </tr>
                @if($laporan->file_laporan)
                <tr>
                    <th>File</th>
                    <td>
                        <a href="{{ route('siswa.laporan.download', $laporan->id) }}" class="btn btn-sm btn-success">
                            <i class="fas fa-download"></i> Download Laporan
                        </a>
                    </td>
                </tr>
                @endif
                @if($laporan->catatan_guru)
                <tr>
                    <th>Catatan Guru</th>
                    <td>{{ $laporan->catatan_guru }}</td>
                </tr>
                @endif
            </table>

            @if($laporan->status == 'disetujui')
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Selamat! Laporan Anda telah disetujui.
                </div>
            @elseif(in_array($laporan->status, ['menunggu_review', 'revisi']))
                <hr>
                <h5>Upload Ulang Laporan</h5>
                <form action="{{ route('siswa.laporan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="file_laporan" class="form-label">File Laporan (PDF, DOCX)</label>
                        <input type="file" name="file_laporan" id="file_laporan" class="form-control @error('file_laporan') is-invalid @enderror" accept=".pdf,.docx">
                        <small class="text-muted">Format: PDF, DOCX. Maksimal 20MB.</small>
                        @error('file_laporan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> Upload</button>
                </form>
            @endif
        @else
            <h5>Upload Laporan</h5>
            <form action="{{ route('siswa.laporan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="file_laporan" class="form-label">File Laporan (PDF, DOCX)</label>
                    <input type="file" name="file_laporan" id="file_laporan" class="form-control @error('file_laporan') is-invalid @enderror" accept=".pdf,.docx" required>
                    <small class="text-muted">Format: PDF, DOCX. Maksimal 20MB.</small>
                    @error('file_laporan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> Upload</button>
            </form>
        @endif
    </div>
</div>
@endsection
