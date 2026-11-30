<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjamandetail extends Model
{
    protected $table = 'peminjam_detail';

    protected $fillable = [
        'no_transaksi',
        'buku_id',
    ];
}
