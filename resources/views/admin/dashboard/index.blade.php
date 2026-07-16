@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4 animate-fade-in">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-tachometer-alt text-primary"></i> Dashboard</h1>
    <div>
        <span class="badge badge-primary p-2 shadow-sm">
            <i class="fas fa-calendar-alt"></i> {{ now()->format('d F Y') }}
        </span>
    </div>
</div>

<!-- Statistics Cards Row -->
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4 animate-slide-up stagger-1">
        <div class="card border-left-primary shadow h-100 py-2 card-stats">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Siswa</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalSiswa }}</div>
                        <small class="text-muted">Terdaftar di sistem</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                <div class="progress progress-xs">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: 100%"></div>
                </div>
            </div>
            <i class="fas fa-graduation-cap icon-bg"></i>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4 animate-slide-up stagger-2">
        <div class="card border-left-success shadow h-100 py-2 card-stats">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Guru</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalGuru }}</div>
                        <small class="text-muted">Pembimbing PKL</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chalkboard-teacher fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                <div class="progress progress-xs">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                </div>
            </div>
            <i class="fas fa-user-tie icon-bg"></i>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4 animate-slide-up stagger-3">
        <div class="card border-left-info shadow h-100 py-2 card-stats">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Industri</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalIndustri }}</div>
                        <small class="text-muted">Mitra PKL</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-building fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                <div class="progress progress-xs">
                    <div class="progress-bar bg-info" role="progressbar" style="width: 100%"></div>
                </div>
            </div>
            <i class="fas fa-industry icon-bg"></i>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4 animate-slide-up stagger-4">
        <div class="card border-left-warning shadow h-100 py-2 card-stats">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">PKL Aktif</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pklAktif }}</div>
                        <small class="text-muted">Sedang berlangsung</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-briefcase fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                <div class="progress progress-xs">
                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $totalSiswa > 0 ? round(($pklAktif / $totalSiswa) * 100) : 0 }}%"></div>
                </div>
            </div>
            <i class="fas fa-clock icon-bg"></i>
        </div>
    </div>
</div>

<!-- Secondary Stats Row -->
<div class="row">
    <div class="col-xl-2 col-md-4 mb-4 animate-slide-up stagger-1">
        <div class="card bg-primary text-white shadow h-100 py-2">
            <div class="card-body py-3">
                <div class="text-center">
                    <div class="h5 mb-0 font-weight-bold">{{ $totalJurusan }}</div>
                    <div class="small text-white-50">Jurusan</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 mb-4 animate-slide-up stagger-2">
        <div class="card bg-success text-white shadow h-100 py-2">
            <div class="card-body py-3">
                <div class="text-center">
                    <div class="h5 mb-0 font-weight-bold">{{ $totalKelas }}</div>
                    <div class="small text-white-50">Kelas</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 mb-4 animate-slide-up stagger-3">
        <div class="card bg-info text-white shadow h-100 py-2">
            <div class="card-body py-3">
                <div class="text-center">
                    <div class="h5 mb-0 font-weight-bold">{{ $totalLowongan }}</div>
                    <div class="small text-white-50">Lowongan</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4 animate-slide-up stagger-4">
        <div class="card bg-warning text-white shadow h-100 py-2">
            <div class="card-body py-3">
                <div class="text-center">
                    <div class="h5 mb-0 font-weight-bold">{{ $pengajuanPending }}</div>
                    <div class="small text-white-50">Pengajuan Pending</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4 animate-slide-up stagger-5">
        <div class="card bg-danger text-white shadow h-100 py-2">
            <div class="card-body py-3">
                <div class="text-center">
                    <div class="h5 mb-0 font-weight-bold">{{ $pengajuanDitolak }}</div>
                    <div class="small text-white-50">Pengajuan Ditolak</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- New Registration Stats Row -->
<div class="row">
    <div class="col-xl-4 col-md-6 mb-4 animate-slide-up stagger-1">
        <div class="card border-left-success shadow h-100 py-2 card-stats">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Siswa Terverifikasi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalSiswaTerverifikasi }}</div>
                        <small class="text-muted">Sudah verifikasi email</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-check fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
            <i class="fas fa-check-circle icon-bg"></i>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-4 animate-slide-up stagger-2">
        <div class="card border-left-primary shadow h-100 py-2 card-stats">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Industri Terverifikasi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalIndustriTerverifikasi }}</div>
                        <small class="text-muted">Aktif bermitra</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-building fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
            <i class="fas fa-check-double icon-bg"></i>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-4 animate-slide-up stagger-3">
        <div class="card border-left-warning shadow h-100 py-2 card-stats">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Industri Pending
                            @if($totalIndustriPending > 0)
                                <span class="badge badge-danger badge-counter ml-1">{{ $totalIndustriPending }}</span>
                            @endif
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalIndustriPending }}</div>
                        <small class="text-muted">Menunggu persetujuan</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
            <i class="fas fa-hourglass-half icon-bg"></i>
        </div>
    </div>
</div>

<!-- Pending Industries List -->
@if($totalIndustriPending > 0)
<div class="card shadow mb-4 animate-fade-in">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-warning">
            <i class="fas fa-clock"></i> Industri Menunggu Persetujuan
            <span class="badge badge-danger ml-2">{{ $totalIndustriPending }}</span>
        </h6>
        <a href="{{ route('admin.industri.index') }}" class="btn btn-sm btn-warning">
            <i class="fas fa-arrow-right"></i> Lihat Semua
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>Perusahaan</th>
                        <th>PIC</th>
                        <th>Bidang Usaha</th>
                        <th>Tanggal Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($industriPendingList as $item)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="mr-2">
                                    <i class="fas fa-building fa-2x text-warning"></i>
                                </div>
                                <div>
                                    <div class="font-weight-bold">{{ $item->nama_perusahaan }}</div>
                                    <small class="text-muted">{{ $item->user->email ?? '-' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $item->pic_name ?? '-' }}</td>
                        <td>{{ $item->bidang_usaha ?? '-' }}</td>
                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.industri.detail', $item->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> Review
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<!-- Charts Row -->
<div class="row">
    <div class="col-lg-8 mb-4 animate-slide-left">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-line"></i> Data PKL Per Bulan ({{ date('Y') }})
                </h6>
                <div class="dropdown no-arrow">
                    <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                        <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in">
                        <div class="dropdown-header">Opsi:</div>
                        <a class="dropdown-item" href="#">Lihat Detail</a>
                        <a class="dropdown-item" href="#">Export Data</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-area" style="height: 300px;">
                    <canvas id="areaChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-4 animate-slide-right">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-pie"></i> Status Penyebaran
                </h6>
            </div>
            <div class="card-body">
                <div class="chart-pie pt-4" style="height: 200px;">
                    <canvas id="pieChart"></canvas>
                </div>
                <hr>
                @foreach($statusPenyebaran as $label => $jumlah)
                <div class="row no-gutters align-items-center mb-3">
                    <div class="col-auto mr-3">
                        @php
                            $color = match($label) {
                                'Sudah Ditempatkan' => '#1cc88a',
                                'Menunggu' => '#f6c23e',
                                'Belum Ditempatkan' => '#858796',
                                default => '#4e73df'
                            };
                            $pct = $progressByStatus[$label] ?? 0;
                        @endphp
                        <i class="fas fa-circle" style="color: {{ $color }}; font-size: 12px;"></i>
                    </div>
                    <div class="col">
                        <div class="d-flex justify-content-between">
                            <span class="small text-gray-500">{{ $label }}</span>
                            <span class="small font-weight-bold">{{ $jumlah }} sisawa ({{ $pct }}%)</span>
                        </div>
                        <div class="progress progress-xs mt-1">
                            <div class="progress-bar" style="width: {{ $pct }}%; background-color: {{ $color }};" role="progressbar"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Bar Chart Row -->
<div class="row">
    <div class="col-lg-6 mb-4 animate-slide-left">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-bar"></i> Siswa Per Jurusan
                </h6>
            </div>
            <div class="card-body">
                <div class="chart-bar" style="height: 300px;">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 mb-4 animate-slide-right">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-history"></i> Aktivitas Terbaru
                </h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    @forelse($recentPengajuan as $pengajuan)
                    <div class="d-flex align-items-start mb-3">
                        <div class="mr-3">
                            @php
                                $icon = match($pengajuan->status) {
                                    'pending' => 'fa-clock text-warning',
                                    'disetujui' => 'fa-check-circle text-success',
                                    'ditolak' => 'fa-times-circle text-danger',
                                    default => 'fa-file text-info'
                                };
                            @endphp
                            <div class="icon-circle bg-light" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                <i class="fas {{ explode(' ', $icon)[0] }} {{ explode(' ', $icon)[1] }}"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="small text-gray-500">{{ $pengajuan->created_at->diffForHumans() }}</div>
                            <span class="font-weight-bold">{{ $pengajuan->siswa->user->name ?? 'Siswa' }}</span>
                            <span class="text-muted">mendaftar</span>
                            <span class="font-weight-bold">{{ $pengajuan->lowongan->posisi ?? '-' }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                        <p>Belum ada aktivitas terbaru</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Penempatan Table -->
<div class="card shadow mb-4 animate-fade-in">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-table"></i> Penempatan Terbaru
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>Siswa</th>
                        <th>Industri</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentPenempatan as $p)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="mr-2">
                                    <i class="fas fa-user-circle fa-2x text-gray-400"></i>
                                </div>
                                <div>
                                    <div class="font-weight-bold">{{ $p->siswa->user->name ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $p->industri->nama_perusahaan ?? '-' }}</td>
                        <td>
                            @php
                                $badge = match($p->status) {
                                    'sudah_ditempatkan' => 'badge-success',
                                    'menunggu_penempatan' => 'badge-warning',
                                    default => 'badge-info'
                                };
                                $label = match($p->status) {
                                    'sudah_ditempatkan' => 'Ditempatkan',
                                    'menunggu_penempatan' => 'Menunggu',
                                    default => $p->status
                                };
                            @endphp
                            <span class="badge {{ $badge }}">{{ $label }}</span>
                        </td>
                        <td>{{ $p->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada penempatan.</td>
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
Chart.defaults.global.defaultFontFamily = 'Nunito, -apple-system, system-ui, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif';
Chart.defaults.global.defaultFontColor = '#858796';

function number_format(number, decimals, dec_point, thousands_sep) {
    number = (number + '').replace(',', '').replace(' ', '');
    var n = !isFinite(+number) ? 0 : +number,
        prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
        sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
        dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
        s = '',
        toFixedFix = function(n, prec) {
            var k = Math.pow(10, prec);
            return '' + Math.round(n * k) / k;
        };
    s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
    if (s[0].length > 3) {
        s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
        s[1] = s[1] || '';
        s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
}

$(document).ready(function() {
    // Area Chart
    var ctx = document.getElementById('areaChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Jumlah PKL',
                    lineTension: 0.3,
                    backgroundColor: 'rgba(78, 115, 223, 0.05)',
                    borderColor: 'rgba(78, 115, 223, 1)',
                    pointRadius: 3,
                    pointBackgroundColor: 'rgba(78, 115, 223, 1)',
                    pointBorderColor: 'rgba(78, 115, 223, 1)',
                    pointHoverRadius: 3,
                    pointHoverBackgroundColor: 'rgba(78, 115, 223, 1)',
                    pointHoverBorderColor: 'rgba(78, 115, 223, 1)',
                    pointHitRadius: 10,
                    pointBorderWidth: 2,
                    data: @json($chartData),
                }],
            },
            options: {
                maintainAspectRatio: false,
                layout: { padding: { left: 10, right: 25, top: 25, bottom: 0 } },
                scales: {
                    xAxes: [{
                        gridLines: { display: false, drawBorder: false },
                        ticks: { maxTicksLimit: 12 }
                    }],
                    yAxes: [{
                        ticks: {
                            maxTicksLimit: 5,
                            padding: 10,
                            beginAtZero: true,
                            callback: function(value) { return Number.isInteger(value) ? value : ''; }
                        },
                        gridLines: { color: 'rgb(234, 236, 244)', zeroLineColor: 'rgb(234, 236, 244)', drawBorder: false, borderDash: [2] }
                    }],
                },
                legend: { display: false },
                tooltips: {
                    backgroundColor: 'rgb(255,255,255)',
                    bodyFontColor: '#858796',
                    titleMarginBottom: 10,
                    titleFontColor: '#6e707e',
                    titleFontSize: 14,
                    borderColor: '#dddfeb',
                    borderWidth: 1,
                    xPadding: 15,
                    yPadding: 15,
                    displayColors: false,
                    intersect: false,
                    mode: 'index',
                    caretPadding: 10,
                    callbacks: {
                        label: function(t, d) { return d.datasets[t.datasetIndex].label + ': ' + t.yLabel + ' siswa'; }
                    }
                }
            }
        });
    }

    // Pie Chart
    var ctx2 = document.getElementById('pieChart');
    if (ctx2) {
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: @json(array_keys($statusPenyebaran)),
                datasets: [{
                    data: @json(array_values($statusPenyebaran)),
                    backgroundColor: ['#1cc88a', '#f6c23e', '#858796'],
                    hoverBackgroundColor: ['#17a673', '#dda20a', '#6c6e7e'],
                    hoverBorderColor: ['#1cc88a', '#f6c23e', '#858796'],
                }],
            },
            options: {
                maintainAspectRatio: false,
                tooltips: {
                    backgroundColor: 'rgb(255,255,255)',
                    bodyFontColor: '#858796',
                    borderColor: '#dddfeb',
                    borderWidth: 1,
                    xPadding: 15,
                    yPadding: 15,
                    displayColors: false,
                    caretPadding: 10,
                    callbacks: {
                        label: function(t, d) {
                            var dataset = d.datasets[t.datasetIndex];
                            var total = dataset.data.reduce(function(prev, curr) { return prev + curr; });
                            var pct = Math.round((t.parsed || t.value) / total * 100);
                            return d.labels[t.index] + ': ' + (t.parsed || t.value) + ' (' + pct + '%)';
                        }
                    }
                },
                legend: { display: false },
                cutoutPercentage: 75,
            }
        });
    }

    // Bar Chart
    var ctx3 = document.getElementById('barChart');
    if (ctx3) {
        new Chart(ctx3, {
            type: 'bar',
            data: {
                labels: @json($barLabels),
                datasets: [{
                    label: 'Jumlah Siswa',
                    backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796', '#5a5c69', '#20c9a6', '#6610f2', '#e83e8c'],
                    hoverBackgroundColor: ['#2e59d9', '#17a673', '#2c9faf', '#dda20a', '#be2617', '#6c6e7e', '#484a54', '#17a88b', '#520dc2', '#d42a73'],
                    borderColor: '#4e73df',
                    data: @json($barData),
                }],
            },
            options: {
                maintainAspectRatio: false,
                layout: { padding: { left: 10, right: 25, top: 25, bottom: 0 } },
                scales: {
                    xAxes: [{
                        gridLines: { display: false, drawBorder: false },
                        ticks: { maxTicksLimit: 12 },
                        maxBarThickness: 40,
                    }],
                    yAxes: [{
                        ticks: {
                            min: 0,
                            maxTicksLimit: 5,
                            padding: 10,
                            beginAtZero: true,
                            callback: function(value) { return Number.isInteger(value) ? value : ''; }
                        },
                        gridLines: { color: 'rgb(234, 236, 244)', zeroLineColor: 'rgb(234, 236, 244)', drawBorder: false, borderDash: [2] }
                    }],
                },
                legend: { display: false },
                tooltips: {
                    backgroundColor: 'rgb(255,255,255)',
                    bodyFontColor: '#858796',
                    titleMarginBottom: 10,
                    titleFontColor: '#6e707e',
                    titleFontSize: 14,
                    borderColor: '#dddfeb',
                    borderWidth: 1,
                    xPadding: 15,
                    yPadding: 15,
                    displayColors: false,
                    caretPadding: 10,
                    callbacks: {
                        label: function(t, d) {
                            return d.datasets[t.datasetIndex].label + ': ' + t.yLabel + ' siswa';
                        }
                    }
                },
            }
        });
    }
});
</script>
@endpush