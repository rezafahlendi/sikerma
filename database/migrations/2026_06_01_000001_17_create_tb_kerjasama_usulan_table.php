<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_kerjasama_usulan', function (Blueprint $table): void {
            $table->uuid('id_kerjasama_usulan')->primary();
            $table->uuid('id_user')->nullable();
            $table->uuid('id_unit_kerja')->nullable();
            $table->uuid('id_mitra')->nullable();
            $table->uuid('id_country')->nullable();
            $table->uuid('id_bentuk_kegiatan')->nullable();
            $table->uuid('id_bidang_usaha')->nullable();
            $table->string('judul', 500);
            $table->string('status_usulan', 50)->default('draft');
            $table->string('nama_usulan', 200)->nullable();
            $table->string('email_pengusul', 150)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('crud_status', 50)->default('draft');
            $table->timestamps();

            $table->foreign('id_user')->references('id_users')->on('tb_users')->nullOnDelete();
            $table->foreign('id_unit_kerja')->references('id_unit_kerja')->on('tb_unit_kerja')->nullOnDelete();
            $table->foreign('id_mitra')->references('id_mitra')->on('tb_mitra')->nullOnDelete();
            $table->foreign('id_country')->references('id_country')->on('tb_country')->nullOnDelete();
            $table->foreign('id_bentuk_kegiatan')->references('id_bentuk_kegiatan')->on('tb_bentuk_kegiatan')->nullOnDelete();
            $table->foreign('id_bidang_usaha')->references('id_bidang_usaha')->on('tb_bidang_usaha')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_kerjasama_usulan');
    }
};
