<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_kerjasama_termin', function (Blueprint $table): void {
            $table->uuid('id_kerjasama_termin')->primary();
            $table->uuid('id_kerjasama');
            $table->integer('termin_ke');
            $table->integer('bulan')->nullable();
            $table->integer('tahun')->nullable();
            $table->decimal('anggaran', 18, 2)->default(0);
            $table->timestamps();

            $table->foreign('id_kerjasama')->references('id_kerjasama')->on('tb_kerjasama')->cascadeOnDelete();
            $table->unique(['id_kerjasama', 'termin_ke'], 'uq_kerjasama_termin');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_kerjasama_termin');
    }
};
