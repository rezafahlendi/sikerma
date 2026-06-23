<?php

namespace App\Models;

class Mitra extends SikermaModel
{
    protected $table = 'tb_mitra';

    protected $primaryKey = 'id_mitra';

    protected $casts = [
        'synced_at' => 'datetime',
    ];

    public function klasifikasi()
    {
        return $this->belongsTo(KlasifikasiMitra::class, 'id_klasifikasi_mitra', 'id_klasifikasi_mitra');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'id_country', 'id_country');
    }

    public function bidangUsaha()
    {
        return $this->belongsTo(BidangUsaha::class, 'id_bidang_usaha', 'id_bidang_usaha');
    }

    public function kerjasamaPenggiat()
    {
        return $this->hasMany(KerjasamaPenggiat::class, 'id_mitra', 'id_mitra');
    }

    public function kerjasamaUsulan()
    {
        return $this->hasMany(KerjasamaUsulan::class, 'id_mitra', 'id_mitra');
    }
}
