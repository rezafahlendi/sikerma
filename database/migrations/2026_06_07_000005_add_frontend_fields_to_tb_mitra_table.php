<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_mitra', function (Blueprint $table): void {
            if (! Schema::hasColumn('tb_mitra', 'no_fax')) {
                $table->string('no_fax', 50)->nullable()->after('tlp');
            }
            if (! Schema::hasColumn('tb_mitra', 'klasifikasi_mitra_label')) {
                $table->string('klasifikasi_mitra_label', 255)->nullable()->after('id_klasifikasi_mitra');
            }
            if (! Schema::hasColumn('tb_mitra', 'bidang_usaha_label')) {
                $table->string('bidang_usaha_label', 255)->nullable()->after('id_bidang_usaha');
            }
            if (! Schema::hasColumn('tb_mitra', 'negara_label')) {
                $table->string('negara_label', 150)->nullable()->after('id_country');
            }
        });
    }

    public function down(): void
    {
        foreach (['no_fax', 'klasifikasi_mitra_label', 'bidang_usaha_label', 'negara_label'] as $column) {
            if (Schema::hasColumn('tb_mitra', $column)) {
                Schema::table('tb_mitra', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }
};
