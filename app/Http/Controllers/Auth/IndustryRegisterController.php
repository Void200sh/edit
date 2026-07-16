<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\ActivityLogHelper;
use App\Helpers\FileUploadHelper;
use App\Http\Controllers\Controller;
use App\Models\Industri;
use App\Models\User;
use App\Notifications\NewIndustryRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class IndustryRegisterController extends Controller
{
    public function showForm()
    {
        $bidangUsaha = ['Teknologi', 'Manufaktur', 'Pendidikan', 'Kesehatan', 'Perbankan', 'Lainnya'];
        return view('auth.register-industry', compact('bidangUsaha'));
    }

    public function register(Request $request)
    {
        // Rate limiting: max 3 attempts per 60 minutes
        $key = 'register-industry:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'email' => 'Terlalu banyak percobaan. Silakan coba lagi dalam ' . ceil($seconds / 60) . ' menit.',
            ])->withInput();
        }

        $request->validate([
            // Account fields
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',

            // Company fields
            'nama_perusahaan' => 'required|string|max:255',
            'pic_name' => 'required|string|max:255',
            'bidang_usaha' => 'required|string|in:Teknologi,Manufaktur,Pendidikan,Kesehatan,Perbankan,Lainnya',
            'alamat' => 'nullable|string',
            'kontak' => 'nullable|string|max:100',
            'no_telp' => 'nullable|string|max:20',
            'deskripsi' => 'nullable|string',

            // Document uploads
            'nib_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'npwp_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'logo_file' => 'nullable|file|mimes:jpg,jpeg,png,svg|max:2048',
            'photo_file' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'company_profile' => 'nullable|file|mimes:pdf|max:5120',
        ], [
            'nama_perusahaan.required' => 'Nama perusahaan wajib diisi.',
            'pic_name.required' => 'Nama penanggung jawab wajib diisi.',
            'bidang_usaha.required' => 'Bidang usaha wajib dipilih.',
            'nib_file.required' => 'File NIB wajib diupload.',
            'nib_file.mimes' => 'File NIB harus berupa PDF/JPG/PNG.',
            'npwp_file.required' => 'File NPWP wajib diupload.',
            'npwp_file.mimes' => 'File NPWP harus berupa PDF/JPG/PNG.',
            'photo_file.required' => 'Foto tampak depan perusahaan wajib diupload.',
        ]);

        // reCAPTCHA validation
        if (config('nocaptcha.enabled', true)) {
            $request->validate([
                'g-recaptcha-response' => 'required|captcha',
            ], [
                'g-recaptcha-response.required' => 'Harap verifikasi bahwa Anda bukan robot.',
                'g-recaptcha-response.captcha' => 'Verifikasi reCAPTCHA gagal. Silakan coba lagi.',
            ]);
        }

        RateLimiter::hit($key, 3600);

        try {
            DB::beginTransaction();

            // Create user with pending status
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'industri',
                'is_active' => true,
                'status' => 'pending',
                'email_verified_at' => null,
                'verification_token' => Str::random(60),
                'verification_token_expires_at' => now()->addHours(24),
            ]);

            // Upload files
            $directory = 'industri/' . $user->id;

            $nibPath = FileUploadHelper::upload($request->file('nib_file'), $directory, 'nib');
            $npwpPath = FileUploadHelper::upload($request->file('npwp_file'), $directory, 'npwp');
            $logoPath = $request->hasFile('logo_file')
                ? FileUploadHelper::upload($request->file('logo_file'), $directory, 'logo')
                : null;
            $photoPath = FileUploadHelper::upload($request->file('photo_file'), $directory, 'photo');
            $companyProfilePath = $request->hasFile('company_profile')
                ? FileUploadHelper::upload($request->file('company_profile'), $directory, 'profile')
                : null;

            // Create industri profile
            $industri = Industri::create([
                'user_id' => $user->id,
                'nama_perusahaan' => $request->nama_perusahaan,
                'pic_name' => $request->pic_name,
                'bidang_usaha' => $request->bidang_usaha,
                'alamat' => $request->alamat,
                'kontak' => $request->kontak,
                'no_telp' => $request->no_telp,
                'deskripsi' => $request->deskripsi,
                'status_industri' => 'pending',
                'nib_file' => $nibPath,
                'npwp_file' => $npwpPath,
                'logo_file' => $logoPath,
                'photo_file' => $photoPath,
                'company_profile' => $companyProfilePath,
            ]);

            // Log activity
            ActivityLogHelper::registerIndustry($user->id, $request->nama_perusahaan);

            // Send notification to all admin users
            $admins = User::where('role', 'admin_sekolah')->get();
            foreach ($admins as $admin) {
                $admin->notify(new NewIndustryRegistration($industri));
            }

            DB::commit();

            return redirect()->route('industri.pending')
                ->with('success', 'Pendaftaran berhasil! Silakan tunggu persetujuan admin.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['email' => 'Terjadi kesalahan saat mendaftar: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function pending()
    {
        return view('auth.industry-pending');
    }
}
