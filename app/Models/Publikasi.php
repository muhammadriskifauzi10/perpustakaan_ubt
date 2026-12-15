<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publikasi extends Model
{
    use HasFactory;

    protected $table = 'katalog_publikasi';

    protected $primaryKey = 'id';

    protected $fillable = [
        'title',
        'jenis_publikasi',
        'description',
        'link',
        'image',
        'status',
        'operator_id',
    ];
}
