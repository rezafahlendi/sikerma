<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_mitra', function (Blueprint $table): void {
            $table->uuid('id_mitra')->primary();
            $table->uuid('id_klasifikasi_mitra')->nullable();
            $table->uuid('id_country')->nullable();
            $table->uuid('id_bidang_usaha')->nullable();
            $table->string('nama', 255);
            $table->string('email', 150)->nullable();
            $table->string('npwp', 50)->nullable();
            $table->text('alamat')->nullable();
            $table->string('provinsi', 100)->nullable();
            $table->string('tlp', 30)->nullable();
            $table->string('web', 200)->nullable();
            $table->string('legacy_id', 100)->nullable()->index();
            $table->uuid('sqlserver_reference_id')->nullable();
            $table->string('sync_status', 50)->default('local');
            $table->timestamp('synced_at')->nullable();
            $table->text('sync_error')->nullable();
            $table->timestamps();

            $table->foreign('id_klasifikasi_mitra')->references('id_klasifikasi_mitra')->on('tb_klasifikasi_mitra')->nullOnDelete();
            $table->foreign('id_country')->references('id_country')->on('tb_country')->nullOnDelete();
            $table->foreign('id_bidang_usaha')->references('id_bidang_usaha')->on('tb_bidang_usaha')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_mitra');
    }
};
