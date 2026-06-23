<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_kerjasama_penggiat', function (Blueprint $table): void {
            if (! Schema::hasColumn('tb_kerjasama_penggiat', 'instansi')) {
                $table->string('instansi', 255)->nullable()->after('pihak');
            }
            if (! Schema::hasColumn('tb_kerjasama_penggiat', 'email_pj')) {
                $table->string('email_pj', 150)->nullable()->after('jabatan_pj');
            }
        });
    }

    public function down(): void
    {
        foreach (['instansi', 'email_pj'] as $column) {
            if (Schema::hasColumn('tb_kerjasama_penggiat', $column)) {
                Schema::table('tb_kerjasama_penggiat', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }
};
