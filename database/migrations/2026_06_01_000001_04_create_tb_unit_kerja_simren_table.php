<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_unit_kerja_simren', function (Blueprint $table): void {
            $table->uuid('id_unit_kerja_simren')->primary();
            $table->uuid('id_unit_kerja')->nullable();
            $table->string('nama_unit', 200);
            $table->string('akronim', 50)->nullable();
            $table->timestamps();

            $table->foreign('id_unit_kerja')->references('id_unit_kerja')->on('tb_unit_kerja')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_unit_kerja_simren');
    }
};
