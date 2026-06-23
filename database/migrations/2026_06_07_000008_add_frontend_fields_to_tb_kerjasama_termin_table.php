<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_kerjasama_termin', function (Blueprint $table): void {
            if (! Schema::hasColumn('tb_kerjasama_termin', 'bulan_label')) {
                $table->string('bulan_label', 20)->nullable()->after('bulan');
            }
            if (! Schema::hasColumn('tb_kerjasama_termin', 'jumlah')) {
                $table->decimal('jumlah', 18, 2)->nullable()->after('anggaran');
            }
        });
    }

    public function down(): void
    {
        foreach (['bulan_label', 'jumlah'] as $column) {
            if (Schema::hasColumn('tb_kerjasama_termin', $column)) {
                Schema::table('tb_kerjasama_termin', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }
};
