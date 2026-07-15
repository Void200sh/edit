<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->string('file_laporan')->nullable();
            $table->string('ukuran')->nullable();
            $table->string('tipe_file')->nullable();
            $table->enum('status', ['belum_upload', 'menunggu_review', 'revisi', 'disetujui'])->default('belum_upload');
              $table->string('path');
            $table->text('catatan_guru')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
