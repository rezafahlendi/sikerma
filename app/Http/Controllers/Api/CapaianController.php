<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Kerjasama;
use App\Models\Target;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CapaianController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $tahun = (int) $request->query('tahun', now()->year);
        $target = Target::where('tahun', $tahun)->first();

        return response()->json([
            'tahun' => $tahun,
            'target' => $target,
            'realisasi' => [
                'mou' => Kerjasama::whereYear('created_at', $tahun)->where('jenis_dokumen_label', 'like', '%MoU%')->count(),
                'moa' => Kerjasama::whereYear('created_at', $tahun)->where('jenis_dokumen_label', 'like', '%MoA%')->count(),
                'ia' => Kerjasama::whereYear('created_at', $tahun)->where('jenis_dokumen_label', 'like', '%IA%')->count(),
                'aktif' => Kerjasama::whereYear('created_at', $tahun)->where('status_dokumen', 'Aktif')->count(),
                'kegiatan' => Kegiatan::whereYear('created_at', $tahun)->count(),
            ],
        ]);
    }
}
