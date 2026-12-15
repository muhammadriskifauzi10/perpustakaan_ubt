<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjamandetail extends Model
{
    protected $table = 'peminjam_detail';

    protected $fillable = [
        'no_transaksi',
        'buku_id',
        'jumlah_buku',
    ];

    public function peminjaman()
    {
        return $this->belongsTo(
            Peminjaman::class,
            'no_transaksi',
            'no_transaksi'
        );
    }

    public function buku()
    {
        return $this->belongsTo(
            Buku::class,
            'buku_id',
            'id'
        );
    }
}
