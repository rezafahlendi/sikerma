<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_kerjasama_penggiat', function (Blueprint $table): void {
            $table->uuid('id_kerjasama_penggiat')->primary();
            $table->uuid('id_kerjasama');
            $table->uuid('id_mitra')->nullable();
            $table->string('pihak', 50)->nullable();
            $table->string('nama_penandatangan', 200)->nullable();
            $table->string('jabatan_penandatangan', 200)->nullable();
            $table->string('nama_pj', 200)->nullable();
            $table->string('jabatan_pj', 200)->nullable();
            $table->timestamps();

            $table->foreign('id_kerjasama')->references('id_kerjasama')->on('tb_kerjasama')->cascadeOnDelete();
            $table->foreign('id_mitra')->references('id_mitra')->on('tb_mitra')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_kerjasama_penggiat');
    }
};
