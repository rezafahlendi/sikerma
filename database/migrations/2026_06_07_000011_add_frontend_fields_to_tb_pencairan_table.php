<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_pencairan', function (Blueprint $table): void {
            if (! Schema::hasColumn('tb_pencairan', 'dasar_dokumen')) {
                $table->string('dasar_dokumen', 255)->nullable()->after('id_kerjasama');
            }
            if (! Schema::hasColumn('tb_pencairan', 'dana_mitra')) {
                $table->string('dana_mitra', 255)->nullable()->after('dasar_dokumen');
            }
            if (! Schema::hasColumn('tb_pencairan', 'jumlah')) {
                $table->decimal('jumlah', 18, 2)->nullable()->after('jml_dicairkan');
            }
            if (! Schema::hasColumn('tb_pencairan', 'tanggal')) {
                $table->date('tanggal')->nullable()->after('jumlah');
            }
            if (! Schema::hasColumn('tb_pencairan', 'tanggal_transfer')) {
                $table->date('tanggal_transfer')->nullable()->after('tanggal');
            }
            if (! Schema::hasColumn('tb_pencairan', 'nomor_surat')) {
                $table->string('nomor_surat', 150)->nullable()->after('tanggal_transfer');
            }
            if (! Schema::hasColumn('tb_pencairan', 'tanggal_surat')) {
                $table->date('tanggal_surat')->nullable()->after('nomor_surat');
            }
            if (! Schema::hasColumn('tb_pencairan', 'catatan')) {
                $table->text('catatan')->nullable()->after('tanggal_surat');
            }
        });
    }

    public function down(): void
    {
        $columns = ['dasar_dokumen', 'dana_mitra', 'jumlah', 'tanggal', 'tanggal_transfer', 'nomor_surat', 'tanggal_surat', 'catatan'];

        foreach ($columns as $column) {
            if (Schema::hasColumn('tb_pencairan', $column)) {
                Schema::table('tb_pencairan', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }
};
