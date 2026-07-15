@extends('layouts.admin')

@section('title', 'Detail Jurnal')

@section('content')
<div class="section-header">
    <h1>Detail Jurnal</h1>
    <a href="{{ route('guru.jurnal.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h4>Jurnal {{ $jurnal->siswa->user->name ?? '-' }}</h4>
    </div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <th style="width: 150px;">Tanggal</th>
                <td>{{ \Carbon\Carbon::parse($jurnal->tanggal)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <th>Siswa</th>
                <td>{{ $jurnal->siswa->user->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>Aktivitas</th>
                <td>{{ $jurnal->aktivitas }}</td>
            </tr>
            <tr>
                <th>Dokumentasi</th>
                <td>
                    @if($jurnal->dokumentasi)
                    <img src="{{ asset('storage/' . $jurnal->dokumentasi) }}" class="img-fluid rounded" style="max-height: 300px;" alt="Dokumentasi">
                    @else
                    -
                    @endif
                </td>
            </tr>
            @if($jurnal->catatan)
            <tr>
                <th>Catatan</th>
                <td>{{ $jurnal->catatan }}</td>
            </tr>
            @endif
        </table>
    </div>
</div>
@endsection
