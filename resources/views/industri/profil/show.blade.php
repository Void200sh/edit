@extends('layouts.admin')

@section('title', 'Profil Perusahaan')

@section('content')
<div class="section-header">
    <h1>Profil Perusahaan</h1>
    <a href="{{ route('industri.profil.edit') }}" class="btn btn-primary">
        <i class="fas fa-edit"></i> Edit
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h4>{{ $industri->nama_perusahaan }}</h4>
    </div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <th style="width: 200px;">Nama Perusahaan</th>
                <td>{{ $industri->nama_perusahaan }}</td>
            </tr>
            <tr>
                <th>Bidang Usaha</th>
                <td>{{ $industri->bidang_usaha ?? '-' }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $industri->alamat ?? '-' }}</td>
            </tr>
            <tr>
                <th>Kontak</th>
                <td>{{ $industri->kontak ?? '-' }}</td>
            </tr>
            <tr>
                <th>No. Telepon</th>
                <td>{{ $industri->no_telp ?? '-' }}</td>
            </tr>
            <tr>
                <th>Deskripsi</th>
                <td>{{ $industri->deskripsi ?? '-' }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection
