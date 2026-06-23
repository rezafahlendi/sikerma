<?php

namespace App\Models;

class BentukKegiatan extends SikermaModel
{
    protected $table = 'tb_bentuk_kegiatan';

    protected $primaryKey = 'id_bentuk_kegiatan';

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function kerjasamaBentuk()
    {
        return $this->hasMany(KerjasamaBentuk::class, 'id_bentuk_kegiatan', 'id_bentuk_kegiatan');
    }

    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class, 'id_bentuk_kegiatan', 'id_bentuk_kegiatan');
    }

    public function kerjasamaUsulan()
    {
        return $this->hasMany(KerjasamaUsulan::class, 'id_bentuk_kegiatan', 'id_bentuk_kegiatan');
    }
}
