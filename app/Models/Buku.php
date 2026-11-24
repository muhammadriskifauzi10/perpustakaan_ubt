<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'bukus';
    protected $primaryKey = 'id';
    public $timestamps = true;

    public function kategoribukus()
    {
        return $this->hasOne(Kategoribuku::class, 'id', 'kategoribuku_id')->withDefault([
            'nama' => '-'
        ]);
    }
}
