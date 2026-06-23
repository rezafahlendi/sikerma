<?php

namespace App\Models;

class Indikator extends SikermaModel
{
    protected $table = 'tb_indikator';

    protected $primaryKey = 'id_indikator';

    protected $casts = [
        'default_volume' => 'decimal:2',
    ];

    public function sasaranProgram()
    {
        return $this->belongsTo(SasaranProgram::class, 'id_sasaran_program', 'id_sasaran_program');
    }

    public function kerjasamaBentuk()
    {
        return $this->hasMany(KerjasamaBentuk::class, 'id_indikator', 'id_indikator');
    }
}
