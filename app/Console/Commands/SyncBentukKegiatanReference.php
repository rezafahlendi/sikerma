<?php

namespace App\Console\Commands;

use App\Services\SqlServerReferenceSyncService;
use Illuminate\Console\Command;

class SyncBentukKegiatanReference extends Command
{
    protected $signature = 'sikerma:sync-bentuk-kegiatan';

    protected $description = 'Sync SQL Server ref.aktifitas_kerjasama into PostgreSQL tb_bentuk_kegiatan.';

    public function handle(SqlServerReferenceSyncService $syncService): int
    {
        $result = $syncService->syncAktivitasKerjasamaToBentukKegiatan();

        $this->info('Referensi aktivitas kerja sama berhasil disinkronkan.');
        $this->table(
            ['source_table', 'target_table', 'total_source', 'created', 'updated', 'skipped'],
            [[
                $result['source_table'],
                $result['target_table'],
                $result['total_source'],
                $result['created'],
                $result['updated'],
                $result['skipped'],
            ]],
        );

        return self::SUCCESS;
    }
}
