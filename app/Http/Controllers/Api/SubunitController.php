<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UnitKerja;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubunitController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = UnitKerja::query()
            ->whereNotNull('id_unit_parent')
            ->orderBy('nama_unit');

        if ($request->filled('unitKerjaId')) {
            $query->where('id_unit_parent', $request->query('unitKerjaId'));
        }

        return response()->json($query->get()->map(fn (UnitKerja $unit) => [
            'id' => (string) $unit->id_unit_kerja,
            'kodeUnit' => $unit->kode_unit,
            'namaUnit' => $unit->nama_unit,
            'namaPendek' => $unit->nama_pendek,
            'jenisUnit' => $unit->jenis_unit,
            'parentId' => $unit->id_unit_parent,
        ])->values());
    }

    public function show(string $subunit): JsonResponse
    {
        $unit = UnitKerja::findOrFail($subunit);

        return response()->json([
            'id' => (string) $unit->id_unit_kerja,
            'kodeUnit' => $unit->kode_unit,
            'namaUnit' => $unit->nama_unit,
            'namaPendek' => $unit->nama_pendek,
            'jenisUnit' => $unit->jenis_unit,
            'parentId' => $unit->id_unit_parent,
        ]);
    }
}
