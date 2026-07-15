@php
    $role = Auth::user()->role;
    $route = request()->route() ? request()->route()->getName() : '';
@endphp

@if($role == 'admin_sekolah')
    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Master Data</div>

    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'admin.siswa') ? 'active' : '' }}" href="{{ route('admin.siswa.index') }}">
            <i class="fas fa-fw fa-user-graduate"></i>
            <span>Siswa</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'admin.guru') ? 'active' : '' }}" href="{{ route('admin.guru.index') }}">
            <i class="fas fa-fw fa-chalkboard-teacher"></i>
            <span>Guru</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'admin.industri') ? 'active' : '' }}" href="{{ route('admin.industri.index') }}">
            <i class="fas fa-fw fa-building"></i>
            <span>Industri</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'admin.jurusan') ? 'active' : '' }}" href="{{ route('admin.jurusan.index') }}">
            <i class="fas fa-fw fa-book"></i>
            <span>Jurusan</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'admin.kelas') ? 'active' : '' }}" href="{{ route('admin.kelas.index') }}">
            <i class="fas fa-fw fa-school"></i>
            <span>Kelas</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'admin.periode') ? 'active' : '' }}" href="{{ route('admin.periode.index') }}">
            <i class="fas fa-fw fa-calendar-alt"></i>
            <span>Periode PKL</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Penempatan</div>

    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'admin.penempatan') ? 'active' : '' }}" href="{{ route('admin.penempatan.index') }}">
            <i class="fas fa-fw fa-users-cog"></i>
            <span>Plotting Siswa</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Monitoring</div>

    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'admin.monitoring') ? 'active' : '' }}" href="{{ route('admin.monitoring.index') }}">
            <i class="fas fa-fw fa-chart-line"></i>
            <span>Monitoring PKL</span>
        </a>
    </li>

@elseif($role == 'guru')
    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'guru.dashboard') ? 'active' : '' }}" href="{{ route('guru.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Pembimbingan</div>

    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'guru.siswa') ? 'active' : '' }}" href="{{ route('guru.siswa.index') }}">
            <i class="fas fa-fw fa-users"></i>
            <span>Siswa Bimbingan</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'guru.jurnal') ? 'active' : '' }}" href="{{ route('guru.jurnal.index') }}">
            <i class="fas fa-fw fa-book"></i>
            <span>Review Jurnal</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'guru.laporan') ? 'active' : '' }}" href="{{ route('guru.laporan.index') }}">
            <i class="fas fa-fw fa-file-alt"></i>
            <span>Review Laporan</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'guru.penilaian') ? 'active' : '' }}" href="{{ route('guru.penilaian.index') }}">
            <i class="fas fa-fw fa-star"></i>
            <span>Penilaian</span>
        </a>
    </li>

@elseif($role == 'siswa')
    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'siswa.dashboard') ? 'active' : '' }}" href="{{ route('siswa.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">PKL</div>

    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'siswa.industri') ? 'active' : '' }}" href="{{ route('siswa.industri.index') }}">
            <i class="fas fa-fw fa-building"></i>
            <span>Daftar Industri</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'siswa.pengajuan') ? 'active' : '' }}" href="{{ route('siswa.pengajuan.index') }}">
            <i class="fas fa-fw fa-paper-plane"></i>
            <span>Pengajuan PKL</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Kegiatan</div>

    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'siswa.jurnal') ? 'active' : '' }}" href="{{ route('siswa.jurnal.index') }}">
            <i class="fas fa-fw fa-book"></i>
            <span>Jurnal PKL</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'siswa.laporan') ? 'active' : '' }}" href="{{ route('siswa.laporan.index') }}">
            <i class="fas fa-fw fa-file-upload"></i>
            <span>Laporan PKL</span>
        </a>
    </li>

@elseif($role == 'industri')
    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'industri.dashboard') ? 'active' : '' }}" href="{{ route('industri.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Perusahaan</div>

    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'industri.profil') ? 'active' : '' }}" href="{{ route('industri.profil') }}">
            <i class="fas fa-fw fa-building"></i>
            <span>Profil Perusahaan</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Lowongan</div>

    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'industri.lowongan') ? 'active' : '' }}" href="{{ route('industri.lowongan.index') }}">
            <i class="fas fa-fw fa-briefcase"></i>
            <span>Lowongan PKL</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Pengajuan</div>

    <li class="nav-item">
        <a class="nav-link {{ str_contains($route, 'industri.pengajuan') ? 'active' : '' }}" href="{{ route('industri.pengajuan.index') }}">
            <i class="fas fa-fw fa-file-signature"></i>
            <span>Pengajuan Masuk</span>
        </a>
    </li>
@endif