<?php

namespace App\Http\Controllers\Api\Concerns;

use App\Models\Kegiatan;
use App\Models\Kerjasama;
use App\Models\KerjasamaLampiran;
use App\Models\Pencairan;
use App\Models\Target;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Http\Request;

trait FormatsFrontendResponses
{
    protected function inputValue(Request $request, array $keys, mixed $default = null): mixed
    {
        foreach ($keys as $key) {
            if ($request->has($key)) {
                return $request->input($key);
            }
        }

        return $default;
    }

    protected function numberValue(mixed $value, int|float $default = 0): int|float
    {
        if ($value === null || $value === '') {
            return $default;
        }

        if (is_numeric($value)) {
            return $value + 0;
        }

        if (is_string($value)) {
            $normalized = trim($value);
            if (str_contains($normalized, ',') && str_contains($normalized, '.')) {
                $normalized = str_replace('.', '', $normalized);
            }
            $normalized = str_replace(',', '.', $normalized);

            return is_numeric($normalized) ? $normalized + 0 : $default;
        }

        return $default;
    }

    protected function dateValue(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if ($value instanceof DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        try {
            $text = (string) $value;
            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $text) === 1) {
                return Carbon::createFromFormat('d/m/Y', $text)->format('Y-m-d');
            }
            if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $text) === 1) {
                return Carbon::createFromFormat('d-m-Y', $text)->format('Y-m-d');
            }

            return Carbon::parse($text)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    protected function displayDate(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if ($value instanceof DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        try {
            return Carbon::parse((string) $value)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    protected function repositoryArray(Kerjasama $kerjasama): array
    {
        $kerjasama->loadMissing([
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
        ]);

        $jenis = $kerjasama->jenis_dokumen_label
            ?? $kerjasama->jenisDokumen?->nama
            ?? 'Kerja Sama';
        $status = $kerjasama->status_dokumen
            ?? $kerjasama->statusKerjasama?->status
            ?? $kerjasama->verif_status
            ?? 'Draft';
        $tglAwal = $this->displayDate($kerjasama->tgl_awal);
        $tglBerakhir = $this->displayDate($kerjasama->tgl_berakhir);
        $bentuk = $kerjasama->bentuk
            ->map(fn ($item) => $item->bentuk_label ?? $item->bentukKegiatan?->nama_bentuk_kegiatan)
            ->filter()
            ->values();
        $mitra = $kerjasama->penggiat
            ->map(fn ($item) => $item->mitra?->nama ?? $item->instansi)
            ->filter()
            ->first();

        return [
            'id' => (string) $kerjasama->id_kerjasama,
            'idKerjasama' => (string) $kerjasama->id_kerjasama,
            'jenis' => $jenis,
            'jenisDokumen' => $jenis,
            'nomor' => $kerjasama->nomor_dokumen,
            'nomorDokumen' => $kerjasama->nomor_dokumen,
            'judul' => $kerjasama->judul_kerjasama,
            'judulKerjasama' => $kerjasama->judul_kerjasama,
            'expired' => $tglBerakhir,
            'expiredDate' => $tglBerakhir,
            'tglMulai' => $tglAwal,
            'tglBerakhir' => $tglBerakhir,
            'tanggalMulai' => $tglAwal,
            'tanggalBerakhir' => $tglBerakhir,
            'status' => $status,
            'statusDokumen' => $status,
            'periode' => trim(($tglAwal ?? '-') . ' s.d ' . ($tglBerakhir ?? '-')),
            'deskripsi' => $kerjasama->deskripsi,
            'dasarDokumen' => $kerjasama->dasar_dokumen,
            'unitPelaksana' => $kerjasama->unitKerja?->nama_unit,
            'penanggungJawab' => $kerjasama->nama_penanggung_jawab,
            'namaPenanggungJawab' => $kerjasama->nama_penanggung_jawab,
            'unitPenanggungJawab' => $kerjasama->unit_penanggung_jawab,
            'sumberDana' => $kerjasama->sumber_pendanaan ?? $kerjasama->sumberDana?->nama_sumber_dana,
            'sumberPendanaan' => $kerjasama->sumber_pendanaan ?? $kerjasama->sumberDana?->nama_sumber_dana,
            'anggaran' => (float) $kerjasama->anggaran,
            'jumlahAnggaran' => (float) $kerjasama->anggaran,
            'bentukKegiatan' => $bentuk->implode(', '),
            'bentukKegiatanList' => $bentuk,
            'skala' => $kerjasama->skala_kerjasama,
            'skalaKerjasama' => $kerjasama->skala_kerjasama,
            'paraPenggiat' => $this->penggiatText($kerjasama),
            'mitra' => [
                'namaMitra' => $mitra,
                'nama' => $mitra,
            ],
            'dokumen' => $kerjasama->lampiran->map(fn (KerjasamaLampiran $lampiran) => $this->lampiranArray($lampiran))->values(),
            'crudStatus' => $kerjasama->crud_status,
            'syncStatus' => $kerjasama->sync_status,
            'createdAt' => $this->displayDate($kerjasama->created_at),
            'updatedAt' => $this->displayDate($kerjasama->updated_at),
        ];
    }

    protected function realisasiArray(Kegiatan $kegiatan): array
    {
        $kegiatan->loadMissing(['kerjasama.penggiat.mitra', 'lampiran', 'bentukKegiatan', 'unitKerja']);

        return [
            'id' => (string) $kegiatan->id_kegiatan,
            'repositoryId' => (string) $kegiatan->id_kerjasama,
            'repository' => $kegiatan->kerjasama ? $this->repositoryArray($kegiatan->kerjasama) : null,
            'bentukKegiatan' => $kegiatan->bentuk_kegiatan ?? $kegiatan->bentukKegiatan?->nama_bentuk_kegiatan,
            'judulKegiatan' => $kegiatan->judul_kegiatan,
            'tanggalKegiatan' => $this->displayDate($kegiatan->tgl_kegiatan),
            'jumlahDosen' => (int) ($kegiatan->jumlah_dosen ?? 0),
            'jumlahMahasiswa' => (int) ($kegiatan->jumlah_mahasiswa ?? 0),
            'hasilKegiatan' => $kegiatan->hasil_kegiatan,
            'anggaran' => (float) $kegiatan->jumlah_anggaran,
            'statusValidasi' => $kegiatan->status_validasi,
            'dokumen' => $kegiatan->lampiran->map(fn ($lampiran) => [
                'id' => (string) $lampiran->id_kegiatan_lampiran,
                'jenis' => $lampiran->jenis_lampiran,
                'fileName' => $lampiran->file_name,
                'filePath' => $lampiran->file_path,
                'fileSize' => $lampiran->file_size,
            ])->values(),
        ];
    }

    protected function targetArray(Target $target): array
    {
        return [
            'id' => (string) $target->id_target,
            'tahun' => (int) $target->tahun,
            'mou' => (int) ($target->mou ?? 0),
            'moa' => (int) ($target->moa ?? 0),
            'ia' => (int) ($target->ia ?? 0),
            'aktif' => (int) ($target->aktif ?? 0),
            'perpanjangan' => (int) ($target->perpanjangan ?? 0),
            'kadaluarsa' => (int) ($target->kadaluarsa ?? 0),
            'tidakAktif' => (int) ($target->tidak_aktif ?? 0),
            'status' => $target->status,
        ];
    }

    protected function pencairanArray(Pencairan $pencairan): array
    {
        $pencairan->loadMissing(['kerjasama', 'unitKerja', 'dokumen']);

        return [
            'id' => (string) $pencairan->id_pencairan,
            'repositoryId' => $pencairan->id_kerjasama,
            'unitKerjaId' => $pencairan->id_unit_kerja,
            'dasarDokumen' => $pencairan->dasar_dokumen,
            'danaMitra' => $pencairan->dana_mitra,
            'penanggungjawab' => $pencairan->penanggung_jawab,
            'penanggungJawab' => $pencairan->penanggung_jawab,
            'jmlTrfMitra' => (float) ($pencairan->jml_trf_mitra ?? 0),
            'jmlDicairkan' => (float) ($pencairan->jml_dicairkan ?? 0),
            'jumlah' => (float) ($pencairan->jumlah ?? $pencairan->jml_dicairkan ?? 0),
            'tanggal' => $this->displayDate($pencairan->tanggal),
            'tanggalTransfer' => $this->displayDate($pencairan->tanggal_transfer),
            'noSurat' => $pencairan->nomor_surat,
            'nomorSurat' => $pencairan->nomor_surat,
            'tanggalSurat' => $this->displayDate($pencairan->tanggal_surat),
            'catatan' => $pencairan->catatan,
            'status' => $pencairan->status,
            'syncStatus' => $pencairan->sync_status,
            'dokumen' => $pencairan->dokumen->map(fn ($dokumen) => [
                'id' => (string) $dokumen->id_pencairan_dokumen,
                'jenisDokumen' => $dokumen->jenis_dokumen,
                'fileName' => $dokumen->file_name,
                'filePath' => $dokumen->file_path,
                'fileSize' => $dokumen->file_size,
                'nomorDokumen' => $dokumen->nomor_dokumen,
                'tanggalDokumen' => $this->displayDate($dokumen->tanggal_dokumen),
            ])->values(),
        ];
    }

    protected function lampiranArray(KerjasamaLampiran $lampiran): array
    {
        return [
            'id' => (string) $lampiran->id_kerjasama_lampiran,
            'jenis' => $lampiran->jenis_lampiran,
            'jenisLampiran' => $lampiran->jenis_lampiran,
            'fileName' => $lampiran->file_name,
            'filePath' => $lampiran->file_path,
            'fileSize' => $lampiran->file_size,
            'linkUrl' => $lampiran->link_url,
            'downloadUrl' => $lampiran->file_path
                ? route('kerjasama-lampiran.download', ['lampiran' => $lampiran->id_kerjasama_lampiran])
                : $lampiran->link_url,
        ];
    }

    private function penggiatText(Kerjasama $kerjasama): string
    {
        return $kerjasama->penggiat
            ->map(function ($item): string {
                return implode(' | ', array_filter([
                    $item->pihak,
                    $item->mitra?->nama ?? $item->instansi,
                    $item->nama_penandatangan,
                ]));
            })
            ->filter()
            ->implode("\n");
    }
}
