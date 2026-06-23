<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_kerjasama_anggota', function (Blueprint $table): void {
            $table->uuid('id_kerjasama_anggota')->primary();
            $table->uuid('id_kerjasama');
            $table->string('tipe_anggota', 30);
            $table->string('nama', 200);
            $table->string('nomor_identitas', 50)->nullable();
            $table->uuid('id_unit_kerja')->nullable();
            $table->timestamps();

            $table->foreign('id_kerjasama')->references('id_kerjasama')->on('tb_kerjasama')->cascadeOnDelete();
            $table->foreign('id_unit_kerja')->references('id_unit_kerja')->on('tb_unit_kerja')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_kerjasama_anggota');
    }
};
