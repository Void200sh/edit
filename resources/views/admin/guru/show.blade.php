@extends('layouts.admin')
@section('title', 'Detail Guru')
@section('content')
<div class="section-header">
    <h1><i class="fas fa-chalkboard-teacher"></i> Detail Guru</h1>
    <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>
<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <tr><th>NIP</th><td>{{ $guru->nip }}</td></tr>
            <tr><th>Nama Lengkap</th><td>{{ $guru->nama_lengkap }}</td></tr>
            <tr><th>Jenis Kelamin</th><td>{{ $guru->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
            <tr><th>No. Telp</th><td>{{ $guru->no_telp ?? '-' }}</td></tr>
            <tr><th>Email</th><td>{{ $guru->user->email }}</td></tr>
        </table>
        <a href="{{ route('admin.guru.edit', $guru->id) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
    </div>
</div>
@endsection
