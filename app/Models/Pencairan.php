<?php

namespace App\Models;

class Pencairan extends SikermaModel
{
    protected $table = 'tb_pencairan';

    protected $primaryKey = 'id_pencairan';

    protected $casts = [
        'jml_trf_mitra' => 'decimal:2',
        'jml_dicairkan' => 'decimal:2',
        'jumlah' => 'decimal:2',
        'tanggal' => 'date',
        'tanggal_transfer' => 'date',
        'tanggal_surat' => 'date',
    ];

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'id_unit_kerja', 'id_unit_kerja');
    }

    public function kerjasama()
    {
        return $this->belongsTo(Kerjasama::class, 'id_kerjasama', 'id_kerjasama');
    }

    public function dokumen()
    {
        return $this->hasMany(PencairanDokumen::class, 'id_pencairan', 'id_pencairan');
    }
}
