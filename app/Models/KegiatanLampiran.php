<?php

namespace App\Models;

class KegiatanLampiran extends SikermaModel
{
    protected $table = 'tb_kegiatan_lampiran';

    protected $primaryKey = 'id_kegiatan_lampiran';

    protected $casts = [
        'file_size' => 'integer',
    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'id_kegiatan', 'id_kegiatan');
    }
}
