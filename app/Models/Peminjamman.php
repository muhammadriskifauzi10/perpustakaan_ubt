<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjamman extends Model
{
    protected $table = 'peminjam';
    protected $fillable = [
        'no_transaksi',
        'no_identitas',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
    ];

    public function detail()
    {
        return $this->hasMany(
            PeminjamanDetail::class,
            'no_transaksi',
            'no_transaksi'
        );
    }
}
