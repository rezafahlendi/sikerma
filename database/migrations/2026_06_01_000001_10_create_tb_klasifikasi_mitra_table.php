<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_klasifikasi_mitra', function (Blueprint $table): void {
            $table->uuid('id_klasifikasi_mitra')->primary();
            $table->string('jenis', 100)->nullable();
            $table->string('klasifikasi', 150);
            $table->decimal('bobot', 10, 2)->nullable();
            $table->string('legacy_id', 100)->nullable()->index();
            $table->integer('sqlserver_reference_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_klasifikasi_mitra');
    }
};
