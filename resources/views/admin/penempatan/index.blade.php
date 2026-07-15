@extends('layouts.admin')

@section('title', 'Data Penempatan')

@section('content')
<div class="section-header">
    <h1>Data Penempatan</h1>
    <a href="{{ route('admin.penempatan.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Penempatan
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h4>Daftar Penempatan PKL</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="table-penempatan">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Siswa</th>
                        <th>Industri</th>
                        <th>Guru</th>
                        <th>Periode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($penempatan as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $item->siswa->nama_lengkap ?? '-' }}</td>
                        <td>{{ $item->industri->nama_perusahaan ?? '-' }}</td>
                        <td>{{ $item->guru->nama_lengkap ?? '-' }}</td>
                        <td>{{ $item->periodePkl->nama_periode ?? '-' }}</td>
                        <td>
                            @php
                                $badge = $item->status == 'sudah_ditempatkan' ? 'success' : 'warning';
                                $label = $item->status == 'sudah_ditempatkan' ? 'Sudah Ditempatkan' : 'Menunggu Penempatan';
                            @endphp
                            <span class="badge badge-{{ $badge }}">{{ $label }}</span>
                        </td>
                        <td>
                            <a href="{{ route('admin.penempatan.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $item->id }}" data-name="{{ $item->siswa->nama_lengkap ?? 'Penempatan' }}">
                                <i class="fas fa-trash"></i>
                            </button>
                            <form id="delete-form-{{ $item->id }}" action="{{ route('admin.penempatan.destroy', $item->id) }}" method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#table-penempatan').DataTable();

    $('.btn-delete').on('click', function() {
        var id = $(this).data('id');
        var name = $(this).data('name');
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: 'Menghapus penempatan "' + name + '"?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#delete-form-' + id).submit();
            }
        });
    });
</script>
@endpush
