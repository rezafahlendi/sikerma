<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\FormatsFrontendResponses;
use App\Http\Controllers\Controller;
use App\Models\Pencairan;
use App\Models\PencairanDokumen;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class PencairanDanaController extends Controller
{
    use FormatsFrontendResponses;

    public function index(Request $request): JsonResponse
    {
        $query = Pencairan::with(['kerjasama', 'unitKerja', 'dokumen'])
            ->latest('tanggal')
            ->latest('created_at');

        if ($request->filled('search')) {
            $search = (string) $request->query('search');
            $query->where(function ($q) use ($search): void {
                $q->where('dasar_dokumen', 'like', "%{$search}%")
                    ->orWhere('dana_mitra', 'like', "%{$search}%")
                    ->orWhere('catatan', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            });
        }

        if ($request->has('page') || $request->has('limit')) {
            $limit = min(max((int) $request->query('limit', 10), 1), 100);
            $page = max((int) $request->query('page', 1), 1);
            $total = (clone $query)->count();
            $items = $query->skip(($page - 1) * $limit)->take($limit)->get();

            return response()->json([
                'data' => $items->map(fn (Pencairan $pencairan) => $this->pencairanArray($pencairan))->values(),
                'total' => $total,
            ]);
        }

        return response()->json(
            $query->get()->map(fn (Pencairan $pencairan) => $this->pencairanArray($pencairan))->values()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $pencairan = DB::transaction(function () use ($request): Pencairan {
            $pencairan = Pencairan::create($this->payload($request));
            $this->syncDokumen($pencairan, $request);

            return $pencairan;
        });

        return response()->json($this->pencairanArray($pencairan->refresh()), Response::HTTP_CREATED);
    }

    public function show(string $pencairan): JsonResponse
    {
        return response()->json($this->pencairanArray(Pencairan::findOrFail($pencairan)));
    }

    public function update(Request $request, string $pencairan): JsonResponse
    {
        $model = DB::transaction(function () use ($request, $pencairan): Pencairan {
            $model = Pencairan::findOrFail($pencairan);
            $model->update($this->payload($request));

            if ($request->has('dokumen')) {
                $model->dokumen()->delete();
                $this->syncDokumen($model, $request);
            }

            return $model;
        });

        return response()->json($this->pencairanArray($model->refresh()));
    }

    public function destroy(string $pencairan): JsonResponse
    {
        Pencairan::findOrFail($pencairan)->delete();

        return response()->json(['message' => 'Berhasil hapus data']);
    }

    private function payload(Request $request): array
    {
        $jumlah = $this->numberValue($this->inputValue($request, ['jumlah', 'jmlDicairkan', 'jml_dicairkan']), 0);

        return [
            'id_unit_kerja' => $this->inputValue($request, ['id_unit_kerja', 'unitKerjaId']),
            'id_kerjasama' => $this->inputValue($request, ['repositoryId', 'id_kerjasama']),
            'dasar_dokumen' => $this->inputValue($request, ['dasarDokumen', 'dasar_dokumen']),
            'dana_mitra' => $this->inputValue($request, ['danaMitra', 'dana_mitra']),
            'penanggung_jawab' => $this->inputValue($request, ['penanggungjawab', 'penanggungJawab', 'penanggung_jawab']),
            'jml_trf_mitra' => $this->numberValue($this->inputValue($request, ['jmlTrfMitra', 'jml_trf_mitra']), 0),
            'jml_dicairkan' => $jumlah,
            'jumlah' => $jumlah,
            'tanggal' => $this->dateValue($this->inputValue($request, ['tanggal'])),
            'tanggal_transfer' => $this->dateValue($this->inputValue($request, ['tanggalTransfer', 'tanggal_transfer'])),
            'nomor_surat' => $this->inputValue($request, ['noSurat', 'nomorSurat', 'nomor_surat']),
            'tanggal_surat' => $this->dateValue($this->inputValue($request, ['tanggalSurat', 'tanggal_surat'])),
            'catatan' => $this->inputValue($request, ['catatan']),
            'status' => $this->inputValue($request, ['status'], 'Diajukan'),
            'sync_status' => $this->inputValue($request, ['syncStatus', 'sync_status'], 'local'),
        ];
    }

    private function syncDokumen(Pencairan $pencairan, Request $request): void
    {
        $items = $this->inputValue($request, ['dokumen'], []);
        $items = is_array($items) ? $items : [];

        foreach ($items as $item) {
            PencairanDokumen::create([
                'id_pencairan' => $pencairan->id_pencairan,
                'jenis_dokumen' => data_get($item, 'jenisDokumen', data_get($item, 'jenis_dokumen', 'dokumen')),
                'file_name' => data_get($item, 'fileName'),
                'file_path' => data_get($item, 'filePath'),
                'file_size' => data_get($item, 'fileSize'),
                'nomor_dokumen' => data_get($item, 'nomorDokumen'),
                'tanggal_dokumen' => $this->dateValue(data_get($item, 'tanggalDokumen')),
            ]);
        }
    }
}
