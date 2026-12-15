<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aplikasi extends Model
{
    use HasFactory;

    protected $table = 'aplikasi';

    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'jam_operasional'
    ];
}
