@extends('layouts.admin')

@section('title', 'Lowongan PKL')

@section('content')
<div class="section-header">
    <h1>Lowongan PKL</h1>
    <a href="{{ route('industri.lowongan.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Lowongan
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h4>Data Lowongan</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Posisi</th>
                        <th>Jurusan</th>
                        <th>Kuota</th>
                        <th>Terisi</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lowongan as $key => $l)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $l->posisi }}</td>
                        <td>{{ $l->jurusan->nama_jurusan ?? '-' }}</td>
                        <td>{{ $l->kuota }}</td>
                        <td>{{ $l->pengajuan_count ?? 0 }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($l->tanggal_mulai)->format('d/m/Y') }} -
                            {{ \Carbon\Carbon::parse($l->tanggal_selesai)->format('d/m/Y') }}
                        </td>
                        <td>
                            @php
                                $now = \Carbon\Carbon::now();
                                $selesai = \Carbon\Carbon::parse($l->tanggal_selesai);
                                if ($now->greaterThan($selesai)) {
                                    $badge = 'bg-danger';
                                    $status = 'Selesai';
                                } elseif ($now->between(\Carbon\Carbon::parse($l->tanggal_mulai), $selesai)) {
                                    $badge = 'bg-success';
                                    $status = 'Aktif';
                                } else {
                                    $badge = 'bg-warning';
                                    $status = 'Akan Datang';
                                }
                            @endphp
                            <span class="badge {{ $badge }}">{{ $status }}</span>
                        </td>
                        <td>
                            <a href="{{ route('industri.lowongan.edit', $l->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('industri.lowongan.destroy', $l->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus lowongan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Belum ada lowongan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
