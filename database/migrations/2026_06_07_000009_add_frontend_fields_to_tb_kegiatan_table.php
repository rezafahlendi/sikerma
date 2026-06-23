<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_kegiatan', function (Blueprint $table): void {
            if (! Schema::hasColumn('tb_kegiatan', 'bentuk_kegiatan')) {
                $table->string('bentuk_kegiatan', 255)->nullable()->after('id_bentuk_kegiatan');
            }
            if (! Schema::hasColumn('tb_kegiatan', 'jumlah_dosen')) {
                $table->integer('jumlah_dosen')->default(0)->after('jumlah_anggaran');
            }
            if (! Schema::hasColumn('tb_kegiatan', 'jumlah_mahasiswa')) {
                $table->integer('jumlah_mahasiswa')->default(0)->after('jumlah_dosen');
            }
            if (! Schema::hasColumn('tb_kegiatan', 'hasil_kegiatan')) {
                $table->text('hasil_kegiatan')->nullable()->after('jumlah_mahasiswa');
            }
        });
    }

    public function down(): void
    {
        foreach (['bentuk_kegiatan', 'jumlah_dosen', 'jumlah_mahasiswa', 'hasil_kegiatan'] as $column) {
            if (Schema::hasColumn('tb_kegiatan', $column)) {
                Schema::table('tb_kegiatan', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }
};
