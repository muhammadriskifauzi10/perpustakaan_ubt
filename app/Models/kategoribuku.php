<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class kategoribuku extends Model
{
    protected $table = 'kategoribukus';
    protected $primaryKey = 'id';
    public $timestamps = true;
}
