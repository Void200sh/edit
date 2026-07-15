@extends('layouts.admin')

@section('title', 'Edit Penilaian')

@section('content')
<div class="section-header">
    <h1>Edit Penilaian</h1>
    <a href="{{ route('guru.penilaian.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h4>Form Edit Penilaian</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('guru.penilaian.update', $penilaian->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Siswa</label>
                <input type="text" class="form-control" value="{{ $penilaian->siswa->user->name ?? '-' }}" readonly>
            </div>

            <div class="mb-3">
                <label for="nilai_akhir" class="form-label">Nilai Akhir</label>
                <input type="number" name="nilai_akhir" id="nilai_akhir" class="form-control @error('nilai_akhir') is-invalid @enderror"
                    value="{{ old('nilai_akhir', $penilaian->nilai_akhir) }}" min="0" max="100" required>
                @error('nilai_akhir')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="catatan" class="form-label">Catatan</label>
                <textarea name="catatan" id="catatan" rows="4" class="form-control @error('catatan') is-invalid @enderror">{{ old('catatan', $penilaian->catatan) }}</textarea>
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
