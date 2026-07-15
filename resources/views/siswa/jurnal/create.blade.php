@extends('layouts.admin')

@section('title', 'Tambah Jurnal')

@section('content')
<div class="section-header">
    <h1>Tambah Jurnal</h1>
    <a href="{{ route('siswa.jurnal.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h4>Form Jurnal</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('siswa.jurnal.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
                    value="{{ old('tanggal', date('Y-m-d')) }}" required>
                @error('tanggal')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="aktivitas" class="form-label">Aktivitas</label>
                <textarea name="aktivitas" id="aktivitas" rows="5" class="form-control @error('aktivitas') is-invalid @enderror" required>{{ old('aktivitas') }}</textarea>
                @error('aktivitas')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="dokumentasi" class="form-label">Dokumentasi</label>
                <input type="file" name="dokumentasi" id="dokumentasi" class="form-control @error('dokumentasi') is-invalid @enderror"
                    accept=".jpg,.jpeg,.png">
                <small class="text-muted">Format: JPG, PNG. Maksimal 20MB.</small>
                @error('dokumentasi')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="catatan" class="form-label">Catatan (Opsional)</label>
                <textarea name="catatan" id="catatan" rows="3" class="form-control @error('catatan') is-invalid @enderror">{{ old('catatan') }}</textarea>
                @error('catatan')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
        </form>
    </div>
</div>
@endsection
