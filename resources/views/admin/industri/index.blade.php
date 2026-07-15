@extends('layouts.admin')

@section('title', 'Data Industri')

@section('content')
<div class="section-header">
    <h1>Data Industri</h1>
    <a href="{{ route('admin.industri.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Industri
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h4>Daftar Industri</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="table-industri">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Perusahaan</th>
                        <th>Bidang Usaha</th>
                        <th>Kontak</th>
                        <th>No Telp</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($industri as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $item->nama_perusahaan }}</td>
                        <td>{{ $item->bidang_usaha }}</td>
                        <td>{{ $item->kontak }}</td>
                        <td>{{ $item->no_telp }}</td>
                        <td>
                            <a href="{{ route('admin.industri.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $item->id }}" data-name="{{ $item->nama_perusahaan }}">
                                <i class="fas fa-trash"></i>
                            </button>
                            <form id="delete-form-{{ $item->id }}" action="{{ route('admin.industri.destroy', $item->id) }}" method="POST" class="d-none">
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
    $('#table-industri').DataTable();

    $('.btn-delete').on('click', function() {
        var id = $(this).data('id');
        var name = $(this).data('name');
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: 'Menghapus industri "' + name + '" akan menghapus akun pengguna terkait!',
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
