<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\FormatsFrontendResponses;
use App\Http\Controllers\Controller;
use App\Models\Kerjasama;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ValidasiKerjasamaController extends Controller
{
    use FormatsFrontendResponses;

    public function index(Request $request): JsonResponse
    {
        $query = Kerjasama::with(['jenisDokumen', 'unitKerja', 'penggiat.mitra'])
            ->where(function ($q): void {
                $q->whereNull('verif_status')
                    ->orWhereIn('verif_status', ['draft', 'menunggu', 'Menunggu Validasi', 'ditolak']);
            })
            ->latest('created_at');

        if ($request->filled('search')) {
            $search = (string) $request->query('search');
            $query->where(function ($q) use ($search): void {
                $q->where('nomor_dokumen', 'like', "%{$search}%")
                    ->orWhere('judul_kerjasama', 'like', "%{$search}%")
                    ->orWhere('verif_status', 'like', "%{$search}%");
            });
        }

        return response()->json($query->get()->map(fn (Kerjasama $kerjasama) => $this->repositoryArray($kerjasama))->values());
    }

    public function show(string $validasiKerjasama): JsonResponse
    {
        return response()->json($this->repositoryArray(Kerjasama::findOrFail($validasiKerjasama)));
    }

    public function update(Request $request, string $validasiKerjasama): JsonResponse
    {
        return $this->setStatus($request, $validasiKerjasama, (string) $request->input('status', 'tervalidasi'));
    }

    public function approve(Request $request, string $repository): JsonResponse
    {
        return $this->setStatus($request, $repository, 'tervalidasi');
    }

    public function reject(Request $request, string $repository): JsonResponse
    {
        return $this->setStatus($request, $repository, 'ditolak');
    }

    private function setStatus(Request $request, string $id, string $status): JsonResponse
    {
        $kerjasama = Kerjasama::findOrFail($id);
        $kerjasama->update([
            'verif_status' => $status,
            'status_dokumen' => $request->input('statusDokumen', $kerjasama->status_dokumen),
            'verif_note' => $request->input('catatan', $request->input('verif_note')),
            'verif_at' => now(),
            'crud_status' => $status === 'ditolak' ? 'rejected' : 'approved',
            'sync_status' => 'pending',
        ]);

        return response()->json($this->repositoryArray($kerjasama->refresh()));
    }
}
