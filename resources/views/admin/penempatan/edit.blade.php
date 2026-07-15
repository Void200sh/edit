@extends('layouts.admin')

@section('title', 'Edit Penempatan')

@section('content')
<div class="section-header">
    <h1>Edit Penempatan</h1>
    <a href="{{ route('admin.penempatan.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h4>Form Edit Penempatan</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.penempatan.update', $penempatan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Siswa <span class="text-danger">*</span></label>
                <select name="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror">
                    <option value="">-- Pilih Siswa --</option>
                    @foreach ($siswa as $s)
                        <option value="{{ $s->id }}" {{ old('siswa_id', $penempatan->siswa_id) == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} ({{ $s->nis }})</option>
                    @endforeach
                </select>
                @error('siswa_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Industri <span class="text-danger">*</span></label>
                <select name="industri_id" class="form-select @error('industri_id') is-invalid @enderror">
                    <option value="">-- Pilih Industri --</option>
                    @foreach ($industri as $i)
                        <option value="{{ $i->id }}" {{ old('industri_id', $penempatan->industri_id) == $i->id ? 'selected' : '' }}>{{ $i->nama_perusahaan }}</option>
                    @endforeach
                </select>
                @error('industri_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Guru <span class="text-danger">*</span></label>
                <select name="guru_id" class="form-select @error('guru_id') is-invalid @enderror">
                    <option value="">-- Pilih Guru --</option>
                    @foreach ($guru as $g)
                        <option value="{{ $g->id }}" {{ old('guru_id', $penempatan->guru_id) == $g->id ? 'selected' : '' }}>{{ $g->nama_lengkap }}</option>
                    @endforeach
                </select>
                @error('guru_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Periode <span class="text-danger">*</span></label>
                <select name="periode_id" class="form-select @error('periode_id') is-invalid @enderror">
                    <option value="">-- Pilih Periode --</option>
                    @foreach ($periode as $p)
                        <option value="{{ $p->id }}" {{ old('periode_id', $penempatan->periode_id) == $p->id ? 'selected' : '' }}>{{ $p->nama_periode }}</option>
                    @endforeach
                </select>
                @error('periode_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                <a href="{{ route('admin.penempatan.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
