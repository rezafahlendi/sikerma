<?php

namespace App\Models;

class KerjasamaUsulan extends SikermaModel
{
    protected $table = 'tb_kerjasama_usulan';

    protected $primaryKey = 'id_kerjasama_usulan';

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_users');
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'id_unit_kerja', 'id_unit_kerja');
    }

    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'id_mitra', 'id_mitra');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'id_country', 'id_country');
    }

    public function bentukKegiatan()
    {
        return $this->belongsTo(BentukKegiatan::class, 'id_bentuk_kegiatan', 'id_bentuk_kegiatan');
    }

    public function bidangUsaha()
    {
        return $this->belongsTo(BidangUsaha::class, 'id_bidang_usaha', 'id_bidang_usaha');
    }

    public function kerjasama()
    {
        return $this->hasMany(Kerjasama::class, 'id_kerjasama_usulan', 'id_kerjasama_usulan');
    }
}
