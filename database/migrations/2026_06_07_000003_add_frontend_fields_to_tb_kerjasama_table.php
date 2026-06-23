<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_kerjasama', function (Blueprint $table): void {
            if (! Schema::hasColumn('tb_kerjasama', 'status_dokumen')) {
                $table->string('status_dokumen', 50)->nullable()->after('id_users');
            }
            if (! Schema::hasColumn('tb_kerjasama', 'dasar_dokumen')) {
                $table->string('dasar_dokumen', 255)->nullable()->after('nomor_dokumen');
            }
            if (! Schema::hasColumn('tb_kerjasama', 'skala_kerjasama')) {
                $table->string('skala_kerjasama', 50)->nullable()->after('deskripsi');
            }
            if (! Schema::hasColumn('tb_kerjasama', 'sumber_pendanaan')) {
                $table->string('sumber_pendanaan', 255)->nullable()->after('skala_kerjasama');
            }
            if (! Schema::hasColumn('tb_kerjasama', 'unit_penanggung_jawab')) {
                $table->string('unit_penanggung_jawab', 255)->nullable()->after('sumber_pendanaan');
            }
            if (! Schema::hasColumn('tb_kerjasama', 'nama_penanggung_jawab')) {
                $table->string('nama_penanggung_jawab', 200)->nullable()->after('unit_penanggung_jawab');
            }
            if (! Schema::hasColumn('tb_kerjasama', 'id_sub_unit_kerja')) {
                $table->uuid('id_sub_unit_kerja')->nullable()->after('id_unit_kerja');
            }
            if (! Schema::hasColumn('tb_kerjasama', 'original_unit_kerja_id')) {
                $table->uuid('original_unit_kerja_id')->nullable()->after('id_sub_unit_kerja');
            }
            if (! Schema::hasColumn('tb_kerjasama', 'original_sub_unit_kerja_id')) {
                $table->uuid('original_sub_unit_kerja_id')->nullable()->after('original_unit_kerja_id');
            }
        });
    }

    public function down(): void
    {
        $columns = [
            'status_dokumen',
            'dasar_dokumen',
            'skala_kerjasama',
            'sumber_pendanaan',
            'unit_penanggung_jawab',
            'nama_penanggung_jawab',
            'id_sub_unit_kerja',
            'original_unit_kerja_id',
            'original_sub_unit_kerja_id',
        ];

        foreach ($columns as $column) {
            if (Schema::hasColumn('tb_kerjasama', $column)) {
                Schema::table('tb_kerjasama', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }
};
