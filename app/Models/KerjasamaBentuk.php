<?php

namespace App\Models;

class KerjasamaBentuk extends SikermaModel
{
    protected $table = 'tb_kerjasama_bentuk';

    protected $primaryKey = 'id_kerjasama_bentuk';

    protected $casts = [
        'penerimaan' => 'decimal:2',
        'volume' => 'decimal:2',
    ];

    public function kerjasama()
    {
        return $this->belongsTo(Kerjasama::class, 'id_kerjasama', 'id_kerjasama');
    }

    public function bentukKegiatan()
    {
        return $this->belongsTo(BentukKegiatan::class, 'id_bentuk_kegiatan', 'id_bentuk_kegiatan');
    }

    public function sasaranProgram()
    {
        return $this->belongsTo(SasaranProgram::class, 'id_sasaran_program', 'id_sasaran_program');
    }

    public function indikator()
    {
        return $this->belongsTo(Indikator::class, 'id_indikator', 'id_indikator');
    }
}
