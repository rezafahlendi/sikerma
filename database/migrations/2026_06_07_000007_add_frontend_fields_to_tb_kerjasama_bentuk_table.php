<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_kerjasama_bentuk', function (Blueprint $table): void {
            if (! Schema::hasColumn('tb_kerjasama_bentuk', 'bentuk_label')) {
                $table->string('bentuk_label', 255)->nullable()->after('id_bentuk_kegiatan');
            }
            if (! Schema::hasColumn('tb_kerjasama_bentuk', 'sasaran_label')) {
                $table->string('sasaran_label', 255)->nullable()->after('id_sasaran_program');
            }
            if (! Schema::hasColumn('tb_kerjasama_bentuk', 'indikator_label')) {
                $table->string('indikator_label', 255)->nullable()->after('id_indikator');
            }
            if (! Schema::hasColumn('tb_kerjasama_bentuk', 'volume_text')) {
                $table->string('volume_text', 100)->nullable()->after('volume');
            }
            if (! Schema::hasColumn('tb_kerjasama_bentuk', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('satuan');
            }
        });
    }

    public function down(): void
    {
        foreach (['bentuk_label', 'sasaran_label', 'indikator_label', 'volume_text', 'keterangan'] as $column) {
            if (Schema::hasColumn('tb_kerjasama_bentuk', $column)) {
                Schema::table('tb_kerjasama_bentuk', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }
};
