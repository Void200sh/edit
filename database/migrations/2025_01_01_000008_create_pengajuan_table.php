<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->foreignId('lowongan_id')->constrained('lowongan')->onDelete('cascade');
            $table->enum('jalur', ['mandiri', 'sekolah'])->default('mandiri');
            $table->enum('status', ['draft', 'pending', 'disetujui', 'ditolak'])->default('draft');
            $table->string('dokumen_pendukung')->nullable();
            $table->text('catatan_industri')->nullable();
            $table->date('tanggal_pengajuan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan');
    }
};
