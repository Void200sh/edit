@extends('layouts.admin')
@section('title', 'Detail Kelas')
@section('content')
<div class="section-header">
    <h1><i class="fas fa-school"></i> Detail Kelas</h1>
    <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>
<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <tr><th>Nama Kelas</th><td>{{ $kelas->nama_kelas }}</td></tr>
            <tr><th>Jurusan</th><td>{{ $kelas->jurusan->nama_jurusan ?? '-' }}</td></tr>
            <tr><th>Tingkat</th><td>{{ $kelas->tingkat }}</td></tr>
        </table>
        <a href="{{ route('admin.kelas.edit', $kelas->id) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
    </div>
</div>
@endsection
