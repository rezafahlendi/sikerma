<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_kerjasama_lampiran', function (Blueprint $table): void {
            if (! Schema::hasColumn('tb_kerjasama_lampiran', 'file_name')) {
                $table->string('file_name', 255)->nullable()->after('jenis_lampiran');
            }
            if (! Schema::hasColumn('tb_kerjasama_lampiran', 'file_size')) {
                $table->unsignedBigInteger('file_size')->nullable()->after('file_path');
            }
        });
    }

    public function down(): void
    {
        foreach (['file_name', 'file_size'] as $column) {
            if (Schema::hasColumn('tb_kerjasama_lampiran', $column)) {
                Schema::table('tb_kerjasama_lampiran', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }
};
