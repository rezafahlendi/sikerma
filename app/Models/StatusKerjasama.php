<?php

namespace App\Models;

class StatusKerjasama extends SikermaModel
{
    protected $table = 'tb_status_kerjasama';

    protected $primaryKey = 'id_status_kerjasama';

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function kerjasama()
    {
        return $this->hasMany(Kerjasama::class, 'id_status_kerjasama', 'id_status_kerjasama');
    }
}
