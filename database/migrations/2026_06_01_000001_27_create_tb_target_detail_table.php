<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_target_detail', function (Blueprint $table): void {
            $table->uuid('id_target_detail')->primary();
            $table->uuid('id_target');
            $table->uuid('id_target_kategori');
            $table->integer('nilai_target')->default(0);
            $table->integer('nilai_realisasi')->default(0);
            $table->timestamps();

            $table->foreign('id_target')->references('id_target')->on('tb_target')->cascadeOnDelete();
            $table->foreign('id_target_kategori')->references('id_target_kategori')->on('tb_target_kategori')->cascadeOnDelete();
            $table->unique(['id_target', 'id_target_kategori'], 'uq_target_detail_kategori');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_target_detail');
    }
};
