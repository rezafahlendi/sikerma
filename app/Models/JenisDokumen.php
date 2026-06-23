<?php

namespace App\Models;

class JenisDokumen extends SikermaModel
{
    protected $table = 'tb_jenis_dokumen';

    protected $primaryKey = 'id_jenis_dokumen';

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function kerjasama()
    {
        return $this->hasMany(Kerjasama::class, 'id_jenis_dokumen', 'id_jenis_dokumen');
    }
}
