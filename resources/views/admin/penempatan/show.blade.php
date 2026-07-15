@extends('layouts.admin')
@section('title', 'Detail Penempatan')
@section('content')
<div class="section-header">
    <h1><i class="fas fa-users-cog"></i> Detail Penempatan</h1>
    <a href="{{ route('admin.penempatan.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>
<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <tr><th>Siswa</th><td>{{ $penempatan->siswa->nama_lengkap }}</td></tr>
            <tr><th>Industri</th><td>{{ $penempatan->industri->nama_perusahaan }}</td></tr>
            <tr><th>Guru Pembimbing</th><td>{{ $penempatan->guru->nama_lengkap ?? '-' }}</td></tr>
            <tr><th>Periode PKL</th><td>{{ $penempatan->periodePkl->nama_periode ?? '-' }}</td></tr>
            <tr><th>Status</th><td>{!! $penempatan->status == 'sudah_ditempatkan' ? '<span class="badge badge-success">Sudah Ditempatkan</span>' : '<span class="badge badge-warning">Menunggu Penempatan</span>' !!}</td></tr>
        </table>
        <a href="{{ route('admin.penempatan.edit', $penempatan->id) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
    </div>
</div>
@endsection
