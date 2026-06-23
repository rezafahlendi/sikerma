<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_target', function (Blueprint $table): void {
            $table->uuid('id_target')->primary();
            $table->uuid('id_unit_kerja')->nullable();
            $table->integer('tahun');
            $table->string('status', 50)->default('draft');
            $table->uuid('created_by')->nullable();
            $table->string('legacy_id', 100)->nullable()->index();
            $table->timestamps();

            $table->foreign('id_unit_kerja')->references('id_unit_kerja')->on('tb_unit_kerja')->nullOnDelete();
            $table->foreign('created_by')->references('id_users')->on('tb_users')->nullOnDelete();
            $table->unique(['id_unit_kerja', 'tahun'], 'uq_target_unit_tahun');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_target');
    }
};
