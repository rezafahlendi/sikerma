<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_unit_kerja', function (Blueprint $table): void {
            $table->uuid('id_unit_kerja')->primary();
            $table->uuid('id_unit_parent')->nullable();
            $table->string('kode_unit', 50)->nullable();
            $table->string('nama_unit', 200);
            $table->string('nama_pendek', 50)->nullable();
            $table->string('jenis_unit', 50)->nullable();
            $table->string('legacy_id', 100)->nullable()->index();
            $table->string('legacy_table', 150)->nullable();
            $table->uuid('sqlserver_reference_id')->nullable();
            $table->timestamp('source_last_sync')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('tb_unit_kerja', function (Blueprint $table): void {
            $table->foreign('id_unit_parent')->references('id_unit_kerja')->on('tb_unit_kerja')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_unit_kerja');
    }
};
