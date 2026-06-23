<?php

namespace App\Models;

use App\Models\Concerns\HasUuidPrimaryKey;
use Illuminate\Database\Eloquent\Model;

abstract class SikermaModel extends Model
{
    use HasUuidPrimaryKey;

    protected $guarded = [];
}
