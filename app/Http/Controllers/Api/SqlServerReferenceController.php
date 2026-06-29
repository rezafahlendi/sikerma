<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SqlServerReferenceSyncService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class SqlServerReferenceController extends Controller
{
    private const CONNECTION = 'sqlsrv_ref';

    private const RESOURCES = [
        'mou' => [
            'table' => 'kerjasama.mou',
            'key' => 'id_mou',
            'label' => 'judul_mou',
            'search' => ['sk_mou', 'judul_mou', 'nm_dudi'],
        ],
        'sms-kerjasama' => [
            'table' => 'kerjasama.sms_kerjasama',
            'key' => 'id_sms_kerjasama',
            'label' => 'id_sms_kerjasama',
            'search' => ['id_sms_kerjasama', 'id_mou', 'id_sms'],
        ],
        'unit-mapping' => [
            'table' => 'kerjasama.unit_mapping',
            'key' => 'id_unit_mapping',
            'label' => 'unit_nama',
            'search' => ['kode_unit', 'unit_nama', 'nama_pendek'],
        ],
        'dudi' => [
            'table' => 'pdrd.dudi',
            'key' => 'id_dudi',
            'label' => 'nm_lemb',
            'search' => ['nm_lemb', 'email', 'npwp'],
        ],
        'mitra' => [
            'table' => 'pdrd.dudi',
            'key' => 'id_dudi',
            'label' => 'nm_lemb',
            'search' => ['nm_lemb', 'email', 'npwp'],
        ],
        'satuan-pendidikan' => [
            'table' => 'pdrd.satuan_pendidikan',
            'key' => 'id_sp',
            'label' => 'nm_lemb',
            'search' => ['nm_lemb', 'npsn', 'nm_singkat', 'email'],
        ],
        'sms' => [
            'table' => 'pdrd.sms',
            'key' => 'id_sms',
            'label' => 'nm_lemb',
            'search' => ['nm_lemb', 'kode_prodi', 'singkatan', 'email'],
        ],
        'aktifitas-kerjasama' => [
            'table' => 'ref.aktifitas_kerjasama',
            'key' => 'id_akt_kerjasama',
            'label' => 'nm_akt_kerjasama',
            'search' => ['nm_akt_kerjasama', 'ket'],
        ],
        'aktivitas-kerjasama' => [
            'table' => 'ref.aktifitas_kerjasama',
            'key' => 'id_akt_kerjasama',
            'label' => 'nm_akt_kerjasama',
            'search' => ['nm_akt_kerjasama', 'ket'],
        ],
        'bentuk-kegiatan-kerjasama' => [
            'table' => 'ref.bentuk_kegiatan_kerjasama',
            'key' => 'id_bntk_giat_kerjasama',
            'label' => 'nm_bntk_giat_kerjasama',
            'search' => ['nm_bntk_giat_kerjasama', 'ket'],
        ],
        'bentuk-kegiatan' => [
            'table' => 'ref.bentuk_kegiatan_kerjasama',
            'key' => 'id_bntk_giat_kerjasama',
            'label' => 'nm_bntk_giat_kerjasama',
            'search' => ['nm_bntk_giat_kerjasama', 'ket'],
        ],
        'bidang-kerjasama' => [
            'table' => 'ref.bidang_kerjasama',
            'key' => 'id_bid_kerjasama',
            'label' => 'nm_bid_kerjasama',
            'search' => ['nm_bid_kerjasama'],
        ],
        'kriteria-mitra' => [
            'table' => 'ref.kriteria_mitra',
            'key' => 'id_kriteria_mitra',
            'label' => 'nm_kriteria_mitra',
            'search' => ['nm_kriteria_mitra', 'ket'],
        ],
        'klasifikasi-mitra' => [
            'table' => 'ref.kriteria_mitra',
            'key' => 'id_kriteria_mitra',
            'label' => 'nm_kriteria_mitra',
            'search' => ['nm_kriteria_mitra', 'ket'],
        ],
        'status-kerjasama' => [
            'table' => 'ref.status_kerjasama',
            'key' => 'id_stat_kerjasama',
            'label' => 'nm_stat_kerjasama',
            'search' => ['nm_stat_kerjasama', 'ket'],
        ],
        'sumber-dana' => [
            'table' => 'ref.sumber_dana',
            'key' => 'id_sumber_dana',
            'label' => 'nm_sumber_dana',
            'search' => ['nm_sumber_dana'],
        ],
        'tingkat-kerjasama' => [
            'table' => 'ref.tingkat_kerjasama',
            'key' => 'id_tingkat_kerjasama',
            'label' => 'nm_tingkat_kerjasama',
            'search' => ['nm_tingkat_kerjasama'],
        ],
    ];

    public function health(): JsonResponse
    {
        try {
            $connection = DB::connection(self::CONNECTION);
            $server = $connection->selectOne('SELECT @@SERVERNAME AS server_name, DB_NAME() AS database_name');

            return response()->json([
                'ok' => true,
                'connection' => self::CONNECTION,
                'server' => $server,
                'resources' => array_keys(self::RESOURCES),
            ]);
        } catch (Throwable $exception) {
            return $this->errorResponse($exception);
        }
    }

    public function resources(): JsonResponse
    {
        return response()->json([
            'connection' => self::CONNECTION,
            'data' => collect(self::RESOURCES)
                ->map(fn (array $meta, string $name): array => [
                    'resource' => $name,
                    'table' => $meta['table'],
                    'key' => $meta['key'],
                    'label' => $meta['label'],
                    'endpoint' => url('/api/sql-server/' . $name),
                    'options_endpoint' => url('/api/sql-server/' . $name . '/options'),
                ])
                ->values(),
        ]);
    }

    public function index(Request $request, string $resource): JsonResponse
    {
        abort_if(! array_key_exists($resource, self::RESOURCES), Response::HTTP_NOT_FOUND, 'Resource SQL Server tidak dikenal.');

        $meta = self::RESOURCES[$resource];
        $limit = min(max((int) $request->query('limit', 100), 1), 1000);

        try {
            $query = DB::connection(self::CONNECTION)->table($meta['table']);
            $this->applyFilters($query, $request, $meta);

            $total = (clone $query)->count();
            $rows = $query
                ->select($meta['columns'] ?? ['*'])
                ->orderBy($meta['key'])
                ->limit($limit)
                ->get();

            return response()->json([
                'connection' => self::CONNECTION,
                'resource' => $resource,
                'source_table' => $meta['table'],
                'key' => $meta['key'],
                'label' => $meta['label'],
                'total' => $total,
                'limit' => $limit,
                'data' => $rows,
            ]);
        } catch (Throwable $exception) {
            return $this->errorResponse($exception);
        }
    }

    public function options(Request $request, string $resource): JsonResponse
    {
        abort_if(! array_key_exists($resource, self::RESOURCES), Response::HTTP_NOT_FOUND, 'Resource SQL Server tidak dikenal.');

        $meta = self::RESOURCES[$resource];
        $limit = min(max((int) $request->query('limit', 1000), 1), 1000);

        try {
            $query = DB::connection(self::CONNECTION)->table($meta['table']);
            $this->applyFilters($query, $request, $meta);

            $rows = $query
                ->select([$meta['key'], $meta['label']])
                ->orderBy($meta['label'])
                ->limit($limit)
                ->get()
                ->map(fn ($row): array => [
                    'value' => $row->{$meta['key']},
                    'label' => $row->{$meta['label']},
                ])
                ->values();

            return response()->json([
                'connection' => self::CONNECTION,
                'resource' => $resource,
                'source_table' => $meta['table'],
                'key' => $meta['key'],
                'label' => $meta['label'],
                'total' => $rows->count(),
                'data' => $rows,
            ]);
        } catch (Throwable $exception) {
            return $this->errorResponse($exception);
        }
    }

    private function applyFilters($query, Request $request, array $meta): void
    {
        if ($request->filled('id')) {
            $query->where($meta['key'], $request->query('id'));
        }

        if ($request->boolean('activeOnly') && str_starts_with($meta['table'], 'ref.')) {
            $query->where(function ($query): void {
                $query->whereNull('expired_date')
                    ->orWhere('expired_date', '>=', now());
            });
        }

        if ($request->filled('q')) {
            $search = (string) $request->query('q');
            $columns = $meta['search'] ?? [$meta['label']];

            $query->where(function ($query) use ($columns, $search): void {
                foreach ($columns as $index => $column) {
                    $method = $index === 0 ? 'where' : 'orWhere';
                    $query->{$method}($column, 'like', '%' . $search . '%');
                }
            });
        }
    }

    public function syncBentukKegiatan(SqlServerReferenceSyncService $syncService): JsonResponse
    {
        try {
            return response()->json([
                'ok' => true,
                'message' => 'Referensi aktivitas kerja sama berhasil disinkronkan ke tb_bentuk_kegiatan.',
                'data' => $syncService->syncAktivitasKerjasamaToBentukKegiatan(),
            ]);
        } catch (Throwable $exception) {
            return $this->errorResponse($exception);
        }
    }

    private function errorResponse(Throwable $exception): JsonResponse
    {
        return response()->json([
            'ok' => false,
            'connection' => self::CONNECTION,
            'message' => 'Gagal membaca SQL Server. Periksa konfigurasi DB_SQLSRV_* di .env dan pastikan SQL Server bisa diakses.',
            'error' => $exception->getMessage(),
        ], Response::HTTP_BAD_GATEWAY);
    }
}
