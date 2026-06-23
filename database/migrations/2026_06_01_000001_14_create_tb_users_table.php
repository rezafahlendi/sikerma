<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_users', function (Blueprint $table): void {
            $table->uuid('id_users')->primary();
            $table->uuid('myunila_id_pengguna')->unique()->nullable();
            $table->string('sso_id', 100)->unique()->nullable();
            $table->string('email', 150)->unique()->nullable();
            $table->string('name', 200);
            $table->uuid('id_unit_kerja')->nullable();
            $table->uuid('role_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('id_unit_kerja')->references('id_unit_kerja')->on('tb_unit_kerja')->nullOnDelete();
            $table->foreign('role_id')->references('id_role')->on('tb_role')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_users');
    }
};
