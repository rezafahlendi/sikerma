<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class NormalizedResourceController extends Controller
{
    private const FIELD_ALIASES = [
        '*' => [
            'fileName' => 'file_name',
            'filePath' => 'file_path',
            'fileSize' => 'file_size',
            'linkUrl' => 'link_url',
            'tidakAktif' => 'tidak_aktif',
        ],
        'tb_kerjasama' => [
            'statusDokumen' => 'status_dokumen',
            'tanggalMulai' => 'tgl_awal',
            'tanggalBerakhir' => 'tgl_berakhir',
            'jenisDokumen' => 'jenis_dokumen_label',
            'dasarDokumen' => 'dasar_dokumen',
            'nomorDokumen' => 'nomor_dokumen',
            'judulKerjasama' => 'judul_kerjasama',
            'skalaKerjasama' => 'skala_kerjasama',
            'sumberPendanaan' => 'sumber_pendanaan',
            'jumlahAnggaran' => 'anggaran',
            'unitPenanggungJawab' => 'unit_penanggung_jawab',
            'namaPenanggungJawab' => 'nama_penanggung_jawab',
            'createdByUnitId' => 'id_unit_kerja',
            'createdBySubUnitId' => 'id_sub_unit_kerja',
            'originalUnitId' => 'original_unit_kerja_id',
            'originalSubUnitId' => 'original_sub_unit_kerja_id',
        ],
        'tb_kerjasama_lampiran' => [
            'repositoryId' => 'id_kerjasama',
            'jenis' => 'jenis_lampiran',
        ],
        'tb_mitra' => [
            'namaMitra' => 'nama',
            'klasifikasiMitra' => 'klasifikasi_mitra_label',
            'bidangUsaha' => 'bidang_usaha_label',
            'negara' => 'negara_label',
            'noTelp' => 'tlp',
            'noFax' => 'no_fax',
            'website' => 'web',
        ],
        'tb_kerjasama_penggiat' => [
            'repositoryId' => 'id_kerjasama',
            'pihakKe' => 'pihak',
            'namaPenandatangan' => 'nama_penandatangan',
            'jabatanPenandatangan' => 'jabatan_penandatangan',
            'namaPenanggungJawab' => 'nama_pj',
            'jabatanPenanggungJawab' => 'jabatan_pj',
            'emailPenanggungJawab' => 'email_pj',
        ],
        'tb_kerjasama_bentuk' => [
            'repositoryId' => 'id_kerjasama',
            'bentuk' => 'bentuk_label',
            'sasaran' => 'sasaran_label',
            'indikator' => 'indikator_label',
        ],
        'tb_kerjasama_termin' => [
            'repositoryId' => 'id_kerjasama',
            'terminKe' => 'termin_ke',
        ],
        'tb_kegiatan' => [
            'repositoryId' => 'id_kerjasama',
            'bentukKegiatan' => 'bentuk_kegiatan',
            'judulKegiatan' => 'judul_kegiatan',
            'tanggalKegiatan' => 'tgl_kegiatan',
            'jumlahDosen' => 'jumlah_dosen',
            'jumlahMahasiswa' => 'jumlah_mahasiswa',
            'hasilKegiatan' => 'hasil_kegiatan',
            'anggaran' => 'jumlah_anggaran',
        ],
        'tb_kegiatan_lampiran' => [
            'realisasiId' => 'id_kegiatan',
            'realismoId' => 'id_kegiatan',
        ],
        'tb_pencairan' => [
            'dasarDokumen' => 'dasar_dokumen',
            'danaMitra' => 'dana_mitra',
            'penanggungjawab' => 'penanggung_jawab',
            'tanggalTransfer' => 'tanggal_transfer',
            'noSurat' => 'nomor_surat',
            'tanggalSurat' => 'tanggal_surat',
        ],
        'tb_pencairan_dokumen' => [
            'pencairanId' => 'id_pencairan',
            'jenisDokumen' => 'jenis_dokumen',
            'nomorDokumen' => 'nomor_dokumen',
            'tanggalDokumen' => 'tanggal_dokumen',
        ],
    ];

    private const RESOURCES = [
        'roles' => ['table' => 'tb_role', 'key' => 'id_role'],
        'role' => ['table' => 'tb_role', 'key' => 'id_role'],
        'users' => ['table' => 'tb_users', 'key' => 'id_users'],
        'user-access-logs' => ['table' => 'tb_user_access_logs', 'key' => 'id_user_access_log'],
        'countries' => ['table' => 'tb_country', 'key' => 'id_country'],
        'country' => ['table' => 'tb_country', 'key' => 'id_country'],
        'unit-kerja' => ['table' => 'tb_unit_kerja', 'key' => 'id_unit_kerja'],
        'unit-kerja-simren' => ['table' => 'tb_unit_kerja_simren', 'key' => 'id_unit_kerja_simren'],
        'status-kerjasama' => ['table' => 'tb_status_kerjasama', 'key' => 'id_status_kerjasama'],
        'sumber-dana' => ['table' => 'tb_sumber_dana', 'key' => 'id_sumber_dana'],
        'jenis-dokumen' => ['table' => 'tb_jenis_dokumen', 'key' => 'id_jenis_dokumen'],
        'bentuk-kegiatan' => ['table' => 'tb_bentuk_kegiatan', 'key' => 'id_bentuk_kegiatan'],
        'sasaran-program' => ['table' => 'tb_sasaran_program', 'key' => 'id_sasaran_program'],
        'indikator' => ['table' => 'tb_indikator', 'key' => 'id_indikator'],
        'klasifikasi-mitra' => ['table' => 'tb_klasifikasi_mitra', 'key' => 'id_klasifikasi_mitra'],
        'bidang-usaha' => ['table' => 'tb_bidang_usaha', 'key' => 'id_bidang_usaha'],
        'mitra' => ['table' => 'tb_mitra', 'key' => 'id_mitra'],
        'penggiat' => ['table' => 'tb_mitra', 'key' => 'id_mitra'],
        'kerjasama-usulan' => ['table' => 'tb_kerjasama_usulan', 'key' => 'id_kerjasama_usulan'],
        'kerjasama' => ['table' => 'tb_kerjasama', 'key' => 'id_kerjasama'],
        'repository' => ['table' => 'tb_kerjasama', 'key' => 'id_kerjasama'],
        'repositories' => ['table' => 'tb_kerjasama', 'key' => 'id_kerjasama'],
        'kerjasama-lampiran' => ['table' => 'tb_kerjasama_lampiran', 'key' => 'id_kerjasama_lampiran'],
        'repository-dokumen' => ['table' => 'tb_kerjasama_lampiran', 'key' => 'id_kerjasama_lampiran'],
        'kerjasama-termin' => ['table' => 'tb_kerjasama_termin', 'key' => 'id_kerjasama_termin'],
        'repository-termin' => ['table' => 'tb_kerjasama_termin', 'key' => 'id_kerjasama_termin'],
        'kerjasama-anggota' => ['table' => 'tb_kerjasama_anggota', 'key' => 'id_kerjasama_anggota'],
        'kerjasama-bentuk' => ['table' => 'tb_kerjasama_bentuk', 'key' => 'id_kerjasama_bentuk'],
        'repository-bentuk-kegiatan' => ['table' => 'tb_kerjasama_bentuk', 'key' => 'id_kerjasama_bentuk'],
        'kerjasama-penggiat' => ['table' => 'tb_kerjasama_penggiat', 'key' => 'id_kerjasama_penggiat'],
        'repository-penggiat' => ['table' => 'tb_kerjasama_penggiat', 'key' => 'id_kerjasama_penggiat'],
        'kegiatan' => ['table' => 'tb_kegiatan', 'key' => 'id_kegiatan'],
        'realisasi' => ['table' => 'tb_kegiatan', 'key' => 'id_kegiatan'],
        'kegiatan-lampiran' => ['table' => 'tb_kegiatan_lampiran', 'key' => 'id_kegiatan_lampiran'],
        'realisasi-dokumen' => ['table' => 'tb_kegiatan_lampiran', 'key' => 'id_kegiatan_lampiran'],
        'target' => ['table' => 'tb_target', 'key' => 'id_target'],
        'target-kerjasama' => ['table' => 'tb_target', 'key' => 'id_target'],
        'target-kategori' => ['table' => 'tb_target_kategori', 'key' => 'id_target_kategori'],
        'target-detail' => ['table' => 'tb_target_detail', 'key' => 'id_target_detail'],
        'pencairan' => ['table' => 'tb_pencairan', 'key' => 'id_pencairan'],
        'pencairan-dana' => ['table' => 'tb_pencairan', 'key' => 'id_pencairan'],
        'pencairan-dokumen' => ['table' => 'tb_pencairan_dokumen', 'key' => 'id_pencairan_dokumen'],
    ];

    public function resources(): JsonResponse
    {
        return response()->json([
            'data' => array_keys(self::RESOURCES),
        ]);
    }

    public function index(Request $request, string $resource): JsonResponse
    {
        $meta = $this->resourceMeta($resource);
        $query = DB::table($meta['table']);

        foreach ($request->query() as $column => $value) {
            if (in_array($column, ['page', 'per_page', 'sort', 'direction'], true)) {
                continue;
            }

            if ($value !== null && Schema::hasColumn($meta['table'], $column)) {
                $query->where($column, $value);
            }
        }

        $sort = (string) $request->query('sort', $meta['key']);
        $direction = strtolower((string) $request->query('direction', 'asc')) === 'desc' ? 'desc' : 'asc';

        if (Schema::hasColumn($meta['table'], $sort)) {
            $query->orderBy($sort, $direction);
        }

        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);

        return response()->json($query->paginate($perPage));
    }

    public function show(string $resource, string $id): JsonResponse
    {
        $meta = $this->resourceMeta($resource);
        $record = DB::table($meta['table'])->where($meta['key'], $id)->first();

        abort_if(! $record, Response::HTTP_NOT_FOUND, 'Data tidak ditemukan.');

        return response()->json(['data' => $record]);
    }

    public function store(Request $request, string $resource): JsonResponse
    {
        $meta = $this->resourceMeta($resource);
        $payload = $this->payload($request, $meta);

        if (! array_key_exists($meta['key'], $payload) || empty($payload[$meta['key']])) {
            $payload[$meta['key']] = (string) Str::uuid();
        }

        $now = now();
        if (Schema::hasColumn($meta['table'], 'created_at') && ! array_key_exists('created_at', $payload)) {
            $payload['created_at'] = $now;
        }
        if (Schema::hasColumn($meta['table'], 'updated_at') && ! array_key_exists('updated_at', $payload)) {
            $payload['updated_at'] = $now;
        }

        DB::table($meta['table'])->insert($payload);

        $record = DB::table($meta['table'])->where($meta['key'], $payload[$meta['key']])->first();

        return response()->json(['data' => $record], Response::HTTP_CREATED);
    }

    public function update(Request $request, string $resource, string $id): JsonResponse
    {
        $meta = $this->resourceMeta($resource);

        abort_if(
            ! DB::table($meta['table'])->where($meta['key'], $id)->exists(),
            Response::HTTP_NOT_FOUND,
            'Data tidak ditemukan.'
        );

        $payload = $this->payload($request, $meta);
        unset($payload[$meta['key']]);

        if (Schema::hasColumn($meta['table'], 'updated_at')) {
            $payload['updated_at'] = now();
        }

        DB::table($meta['table'])->where($meta['key'], $id)->update($payload);

        $record = DB::table($meta['table'])->where($meta['key'], $id)->first();

        return response()->json(['data' => $record]);
    }

    public function destroy(string $resource, string $id): JsonResponse
    {
        $meta = $this->resourceMeta($resource);
        $deleted = DB::table($meta['table'])->where($meta['key'], $id)->delete();

        abort_if($deleted === 0, Response::HTTP_NOT_FOUND, 'Data tidak ditemukan.');

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    public function syncSsoUser(Request $request): JsonResponse
    {
        abort_if(! Schema::hasTable('tb_users'), Response::HTTP_NOT_FOUND, 'Tabel tb_users belum tersedia.');

        $data = $request->validate([
            'myunila_id_pengguna' => ['required', 'uuid'],
            'sso_id' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150'],
            'name' => ['required', 'string', 'max:200'],
            'role_id' => ['nullable', 'uuid'],
            'id_unit_kerja' => ['nullable', 'uuid'],
        ]);

        $existing = DB::table('tb_users')
            ->where('myunila_id_pengguna', $data['myunila_id_pengguna'])
            ->orWhere('sso_id', $data['sso_id'])
            ->first();

        $now = now();
        $payload = array_merge($data, [
            'is_active' => true,
            'updated_at' => $now,
        ]);

        if ($existing) {
            DB::table('tb_users')
                ->where('id_users', $existing->id_users)
                ->update($payload);

            $id = $existing->id_users;
            $status = Response::HTTP_OK;
        } else {
            $id = (string) Str::uuid();
            $payload['id_users'] = $id;
            $payload['created_at'] = $now;

            DB::table('tb_users')->insert($payload);
            $status = Response::HTTP_CREATED;
        }

        if (Schema::hasTable('tb_user_access_logs')) {
            DB::table('tb_user_access_logs')->insert([
                'id_user_access_log' => (string) Str::uuid(),
                'id_users' => $id,
                'sso_id' => $data['sso_id'],
                'ip_address' => $request->ip(),
                'login_at' => $now,
                'source' => 'myunila',
                'created_at' => $now,
            ]);
        }

        $record = DB::table('tb_users')->where('id_users', $id)->first();

        return response()->json(['data' => $record], $status);
    }

    /**
     * @return array{table: string, key: string}
     */
    private function resourceMeta(string $resource): array
    {
        abort_if(! array_key_exists($resource, self::RESOURCES), Response::HTTP_NOT_FOUND, 'Resource API tidak dikenal.');

        $meta = self::RESOURCES[$resource];

        abort_if(! Schema::hasTable($meta['table']), Response::HTTP_NOT_FOUND, "Tabel {$meta['table']} belum tersedia.");

        return $meta;
    }

    /**
     * @param array{table: string, key: string} $meta
     * @return array<string, mixed>
     */
    private function payload(Request $request, array $meta): array
    {
        $columns = Schema::getColumnListing($meta['table']);
        $payload = $this->normalizePayloadKeys($request->all(), $meta['table']);

        return collect($payload)
            ->only($columns)
            ->reject(fn (mixed $value): bool => $value === '')
            ->all();
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    private function normalizePayloadKeys(array $payload, string $table): array
    {
        foreach (array_merge(self::FIELD_ALIASES['*'], self::FIELD_ALIASES[$table] ?? []) as $from => $to) {
            if (array_key_exists($from, $payload) && ! array_key_exists($to, $payload)) {
                $payload[$to] = $payload[$from];
            }
        }

        if ($table === 'tb_kerjasama_bentuk' && array_key_exists('volume', $payload) && ! is_numeric($payload['volume'])) {
            $payload['volume_text'] = $payload['volume'];
            unset($payload['volume']);
        }

        if ($table === 'tb_kerjasama_termin' && array_key_exists('bulan', $payload) && ! is_numeric($payload['bulan'])) {
            $payload['bulan_label'] = $payload['bulan'];
            unset($payload['bulan']);
        }

        return $payload;
    }
}
