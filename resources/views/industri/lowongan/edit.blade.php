@extends('layouts.admin')

@section('title', 'Edit Lowongan')

@section('content')
<div class="section-header">
    <h1>Edit Lowongan</h1>
    <a href="{{ route('industri.lowongan.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h4>Form Edit Lowongan</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('industri.lowongan.update', $lowongan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="posisi" class="form-label">Posisi</label>
                <input type="text" name="posisi" id="posisi" class="form-control @error('posisi') is-invalid @enderror"
                    value="{{ old('posisi', $lowongan->posisi) }}" required>
                @error('posisi')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="jurusan_id" class="form-label">Jurusan</label>
                <select name="jurusan_id" id="jurusan_id" class="form-control @error('jurusan_id') is-invalid @enderror">
                    <option value="">Semua Jurusan</option>
                    @foreach($jurusanList as $j)
                    <option value="{{ $j->id }}" {{ old('jurusan_id', $lowongan->jurusan_id) == $j->id ? 'selected' : '' }}>
                        {{ $j->nama_jurusan }}
                    </option>
                    @endforeach
                </select>
                @error('jurusan_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $lowongan->deskripsi) }}</textarea>
                @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="kuota" class="form-label">Kuota</label>
                    <input type="number" name="kuota" id="kuota" class="form-control @error('kuota') is-invalid @enderror"
                        value="{{ old('kuota', $lowongan->kuota) }}" min="1" required>
                    @error('kuota')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror"
                        value="{{ old('tanggal_mulai', $lowongan->tanggal_mulai) }}" required>
                    @error('tanggal_mulai')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror"
                        value="{{ old('tanggal_selesai', $lowongan->tanggal_selesai) }}" required>
                    @error('tanggal_selesai')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update
            </button>
        </form>
    </div>
</div>
@endsection
