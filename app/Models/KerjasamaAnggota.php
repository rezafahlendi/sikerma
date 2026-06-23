<?php

namespace App\Models;

class KerjasamaAnggota extends SikermaModel
{
    protected $table = 'tb_kerjasama_anggota';

    protected $primaryKey = 'id_kerjasama_anggota';

    public function kerjasama()
    {
        return $this->belongsTo(Kerjasama::class, 'id_kerjasama', 'id_kerjasama');
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'id_unit_kerja', 'id_unit_kerja');
    }
}
