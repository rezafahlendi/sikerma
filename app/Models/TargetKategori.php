<?php

namespace App\Models;

class TargetKategori extends SikermaModel
{
    protected $table = 'tb_target_kategori';

    protected $primaryKey = 'id_target_kategori';

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function details()
    {
        return $this->hasMany(TargetDetail::class, 'id_target_kategori', 'id_target_kategori');
    }
}
