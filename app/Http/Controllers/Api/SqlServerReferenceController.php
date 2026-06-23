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
            'columns' => ['id_mou', 'id_sp', 'id_akt_kerjasama', 'id_dudi', 'sk_mou', 'judul_mou', 'tgl_mulai', 'tgl_selesai', 'id_jenis_dokumen'],
        ],
        'sms-kerjasama' => [
            'table' => 'kerjasama.sms_kerjasama',
            'key' => 'id_sms_kerjasama',
            'columns' => ['id_sms_kerjasama', 'id_mou', 'id_sms', 'id_sumber_dana', 'id_stat_kerjasama', 'id_tingkat_kerjasama', 'id_bid_kerjasama', 'id_kriteria_mitra', 'id_bntk_giat_kerjasama', 'besaran_kerjasama'],
        ],
        'unit-mapping' => [
            'table' => 'kerjasama.unit_mapping',
            'key' => 'id_unit_mapping',
            'columns' => ['id_unit_mapping', 'sikerma_unit_id', 'kode_unit', 'jenjang', 'unit_nama', 'nama_pendek', 'id_sms', 'strategy'],
        ],
        'dudi' => [
            'table' => 'pdrd.dudi',
            'key' => 'id_dudi',
            'columns' => ['id_dudi', 'nm_lemb', 'jln', 'email', 'website', 'npwp', 'no_tel', 'id_wil', 'id_bu'],
        ],
        'satuan-pendidikan' => [
            'table' => 'pdrd.satuan_pendidikan',
            'key' => 'id_sp',
            'columns' => ['id_sp', 'nm_lemb', 'npsn', 'nm_singkat', 'email', 'website', 'id_wil'],
        ],
        'sms' => [
            'table' => 'pdrd.sms',
            'key' => 'id_sms',
            'columns' => ['id_sms', 'id_sp', 'id_induk_sms', 'nm_lemb', 'kode_prodi', 'singkatan', 'stat_prodi', 'email', 'website'],
        ],
        'aktivitas-kerjasama' => [
            'table' => 'ref.aktifitas_kerjasama',
            'key' => 'id_akt_kerjasama',
            'columns' => ['id_akt_kerjasama', 'nm_akt_kerjasama', 'ket', 'expired_date'],
        ],
        'bentuk-kegiatan-kerjasama' => [
            'table' => 'ref.bentuk_kegiatan_kerjasama',
            'key' => 'id_bntk_giat_kerjasama',
            'columns' => ['id_bntk_giat_kerjasama', 'nm_bntk_giat_kerjasama', 'ket', 'expired_date'],
        ],
        'bidang-kerjasama' => [
            'table' => 'ref.bidang_kerjasama',
            'key' => 'id_bid_kerjasama',
            'columns' => ['id_bid_kerjasama', 'nm_bid_kerjasama', 'expired_date'],
        ],
        'kriteria-mitra' => [
            'table' => 'ref.kriteria_mitra',
            'key' => 'id_kriteria_mitra',
            'columns' => ['id_kriteria_mitra', 'nm_kriteria_mitra', 'ket', 'expired_date'],
        ],
        'status-kerjasama' => [
            'table' => 'ref.status_kerjasama',
            'key' => 'id_stat_kerjasama',
            'columns' => ['id_stat_kerjasama', 'nm_stat_kerjasama', 'ket', 'expired_date'],
        ],
        'sumber-dana' => [
            'table' => 'ref.sumber_dana',
            'key' => 'id_sumber_dana',
            'columns' => ['id_sumber_dana', 'nm_sumber_dana', 'u_blockgrant', 'u_beasiswa', 'u_lit', 'u_unit_usaha', 'expired_date'],
        ],
        'tingkat-kerjasama' => [
            'table' => 'ref.tingkat_kerjasama',
            'key' => 'id_tingkat_kerjasama',
            'columns' => ['id_tingkat_kerjasama', 'nm_tingkat_kerjasama', 'expired_date'],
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
                ])
                ->values(),
        ]);
    }

    public function index(Request $request, string $resource): JsonResponse
    {
        abort_if(! array_key_exists($resource, self::RESOURCES), Response::HTTP_NOT_FOUND, 'Resource SQL Server tidak dikenal.');

        $meta = self::RESOURCES[$resource];
        $limit = min(max((int) $request->query('limit', 10), 1), 100);

        try {
            $query = DB::connection(self::CONNECTION)->table($meta['table']);

            if ($request->filled('id')) {
                $query->where($meta['key'], $request->query('id'));
            }

            $total = DB::connection(self::CONNECTION)->table($meta['table'])->count();
            $rows = $query
                ->select($meta['columns'])
                ->orderBy($meta['key'])
                ->limit($limit)
                ->get();

            return response()->json([
                'connection' => self::CONNECTION,
                'resource' => $resource,
                'source_table' => $meta['table'],
                'total' => $total,
                'limit' => $limit,
                'data' => $rows,
            ]);
        } catch (Throwable $exception) {
            return $this->errorResponse($exception);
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
