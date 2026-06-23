<?php

namespace App\Services;

use App\Models\BentukKegiatan;
use Illuminate\Support\Facades\DB;
use Throwable;

class SqlServerReferenceSyncService
{
    private const CONNECTION = 'sqlsrv_ref';

    private const ACTIVITY_TABLES = [
        'ref.aktifitas_kerjasama',
        'ref.aktivitas_kerjasama',
    ];

    public function syncAktivitasKerjasamaToBentukKegiatan(): array
    {
        [$sourceTable, $rows] = $this->readAktivitasKerjasama();

        $created = 0;
        $updated = 0;
        $skipped = 0;

        DB::transaction(function () use ($rows, &$created, &$updated, &$skipped): void {
            foreach ($rows as $row) {
                $referenceId = $row->id_akt_kerjasama ?? null;
                $name = trim((string) ($row->nm_akt_kerjasama ?? ''));

                if ($referenceId === null || $name === '') {
                    $skipped++;
                    continue;
                }

                $model = BentukKegiatan::updateOrCreate(
                    ['sqlserver_reference_id' => (int) $referenceId],
                    [
                        'nama_bentuk_kegiatan' => $name,
                        'is_active' => $this->isActiveReference($row->expired_date ?? null),
                        'legacy_id' => 'sqlsrv:ref.aktifitas_kerjasama:' . $referenceId,
                    ],
                );

                $model->wasRecentlyCreated ? $created++ : $updated++;
            }
        });

        return [
            'source_table' => $sourceTable,
            'total_source' => $rows->count(),
            'created' => $created,
            'updated' => $updated,
            'skipped' => $skipped,
            'target_table' => 'tb_bentuk_kegiatan',
        ];
    }

    private function readAktivitasKerjasama(): array
    {
        $lastException = null;

        foreach (self::ACTIVITY_TABLES as $table) {
            try {
                $rows = DB::connection(self::CONNECTION)
                    ->table($table)
                    ->select([
                        'id_akt_kerjasama',
                        'nm_akt_kerjasama',
                        'ket',
                        'expired_date',
                        'last_sync',
                    ])
                    ->orderBy('id_akt_kerjasama')
                    ->get();

                return [$table, $rows];
            } catch (Throwable $exception) {
                $lastException = $exception;
            }
        }

        throw $lastException;
    }

    private function isActiveReference(mixed $expiredDate): bool
    {
        if ($expiredDate === null || $expiredDate === '') {
            return true;
        }

        return now()->lessThanOrEqualTo($expiredDate);
    }
}
