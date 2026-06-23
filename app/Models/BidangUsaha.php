<?php

namespace App\Models;

class BidangUsaha extends SikermaModel
{
    protected $table = 'tb_bidang_usaha';

    protected $primaryKey = 'id_bidang_usaha';

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function mitra()
    {
        return $this->hasMany(Mitra::class, 'id_bidang_usaha', 'id_bidang_usaha');
    }

    public function kerjasamaUsulan()
    {
        return $this->hasMany(KerjasamaUsulan::class, 'id_bidang_usaha', 'id_bidang_usaha');
    }
}
