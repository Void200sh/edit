@extends('layouts.admin')

@section('title', 'Siswa Bimbingan')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Siswa Bimbingan</h1>
</div>

<div class="card">
    <div class="card-header">
        <h4>Data Siswa Bimbingan</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Industri</th>
                        <th>Status PKL</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswa as $key => $s)
                    <tr>
                        <td>{{ $siswa->firstItem() + $key }}</td>
                        <td>{{ $s->user->name ?? '-' }}</td>
                        <td>{{ $s->nis }}</td>
                        <td>{{ $s->kelas->nama_kelas ?? '-' }}</td>
                        <td>{{ $s->penempatan->first()?->industri?->nama_perusahaan ?? '-' }}</td>
                        <td>
                            @php
                                $status = $s->penempatan->first()?->status ?? 'belum_plotting';
                                $badge = match($status) {
                                    'pending' => 'bg-warning',
                                    'aktif' => 'bg-success',
                                    'selesai' => 'bg-info',
                                    'ditolak' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                            @endphp
                            <span class="badge {{ $badge }}">{{ ucfirst($status) }}</span>
                        </td>
                        <td>
                            <a href="{{ route('guru.siswa.show', $s->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada siswa bimbingan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($siswa->hasPages())
        <div class="d-flex justify-content-end">
            {{ $siswa->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
