<?php

namespace App\Helpers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Request;

class ActivityLogHelper
{
    /**
     * Log an activity.
     *
     * @param int|null $userId
     * @param string $action
     * @param string|null $description
     * @param array|null $metadata
     * @return ActivityLog
     */
    public static function log(?int $userId, string $action, ?string $description = null, ?array $metadata = null): ActivityLog
    {
        return ActivityLog::create([
            'user_id' => $userId,
            'action' => $action,
            'description' => $description,
            'metadata' => $metadata,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Log a student registration activity.
     */
    public static function registerStudent(int $userId, string $email, string $nis): ActivityLog
    {
        return self::log($userId, 'register_student', "Siswa baru mendaftar dengan NIS: {$nis}", [
            'email' => $email,
            'nis' => $nis,
        ]);
    }

    /**
     * Log an industry registration activity.
     */
    public static function registerIndustry(int $userId, string $perusahaan): ActivityLog
    {
        return self::log($userId, 'register_industry', "Industri baru mendaftar: {$perusahaan}", [
            'nama_perusahaan' => $perusahaan,
        ]);
    }

    /**
     * Log admin approval of an industry.
     */
    public static function adminApproveIndustry(int $adminId, int $industriId, string $namaPerusahaan): ActivityLog
    {
        return self::log($adminId, 'admin_approve', "Admin menyetujui pendaftaran industri: {$namaPerusahaan}", [
            'industri_id' => $industriId,
            'nama_perusahaan' => $namaPerusahaan,
        ]);
    }

    /**
     * Log admin rejection of an industry.
     */
    public static function adminRejectIndustry(int $adminId, int $industriId, string $namaPerusahaan, string $reason): ActivityLog
    {
        return self::log($adminId, 'admin_reject', "Admin menolak pendaftaran industri: {$namaPerusahaan}", [
            'industri_id' => $industriId,
            'nama_perusahaan' => $namaPerusahaan,
            'reason' => $reason,
        ]);
    }

    /**
     * Log email verification.
     */
    public static function emailVerified(int $userId, string $email): ActivityLog
    {
        return self::log($userId, 'email_verify', "Email terverifikasi: {$email}", [
            'email' => $email,
        ]);
    }
}
