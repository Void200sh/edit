@extends('layouts.admin')

@section('title', 'Monitoring PKL')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Monitoring PKL</h1>
</div>

<div class="card">
    <div class="card-header">
        <h4>Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.monitoring.index') }}">
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Status PKL</label>
                        <select name="status" class="form-select">
                            <option value="">-- Semua Status --</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <select name="jurusan_id" class="form-select">
                            <option value="">-- Semua Jurusan --</option>
                            @foreach ($jurusanList ?? [] as $j)
                                <option value="{{ $j->id }}" {{ request('jurusan_id') == $j->id ? 'selected' : '' }}>{{ $j->nama_jurusan }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
                            <a href="{{ route('admin.monitoring.index') }}" class="btn btn-secondary"><i class="fas fa-sync"></i> Reset</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h4>Data Monitoring</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="table-monitoring">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Industri</th>
                        <th>Guru</th>
                        <th>Status PKL</th>
                        <th>Status Laporan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penempatan as $key => $item)
                    @php
                        $laporan = $item->siswa->laporan->first();
                        $statusLaporan = $laporan ? $laporan->status : 'belum_upload';
                        $badgePkl = match($item->status) {
                            'sudah_ditempatkan' => 'success',
                            'menunggu_penempatan' => 'warning',
                            default => 'secondary'
                        };
                        $labelPkl = $item->status == 'sudah_ditempatkan' ? 'Sudah Ditempatkan' : 'Menunggu';
                        $badgeLaporan = match($statusLaporan) {
                            'disetujui' => 'success',
                            'menunggu_review' => 'warning',
                            'revisi' => 'danger',
                            'belum_upload' => 'secondary',
                            default => 'secondary'
                        };
                        $labelLaporan = match($statusLaporan) {
                            'disetujui' => 'Disetujui',
                            'menunggu_review' => 'Menunggu Review',
                            'revisi' => 'Revisi',
                            'belum_upload' => 'Belum Upload',
                            default => '-'
                        };
                    @endphp
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $item->siswa->nama_lengkap ?? '-' }}</td>
                        <td>{{ $item->siswa->kelas->nama_kelas ?? '-' }}</td>
                        <td>{{ $item->industri->nama_perusahaan ?? '-' }}</td>
                        <td>{{ $item->guru->nama_lengkap ?? '-' }}</td>
                        <td><span class="badge badge-{{ $badgePkl }}">{{ $labelPkl }}</span></td>
                        <td><span class="badge badge-{{ $badgeLaporan }}">{{ $labelLaporan }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#table-monitoring').DataTable();
</script>
@endpush
