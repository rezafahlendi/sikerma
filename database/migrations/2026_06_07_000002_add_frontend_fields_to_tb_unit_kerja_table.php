<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_unit_kerja', function (Blueprint $table): void {
            if (! Schema::hasColumn('tb_unit_kerja', 'email')) {
                $table->string('email', 150)->nullable()->after('nama_pendek');
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('tb_unit_kerja', 'email')) {
            Schema::table('tb_unit_kerja', fn (Blueprint $table) => $table->dropColumn('email'));
        }
    }
};
