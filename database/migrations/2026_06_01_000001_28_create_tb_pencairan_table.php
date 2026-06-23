<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pencairan', function (Blueprint $table): void {
            $table->uuid('id_pencairan')->primary();
            $table->uuid('id_unit_kerja')->nullable();
            $table->uuid('id_kerjasama')->nullable();
            $table->string('penanggung_jawab', 200)->nullable();
            $table->decimal('jml_trf_mitra', 18, 2)->nullable();
            $table->decimal('jml_dicairkan', 18, 2)->nullable();
            $table->string('status', 50)->default('draft');
            $table->string('sync_status', 50)->default('local');
            $table->timestamps();

            $table->foreign('id_unit_kerja')->references('id_unit_kerja')->on('tb_unit_kerja')->nullOnDelete();
            $table->foreign('id_kerjasama')->references('id_kerjasama')->on('tb_kerjasama')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pencairan');
    }
};
