<?php

namespace App\Models;

class SasaranProgram extends SikermaModel
{
    protected $table = 'tb_sasaran_program';

    protected $primaryKey = 'id_sasaran_program';

    protected $casts = [
        'level' => 'integer',
    ];

    public function indikator()
    {
        return $this->hasMany(Indikator::class, 'id_sasaran_program', 'id_sasaran_program');
    }

    public function kerjasamaBentuk()
    {
        return $this->hasMany(KerjasamaBentuk::class, 'id_sasaran_program', 'id_sasaran_program');
    }
}
