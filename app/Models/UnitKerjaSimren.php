<?php

namespace App\Models;

class UnitKerjaSimren extends SikermaModel
{
    protected $table = 'tb_unit_kerja_simren';

    protected $primaryKey = 'id_unit_kerja_simren';

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'id_unit_kerja', 'id_unit_kerja');
    }
}
