@extends('layouts.admin')

@section('title', 'Daftar Industri')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Daftar Industri</h1>
</div>

@forelse($lowongan as $industri => $lowonganList)
<div class="card">
    <div class="card-header">
        <h4>{{ $industri }}</h4>
    </div>
    <div class="card-body">
        <div class="row">
            @foreach($lowonganList as $l)
            <div class="col-md-4 mb-3">
                <div class="card bg-light border h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $l->posisi }}</h5>
                        <p class="card-text mb-1">
                            <i class="fas fa-building text-muted"></i> {{ $l->industri->nama_perusahaan ?? '-' }}
                        </p>
                        <p class="card-text mb-1">
                            <i class="fas fa-users text-muted"></i> Kuota tersedia: {{ $l->kuota }}
                        </p>
                        <p class="card-text mb-1">
                            <i class="fas fa-calendar-alt text-muted"></i>
                            {{ \Carbon\Carbon::parse($l->tanggal_mulai)->format('d/m/Y') }} -
                            {{ \Carbon\Carbon::parse($l->tanggal_selesai)->format('d/m/Y') }}
                        </p>
                        @if($l->jurusan)
                        <p class="card-text mb-1">
                            <i class="fas fa-book text-muted"></i> {{ $l->jurusan->nama_jurusan ?? '-' }}
                        </p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@empty
<div class="card">
    <div class="card-body">
        <p class="text-center">Belum ada lowongan tersedia.</p>
    </div>
</div>
@endforelse
@endsection
