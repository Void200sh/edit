@extends('layouts.admin')
@section('title', 'Detail Periode PKL')
@section('content')
<div class="section-header">
    <h1><i class="fas fa-calendar-alt"></i> Detail Periode PKL</h1>
    <a href="{{ route('admin.periode.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>
<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <tr><th>Periode</th><td>{{ $periode->nama_periode }}</td></tr>
            <tr><th>Tanggal Mulai</th><td>{{ $periode->tanggal_mulai->format('d/m/Y') }}</td></tr>
            <tr><th>Tanggal Selesai</th><td>{{ $periode->tanggal_selesai->format('d/m/Y') }}</td></tr>
            <tr><th>Status</th><td>{!! $periode->is_active ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-secondary">Tidak Aktif</span>' !!}</td></tr>
        </table>
        <a href="{{ route('admin.periode.edit', $periode->id) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
    </div>
</div>
@endsection
