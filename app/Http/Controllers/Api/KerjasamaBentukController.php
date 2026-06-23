<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\FormatsFrontendResponses;
use App\Http\Controllers\Controller;
use App\Models\BentukKegiatan;
use App\Models\Kerjasama;
use App\Models\KerjasamaBentuk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class KerjasamaBentukController extends Controller
{
    use FormatsFrontendResponses;

    public function index(Request $request): JsonResponse
    {
        $query = KerjasamaBentuk::with(['bentukKegiatan', 'sasaranProgram', 'indikator'])
            ->orderBy('created_at');

        if ($request->filled('repositoryId')) {
            $query->where('id_kerjasama', $request->query('repositoryId'));
        }

        if ($request->filled('id_kerjasama')) {
            $query->where('id_kerjasama', $request->query('id_kerjasama'));
        }

        return response()->json($query->get()->map(fn (KerjasamaBentuk $bentuk) => $this->bentukArray($bentuk))->values());
    }

    public function byRepository(string $repository): JsonResponse
    {
        Kerjasama::findOrFail($repository);

        return response()->json(
            KerjasamaBentuk::with(['bentukKegiatan', 'sasaranProgram', 'indikator'])
                ->where('id_kerjasama', $repository)
                ->orderBy('created_at')
                ->get()
                ->map(fn (KerjasamaBentuk $bentuk) => $this->bentukArray($bentuk))
                ->values()
        );
    }

    public function storeForRepository(Request $request, string $repository): JsonResponse
    {
        Kerjasama::findOrFail($repository);

        $bentuk = KerjasamaBentuk::create($this->payload($request, $repository));

        return response()->json($this->bentukArray($bentuk->refresh()), Response::HTTP_CREATED);
    }

    public function updateForRepository(Request $request, string $repository, string $bentuk): JsonResponse
    {
        Kerjasama::findOrFail($repository);

        $model = KerjasamaBentuk::where('id_kerjasama', $repository)->findOrFail($bentuk);
        $model->update($this->payload($request, $repository));

        return response()->json($this->bentukArray($model->refresh()));
    }

    public function destroyForRepository(string $repository, string $bentuk): JsonResponse
    {
        Kerjasama::findOrFail($repository);

        KerjasamaBentuk::where('id_kerjasama', $repository)->findOrFail($bentuk)->delete();

        return response()->json(['message' => 'Bentuk kegiatan berhasil dihapus.']);
    }

    public function store(Request $request): JsonResponse
    {
        $repository = (string) $this->inputValue($request, ['id_kerjasama', 'repositoryId']);
        Kerjasama::findOrFail($repository);

        $bentuk = KerjasamaBentuk::create($this->payload($request, $repository));

        return response()->json($this->bentukArray($bentuk->refresh()), Response::HTTP_CREATED);
    }

    public function show(string $kerjasamaBentuk): JsonResponse
    {
        return response()->json($this->bentukArray(KerjasamaBentuk::findOrFail($kerjasamaBentuk)));
    }

    public function update(Request $request, string $kerjasamaBentuk): JsonResponse
    {
        $model = KerjasamaBentuk::findOrFail($kerjasamaBentuk);
        $model->update($this->payload($request, (string) $model->id_kerjasama));

        return response()->json($this->bentukArray($model->refresh()));
    }

    public function destroy(string $kerjasamaBentuk): JsonResponse
    {
        KerjasamaBentuk::findOrFail($kerjasamaBentuk)->delete();

        return response()->json(['message' => 'Bentuk kegiatan berhasil dihapus.']);
    }

    private function payload(Request $request, string $repository): array
    {
        $bentukId = $this->inputValue($request, ['id_bentuk_kegiatan', 'bentukKegiatanId']);
        $bentuk = $bentukId ? BentukKegiatan::find($bentukId) : null;

        return [
            'id_kerjasama' => $repository,
            'id_bentuk_kegiatan' => $bentukId,
            'id_sasaran_program' => $this->inputValue($request, ['id_sasaran_program', 'sasaranProgramId']),
            'id_indikator' => $this->inputValue($request, ['id_indikator', 'indikatorId']),
            'bentuk_label' => $this->inputValue($request, ['bentuk', 'bentukLabel'], $bentuk?->nama_bentuk_kegiatan),
            'sasaran_label' => $this->inputValue($request, ['sasaran', 'sasaranLabel']),
            'indikator_label' => $this->inputValue($request, ['indikator', 'indikatorLabel']),
            'penerimaan' => $this->numberValue($this->inputValue($request, ['penerimaan']), 0),
            'volume' => $this->numberValue($this->inputValue($request, ['volume']), 0),
            'volume_text' => $this->inputValue($request, ['volumeText', 'volume']),
            'satuan' => $this->inputValue($request, ['satuan']),
            'keterangan' => $this->inputValue($request, ['keterangan']),
        ];
    }

    private function bentukArray(KerjasamaBentuk $bentuk): array
    {
        $bentuk->loadMissing(['bentukKegiatan', 'sasaranProgram', 'indikator']);

        return [
            'id' => (string) $bentuk->id_kerjasama_bentuk,
            'repositoryId' => (string) $bentuk->id_kerjasama,
            'idKerjasama' => (string) $bentuk->id_kerjasama,
            'bentukKegiatanId' => $bentuk->id_bentuk_kegiatan ? (string) $bentuk->id_bentuk_kegiatan : null,
            'idBentukKegiatan' => $bentuk->id_bentuk_kegiatan ? (string) $bentuk->id_bentuk_kegiatan : null,
            'bentuk' => $bentuk->bentuk_label ?? $bentuk->bentukKegiatan?->nama_bentuk_kegiatan,
            'bentukKegiatan' => $bentuk->bentuk_label ?? $bentuk->bentukKegiatan?->nama_bentuk_kegiatan,
            'sasaranProgramId' => $bentuk->id_sasaran_program ? (string) $bentuk->id_sasaran_program : null,
            'sasaran' => $bentuk->sasaran_label ?? $bentuk->sasaranProgram?->sasaran,
            'indikatorId' => $bentuk->id_indikator ? (string) $bentuk->id_indikator : null,
            'indikator' => $bentuk->indikator_label ?? $bentuk->indikator?->indikator,
            'penerimaan' => (float) ($bentuk->penerimaan ?? 0),
            'volume' => $bentuk->volume_text ?? $bentuk->volume,
            'satuan' => $bentuk->satuan,
            'keterangan' => $bentuk->keterangan,
        ];
    }
}
