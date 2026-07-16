<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('industri', function (Blueprint $table) {
            $table->string('pic_name')->nullable()->after('nama_perusahaan');
            $table->string('nib_file')->nullable()->after('foto');
            $table->string('npwp_file')->nullable()->after('nib_file');
            $table->string('logo_file')->nullable()->after('npwp_file');
            $table->string('photo_file')->nullable()->after('logo_file');
            $table->string('company_profile')->nullable()->after('photo_file');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete()->after('company_profile');
            $table->timestamp('approved_at')->nullable()->after('approved_by');
            $table->text('rejected_reason')->nullable()->after('approved_at');
            $table->enum('status_industri', ['pending', 'approved', 'rejected', 'active'])->default('pending')->after('rejected_reason');
        });
    }

    public function down(): void
    {
        Schema::table('industri', function (Blueprint $table) {
            $table->dropConstrainedForeignId('approved_by');
            $table->dropColumn([
                'pic_name',
                'nib_file',
                'npwp_file',
                'logo_file',
                'photo_file',
                'company_profile',
                'approved_at',
                'rejected_reason',
                'status_industri',
            ]);
        });
    }
};
