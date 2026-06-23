<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\FormatsFrontendResponses;
use App\Http\Controllers\Controller;
use App\Models\Kerjasama;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    use FormatsFrontendResponses;

    public function index(Request $request): JsonResponse
    {
        $query = Kerjasama::with(['jenisDokumen', 'statusKerjasama', 'sumberDana', 'unitKerja', 'penggiat.mitra', 'bentuk']);

        if ($request->filled('tahun')) {
            $query->whereYear('created_at', (int) $request->query('tahun'));
        }
        if ($request->filled('jenis')) {
            $query->where('jenis_dokumen_label', 'like', '%' . $request->query('jenis') . '%');
        }

        $items = $query->latest('created_at')->get();

        return response()->json([
            'summary' => [
                'total' => $items->count(),
                'aktif' => $items->where('status_dokumen', 'Aktif')->count(),
                'tidakAktif' => $items->where('status_dokumen', 'Tidak Aktif')->count(),
                'anggaran' => (float) $items->sum('anggaran'),
            ],
            'data' => $items->map(fn (Kerjasama $kerjasama) => $this->repositoryArray($kerjasama))->values(),
        ]);
    }
}
