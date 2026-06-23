<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Kerjasama;
use App\Models\Pencairan;
use App\Models\Target;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'totalKerjasama' => Kerjasama::count(),
            'kerjasamaAktif' => Kerjasama::where('status_dokumen', 'Aktif')->count(),
            'menungguValidasi' => Kerjasama::whereIn('verif_status', ['draft', 'menunggu', 'Menunggu Validasi'])->count(),
            'totalRealisasi' => Kegiatan::count(),
            'totalPencairan' => (float) Pencairan::sum('jumlah'),
            'targetTahunIni' => Target::where('tahun', now()->year)->first(),
        ]);
    }
}
