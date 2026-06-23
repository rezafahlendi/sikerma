<?php

namespace App\Models;

class KlasifikasiMitra extends SikermaModel
{
    protected $table = 'tb_klasifikasi_mitra';

    protected $primaryKey = 'id_klasifikasi_mitra';

    protected $casts = [
        'bobot' => 'decimal:2',
    ];

    public function mitra()
    {
        return $this->hasMany(Mitra::class, 'id_klasifikasi_mitra', 'id_klasifikasi_mitra');
    }
}
