@extends('layouts.admin')

@section('title', 'Ajukan PKL Mandiri')

@section('content')
<div class="section-header">
    <h1>Ajukan PKL Mandiri</h1>
    <a href="{{ route('siswa.pengajuan.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h4>Form Pengajuan</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('siswa.pengajuan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="lowongan_id" class="form-label">Pilih Lowongan</label>
                <select name="lowongan_id" id="lowongan_id" class="form-control @error('lowongan_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Lowongan --</option>
                    @foreach($lowongan as $l)
                    <option value="{{ $l->id }}" {{ old('lowongan_id') == $l->id ? 'selected' : '' }}>
                        {{ $l->industri->nama_perusahaan ?? '-' }} - {{ $l->posisi }} (Kuota tersedia: {{ $l->kuota - $l->kuota_terisi }})
                    </option>
                    @endforeach
                </select>
                @error('lowongan_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="dokumen_pendukung" class="form-label">Dokumen Pendukung</label>
                <input type="file" name="dokumen_pendukung" id="dokumen_pendukung" class="form-control @error('dokumen_pendukung') is-invalid @enderror"
                    accept=".pdf,.jpg,.png,.docx">
                <small class="text-muted">Format: PDF, JPG, PNG, DOCX. Maksimal 20MB.</small>
                @error('dokumen_pendukung')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-paper-plane"></i> Ajukan
            </button>
        </form>
    </div>
</div>
@endsection
