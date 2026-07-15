@extends('layouts.admin')
@section('title', 'Detail Siswa')
@section('content')
<div class="section-header">
    <h1><i class="fas fa-user-graduate"></i> Detail Siswa</h1>
    <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>
<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <tr><th>NIS</th><td>{{ $siswa->nis }}</td></tr>
            <tr><th>NISN</th><td>{{ $siswa->nisn ?? '-' }}</td></tr>
            <tr><th>Nama Lengkap</th><td>{{ $siswa->nama_lengkap }}</td></tr>
            <tr><th>Jenis Kelamin</th><td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
            <tr><th>Alamat</th><td>{{ $siswa->alamat ?? '-' }}</td></tr>
            <tr><th>No. Telp</th><td>{{ $siswa->no_telp ?? '-' }}</td></tr>
            <tr><th>Kelas</th><td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td></tr>
            <tr><th>Email</th><td>{{ $siswa->user->email }}</td></tr>
        </table>
        <a href="{{ route('admin.siswa.edit', $siswa->id) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
    </div>
</div>
@endsection
