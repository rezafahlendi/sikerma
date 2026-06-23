<?php

namespace App\Models;

class KerjasamaTermin extends SikermaModel
{
    protected $table = 'tb_kerjasama_termin';

    protected $primaryKey = 'id_kerjasama_termin';

    protected $casts = [
        'termin_ke' => 'integer',
        'bulan' => 'integer',
        'tahun' => 'integer',
        'anggaran' => 'decimal:2',
        'jumlah' => 'decimal:2',
    ];

    public function kerjasama()
    {
        return $this->belongsTo(Kerjasama::class, 'id_kerjasama', 'id_kerjasama');
    }
}
