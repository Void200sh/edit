<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ActivityLogHelper;
use App\Http\Controllers\Controller;
use App\Mail\IndustryApprovedMail;
use App\Mail\IndustryRejectedMail;
use App\Models\Industri;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Pengajuan;
use App\Models\Penempatan;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Lowongan;
use App\Models\PeriodePkl;
use App\Models\User;
use App\Notifications\NewIndustryRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalSiswa = Siswa::count();
        $totalGuru = Guru::count();
        $totalIndustri = Industri::count();
        $totalJurusan = Jurusan::count();
        $totalKelas = Kelas::count();
        $totalLowongan = Lowongan::count();

        // Statistics for new registration system
        $totalSiswaTerverifikasi = User::where('role', 'siswa')
            ->whereNotNull('email_verified_at')
            ->count();

        $totalIndustriTerverifikasi = Industri::approved()->orWhere->active()->count();
        $totalIndustriPending = Industri::pending()->count();
        $industriPendingList = Industri::with('user')
            ->pending()
            ->latest()
            ->take(5)
            ->get();

        $pklAktif = Penempatan::where('status', 'sudah_ditempatkan')->count();
        $pengajuanPending = Pengajuan::where('status', 'pending')->count();
        $pengajuanDitolak = Pengajuan::where('status', 'ditolak')->count();

        // Notifications
        $notifications = auth()->user()->unreadNotifications()
            ->where('type', NewIndustryRegistration::class)
            ->latest()
            ->take(5)
            ->get();

        // Chart data per bulan
        $bulanArr = Penempatan::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->whereYear('created_at', date('Y'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $namaBulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartLabels = [];
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartLabels[] = $namaBulan[$i];
            $row = $bulanArr->firstWhere('bulan', $i);
            $chartData[] = $row ? (int) $row->total : 0;
        }

        // Data per jurusan untuk bar chart
        $jurusanArr = DB::table('siswa')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('jurusan.nama_jurusan', DB::raw('COUNT(*) as total'))
            ->groupBy('jurusan.id', 'jurusan.nama_jurusan')
            ->orderByDesc('total')
            ->get();

        $barLabels = $jurusanArr->pluck('nama_jurusan')->toArray();
        $barData = $jurusanArr->pluck('total')->toArray();

        // Status penyebaran
        $statusPenyebaran = [
            'Sudah Ditempatkan' => Penempatan::where('status', 'sudah_ditempatkan')->count(),
            'Menunggu' => Penempatan::where('status', 'menunggu_penempatan')->count(),
            'Belum Ditempatkan' => Siswa::whereDoesntHave('penempatan')->count(),
        ];

        // Recent activities
        $recentPenempatan = Penempatan::with(['siswa.user', 'industri'])
            ->latest()
            ->take(5)
            ->get();

        $recentPengajuan = Pengajuan::with(['siswa.user', 'lowongan'])
            ->latest()
            ->take(5)
            ->get();

        // Progress data
        $totalSiswaAll = Siswa::count();
        $progressByStatus = [
            'Sudah Ditempatkan' => $totalSiswaAll > 0
                ? round(($statusPenyebaran['Sudah Ditempatkan'] / $totalSiswaAll) * 100)
                : 0,
            'Menunggu' => $totalSiswaAll > 0
                ? round(($statusPenyebaran['Menunggu'] / $totalSiswaAll) * 100)
                : 0,
            'Belum Ditempatkan' => $totalSiswaAll > 0
                ? round(($statusPenyebaran['Belum Ditempatkan'] / $totalSiswaAll) * 100)
                : 0,
        ];

        return view('admin.dashboard.index', compact(
            'totalSiswa', 'totalGuru', 'totalIndustri',
            'totalJurusan', 'totalKelas', 'totalLowongan',
            'pklAktif', 'pengajuanPending',
            'pengajuanDitolak',
            'chartLabels', 'chartData',
            'barLabels', 'barData',
            'statusPenyebaran', 'progressByStatus',
            'recentPenempatan', 'recentPengajuan',
            'totalSiswaTerverifikasi', 'totalIndustriTerverifikasi',
            'totalIndustriPending', 'industriPendingList',
            'notifications'
        ));
    }

    public function industryDetail($id)
    {
        $industri = Industri::with('user', 'approver')->findOrFail($id);
        return view('admin.industry-detail', compact('industri'));
    }

    public function approveIndustry($id)
    {
        try {
            DB::beginTransaction();

            $industri = Industri::findOrFail($id);

            if (!$industri->isPending()) {
                return back()->with('error', 'Status industri sudah diproses sebelumnya.');
            }

            $user = $industri->user;

            // Generate verification token if not exists (for old data without token)
            if (!$user->verification_token) {
                $user->update([
                    'verification_token' => Str::random(60),
                    'verification_token_expires_at' => now()->addHours(24),
                ]);
                $user->refresh();
            }

            // Update industri status
            $industri->update([
                'status_industri' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);

            // Generate activation link (signed route, expired 24 jam)
            $activationUrl = URL::temporarySignedRoute(
                'verification.activate.industry',
                now()->addHours(24),
                ['id' => $user->id, 'token' => $user->verification_token]
            );

            // Send approval email via INDUSTRI mailer (maskengg94@gmail.com)
            Mail::mailer('industri')->to($user->email)->send(new IndustryApprovedMail($user, $industri, $activationUrl));

            // Log activity
            ActivityLogHelper::adminApproveIndustry(auth()->id(), $industri->id, $industri->nama_perusahaan);

            // Mark notification as read
            $notification = auth()->user()->notifications()
                ->where('type', NewIndustryRegistration::class)
                ->where('data->industri_id', $industri->id)
                ->first();
            if ($notification) {
                $notification->markAsRead();
            }

            DB::commit();

            return redirect()->route('admin.industri.detail', $industri->id)
                ->with('success', 'Industri berhasil disetujui. Email aktivasi telah dikirim.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function rejectIndustry(Request $request, $id)
    {
        $request->validate([
            'rejected_reason' => 'required|string|min:10|max:500',
        ], [
            'rejected_reason.required' => 'Alasan penolakan wajib diisi.',
            'rejected_reason.min' => 'Alasan penolakan minimal 10 karakter.',
        ]);

        try {
            DB::beginTransaction();

            $industri = Industri::findOrFail($id);

            if (!$industri->isPending()) {
                return back()->with('error', 'Status industri sudah diproses sebelumnya.');
            }

            $user = $industri->user;

            // Update industri status
            $industri->update([
                'status_industri' => 'rejected',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'rejected_reason' => $request->rejected_reason,
            ]);

            // Update user status
            $user->update(['status' => 'inactive']);

            // Send rejection email via INDUSTRI mailer (maskengg94@gmail.com)
            Mail::mailer('industri')->to($user->email)->send(new IndustryRejectedMail($user, $industri, $request->rejected_reason));

            // Log activity
            ActivityLogHelper::adminRejectIndustry(
                auth()->id(),
                $industri->id,
                $industri->nama_perusahaan,
                $request->rejected_reason
            );

            // Mark notification as read
            $notification = auth()->user()->notifications()
                ->where('type', NewIndustryRegistration::class)
                ->where('data->industri_id', $industri->id)
                ->first();
            if ($notification) {
                $notification->markAsRead();
            }

            DB::commit();

            return redirect()->route('admin.industri.detail', $industri->id)
                ->with('success', 'Industri berhasil ditolak.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function activateIndustry($id, $token)
    {
        $user = User::findOrFail($id);

        if (!$user->hasValidVerificationToken()) {
            return view('auth.verify-email-expired', ['user' => $user])
                ->with('error', 'Link aktivasi sudah kadaluarsa.');
        }

        // Verify the token
        if ($user->verification_token !== $token) {
            return redirect()->route('login')
                ->with('error', 'Token aktivasi tidak valid.');
        }

        try {
            DB::beginTransaction();

            // Mark email as verified
            $user->markEmailAsVerified();

            // Update user and industri status
            $user->update(['status' => 'active']);

            $industri = $user->industri;
            if ($industri) {
                $industri->update(['status_industri' => 'active']);
            }

            // Log activity
            ActivityLogHelper::emailVerified($user->id, $user->email);

            DB::commit();

            return redirect()->route('login')
                ->with('success', 'Akun berhasil diaktifkan! Silakan login dengan email dan password Anda.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function notifications()
    {
        $notifications = auth()->user()->notifications()
            ->where('type', NewIndustryRegistration::class)
            ->latest()
            ->paginate(20);

        return view('admin.notifications', compact('notifications'));
    }

    public function markNotificationRead($id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return response()->json(['success' => true]);
    }

    public function unreadNotificationsCount()
    {
        $count = auth()->user()->unreadNotifications()
            ->where('type', NewIndustryRegistration::class)
            ->count();

        return response()->json(['count' => $count]);
    }
}
