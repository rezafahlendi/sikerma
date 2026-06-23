<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_kerjasama', function (Blueprint $table): void {
            if (! Schema::hasColumn('tb_kerjasama', 'jenis_dokumen_label')) {
                $table->string('jenis_dokumen_label', 255)->nullable()->after('id_jenis_dokumen');
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('tb_kerjasama', 'jenis_dokumen_label')) {
            Schema::table('tb_kerjasama', fn (Blueprint $table) => $table->dropColumn('jenis_dokumen_label'));
        }
    }
};
