<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pencairan_dokumen', function (Blueprint $table): void {
            $table->uuid('id_pencairan_dokumen')->primary();
            $table->uuid('id_pencairan');
            $table->string('jenis_dokumen', 100);
            $table->string('file_path', 500)->nullable();
            $table->string('nomor_dokumen', 150)->nullable();
            $table->date('tanggal_dokumen')->nullable();
            $table->timestamps();

            $table->foreign('id_pencairan')->references('id_pencairan')->on('tb_pencairan')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pencairan_dokumen');
    }
};
