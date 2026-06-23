<?php

namespace App\Models;

class KerjasamaPenggiat extends SikermaModel
{
    protected $table = 'tb_kerjasama_penggiat';

    protected $primaryKey = 'id_kerjasama_penggiat';

    public function kerjasama()
    {
        return $this->belongsTo(Kerjasama::class, 'id_kerjasama', 'id_kerjasama');
    }

    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'id_mitra', 'id_mitra');
    }
}
