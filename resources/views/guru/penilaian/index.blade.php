@extends('layouts.admin')

@section('title', 'Penilaian')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Penilaian</h1>
</div>

<div class="card">
    <div class="card-header">
        <h4>Nilai Siswa Bimbingan</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Siswa</th>
                        <th>Nilai</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswaList as $key => $s)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $s->user->name ?? '-' }}</td>
                        <td>
                            @if($s->penilaian)
                                {{ $s->penilaian->nilai_akhir }}
                            @else
                                <span class="text-muted">Belum dinilai</span>
                            @endif
                        </td>
                        <td>{{ Str::limit($s->penilaian->catatan ?? '-', 50) }}</td>
                        <td>
                            @if($s->penilaian)
                            <a href="{{ route('guru.penilaian.edit', $s->penilaian->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            @else
                            <a href="{{ route('guru.penilaian.create', ['siswa_id' => $s->id]) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> Beri Nilai
                            </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada siswa.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
