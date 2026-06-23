<?php

namespace App\Models;

class UserAccessLog extends SikermaModel
{
    protected $table = 'tb_user_access_logs';

    protected $primaryKey = 'id_user_access_log';

    protected $casts = [
        'login_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_users', 'id_users');
    }
}
