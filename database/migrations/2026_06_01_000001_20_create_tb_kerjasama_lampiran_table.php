<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_kerjasama_lampiran', function (Blueprint $table): void {
            $table->uuid('id_kerjasama_lampiran')->primary();
            $table->uuid('id_kerjasama');
            $table->string('jenis_lampiran', 50);
            $table->string('file_path', 500)->nullable();
            $table->text('link_url')->nullable();
            $table->uuid('uploaded_by')->nullable();
            $table->timestamps();

            $table->foreign('id_kerjasama')->references('id_kerjasama')->on('tb_kerjasama')->cascadeOnDelete();
            $table->foreign('uploaded_by')->references('id_users')->on('tb_users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_kerjasama_lampiran');
    }
};
