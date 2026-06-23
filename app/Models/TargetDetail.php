<?php

namespace App\Models;

class TargetDetail extends SikermaModel
{
    protected $table = 'tb_target_detail';

    protected $primaryKey = 'id_target_detail';

    protected $casts = [
        'nilai_target' => 'integer',
        'nilai_realisasi' => 'integer',
    ];

    public function target()
    {
        return $this->belongsTo(Target::class, 'id_target', 'id_target');
    }

    public function kategori()
    {
        return $this->belongsTo(TargetKategori::class, 'id_target_kategori', 'id_target_kategori');
    }
}
