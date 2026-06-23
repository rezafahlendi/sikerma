<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_status_kerjasama', function (Blueprint $table): void {
            $table->uuid('id_status_kerjasama')->primary();
            $table->string('status', 50);
            $table->boolean('is_active')->default(true);
            $table->string('legacy_id', 100)->nullable()->index();
            $table->integer('sqlserver_reference_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_status_kerjasama');
    }
};
