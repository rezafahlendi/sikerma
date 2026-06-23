<?php

namespace App\Models;

class Country extends SikermaModel
{
    protected $table = 'tb_country';

    protected $primaryKey = 'id_country';

    public function mitra()
    {
        return $this->hasMany(Mitra::class, 'id_country', 'id_country');
    }

    public function kerjasamaUsulan()
    {
        return $this->hasMany(KerjasamaUsulan::class, 'id_country', 'id_country');
    }
}
