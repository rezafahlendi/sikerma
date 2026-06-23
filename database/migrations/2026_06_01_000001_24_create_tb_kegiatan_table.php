<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_kegiatan', function (Blueprint $table): void {
            $table->uuid('id_kegiatan')->primary();
            $table->uuid('id_kerjasama');
            $table->uuid('id_bentuk_kegiatan')->nullable();
            $table->uuid('id_unit_kerja')->nullable();
            $table->text('judul_kegiatan');
            $table->date('tgl_kegiatan')->nullable();
            $table->decimal('jumlah_anggaran', 18, 2)->default(0);
            $table->string('status_validasi', 50)->nullable();
            $table->string('sync_status', 50)->default('local');
            $table->timestamps();

            $table->foreign('id_kerjasama')->references('id_kerjasama')->on('tb_kerjasama')->cascadeOnDelete();
            $table->foreign('id_bentuk_kegiatan')->references('id_bentuk_kegiatan')->on('tb_bentuk_kegiatan')->nullOnDelete();
            $table->foreign('id_unit_kerja')->references('id_unit_kerja')->on('tb_unit_kerja')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_kegiatan');
    }
};
