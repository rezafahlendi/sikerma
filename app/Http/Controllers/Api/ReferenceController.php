<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BentukKegiatan;
use App\Models\BidangUsaha;
use App\Models\Country;
use App\Models\Indikator;
use App\Models\JenisDokumen;
use App\Models\KlasifikasiMitra;
use App\Models\Mitra;
use App\Models\SasaranProgram;
use App\Models\StatusKerjasama;
use App\Models\SumberDana;
use App\Models\UnitKerja;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;

class ReferenceController extends Controller
{
    private const RESOURCES = [
        'unit-kerja' => [UnitKerja::class, 'id_unit_kerja', 'nama_unit'],
        'subunit' => [UnitKerja::class, 'id_unit_kerja', 'nama_unit'],
        'countries' => [Country::class, 'id_country', 'country_name'],
        'country' => [Country::class, 'id_country', 'country_name'],
        'status-kerjasama' => [StatusKerjasama::class, 'id_status_kerjasama', 'status'],
        'sumber-dana' => [SumberDana::class, 'id_sumber_dana', 'nama_sumber_dana'],
        'bentuk-kegiatan' => [BentukKegiatan::class, 'id_bentuk_kegiatan', 'nama_bentuk_kegiatan'],
        'jenis-dokumen' => [JenisDokumen::class, 'id_jenis_dokumen', 'nama'],
        'bidang-usaha' => [BidangUsaha::class, 'id_bidang_usaha', 'nama_bidang_usaha'],
        'klasifikasi-mitra' => [KlasifikasiMitra::class, 'id_klasifikasi_mitra', 'klasifikasi'],
        'sasaran-program' => [SasaranProgram::class, 'id_sasaran_program', 'sasaran'],
        'indikator' => [Indikator::class, 'id_indikator', 'indikator'],
        'mitra' => [Mitra::class, 'id_mitra', 'nama'],
    ];

    public function resources(): JsonResponse
    {
        return response()->json(['data' => array_keys(self::RESOURCES)]);
    }

    public function index(string $resource): JsonResponse
    {
        abort_unless(array_key_exists($resource, self::RESOURCES), 404, 'Referensi tidak ditemukan.');

        [$model, $key, $label] = self::RESOURCES[$resource];
        $query = $model::query()->orderBy($label);

        if ($resource === 'subunit') {
            $query->whereNotNull('id_unit_parent');
        }

        return response()->json($query->get()->map(function (Model $item) use ($key, $label): array {
            return [
                'id' => (string) $item->{$key},
                'value' => (string) $item->{$key},
                'label' => $item->{$label},
                'name' => $item->{$label},
                'raw' => $item,
            ];
        })->values());
    }
}
