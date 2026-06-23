<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_sasaran_program', function (Blueprint $table): void {
            $table->uuid('id_sasaran_program')->primary();
            $table->string('sasaran', 200);
            $table->integer('level')->nullable();
            $table->string('legacy_id', 100)->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_sasaran_program');
    }
};
