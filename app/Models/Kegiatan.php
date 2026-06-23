<?php

namespace App\Models;

class Kegiatan extends SikermaModel
{
    protected $table = 'tb_kegiatan';

    protected $primaryKey = 'id_kegiatan';

    protected $casts = [
        'tgl_kegiatan' => 'date',
        'jumlah_anggaran' => 'decimal:2',
        'jumlah_dosen' => 'integer',
        'jumlah_mahasiswa' => 'integer',
    ];

    public function kerjasama()
    {
        return $this->belongsTo(Kerjasama::class, 'id_kerjasama', 'id_kerjasama');
    }

    public function bentukKegiatan()
    {
        return $this->belongsTo(BentukKegiatan::class, 'id_bentuk_kegiatan', 'id_bentuk_kegiatan');
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'id_unit_kerja', 'id_unit_kerja');
    }

    public function lampiran()
    {
        return $this->hasMany(KegiatanLampiran::class, 'id_kegiatan', 'id_kegiatan');
    }
}
