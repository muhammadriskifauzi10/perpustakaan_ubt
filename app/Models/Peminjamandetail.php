<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjamandetail extends Model
{
    protected $table = 'peminjamandetails';
    protected $primaryKey = 'id';
    public $timestamps = true;

    public function daftaranggota() {
        return $this->hasOne(daftaranggota::class, 'no_identitas', 'no_identitas');
    }

    public function bukus() {
        return $this->hasOne(Buku::class, 'id', 'buku_id');
    }
}
