<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\FormatsFrontendResponses;
use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\KegiatanLampiran;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class RealisasiController extends Controller
{
    use FormatsFrontendResponses;

    public function index(Request $request): JsonResponse
    {
        $query = Kegiatan::with(['kerjasama.penggiat.mitra', 'lampiran', 'bentukKegiatan'])
            ->latest('created_at');

        if ($request->filled('repositoryId')) {
            $query->where('id_kerjasama', $request->query('repositoryId'));
        }

        if ($request->filled('search')) {
            $search = (string) $request->query('search');
            $query->where(function ($q) use ($search): void {
                $q->where('judul_kegiatan', 'like', "%{$search}%")
                    ->orWhere('bentuk_kegiatan', 'like', "%{$search}%")
                    ->orWhere('hasil_kegiatan', 'like', "%{$search}%");
            });
        }

        return response()->json(
            $query->get()->map(fn (Kegiatan $kegiatan) => $this->realisasiArray($kegiatan))->values()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $kegiatan = DB::transaction(function () use ($request): Kegiatan {
            $kegiatan = Kegiatan::create($this->payload($request));
            $this->syncLampiran($kegiatan, $request);

            return $kegiatan;
        });

        return response()->json($this->realisasiArray($kegiatan->refresh()), Response::HTTP_CREATED);
    }

    public function show(string $realisasi): JsonResponse
    {
        return response()->json($this->realisasiArray(Kegiatan::findOrFail($realisasi)));
    }

    public function update(Request $request, string $realisasi): JsonResponse
    {
        $kegiatan = DB::transaction(function () use ($request, $realisasi): Kegiatan {
            $kegiatan = Kegiatan::findOrFail($realisasi);
            $kegiatan->update($this->payload($request));

            if ($request->has('dokumen') || $request->has('dokumenFile')) {
                $kegiatan->lampiran()->delete();
                $this->syncLampiran($kegiatan, $request);
            }

            return $kegiatan;
        });

        return response()->json($this->realisasiArray($kegiatan->refresh()));
    }

    public function destroy(string $realisasi): JsonResponse
    {
        Kegiatan::findOrFail($realisasi)->delete();

        return response()->json(['message' => 'Berhasil hapus data']);
    }

    private function payload(Request $request): array
    {
        return [
            'id_kerjasama' => $this->inputValue($request, ['repositoryId', 'id_kerjasama']),
            'id_bentuk_kegiatan' => $this->inputValue($request, ['id_bentuk_kegiatan', 'bentukKegiatanId']),
            'id_unit_kerja' => $this->inputValue($request, ['id_unit_kerja', 'unitKerjaId']),
            'bentuk_kegiatan' => $this->inputValue($request, ['bentukKegiatan', 'bentuk']),
            'judul_kegiatan' => (string) $this->inputValue($request, ['judulKegiatan', 'judul'], 'Kegiatan kerja sama'),
            'tgl_kegiatan' => $this->dateValue($this->inputValue($request, ['tanggalKegiatan', 'tanggal'])),
            'jumlah_anggaran' => $this->numberValue($this->inputValue($request, ['anggaran', 'jumlahAnggaran']), 0),
            'jumlah_dosen' => (int) $this->numberValue($this->inputValue($request, ['jumlahDosen', 'dosen']), 0),
            'jumlah_mahasiswa' => (int) $this->numberValue($this->inputValue($request, ['jumlahMahasiswa', 'mahasiswa']), 0),
            'hasil_kegiatan' => $this->inputValue($request, ['hasilKegiatan', 'hasil']),
            'status_validasi' => $this->inputValue($request, ['statusValidasi', 'status_validasi'], 'draft'),
            'sync_status' => $this->inputValue($request, ['syncStatus', 'sync_status'], 'local'),
        ];
    }

    private function syncLampiran(Kegiatan $kegiatan, Request $request): void
    {
        $items = $this->inputValue($request, ['dokumen', 'dokumenFile'], []);
        $items = is_array($items) ? $items : [];

        foreach ($items as $item) {
            KegiatanLampiran::create([
                'id_kegiatan' => $kegiatan->id_kegiatan,
                'jenis_lampiran' => data_get($item, 'jenis', data_get($item, 'jenisLampiran', 'dokumen')),
                'file_name' => data_get($item, 'fileName'),
                'file_path' => data_get($item, 'filePath'),
                'file_size' => data_get($item, 'fileSize'),
            ]);
        }
    }
}
