@extends('layouts.admin')

@section('title', 'Jurnal PKL')

@section('content')
<div class="section-header">
    <h1>Jurnal PKL</h1>
    <a href="{{ route('siswa.jurnal.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Jurnal
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h4>Data Jurnal</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Aktivitas</th>
                        <th>Dokumentasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jurnal as $key => $j)
                    <tr>
                        <td>{{ $jurnal->firstItem() + $key }}</td>
                        <td>{{ \Carbon\Carbon::parse($j->tanggal)->format('d/m/Y') }}</td>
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
                            <a href="{{ route('siswa.jurnal.edit', $j->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('siswa.jurnal.destroy', $j->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus jurnal ini?')">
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
                        <td colspan="5" class="text-center">Belum ada jurnal.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($jurnal->hasPages())
        <div class="d-flex justify-content-end">
            {{ $jurnal->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
