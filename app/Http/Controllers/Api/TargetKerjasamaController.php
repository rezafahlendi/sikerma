<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\FormatsFrontendResponses;
use App\Http\Controllers\Controller;
use App\Models\Target;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TargetKerjasamaController extends Controller
{
    use FormatsFrontendResponses;

    public function index(Request $request): JsonResponse
    {
        $query = Target::query()->orderByDesc('tahun');

        if ($request->filled('search')) {
            $search = (string) $request->query('search');
            $query->where(function ($q) use ($search): void {
                $q->where('tahun', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            });
        }

        return response()->json(
            $query->get()->map(fn (Target $target) => $this->targetArray($target))->values()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $target = Target::create($this->payload($request));

        return response()->json($this->targetArray($target), Response::HTTP_CREATED);
    }

    public function show(string $targetKerjasama): JsonResponse
    {
        $target = Target::findOrFail($targetKerjasama);

        return response()->json($this->targetArray($target));
    }

    public function update(Request $request, string $targetKerjasama): JsonResponse
    {
        $target = Target::findOrFail($targetKerjasama);
        $target->update($this->payload($request));

        return response()->json($this->targetArray($target->refresh()));
    }

    public function destroy(string $targetKerjasama): JsonResponse
    {
        Target::findOrFail($targetKerjasama)->delete();

        return response()->json(['message' => 'Berhasil hapus data']);
    }

    private function payload(Request $request): array
    {
        return [
            'id_unit_kerja' => $this->inputValue($request, ['id_unit_kerja', 'unitKerjaId']),
            'tahun' => (int) $this->inputValue($request, ['tahun'], now()->year),
            'mou' => (int) $this->inputValue($request, ['mou'], 0),
            'moa' => (int) $this->inputValue($request, ['moa'], 0),
            'ia' => (int) $this->inputValue($request, ['ia'], 0),
            'aktif' => (int) $this->inputValue($request, ['aktif'], 0),
            'perpanjangan' => (int) $this->inputValue($request, ['perpanjangan'], 0),
            'kadaluarsa' => (int) $this->inputValue($request, ['kadaluarsa'], 0),
            'tidak_aktif' => (int) $this->inputValue($request, ['tidakAktif', 'tidak_aktif'], 0),
            'status' => (string) $this->inputValue($request, ['status'], 'Open'),
            'created_by' => $this->inputValue($request, ['createdBy', 'created_by']),
        ];
    }
}
