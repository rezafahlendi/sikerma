<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_bentuk_kegiatan', function (Blueprint $table): void {
            $table->uuid('id_bentuk_kegiatan')->primary();
            $table->string('nama_bentuk_kegiatan', 200);
            $table->boolean('is_active')->default(true);
            $table->string('legacy_id', 100)->nullable()->index();
            $table->integer('sqlserver_reference_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_bentuk_kegiatan');
    }
};
