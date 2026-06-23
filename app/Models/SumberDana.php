<?php

namespace App\Models;

class SumberDana extends SikermaModel
{
    protected $table = 'tb_sumber_dana';

    protected $primaryKey = 'id_sumber_dana';

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function kerjasama()
    {
        return $this->hasMany(Kerjasama::class, 'id_sumber_dana', 'id_sumber_dana');
    }
}
