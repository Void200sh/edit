@extends('layouts.admin')

@section('title', 'Edit Jurnal')

@section('content')
<div class="section-header">
    <h1>Edit Jurnal</h1>
    <a href="{{ route('siswa.jurnal.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h4>Form Edit Jurnal</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('siswa.jurnal.update', $jurnal->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
                    value="{{ old('tanggal', $jurnal->tanggal) }}" required>
                @error('tanggal')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="aktivitas" class="form-label">Aktivitas</label>
                <textarea name="aktivitas" id="aktivitas" rows="5" class="form-control @error('aktivitas') is-invalid @enderror" required>{{ old('aktivitas', $jurnal->aktivitas) }}</textarea>
                @error('aktivitas')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="dokumentasi" class="form-label">Dokumentasi</label>
                @if($jurnal->dokumentasi)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $jurnal->dokumentasi) }}" class="img-fluid rounded" style="max-height: 150px;" alt="Current">
                    <small class="text-muted d-block">Kosongkan jika tidak ingin mengubah.</small>
                </div>
                @endif
                <input type="file" name="dokumentasi" id="dokumentasi" class="form-control @error('dokumentasi') is-invalid @enderror"
                    accept=".jpg,.jpeg,.png">
                <small class="text-muted">Format: JPG, PNG. Maksimal 20MB.</small>
                @error('dokumentasi')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="catatan" class="form-label">Catatan (Opsional)</label>
                <textarea name="catatan" id="catatan" rows="3" class="form-control @error('catatan') is-invalid @enderror">{{ old('catatan', $jurnal->catatan) }}</textarea>
                @error('catatan')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update
            </button>
        </form>
    </div>
</div>
@endsection
