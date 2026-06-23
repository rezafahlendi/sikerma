<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\FormatsFrontendResponses;
use App\Http\Controllers\Controller;
use App\Models\Kerjasama;
use App\Models\KerjasamaBentuk;
use App\Models\KerjasamaLampiran;
use App\Models\KerjasamaPenggiat;
use App\Models\KerjasamaTermin;
use App\Models\Mitra;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class RepositoryController extends Controller
{
    use FormatsFrontendResponses;

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->repositoryQuery($request)
            ->get()
            ->map(fn (Kerjasama $kerjasama) => $this->repositoryArray($kerjasama))
            ->values());
    }

    public function myData(Request $request): JsonResponse
    {
        $query = $this->repositoryQuery($request);

        if ($request->filled('unitKerjaId')) {
            $query->where('id_unit_kerja', $request->query('unitKerjaId'));
        }
        if ($request->filled('userId')) {
            $query->where('id_users', $request->query('userId'));
        }

        return response()->json($query->get()->map(fn (Kerjasama $kerjasama) => $this->repositoryArray($kerjasama))->values());
    }

    public function store(Request $request): JsonResponse
    {
        $kerjasama = DB::transaction(function () use ($request): Kerjasama {
            $kerjasama = Kerjasama::create($this->payload($request));
            $this->syncChildren($kerjasama, $request, false);

            return $kerjasama;
        });

        return response()->json($this->repositoryArray($kerjasama->refresh()), Response::HTTP_CREATED);
    }

    public function show(string $repository): JsonResponse
    {
        return response()->json($this->repositoryArray(Kerjasama::findOrFail($repository)));
    }

    public function update(Request $request, string $repository): JsonResponse
    {
        $kerjasama = DB::transaction(function () use ($request, $repository): Kerjasama {
            $kerjasama = Kerjasama::findOrFail($repository);
            $kerjasama->update($this->payload($request));
            $this->syncChildren($kerjasama, $request, true);

            return $kerjasama;
        });

        return response()->json($this->repositoryArray($kerjasama->refresh()));
    }

    public function destroy(string $repository): JsonResponse
    {
        Kerjasama::findOrFail($repository)->delete();

        return response()->json(['message' => 'Berhasil hapus data']);
    }

    public function bentukKegiatan(string $repository): JsonResponse
    {
        $kerjasama = Kerjasama::with('bentuk.bentukKegiatan')->findOrFail($repository);

        return response()->json($kerjasama->bentuk->map(fn (KerjasamaBentuk $bentuk) => [
            'id' => (string) $bentuk->id_kerjasama_bentuk,
            'bentuk' => $bentuk->bentuk_label ?? $bentuk->bentukKegiatan?->nama_bentuk_kegiatan,
            'sasaran' => $bentuk->sasaran_label,
            'indikator' => $bentuk->indikator_label,
            'penerimaan' => (float) $bentuk->penerimaan,
            'volume' => $bentuk->volume_text ?? $bentuk->volume,
            'satuan' => $bentuk->satuan,
        ])->filter(fn (array $item) => filled($item['bentuk']))->values());
    }

    public function validasi(Request $request, string $repository): JsonResponse
    {
        $kerjasama = Kerjasama::findOrFail($repository);
        $status = (string) $this->inputValue($request, ['status', 'verifStatus', 'verif_status'], 'tervalidasi');

        $kerjasama->update([
            'verif_status' => $status,
            'status_dokumen' => $this->inputValue($request, ['statusDokumen', 'status_dokumen'], $kerjasama->status_dokumen),
            'verif_note' => $this->inputValue($request, ['catatan', 'note', 'verif_note']),
            'verif_at' => now(),
            'crud_status' => $status === 'ditolak' ? 'rejected' : 'approved',
            'sync_status' => 'pending',
        ]);

        return response()->json($this->repositoryArray($kerjasama->refresh()));
    }

    private function repositoryQuery(Request $request)
    {
        $query = Kerjasama::with([
            'statusKerjasama',
            'jenisDokumen',
            'sumberDana',
            'unitKerja',
            'user',
            'bentuk.bentukKegiatan',
            'lampiran',
            'termin',
            'anggota.unitKerja',
            'penggiat.mitra',
        ])->latest('created_at');

        if ($request->filled('search')) {
            $search = (string) $request->query('search');
            $query->where(function ($q) use ($search): void {
                $q->where('nomor_dokumen', 'like', "%{$search}%")
                    ->orWhere('judul_kerjasama', 'like', "%{$search}%")
                    ->orWhere('jenis_dokumen_label', 'like', "%{$search}%")
                    ->orWhere('status_dokumen', 'like', "%{$search}%")
                    ->orWhere('skala_kerjasama', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where(function ($q) use ($request): void {
                $q->where('status_dokumen', $request->query('status'))
                    ->orWhere('verif_status', $request->query('status'));
            });
        }

        return $query;
    }

    private function payload(Request $request): array
    {
        return [
            'id_status_kerjasama' => $this->inputValue($request, ['id_status_kerjasama', 'statusKerjasamaId']),
            'id_jenis_dokumen' => $this->inputValue($request, ['id_jenis_dokumen', 'jenisDokumenId']),
            'jenis_dokumen_label' => $this->inputValue($request, ['jenisDokumen', 'jenis', 'jenis_dokumen_label']),
            'id_sumber_dana' => $this->inputValue($request, ['id_sumber_dana', 'sumberDanaId']),
            'id_unit_kerja' => $this->inputValue($request, ['id_unit_kerja', 'unitKerjaId', 'createdByUnitId']),
            'id_sub_unit_kerja' => $this->inputValue($request, ['id_sub_unit_kerja', 'createdBySubUnitId']),
            'id_users' => $this->inputValue($request, ['id_users', 'userId', 'createdBy']),
            'status_dokumen' => $this->inputValue($request, ['statusDokumen', 'status_dokumen', 'status'], 'Draft'),
            'tgl_awal' => $this->dateValue($this->inputValue($request, ['tanggalMulai', 'tglAwal', 'tgl_awal'])),
            'tgl_berakhir' => $this->dateValue($this->inputValue($request, ['tanggalBerakhir', 'tglBerakhir', 'tgl_berakhir', 'expiredDate'])),
            'nomor_dokumen' => $this->inputValue($request, ['nomorDokumen', 'nomor', 'nomor_dokumen']),
            'dasar_dokumen' => $this->inputValue($request, ['dasarDokumen', 'dasar_dokumen']),
            'judul_kerjasama' => (string) $this->inputValue($request, ['judulKerjasama', 'judul', 'judul_kerjasama'], 'Dokumen kerja sama'),
            'deskripsi' => $this->inputValue($request, ['deskripsi']),
            'skala_kerjasama' => $this->inputValue($request, ['skalaKerjasama', 'skala', 'skala_kerjasama']),
            'sumber_pendanaan' => $this->inputValue($request, ['sumberPendanaan', 'sumberDana', 'sumber_pendanaan']),
            'anggaran' => $this->numberValue($this->inputValue($request, ['jumlahAnggaran', 'anggaran']), 0),
            'unit_penanggung_jawab' => $this->inputValue($request, ['unitPenanggungJawab', 'unit_penanggung_jawab']),
            'nama_penanggung_jawab' => $this->inputValue($request, ['namaPenanggungJawab', 'penanggungJawab', 'nama_penanggung_jawab']),
            'crud_status' => $this->inputValue($request, ['crudStatus', 'crud_status'], 'draft'),
            'sync_status' => $this->inputValue($request, ['syncStatus', 'sync_status'], 'local'),
            'original_unit_kerja_id' => $this->inputValue($request, ['originalUnitId', 'original_unit_kerja_id']),
            'original_sub_unit_kerja_id' => $this->inputValue($request, ['originalSubUnitId', 'original_sub_unit_kerja_id']),
        ];
    }

    private function syncChildren(Kerjasama $kerjasama, Request $request, bool $replaceExisting): void
    {
        if ($request->hasAny(['dataPenggiat', 'mitra'])) {
            if ($replaceExisting) {
                $kerjasama->penggiat()->delete();
            }
            $this->storeMitraAndPenggiat($kerjasama, $request);
        }

        if ($request->hasAny(['penggiat', 'paraPenggiat'])) {
            if ($replaceExisting) {
                $kerjasama->penggiat()->delete();
            }
            $this->storePenggiat($kerjasama, $request);
        }

        if ($request->hasAny(['bentukKegiatan', 'bentukKegiatanList'])) {
            if ($replaceExisting) {
                $kerjasama->bentuk()->delete();
            }
            $this->storeBentuk($kerjasama, $request);
        }

        if ($request->hasAny(['termin', 'terminList'])) {
            if ($replaceExisting) {
                $kerjasama->termin()->delete();
            }
            $this->storeTermin($kerjasama, $request);
        }

        if ($request->hasAny(['dokumen', 'lampiran', 'linkDokumen'])) {
            if ($replaceExisting) {
                $kerjasama->lampiran()->delete();
            }
            $this->storeLampiran($kerjasama, $request);
        }
    }

    private function storeMitraAndPenggiat(Kerjasama $kerjasama, Request $request): void
    {
        foreach ($this->items($this->inputValue($request, ['dataPenggiat', 'mitra'])) as $item) {
            $mitra = Mitra::create([
                'nama' => data_get($item, 'namaMitra', data_get($item, 'nama', 'Mitra kerja sama')),
                'klasifikasi_mitra_label' => data_get($item, 'klasifikasiMitra'),
                'bidang_usaha_label' => data_get($item, 'bidangUsaha'),
                'negara_label' => data_get($item, 'negara'),
                'provinsi' => data_get($item, 'provinsi'),
                'alamat' => data_get($item, 'alamat'),
                'npwp' => data_get($item, 'npwp'),
                'tlp' => data_get($item, 'noTelp', data_get($item, 'tlp')),
                'no_fax' => data_get($item, 'noFax'),
                'email' => data_get($item, 'email'),
                'web' => data_get($item, 'website', data_get($item, 'web')),
            ]);

            KerjasamaPenggiat::create([
                'id_kerjasama' => $kerjasama->id_kerjasama,
                'id_mitra' => $mitra->id_mitra,
                'pihak' => data_get($item, 'pihakKe', data_get($item, 'pihak')),
                'instansi' => $mitra->nama,
                'nama_penandatangan' => data_get($item, 'namaPenandatangan'),
                'jabatan_penandatangan' => data_get($item, 'jabatanPenandatangan'),
                'nama_pj' => data_get($item, 'namaPenanggungJawab'),
                'jabatan_pj' => data_get($item, 'jabatanPenanggungJawab'),
                'email_pj' => data_get($item, 'emailPenanggungJawab'),
            ]);
        }
    }

    private function storePenggiat(Kerjasama $kerjasama, Request $request): void
    {
        foreach ($this->items($this->inputValue($request, ['penggiat', 'paraPenggiat'])) as $item) {
            KerjasamaPenggiat::create([
                'id_kerjasama' => $kerjasama->id_kerjasama,
                'id_mitra' => data_get($item, 'id_mitra', data_get($item, 'mitraId')),
                'pihak' => data_get($item, 'pihakKe', data_get($item, 'pihak')),
                'instansi' => data_get($item, 'instansi'),
                'nama_penandatangan' => data_get($item, 'namaPenandatangan'),
                'jabatan_penandatangan' => data_get($item, 'jabatanPenandatangan'),
                'nama_pj' => data_get($item, 'namaPenanggungJawab'),
                'jabatan_pj' => data_get($item, 'jabatanPenanggungJawab'),
                'email_pj' => data_get($item, 'emailPenanggungJawab'),
            ]);
        }
    }

    private function storeBentuk(Kerjasama $kerjasama, Request $request): void
    {
        foreach ($this->items($this->inputValue($request, ['bentukKegiatan', 'bentukKegiatanList'])) as $item) {
            KerjasamaBentuk::create([
                'id_kerjasama' => $kerjasama->id_kerjasama,
                'id_bentuk_kegiatan' => data_get($item, 'id_bentuk_kegiatan', data_get($item, 'bentukKegiatanId')),
                'id_sasaran_program' => data_get($item, 'id_sasaran_program', data_get($item, 'sasaranProgramId')),
                'id_indikator' => data_get($item, 'id_indikator', data_get($item, 'indikatorId')),
                'bentuk_label' => data_get($item, 'bentuk'),
                'sasaran_label' => data_get($item, 'sasaran'),
                'indikator_label' => data_get($item, 'indikator'),
                'penerimaan' => $this->numberValue(data_get($item, 'penerimaan'), 0),
                'volume' => $this->numberValue(data_get($item, 'volume'), 0),
                'volume_text' => data_get($item, 'volume'),
                'satuan' => data_get($item, 'satuan'),
                'keterangan' => data_get($item, 'keterangan'),
            ]);
        }
    }

    private function storeTermin(Kerjasama $kerjasama, Request $request): void
    {
        foreach ($this->items($this->inputValue($request, ['termin', 'terminList'])) as $index => $item) {
            KerjasamaTermin::create([
                'id_kerjasama' => $kerjasama->id_kerjasama,
                'termin_ke' => (int) data_get($item, 'terminKe', $index + 1),
                'bulan' => data_get($item, 'bulan'),
                'bulan_label' => data_get($item, 'bulanLabel'),
                'tahun' => data_get($item, 'tahun'),
                'anggaran' => $this->numberValue(data_get($item, 'anggaran', data_get($item, 'jumlah')), 0),
                'jumlah' => $this->numberValue(data_get($item, 'jumlah'), 0),
            ]);
        }
    }

    private function storeLampiran(Kerjasama $kerjasama, Request $request): void
    {
        $items = $this->items($this->inputValue($request, ['dokumen', 'lampiran'], []));

        if ($request->filled('linkDokumen')) {
            $items[] = ['jenis' => 'link', 'linkUrl' => $request->input('linkDokumen')];
        }

        foreach ($items as $item) {
            KerjasamaLampiran::create([
                'id_kerjasama' => $kerjasama->id_kerjasama,
                'jenis_lampiran' => data_get($item, 'jenis', data_get($item, 'jenisLampiran', 'dokumen')),
                'file_name' => data_get($item, 'fileName'),
                'file_path' => data_get($item, 'filePath'),
                'file_size' => data_get($item, 'fileSize'),
                'link_url' => data_get($item, 'linkUrl'),
                'uploaded_by' => data_get($item, 'uploadedBy'),
            ]);
        }
    }

    private function items(mixed $value): array
    {
        if ($value === null || $value === '') {
            return [];
        }

        if (! is_array($value)) {
            return [['value' => $value]];
        }

        return array_is_list($value) ? $value : [$value];
    }
}
