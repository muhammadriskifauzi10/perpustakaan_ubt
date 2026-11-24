<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bukudetail extends Model
{
    protected $table = 'bukudetails';
    protected $primaryKey = 'id';
    public $timestamps = true;

    public function kategoribukus()
    {
        return $this->hasOne(Kategoribuku::class, 'id', 'kategoribuku_id')->withDefault([
            'nama' => '-'
        ]);
    }
}
