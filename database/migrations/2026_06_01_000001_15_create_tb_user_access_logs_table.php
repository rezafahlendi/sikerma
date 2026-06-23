<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_user_access_logs', function (Blueprint $table): void {
            $table->uuid('id_user_access_log')->primary();
            $table->uuid('id_users')->nullable();
            $table->string('sso_id', 100)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('login_at')->nullable();
            $table->string('source', 50)->nullable();
            $table->timestamp('created_at')->nullable();

            $table->foreign('id_users')->references('id_users')->on('tb_users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_user_access_logs');
    }
};
