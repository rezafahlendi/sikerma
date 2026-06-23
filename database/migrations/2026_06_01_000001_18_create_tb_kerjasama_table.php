<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_kerjasama', function (Blueprint $table): void {
            $table->uuid('id_kerjasama')->primary();
            $table->string('legacy_id', 100)->nullable()->index();
            $table->string('legacy_table', 150)->nullable();
            $table->uuid('sqlserver_reference_id')->nullable();
            $table->timestamp('source_last_sync')->nullable();
            $table->uuid('id_status_kerjasama')->nullable();
            $table->uuid('id_jenis_dokumen')->nullable();
            $table->uuid('id_kerjasama_usulan')->nullable();
            $table->uuid('id_sumber_dana')->nullable();
            $table->uuid('id_unit_kerja')->nullable();
            $table->uuid('id_users')->nullable();
            $table->string('nomor_dokumen', 200)->nullable();
            $table->text('judul_kerjasama');
            $table->date('tgl_awal')->nullable();
            $table->date('tgl_berakhir')->nullable();
            $table->decimal('anggaran', 18, 2)->default(0);
            $table->string('verif_status', 50)->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamp('verif_at')->nullable();
            $table->text('verif_note')->nullable();
            $table->string('crud_status', 50)->default('draft');
            $table->string('sync_status', 50)->default('local');
            $table->timestamp('synced_at')->nullable();
            $table->text('sync_error')->nullable();
            $table->timestamps();

            $table->foreign('id_status_kerjasama')->references('id_status_kerjasama')->on('tb_status_kerjasama')->nullOnDelete();
            $table->foreign('id_jenis_dokumen')->references('id_jenis_dokumen')->on('tb_jenis_dokumen')->nullOnDelete();
            $table->foreign('id_kerjasama_usulan')->references('id_kerjasama_usulan')->on('tb_kerjasama_usulan')->nullOnDelete();
            $table->foreign('id_sumber_dana')->references('id_sumber_dana')->on('tb_sumber_dana')->nullOnDelete();
            $table->foreign('id_unit_kerja')->references('id_unit_kerja')->on('tb_unit_kerja')->nullOnDelete();
            $table->foreign('id_users')->references('id_users')->on('tb_users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_kerjasama');
    }
};
