<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\StudentRegisterController;
use App\Http\Controllers\Auth\IndustryRegisterController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\IndustriController;
use App\Http\Controllers\Admin\JurusanController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\PeriodeController;
use App\Http\Controllers\Admin\PenempatanController;
use App\Http\Controllers\Admin\MonitoringController;
use App\Http\Controllers\Guru\GuruController as GuruDashboardController;
use App\Http\Controllers\Guru\SiswaBimbinganController;
use App\Http\Controllers\Guru\JurnalController as GuruJurnalController;
use App\Http\Controllers\Guru\LaporanController as GuruLaporanController;
use App\Http\Controllers\Guru\PenilaianController as GuruPenilaianController;
use App\Http\Controllers\Siswa\SiswaController as SiswaDashboardController;
use App\Http\Controllers\Siswa\DaftarIndustriController;
use App\Http\Controllers\Siswa\PengajuanController;
use App\Http\Controllers\Siswa\JurnalController;
use App\Http\Controllers\Siswa\LaporanController;
use App\Http\Controllers\Industri\IndustriController as IndustriDashboardController;
use App\Http\Controllers\Industri\ProfilController;
use App\Http\Controllers\Industri\LowonganController;
use App\Http\Controllers\Industri\PengajuanIndustriController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(auth()->user()->dashboard_route);
    }
    return redirect()->route('login');
});

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Student Registration
    Route::get('/register/siswa', [StudentRegisterController::class, 'showForm'])->name('register.student.form');
    Route::post('/register/siswa', [StudentRegisterController::class, 'register'])->name('register.student');

    // Industry Registration
    Route::get('/register/industri', [IndustryRegisterController::class, 'showForm'])->name('register.industry.form');
    Route::post('/register/industri', [IndustryRegisterController::class, 'register'])->name('register.industry');

    // Industry Pending Page (accessible before login)
    Route::get('/industri/pending', [IndustryRegisterController::class, 'pending'])->name('industri.pending');
});

// Logout via GET
Route::get('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Password Change
Route::middleware('auth')->group(function () {
    Route::get('/password/change', [AuthController::class, 'showChangePasswordForm'])->name('password.change');
    Route::put('/password/update', [AuthController::class, 'updatePassword'])->name('password.update');
});

// Email Verification Routes
Route::prefix('email')->name('verification.')->group(function () {
    // Verification notice page
    Route::get('/verify', [VerifyEmailController::class, 'notice'])->name('notice');

    // Verify email with token (for students - built-in Laravel)
    Route::get('/verify/{token}', [VerifyEmailController::class, 'verify'])->name('verify');

    // Resend verification email
    Route::post('/resend', [VerifyEmailController::class, 'resend'])->name('resend');

    // Expired link page
    Route::get('/expired', [VerifyEmailController::class, 'expired'])->name('expired');

    // Industry activation (signed route)
    Route::get('/activate/{id}/{token}', [AdminController::class, 'activateIndustry'])
        ->name('activate.industry')
        ->middleware('signed');
});

// Admin Sekolah Routes
Route::middleware(['auth', 'role:admin_sekolah'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Industry Approval Routes
    Route::get('/industri/{id}/detail', [AdminController::class, 'industryDetail'])->name('industri.detail');
    Route::post('/industri/{id}/approve', [AdminController::class, 'approveIndustry'])->name('industri.approve');
    Route::post('/industri/{id}/reject', [AdminController::class, 'rejectIndustry'])->name('industri.reject');

    // Notifications
    Route::get('/notifications', [AdminController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/{id}/read', [AdminController::class, 'markNotificationRead'])->name('notifications.read');
    Route::get('/notifications/unread-count', [AdminController::class, 'unreadNotificationsCount'])->name('notifications.unread-count');

    Route::resource('/siswa', SiswaController::class);
    Route::resource('/guru', GuruController::class);
    Route::resource('/industri', IndustriController::class);
    Route::resource('/jurusan', JurusanController::class);
    Route::resource('/kelas', KelasController::class)->parameters(['kelas' => 'kelas']);
    Route::resource('/periode', PeriodeController::class);
    Route::resource('/penempatan', PenempatanController::class);

    Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');
});

// Guru Routes
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruDashboardController::class, 'dashboard'])->name('dashboard');

    Route::get('/siswa', [SiswaBimbinganController::class, 'index'])->name('siswa.index');
    Route::get('/siswa/{id}', [SiswaBimbinganController::class, 'show'])->name('siswa.show');

    Route::get('/jurnal', [GuruJurnalController::class, 'index'])->name('jurnal.index');
    Route::get('/jurnal/{id}', [GuruJurnalController::class, 'show'])->name('jurnal.show');

    Route::get('/laporan', [GuruLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/{id}', [GuruLaporanController::class, 'show'])->name('laporan.show');
    Route::post('/laporan/{id}/revisi', [GuruLaporanController::class, 'revisi'])->name('laporan.revisi');
    Route::post('/laporan/{id}/setujui', [GuruLaporanController::class, 'setujui'])->name('laporan.setujui');
    Route::get('/laporan/{id}/download', [GuruLaporanController::class, 'download'])->name('laporan.download');

    Route::get('/penilaian', [GuruPenilaianController::class, 'index'])->name('penilaian.index');
    Route::get('/penilaian/create/{siswa_id}', [GuruPenilaianController::class, 'create'])->name('penilaian.create');
    Route::post('/penilaian', [GuruPenilaianController::class, 'store'])->name('penilaian.store');
    Route::get('/penilaian/{id}/edit', [GuruPenilaianController::class, 'edit'])->name('penilaian.edit');
    Route::put('/penilaian/{id}', [GuruPenilaianController::class, 'update'])->name('penilaian.update');
});

// Siswa Routes (with email verification middleware)
Route::middleware(['auth', 'role:siswa', 'verified'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaDashboardController::class, 'dashboard'])->name('dashboard');

    Route::get('/industri', [DaftarIndustriController::class, 'index'])->name('industri.index');

    Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/create', [PengajuanController::class, 'create'])->name('pengajuan.create');
    Route::post('/pengajuan', [PengajuanController::class, 'store'])->name('pengajuan.store');
    Route::get('/pengajuan/{id}', [PengajuanController::class, 'show'])->name('pengajuan.show');

    Route::get('/jurnal', [JurnalController::class, 'index'])->name('jurnal.index');
    Route::get('/jurnal/create', [JurnalController::class, 'create'])->name('jurnal.create');
    Route::post('/jurnal', [JurnalController::class, 'store'])->name('jurnal.store');
    Route::get('/jurnal/{id}/edit', [JurnalController::class, 'edit'])->name('jurnal.edit');
    Route::put('/jurnal/{id}', [JurnalController::class, 'update'])->name('jurnal.update');
    Route::delete('/jurnal/{id}', [JurnalController::class, 'destroy'])->name('jurnal.destroy');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::post('/laporan', [LaporanController::class, 'store'])->name('laporan.store');
    Route::get('/laporan/{id}/download', [LaporanController::class, 'download'])->name('laporan.download');
});

// Industri Routes (with industry status check)
Route::middleware(['auth', 'role:industri', 'industry.status'])->prefix('industri')->name('industri.')->group(function () {
    // Onboarding routes (NO onboarding middleware check)
    Route::get('/onboarding', [\App\Http\Controllers\Industri\OnboardingController::class, 'index'])->name('onboarding');
    Route::post('/onboarding/{taskId}', [\App\Http\Controllers\Industri\OnboardingController::class, 'updateTask'])->name('onboarding.update');
    Route::post('/onboarding/{taskId}/skip', [\App\Http\Controllers\Industri\OnboardingController::class, 'skipTask'])->name('onboarding.skip');

    // All other routes REQUIRE onboarding completed
    Route::middleware(['onboarding'])->group(function () {
        Route::get('/dashboard', [IndustriDashboardController::class, 'dashboard'])->name('dashboard');

        Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
        Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

        Route::resource('/lowongan', LowonganController::class);

        Route::get('/pengajuan', [PengajuanIndustriController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/{id}', [PengajuanIndustriController::class, 'show'])->name('pengajuan.show');
        Route::post('/pengajuan/{id}/approve', [PengajuanIndustriController::class, 'approve'])->name('pengajuan.approve');
        Route::post('/pengajuan/{id}/reject', [PengajuanIndustriController::class, 'reject'])->name('pengajuan.reject');
    });
});
