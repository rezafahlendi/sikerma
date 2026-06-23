<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_kegiatan_lampiran', function (Blueprint $table): void {
            $table->uuid('id_kegiatan_lampiran')->primary();
            $table->uuid('id_kegiatan');
            $table->string('jenis_lampiran', 50);
            $table->string('file_path', 500)->nullable();
            $table->timestamps();

            $table->foreign('id_kegiatan')->references('id_kegiatan')->on('tb_kegiatan')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_kegiatan_lampiran');
    }
};
