<?php

namespace App\Models;

class KerjasamaLampiran extends SikermaModel
{
    protected $table = 'tb_kerjasama_lampiran';

    protected $primaryKey = 'id_kerjasama_lampiran';

    protected $casts = [
        'file_size' => 'integer',
    ];

    public function kerjasama()
    {
        return $this->belongsTo(Kerjasama::class, 'id_kerjasama', 'id_kerjasama');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by', 'id_users');
    }
}
