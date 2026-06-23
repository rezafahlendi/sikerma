<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_target', function (Blueprint $table): void {
            foreach (['mou', 'moa', 'ia', 'aktif', 'perpanjangan', 'kadaluarsa', 'tidak_aktif'] as $column) {
                if (! Schema::hasColumn('tb_target', $column)) {
                    $table->integer($column)->default(0);
                }
            }
        });
    }

    public function down(): void
    {
        foreach (['mou', 'moa', 'ia', 'aktif', 'perpanjangan', 'kadaluarsa', 'tidak_aktif'] as $column) {
            if (Schema::hasColumn('tb_target', $column)) {
                Schema::table('tb_target', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }
};
