<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_kerjasama_bentuk', function (Blueprint $table): void {
            $table->uuid('id_kerjasama_bentuk')->primary();
            $table->uuid('id_kerjasama');
            $table->uuid('id_bentuk_kegiatan')->nullable();
            $table->uuid('id_sasaran_program')->nullable();
            $table->uuid('id_indikator')->nullable();
            $table->decimal('penerimaan', 18, 2)->default(0);
            $table->decimal('volume', 18, 2)->nullable();
            $table->string('satuan', 50)->nullable();
            $table->timestamps();

            $table->foreign('id_kerjasama')->references('id_kerjasama')->on('tb_kerjasama')->cascadeOnDelete();
            $table->foreign('id_bentuk_kegiatan')->references('id_bentuk_kegiatan')->on('tb_bentuk_kegiatan')->nullOnDelete();
            $table->foreign('id_sasaran_program')->references('id_sasaran_program')->on('tb_sasaran_program')->nullOnDelete();
            $table->foreign('id_indikator')->references('id_indikator')->on('tb_indikator')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_kerjasama_bentuk');
    }
};
