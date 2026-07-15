@extends('layouts.admin')
@section('title', 'Review Laporan')
@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Review Laporan</h1>
</div>

<div class="card">
    <div class="card-header">
        <h4>Data Laporan Siswa Bimbingan</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan as $key => $l)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $l->siswa->user->name ?? '-' }}</td>
                        <td>{{ $l->siswa->kelas->nama_kelas ?? '-' }}</td>
                        <td>
                            @php
                                $badge = match($l->status) {
                                    'menunggu_review' => 'bg-warning',
                                    'disetujui' => 'bg-success',
                                    'revisi' => 'bg-danger',
                                    default => 'bg-info'
                                };
                                $label = match($l->status) {
                                    'menunggu_review' => 'Menunggu Review',
                                    'disetujui' => 'Disetujui',
                                    'revisi' => 'Revisi',
                                    default => str_replace('_', ' ', $l->status)
                                };
                            @endphp
                            <span class="badge {{ $badge }}">{{ $label }}</span>
                        </td>
                        <td>
                            <a href="{{ route('guru.laporan.show', $l->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada laporan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $laporan->links() }}
    </div>
</div>
@endsection
