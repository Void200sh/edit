@extends('layouts.admin')
@section('title', 'Detail Industri')
@section('content')
<div class="section-header">
    <h1><i class="fas fa-building"></i> Detail Industri</h1>
    <a href="{{ route('admin.industri.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>
<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <tr><th>Nama Perusahaan</th><td>{{ $industri->nama_perusahaan }}</td></tr>
            <tr><th>Bidang Usaha</th><td>{{ $industri->bidang_usaha ?? '-' }}</td></tr>
            <tr><th>Alamat</th><td>{{ $industri->alamat ?? '-' }}</td></tr>
            <tr><th>Kontak</th><td>{{ $industri->kontak ?? '-' }}</td></tr>
            <tr><th>No. Telp</th><td>{{ $industri->no_telp ?? '-' }}</td></tr>
            <tr><th>Deskripsi</th><td>{{ $industri->deskripsi ?? '-' }}</td></tr>
            <tr><th>Email</th><td>{{ $industri->user->email }}</td></tr>
        </table>
        <a href="{{ route('admin.industri.edit', $industri->id) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
    </div>
</div>
@endsection
