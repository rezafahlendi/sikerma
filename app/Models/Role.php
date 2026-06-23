<?php

namespace App\Models;

class Role extends SikermaModel
{
    protected $table = 'tb_role';

    protected $primaryKey = 'id_role';

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'role_id', 'id_role');
    }
}
