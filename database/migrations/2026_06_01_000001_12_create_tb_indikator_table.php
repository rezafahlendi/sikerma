<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_indikator', function (Blueprint $table): void {
            $table->uuid('id_indikator')->primary();
            $table->uuid('id_sasaran_program');
            $table->string('indikator', 255);
            $table->decimal('default_volume', 18, 2)->nullable();
            $table->string('default_satuan', 50)->nullable();
            $table->string('legacy_id', 100)->nullable()->index();
            $table->timestamps();

            $table->foreign('id_sasaran_program')->references('id_sasaran_program')->on('tb_sasaran_program')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_indikator');
    }
};
