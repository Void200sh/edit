@extends('layouts.admin')

@section('title', 'Review Jurnal')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Review Jurnal</h1>
</div>

<div class="card">
    <div class="card-header">
        <h4>Data Jurnal Siswa Bimbingan</h4>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3 mb-3">
            <div class="col-md-4">
                <select name="siswa_id" class="form-control" onchange="this.form.submit()">
                    <option value="">Semua Siswa</option>
                    @foreach($siswaList as $s)
                    <option value="{{ $s->id }}" {{ request('siswa_id') == $s->id ? 'selected' : '' }}>
                        {{ $s->user->name ?? $s->nis }}
                    </option>
                    @endforeach
                </select>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Aktivitas</th>
                        <th>Dokumentasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jurnal as $j)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($j->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ $j->siswa->user->name ?? '-' }}</td>
                        <td>{{ Str::limit($j->aktivitas, 50) }}</td>
                        <td>
                            @if($j->dokumentasi)
                            <a href="{{ asset('storage/' . $j->dokumentasi) }}" target="_blank" class="btn btn-sm btn-info">
                                <i class="fas fa-image"></i>
                            </a>
                            @else
                            -
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('guru.jurnal.show', $j->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> Lihat
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada jurnal.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
