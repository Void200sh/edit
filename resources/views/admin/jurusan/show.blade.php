@extends('layouts.admin')
@section('title', 'Detail Jurusan')
@section('content')
<div class="section-header">
    <h1><i class="fas fa-book"></i> Detail Jurusan</h1>
    <a href="{{ route('admin.jurusan.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>
<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <tr><th>Kode Jurusan</th><td>{{ $jurusan->kode_jurusan }}</td></tr>
            <tr><th>Nama Jurusan</th><td>{{ $jurusan->nama_jurusan }}</td></tr>
            <tr><th>Deskripsi</th><td>{{ $jurusan->deskripsi ?? '-' }}</td></tr>
        </table>
        <a href="{{ route('admin.jurusan.edit', $jurusan->id) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
    </div>
</div>
@endsection
