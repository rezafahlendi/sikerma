<?php

namespace App\Models;

class PencairanDokumen extends SikermaModel
{
    protected $table = 'tb_pencairan_dokumen';

    protected $primaryKey = 'id_pencairan_dokumen';

    protected $casts = [
        'tanggal_dokumen' => 'date',
        'file_size' => 'integer',
    ];

    public function pencairan()
    {
        return $this->belongsTo(Pencairan::class, 'id_pencairan', 'id_pencairan');
    }
}
